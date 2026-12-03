/* Run from the backend checkout when shipping changes to the three adjacent app checkouts. */
const fs = require('node:fs');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

const backend = path.resolve(__dirname, '..');
const workspace = path.dirname(backend);
const babel = require(path.join(workspace, 'loop-customer-mobile/node_modules/@babel/core'));
const catalog = path.join(backend, 'resources/localization');
const seed = require(path.join(catalog, 'seed.json'));
const registered = new Set(seed.map(row => row.scope + '\0' + row.message_key));
const targets = require(path.join(catalog, 'ui-keys.json'));
const added = Object.fromEntries(Object.entries(targets).map(([scope, keys]) => [scope, new Set(keys)]));
const explicitTranslationKeys = ({ types: t }) => ({
  visitor: {
    CallExpression(call, state) {
      const { callee, arguments: args } = call.node;
      const direct = t.isIdentifier(callee) && ['t', 'L'].includes(callee.name);
      const i18nMethod = t.isMemberExpression(callee) && t.isIdentifier(callee.object)
        && ['i18n', 'i18next'].includes(callee.object.name) && t.isIdentifier(callee.property, { name: 't' });
      if ((direct || i18nMethod) && t.isStringLiteral(args[0])) {
        (state.file.metadata.explicitTranslationKeys ||= []).push(args[0].value);
      }
    },
  },
});

function files(repo) {
  return execFileSync('git', ['-C', repo, 'ls-files', '-z', '--cached', '--others', '--exclude-standard'], {
    encoding: 'utf8',
  }).split('\0').filter(Boolean);
}

function add(scope, key) {
  if (key && key.length <= 1500 && !registered.has(scope + '\0' + key)) added[scope].add(key);
}

for (const [scope, repo] of [
  ['customer', 'loop-customer-mobile'],
  ['technician', 'loop-technician-mobile'],
  ['customer', 'loop-electron'],
]) {
  const root = path.join(workspace, repo);
  const plugin = path.join(root, 'scripts/localize-ui-literals.cjs');
  for (const file of files(root)) {
    if (!/\.(?:js|jsx)$/.test(file)) continue;
    if (!/^(?:App\.|renderer\/(?:desktop|mobile-overlay|overrides)\/|components\/|contexts\/|screens\/|org\/|helpers\/|navigation\/|hooks\/|utils\/)/.test(file)) continue;
    const filename = path.join(root, file);
    const result = babel.transformSync(fs.readFileSync(filename, 'utf8'), {
      filename,
      configFile: false,
      babelrc: false,
      parserOpts: { plugins: ['jsx', 'flow'] },
      plugins: [plugin, explicitTranslationKeys],
      code: false,
    });
    for (const key of result.metadata.loopMessages) add(scope, key);
    for (const key of result.metadata.explicitTranslationKeys || []) add(scope, key);
  }
}

for (const file of files(backend)) {
  if (!/^resources\/views\/(?:main\/|layout\/main\/|auth\/user\/|technician\/).*\.blade\.php$/.test(file)
      || file.endsWith('header-backup.blade.php')) continue;
  const source = fs.readFileSync(path.join(backend, file), 'utf8').replace(/\{\{--[\s\S]*?--\}\}|<!--[\s\S]*?-->/g, '');
  const messages = source.matchAll(/(?:\bsite_text\(|@include\('main\.partials\.localized-hero', \['title' => )'((?:[^'\\]|\\.)*)'/g);
  for (const [, raw] of messages) add('website', raw.replace(/\\(['\\])/g, '$1'));
}

const validation = fs.readFileSync(path.join(backend, 'public/assets/js/fa-validation.js'), 'utf8');
for (const [, key] of validation.matchAll(/\btranslate\('([^'\r\n]+)'/g)) add('website', key);

// Locale-dependent Electron text is rendered by the native process with labels sent by the renderer.
for (const key of ['برش', 'کپی', 'چسباندن', 'انتخاب همه']) add('customer', key);

const output = Object.fromEntries(Object.entries(added).map(([scope, keys]) => [scope, [...keys].sort()]));
const target = path.join(catalog, 'ui-keys.json');
const serialized = JSON.stringify(output, null, 2) + '\n';
if (process.argv.includes('--check')) {
  if (fs.readFileSync(target, 'utf8').replace(/\r\n/g, '\n') !== serialized) {
    console.error('Shipped localization keys are stale. Run node scripts/sync-localization-keys.cjs.');
    process.exitCode = 1;
  }
} else {
  fs.writeFileSync(target, serialized);
}
console.log(Object.fromEntries(Object.entries(output).map(([scope, keys]) => [scope, keys.length])));

