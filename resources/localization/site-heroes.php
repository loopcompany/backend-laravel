<?php

/*
 * Employer request (2026-11-30): replace every site page header with the raw artwork and
 * re-create its words and buttons as real, translatable text.
 *
 * This file registers those header strings in the admin translation panel. The wording follows
 * the employer's earlier (baked) header designs. Format and loader are the same as
 * resources/localization/seed.json, which `localization:seed` reads: a key that already exists
 * in the panel keeps the translation the employer edited there.
 *
 * Every key must be used by resources/views/main/partials/site-hero*.blade.php through the page
 * include blocks; tests/Feature/SiteHeroHeadersTest.php checks both directions.
 */

return [
    // ---- home (/) ----------------------------------------------------------------------
    ['key' => 'هر اتصال، یک شروع', 'en' => 'Every connection, a new beginning', 'zh' => '每一次连接，都是新的开始', 'ms' => 'Setiap sambungan, permulaan baharu', 'fr' => 'Chaque connexion, un nouveau départ', 'ar' => 'كل ارتباط، بداية جديدة'],
    ['key' => 'LOOP جایی است که ارتباط‌ها به فرصت، اعتماد و آینده تبدیل می‌شوند.', 'en' => 'LOOP is where connections become opportunities, trust and the future.', 'zh' => 'LOOP 让每一次连接化为机遇、信任与未来。', 'ms' => 'LOOP ialah tempat sambungan menjadi peluang, kepercayaan dan masa depan.', 'fr' => 'LOOP est là où les connexions deviennent des opportunités, de la confiance et de l’avenir.', 'ar' => 'LOOP حيث تتحول الروابط إلى فرصات وثقة ومستقبل.'],
    ['key' => 'شروع مسیر', 'en' => 'Start the journey', 'zh' => '开启旅程', 'ms' => 'Mula perjalanan', 'fr' => 'Commencer le parcours', 'ar' => 'ابدأ الرحلة'],
    ['key' => 'ورود به پنل کاربری لوپ', 'en' => 'Log in to your LOOP account', 'zh' => '登录 LOOP 用户面板', 'ms' => 'Log masuk ke panel pengguna LOOP', 'fr' => 'Accéder à l’espace client LOOP', 'ar' => 'تسجيل الدخول إلى لوحة مستخدم LOOP'],
    ['key' => 'لپ تاپ', 'en' => 'Laptop', 'zh' => '笔记本电脑', 'ms' => 'Komputer riba', 'fr' => 'Ordinateur portable', 'ar' => 'حاسوب محمول'],
    ['key' => 'مانیتور', 'en' => 'Monitor', 'zh' => '显示器', 'ms' => 'Monitor', 'fr' => 'Écran', 'ar' => 'الشاشة'],
    ['key' => 'پرینتر', 'en' => 'Printer', 'zh' => '打印机', 'ms' => 'Pencetak', 'fr' => 'Imprimante', 'ar' => 'الطابعة'],
    ['key' => 'کیس', 'en' => 'PC case', 'zh' => '主机箱', 'ms' => 'Kes PC', 'fr' => 'Boîtier PC', 'ar' => 'هيكل الحاسوب'],
    ['key' => 'هارد', 'en' => 'Hard disk', 'zh' => '硬盘', 'ms' => 'Cakera keras', 'fr' => 'Disque dur', 'ar' => 'القرص الصلب'],
    ['key' => 'خدمات و تامین', 'en' => 'Services & supply', 'zh' => '服务与供应', 'ms' => 'Perkhidmatan & bekalan', 'fr' => 'Services et fourniture', 'ar' => 'الخدمات والتوريد'],
    ['key' => 'با LOOP: تا بی‌نهایت در کنار هم هستیم.', 'en' => 'With LOOP: together, without end.', 'zh' => '与 LOOP 同行：直到无穷。', 'ms' => 'Bersama LOOP: sentiasa bersama, tanpa had.', 'fr' => 'Avec LOOP : ensemble, à l’infini.', 'ar' => 'مع LOOP: معاً حتى اللانهاية.'],

    // ---- Windows section on the home page ---------------------------------------------
    ['key' => 'LOOP FOR WINDOWS', 'en' => 'LOOP FOR WINDOWS', 'zh' => 'LOOP FOR WINDOWS', 'ms' => 'LOOP FOR WINDOWS', 'fr' => 'LOOP FOR WINDOWS', 'ar' => 'LOOP FOR WINDOWS'],
    ['key' => 'نسخه نرم افزار ویندوز لوپ', 'en' => 'LOOP for Windows', 'zh' => 'LOOP Windows 版', 'ms' => 'LOOP untuk Windows', 'fr' => 'LOOP pour Windows', 'ar' => 'نسخة ويندوز من LOOP'],
    ['key' => 'تجربیات یکپارچه از خدمات و محصولات لوپ در یک برنامه', 'en' => 'All LOOP services and products together in one application', 'zh' => '在一个应用中体验 LOOP 的全部服务与产品', 'ms' => 'Semua perkhidmatan dan produk Loop dalam satu aplikasi', 'fr' => 'Tous les services et produits Loop réunis dans une seule application', 'ar' => 'جميع خدمات ومنتجات LOOP في تطبيق واحد'],
    ['key' => 'دسترسی سریع و آسان', 'en' => 'Fast and easy access', 'zh' => '快速便捷的访问', 'ms' => 'Akses pantas dan mudah', 'fr' => 'Un accès rapide et facile', 'ar' => 'وصول سريع وسهل'],
    ['key' => 'رابط کاربری اختصاصی برای رایانه', 'en' => 'A dedicated interface for computers', 'zh' => '专为电脑设计的界面', 'ms' => 'Antara khas untuk komputer', 'fr' => 'Une interface dédiée aux ordinateurs', 'ar' => 'واجهة مخصصة للحواسيب'],
    ['key' => 'امنیت بالا و عملکرد پایدار', 'en' => 'High security and steady performance', 'zh' => '高安全性与稳定性能', 'ms' => 'Keselamatan tinggi dan prestasi stabil', 'fr' => 'Sécurité élevée et performances stables', 'ar' => 'أمان عالٍ وأداء مستقر'],
    ['key' => 'دانلود نسخه ویندوز لوپ', 'en' => 'Download LOOP for Windows', 'zh' => '下载 LOOP Windows 版', 'ms' => 'Muat turun LOOP untuk Windows', 'fr' => 'Télécharger LOOP pour Windows', 'ar' => 'تنزيل نسخة ويندوز من LOOP'],
    ['key' => 'نسخه نرم‌افزار:', 'en' => 'Software version:', 'zh' => '软件版本：', 'ms' => 'Versi perisian:', 'fr' => 'Version du logiciel :', 'ar' => 'إصدار البرنامج:'],

    // ---- academy section on the home page ---------------------------------------------
    ['key' => 'آکادمی لوپ', 'en' => 'LOOP Academy', 'zh' => 'LOOP 学院', 'ms' => 'Akademi Loop', 'fr' => 'Académie Loop', 'ar' => 'أكاديمية LOOP'],
    ['key' => 'کلاس های آموزش رایگان رایانه', 'en' => 'Free computer classes', 'zh' => '免费电脑课程', 'ms' => 'Kelas komputer percuma', 'fr' => 'Cours d’informatique gratuits', 'ar' => 'دورات الحاسوب المجانية'],
    ['key' => 'دانش، کلید پیشرفت است', 'en' => 'Knowledge is the key to progress', 'zh' => '知识是进步的钥匙', 'ms' => 'Ilmu ialah kunci kemajuan', 'fr' => 'Le savoir est la clé du progrès', 'ar' => 'المعرفة مفتاح التقدم'],
    ['key' => 'دوره‌های تخصصی از مقدماتی تا پیشرفته', 'en' => 'Specialised courses, from beginner to advanced', 'zh' => '从入门到进阶的专业课程', 'ms' => 'Kurs khusus daripada pemula hingga lanjutan', 'fr' => 'Des cours spécialisés, du débutant à l’avancé', 'ar' => 'دورات متخصصة من المبتدئ إلى المتقدم'],
    ['key' => 'مشاهده دوره‌ها', 'en' => 'View the courses', 'zh' => '查看课程', 'ms' => 'Lihat kursus', 'fr' => 'Voir les cours', 'ar' => 'عرض الدورات'],

    // ---- about (/about) ----------------------------------------------------------------
    ['key' => 'نوآوری برای فردا', 'en' => 'Innovation for tomorrow', 'zh' => '为明天而创新', 'ms' => 'Inovasi untuk esok', 'fr' => 'L’innovation pour demain', 'ar' => 'ابتكار من أجل الغد'],
    ['key' => 'ما یک شرکت نیستیم…', 'en' => 'We are not just a company…', 'zh' => '我们不仅仅是一家公司……', 'ms' => 'Kami bukan sekadar syarikat…', 'fr' => 'Nous ne sommes pas seulement une entreprise…', 'ar' => 'نحن لسنا مجرد شركة…'],
    ['key' => 'ما یک اکوسیستم خلاق کردیم', 'en' => 'We have built a creative ecosystem', 'zh' => '我们打造了一个创意生态系统', 'ms' => 'Kami membina ekosistem kreatif', 'fr' => 'Nous avons créé un écosystème créatif', 'ar' => 'بنينا منظومة مبتكرة'],
    ['key' => 'در لوپ هرچه چیز به هم متصل است! از اولین کلیک تا خدمات، آموزش، پشتیبانی و رشد یک حلقه کامل و بی‌نهایت برای تجربه‌ای بی‌نقص', 'en' => 'At LOOP everything is connected! From the first click to services, training, support and growth — one complete, endless loop for a flawless experience', 'zh' => '在 LOOP，一切相互连接！从第一次点击到服务、培训、支持与成长，构成一个完整而无限的循环，带来完美体验', 'ms' => 'Di Loop, segala-galanya saling berkaitan! Daripada klik pertama hingga perkhidmatan, latihan, sokongan dan pertumbuhan — satu gelung penuh dan tanpa had untuk pengalaman yang sempurna', 'fr' => 'Chez LOOP, tout est connecté ! Du premier clic aux services, à la formation, à l’assistance et à la croissance : une boucle complète et infinie pour une expérience sans défaut', 'ar' => 'في LOOP كل شيء مترابط! من أول نقرة إلى الخدمات والتدريب والدعم والنمو — حلقة كاملة لا نهائية لتجربة بلا عيوب'],
    ['key' => 'هر اتصال، آغاز یک تجربه جدید است.', 'en' => 'Every connection is the beginning of a new experience.', 'zh' => '每一次连接，都是一段崭新体验的开始。', 'ms' => 'Setiap sambungan ialah permulaan pengalaman baharu.', 'fr' => 'Chaque connexion est le début d’une nouvelle expérience.', 'ar' => 'كل ارتباط هو بداية تجربة جديدة.'],

    // ---- FAQs (/faqs) ------------------------------------------------------------------
    ['key' => 'FAQ', 'en' => 'FAQ', 'zh' => '常见问题', 'ms' => 'FAQ', 'fr' => 'FAQ', 'ar' => 'الأسئلة الشائعة'],
    ['key' => 'سوالات متداول', 'en' => 'Frequently asked questions', 'zh' => '常见问题', 'ms' => 'Soalan lazim', 'fr' => 'Questions fréquentes', 'ar' => 'الأسئلة الشائعة'],
    ['key' => 'پاسخ پرسش‌های پرتکرار شما درباره خدمات، حساب کاربری، سفارش‌ها و سایر موضوعات را اینجا پیدا کنید.', 'en' => 'Find here the answers to your most frequent questions about services, your account, orders and other topics.', 'zh' => '在这里查找关于服务、账户、订单及其他常见问题的解答。', 'ms' => 'Dapatkan di sini jawapan kepada soalan yang sering ditanya tentang perkhidmatan, akaun, pesanan dan topik lain.', 'fr' => 'Retrouvez ici les réponses à vos questions les plus fréquentes sur les services, votre compte, vos commandes et d’autres sujets.', 'ar' => 'اعثر هنا على إجابات أكثر أسئلتك تكراراً حول الخدمات وحسابك وطلباتك ومواضيع أخرى.'],
    ['key' => 'جستجوی سریع', 'en' => 'Quick search', 'zh' => '快速搜索', 'ms' => 'Carian pantas', 'fr' => 'Recherche rapide', 'ar' => 'بحث سريع'],
    ['key' => 'پاسخ‌های شفاف', 'en' => 'Clear answers', 'zh' => '清晰解答', 'ms' => 'Jawapan jelas', 'fr' => 'Des réponses claires', 'ar' => 'إجابات واضحة'],
    ['key' => 'دسترسی به موضوع', 'en' => 'Browse by topic', 'zh' => '按主题浏览', 'ms' => 'Mengikut topik', 'fr' => 'Par thème', 'ar' => 'حسب الموضوع'],
    ['key' => 'پشتیبانی همیشگی', 'en' => 'Always here to help', 'zh' => '随时支持', 'ms' => 'Sokongan sentiasa', 'fr' => 'Une assistance permanente', 'ar' => 'دعم دائم'],
    ['key' => 'مشاهده همه سؤال‌ها', 'en' => 'See all questions', 'zh' => '查看全部问题', 'ms' => 'Lihat semua soalan', 'fr' => 'Voir toutes les questions', 'ar' => 'عرض جميع الأسئلة'],

    // ---- privacy (/privacy) ------------------------------------------------------------
    ['key' => 'PRIVACY POLICY', 'en' => 'PRIVACY POLICY', 'zh' => '隐私政策', 'ms' => 'DASAR PRIVASI', 'fr' => 'POLITIQUE DE CONFIDENTIALITÉ', 'ar' => 'سياسة الخصوصية'],
    ['key' => 'حریم خصوصی', 'en' => 'Privacy', 'zh' => '隐私', 'ms' => 'Privasi', 'fr' => 'Confidentialité', 'ar' => 'الخصوصية'],
    ['key' => 'ما متعهد به حفظ حریم خصوصی شما و محافظت از اطلاعات شخصی شما با بالاترین استانداردهای امنیتی هستیم.', 'en' => 'We are committed to protecting your privacy and your personal information with the highest security standards.', 'zh' => '我们致力于以最高的安全标准保护您的隐私和个人信息。', 'ms' => 'Kami komited untuk memelihara privasi anda dan melindungi maklumat peribadi anda dengan standard keselamatan tertinggi.', 'fr' => 'Nous nous engageons à protéger votre vie privée et vos données personnelles selon les normes de sécurité les plus strictes.', 'ar' => 'نحن ملتزمون بحماية خصوصيتك ومعلوماتك الشخصية بأعلى معايير الأمان.'],
    ['key' => 'حفاظت از اطلاعات', 'en' => 'Data protection', 'zh' => '信息保护', 'ms' => 'Perlindungan data', 'fr' => 'Protection des données', 'ar' => 'حماية المعلومات'],
    ['key' => 'امنیت داده‌ها', 'en' => 'Data security', 'zh' => '数据安全', 'ms' => 'Keselamatan data', 'fr' => 'Sécurité des données', 'ar' => 'أمن البيانات'],
    ['key' => 'رمزنگاری', 'en' => 'Encryption', 'zh' => '加密', 'ms' => 'Penyulitan', 'fr' => 'Chiffrement', 'ar' => 'التشفير'],
    ['key' => 'حفظ حریم کاربران', 'en' => 'User privacy', 'zh' => '用户隐私', 'ms' => 'Privasi pengguna', 'fr' => 'Vie privée des utilisateurs', 'ar' => 'خصوصية المستخدمين'],

    // ---- terms (/terms) ----------------------------------------------------------------
    ['key' => 'LOOP', 'en' => 'LOOP', 'zh' => 'LOOP', 'ms' => 'LOOP', 'fr' => 'LOOP', 'ar' => 'LOOP'],
    ['key' => 'قوانین و مقررات', 'en' => 'Terms and conditions', 'zh' => '条款与规定', 'ms' => 'Terma dan syarat', 'fr' => 'Conditions générales', 'ar' => 'الأحكام واللوائح'],
    ['key' => 'با استفاده از خدمات و محصولات LOOP قوانین و مقررات زیر خوانده و پذیرفته می‌کنید', 'en' => 'By using LOOP services and products, you confirm that you have read and accepted the terms and conditions below', 'zh' => '使用 LOOP 的服务与产品，即表示您确认已阅读并接受以下条款与规定', 'ms' => 'Dengan menggunakan perkhidmatan dan produk LOOP, anda mengesahkan bahawa anda telah membaca dan menerima terma dan syarat di bawah', 'fr' => 'En utilisant les services et produits LOOP, vous confirmez avoir lu et accepté les conditions ci-dessous', 'ar' => 'باستخدام خدمات ومنتجات LOOP، فإنك تؤكد أنك قرأت وقبلت الأحكام واللوائح أدناه'],
    ['key' => 'شفافیت', 'en' => 'Transparency', 'zh' => '透明', 'ms' => 'Ketelusan', 'fr' => 'Transparence', 'ar' => 'الشفافية'],
    ['key' => 'مسئولیت‌پذیری', 'en' => 'Responsibility', 'zh' => '责任', 'ms' => 'Tanggungjawab', 'fr' => 'Responsabilité', 'ar' => 'المسؤولية'],
    ['key' => 'استفاده منصفانه', 'en' => 'Fair use', 'zh' => '合理使用', 'ms' => 'Penggunaan adil', 'fr' => 'Usage équitable', 'ar' => 'الاستخدام العادل'],
    ['key' => 'امنیت', 'en' => 'Security', 'zh' => '安全', 'ms' => 'Keselamatan', 'fr' => 'Sécurité', 'ar' => 'الأمان'],

    // ---- blogs (/blogs) ----------------------------------------------------------------
    ['key' => 'BLOG', 'en' => 'BLOG', 'zh' => '博客', 'ms' => 'BLOG', 'fr' => 'BLOG', 'ar' => 'المدونة'],
    ['key' => 'مقالات و آموزش‌ها', 'en' => 'Articles and tutorials', 'zh' => '文章与教程', 'ms' => 'Artikel dan tutorial', 'fr' => 'Articles et tutoriels', 'ar' => 'المقالات والدروس'],
    ['key' => 'مقالات و آموزش‌های تخصصی در حوزه فناوری، برای یادگیری، رشد و پیشرفت شما.', 'en' => 'In-depth technology articles and tutorials for your learning, growth and progress.', 'zh' => '深入的技术文章与教程，助您学习、成长与进步。', 'ms' => 'Artikel dan tutorial teknologi mendalam untuk pembelajaran, pertumbuhan dan kemajuan anda.', 'fr' => 'Des articles et tutoriels techniques de fond pour apprendre, grandir et progresser.', 'ar' => 'مقالات ودروس تقنية متعمقة لتعلمك ونموك وتقدمك.'],
    ['key' => 'مقالات تخصصی', 'en' => 'In-depth articles', 'zh' => '专业文章', 'ms' => 'Artikel mendalam', 'fr' => 'Articles approfondis', 'ar' => 'مقالات متخصصة'],
    ['key' => 'آموزش‌ها', 'en' => 'Tutorials', 'zh' => '教程', 'ms' => 'Tutorial', 'fr' => 'Tutoriels', 'ar' => 'الدروس'],
    ['key' => 'اخبار فناوری', 'en' => 'Tech news', 'zh' => '科技资讯', 'ms' => 'Berita teknologi', 'fr' => 'Actualités tech', 'ar' => 'أخبار التقنية'],
    ['key' => 'راهنماها', 'en' => 'Guides', 'zh' => '指南', 'ms' => 'Panduan', 'fr' => 'Guides', 'ar' => 'الأدلة'],
    ['key' => 'مشاهده همه مقالات', 'en' => 'See all articles', 'zh' => '查看全部文章', 'ms' => 'Lihat semua artikel', 'fr' => 'Voir tous les articles', 'ar' => 'عرض جميع المقالات'],

    // ---- careers (/careers) ------------------------------------------------------------
    ['key' => 'همکاری با لوپ', 'en' => 'Work with LOOP', 'zh' => '加入 LOOP', 'ms' => 'Kerjasama dengan Loop', 'fr' => 'Travailler avec LOOP', 'ar' => 'التعاون مع LOOP'],
    ['key' => 'آینده را با هم می‌سازیم', 'en' => 'We build the future together', 'zh' => '我们共创未来', 'ms' => 'Kami membina masa depan bersama', 'fr' => 'Nous construisons l’avenir ensemble', 'ar' => 'نبني المستقبل معاً'],
    ['key' => 'به خانواده لوپ بپیوندید و در مسیر رشد، نوآوری و خلق ارزش، همراه ما باشید.', 'en' => 'Join the LOOP family and walk with us on the path of growth, innovation and creating value.', 'zh' => '加入 LOOP 大家庭，与我们同行，共同成长、创新并创造价值。', 'ms' => 'Sertai keluarga Loop dan bersama kami di jalan pertumbuhan, inovasi dan penciptaan nilai.', 'fr' => 'Rejoignez la famille LOOP et accompagnez-nous sur le chemin de la croissance, de l’innovation et de la création de valeur.', 'ar' => 'انضم إلى عائلة LOOP وكن معنا في مسار النمو والابتكار وصنع القيمة.'],
    ['key' => 'ثبت درخواست همکاری', 'en' => 'Apply to work with us', 'zh' => '提交合作申请', 'ms' => 'Hantar permohonan kerjasama', 'fr' => 'Envoyer une candidature', 'ar' => 'تقديم طلب التعاون'],

    // ---- contact (/contact) ------------------------------------------------------------
    ['key' => 'CONNECT WITH US', 'en' => 'CONNECT WITH US', 'zh' => '联系我们', 'ms' => 'HUBUNGI KAMI', 'fr' => 'CONTACTEZ-NOUS', 'ar' => 'تواصل معنا'],
    ['key' => 'هر راهی، به ارتباط ختم می‌شود', 'en' => 'Every path leads to a connection', 'zh' => '每一条路，都通向连接', 'ms' => 'Setiap jalan menuju kepada sambungan', 'fr' => 'Chaque chemin mène à une connexion', 'ar' => 'كل طريق يؤدي إلى تواصل'],
    ['key' => 'راه‌های ارتباط با LOOP همیشه در دسترس شماست.', 'en' => 'The ways to reach LOOP are always at your disposal.', 'zh' => '联系 LOOP 的渠道始终为您开放。', 'ms' => 'Cara untuk menghubungi Loop sentiasa di tangan anda.', 'fr' => 'Les moyens de joindre LOOP sont toujours à votre disposition.', 'ar' => 'طرق التواصل مع LOOP في متناولك دائماً.'],
    ['key' => 'وب سایت', 'en' => 'Website', 'zh' => '网站', 'ms' => 'Laman web', 'fr' => 'Site web', 'ar' => 'الموقع الإلكتروني'],
    ['key' => 'اپلیکیشن', 'en' => 'App', 'zh' => '应用', 'ms' => 'Aplikasi', 'fr' => 'Application', 'ar' => 'التطبيق'],
    ['key' => 'تلفن', 'en' => 'Phone', 'zh' => '电话', 'ms' => 'Telefon', 'fr' => 'Téléphone', 'ar' => 'الهاتف'],
    ['key' => 'دایرکت', 'en' => 'Direct message', 'zh' => '私信', 'ms' => 'Mesej terus', 'fr' => 'Message direct', 'ar' => 'رسالة مباشرة'],
    ['key' => 'تماس با ما', 'en' => 'Contact us', 'zh' => '联系我们', 'ms' => 'Hubungi kami', 'fr' => 'Nous contacter', 'ar' => 'تواصل معنا'],
];
