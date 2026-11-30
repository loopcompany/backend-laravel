/*
 * پیغام‌های اعتبارسنجی مرورگر به فارسی (به‌جای «Please fill in this field.» و مشابه آن).
 * روی همه‌ی فرم‌های سایت کار می‌کند. نام فیلد در پیغام به ترتیب از data-label، aria-label،
 * placeholder یا <label> فیلد خوانده می‌شود. برای پیغام اختصاصی الگو (pattern) از data-msg-pattern استفاده کنید.
 */
(function () {
  'use strict';

  function translate(key, values) {
    var text = window.LoopSiteI18n ? window.LoopSiteI18n.text(key) : key;
    return text.replace(/\{\{\s*(\w+)\s*\}\}/g, function (match, name) {
      return values && Object.prototype.hasOwnProperty.call(values, name) ? values[name] : match;
    });
  }

  function formatNumber(number) {
    return new Intl.NumberFormat(document.documentElement.lang).format(number);
  }

  function fieldLabel(el) {
    var text = el.getAttribute('data-label') || el.getAttribute('aria-label') || el.getAttribute('placeholder');
    if (!text && el.id) {
      var label = document.querySelector('label[for="' + el.id + '"]');
      if (label) text = label.textContent;
    }
    text = (text || '').replace(/[*:：\s]+$/g, '').replace(/\s+/g, ' ').trim();
    // placeholderهایی مثل «مثلاً 09123456789» یا متن‌های بلند برچسب مناسبی نیستند
    if (!text || text.length > 40 || /^(مثل|مثلا|مثلاً|e\.g)/i.test(text) || /^[\d\s+\-()@.]+$/.test(text)) return '';
    return text;
  }

  function message(el) {
    var v = el.validity;
    var type = (el.type || '').toLowerCase();
    var label = fieldLabel(el);

    if (v.valueMissing) {
      if (type === 'checkbox') return translate('لطفاً این گزینه را تأیید نمایید.');
      if (type === 'radio' || el.tagName === 'SELECT') {
        return label ? translate('لطفاً «{{label}}» را انتخاب نمایید.', { label: label }) : translate('لطفاً یکی از گزینه‌ها را انتخاب نمایید.');
      }
      if (type === 'file') return translate('لطفاً فایل را انتخاب نمایید.');
      return label ? translate('لطفاً {{label}} را وارد نمایید.', { label: label }) : translate('لطفاً این فیلد را تکمیل نمایید.');
    }
    if (v.typeMismatch) {
      if (type === 'email') return translate('لطفاً یک آدرس ایمیل معتبر وارد نمایید.');
      if (type === 'url') return translate('لطفاً یک آدرس اینترنتی معتبر وارد نمایید.');
      return translate('مقدار وارد‌شده معتبر نیست.');
    }
    if (v.patternMismatch) {
      return el.getAttribute('data-msg-pattern')
        || (label ? translate('قالب {{label}} صحیح نیست.', { label: label }) : translate('قالب مقدار وارد‌شده صحیح نیست.'));
    }
    if (v.tooShort) return translate('لطفاً حداقل {{count}} کاراکتر وارد نمایید.', { count: formatNumber(el.minLength) });
    if (v.tooLong) return translate('حداکثر {{count}} کاراکتر مجاز است.', { count: formatNumber(el.maxLength) });
    if (v.rangeUnderflow) return translate('مقدار باید حداقل {{count}} باشد.', { count: formatNumber(el.min) });
    if (v.rangeOverflow) return translate('مقدار باید حداکثر {{count}} باشد.', { count: formatNumber(el.max) });
    if (v.stepMismatch) return translate('لطفاً یک مقدار معتبر وارد نمایید.');
    if (v.badInput) return type === 'number' ? translate('لطفاً فقط عدد وارد نمایید.') : translate('مقدار وارد‌شده معتبر نیست.');
    return '';
  }

  // رویداد invalid حباب نمی‌زند، پس در فاز capture گرفته می‌شود
  document.addEventListener('invalid', function (e) {
    var el = e.target;
    if (!el || typeof el.setCustomValidity !== 'function') return;
    el.setCustomValidity('');
    if (!el.validity.valid) el.setCustomValidity(message(el));
  }, true);

  // با تغییر مقدار، پیغام قبلی پاک می‌شود تا مرورگر دوباره بررسی کند
  function reset(e) {
    var el = e.target;
    if (!el || typeof el.setCustomValidity !== 'function') return;
    el.setCustomValidity('');
    // برای گروه رادیو، پیغام بقیه‌ی گزینه‌های هم‌نام هم پاک شود
    if (el.type === 'radio' && el.name && el.form) {
      Array.prototype.forEach.call(el.form.querySelectorAll('input[type="radio"]'), function (r) {
        if (r.name === el.name) r.setCustomValidity('');
      });
    }
  }
  document.addEventListener('input', reset, true);
  document.addEventListener('change', reset, true);
})();
