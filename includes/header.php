<?php
require_once __DIR__ . '/config.php';

$page_key = isset($page_key) ? $page_key : 'home';
$page_title = isset($page_title) ? $page_title : get_page_title($page_key);
$meta_desc = isset($meta_desc) ? $meta_desc : get_meta_description($page_key);

// Active link helper
$is_active = function($key) use ($page_key) {
    if (is_array($key)) {
        return in_array($page_key, $key) ? 'text-brand-purple font-bold' : 'text-gray-700 hover:text-brand-purple';
    }
    return $page_key === $key ? 'text-brand-purple font-bold' : 'text-gray-700 hover:text-brand-purple';
};
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="<?php echo url('consent.js'); ?>" data-privacy-url="<?php echo url('privacy-policy#cookies'); ?>" data-tools="Google and Meta"></script>
    <?php if (in_array($page_key, ['home', 'contact', 'thank-you'], true)): ?>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PT6KVRGW');</script>
    <!-- End Google Tag Manager -->
    <?php endif; ?>
    <!-- Google tag (gtag.js): loaded on first user interaction, or shortly
         after the load event, so its evaluation does not block the page's
         main thread while it is still becoming interactive. Calls made
         before it loads are queued in dataLayer, so tracking still works. -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-22JDJ6N3W5');
      gtag('config', 'AW-11034311341');

      (function () {
        var loaded = false;
        function loadGtag() {
          if (loaded) return;
          loaded = true;
          var s = document.createElement('script');
          s.async = true;
          s.src = 'https://www.googletagmanager.com/gtag/js?id=G-22JDJ6N3W5';
          document.head.appendChild(s);
        }
        ['pointerdown', 'keydown', 'touchstart', 'scroll'].forEach(function (ev) {
          window.addEventListener(ev, loadGtag, { once: true, passive: true });
        });
        function afterLoad() {
          setTimeout(function () {
            if ('requestIdleCallback' in window) { requestIdleCallback(loadGtag, { timeout: 4000 }); }
            else { loadGtag(); }
          }, 2000);
        }
        if (document.readyState === 'complete') { afterLoad(); }
        else { window.addEventListener('load', afterLoad); }
      })();
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
<?php
    if ($page_key !== '404' && http_response_code() !== 404) {
        if (empty($canonical_url)) {
            $raw_uri  = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
            $req_path = explode('#', explode('?', $raw_uri, 2)[0], 2)[0];
            $req_path = preg_replace('#^/+#', '/', $req_path);
            $req_path = preg_replace('#/index\.php$#i', '/', $req_path);
            $req_path = preg_replace('#\.php$#i', '', $req_path);
            $req_path = '/' . trim($req_path, '/');
            if ($req_path === '/' || $page_key === 'home') {
                $canonical_url = 'https://karmadocs.com/';
            } else {
                $canonical_url = 'https://karmadocs.com' . $req_path;
            }
        }
        echo '    <link rel="canonical" href="' . htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    } else {
        echo '    <meta name="robots" content="noindex, follow">' . "\n";
    }
?>

    <!-- Favicon: KDA monogram taken from the purple Karma Doctors logo -->
    <link rel="icon" href="<?php echo url('favicon.ico'); ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo url('assets/favicon-16.png'); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo url('assets/favicon-32.png'); ?>">
    <link rel="icon" type="image/png" sizes="48x48" href="<?php echo url('assets/favicon-48.png'); ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?php echo url('assets/favicon-192.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo url('assets/favicon-180.png'); ?>">
    <meta name="theme-color" content="#603177">

    <?php if ($page_key === 'home'): ?>
    <meta name="facebook-domain-verification" content="zgpw5nbikaspzue5i5cgtacxo1gt49" />
    <?php endif; ?>

<?php require __DIR__ . '/seo-head.php'; ?>

    <!-- Fonts (self-hosted + preloaded) -->
    <link rel="preload" as="font" type="font/woff2" href="<?php echo url('assets/fonts/montserrat.woff2'); ?>" crossorigin>
    <link rel="stylesheet" href="<?php echo url('assets/css/fonts.css'); ?>?v=20261017">

    <!-- Site styles: prebuilt Tailwind, subset Font Awesome, AOS, custom -->
    <link rel="stylesheet" href="<?php echo url('assets/css/tailwind.min.css'); ?>?v=20261203">
    <link rel="stylesheet" href="<?php echo url('assets/css/fontawesome.min.css'); ?>?v=20261017">
    <link rel="stylesheet" href="<?php echo url('assets/vendor/aos/aos.css'); ?>?v=20261017">
    <link rel="stylesheet" href="<?php echo url('style.css'); ?>?v=20261223">

<?php if ($page_key === 'home' && in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/index.php'], true)): /* DearDoc chat: home page only, 2 minutes after the page opens, because it slows loading */ ?>
<!-- DearDoc widget -->
<script>setTimeout(function(){var s=document.createElement('script');s.async=true;s.src='https://firebasestorage.googleapis.com/v0/b/deardoc-embed-codes.appspot.com/o/Karma%20Docs%2FKarma%20Docs%20-%20Keerthy%20Sunder%2Fcode.js?alt=media&token=83119420-2f85-418c-ba80-cb97a55e2e88';document.head.appendChild(s);},120000);</script>
<?php endif; ?>
</head>

<body class="font-body text-gray-700 antialiased overflow-x-hidden">
    <?php if (in_array($page_key, ['home', 'contact', 'thank-you'], true)): ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PT6KVRGW"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php endif; ?>

    <!-- Header/Nav -->
    <header class="fixed top-0 left-0 w-full z-50 transition-all duration-500 bg-gradient-to-b from-white/90 via-white/80 to-transparent py-4 shadow-sm" id="main-header">

        <!-- Top Contact Bar -->
        <div id="top-contact-bar" class="container mx-auto px-4 mb-1 hidden opacity-0 transition-all duration-300 transform -translate-y-2">
            <div class="flex flex-col sm:flex-row justify-between items-center text-xs text-brand-purple font-medium backdrop-blur rounded-lg px-4 py-2 shadow-sm border border-gray-200 bg-gray-100">
                <div class="flex items-center space-x-4 mb-2 sm:mb-0">
                    <span><i class="fas fa-phone-alt mr-2 text-brand-orange"></i> +1 (951) 297 8375</span>
                    <span class="hidden sm:inline"><i class="fas fa-fax mr-2 text-brand-orange"></i> Fax: +1 (951) 602 8264</span>
                    <span class="hidden sm:inline"><i class="fas fa-envelope mr-2 text-brand-orange"></i> <!--email_off-->contact@karmadocs.com<!--/email_off--></span>
                </div>
                <div class="w-fit">
                    <span>Mon - Fri: 9:00 AM - 5:00 PM</span>
                </div>
            </div>
        </div>

        <div class="container mx-auto px-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="<?php echo url('/'); ?>" class="text-2xl font-bold font-sans tracking-tight flex items-center transition-all duration-500">
                <img width="400" height="100" src="<?php echo url('assets/cloudinary/Karma-Docs-Logo-Horizental_w48ja1.webp'); ?>" alt="KDA logo" class="w-auto h-16 md:h-20 transition-all duration-500">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center space-x-8 font-semibold text-sm  tracking-wide text-gray-800">
                <a href="<?php echo url('/'); ?>" class="<?php echo $is_active('home'); ?> transition-colors">Home</a>
                <a href="<?php echo url('about'); ?>" class="<?php echo $is_active('about'); ?> transition-colors">About Us</a>

                <!-- Conditions Dropdown -->
                <div class="group  relative py-2">
                    <button class="<?php echo $is_active(['conditions', 'anxiety', 'depression', 'treatment-resistant-depression', 'ptsd', 'adhd', 'bipolar', 'ocd', 'adolescent-psychiatry', 'geriatric-psychiatry', 'veterans-mental-health']); ?> transition-colors flex items-center gap-1.5 focus:outline-none">
                        Conditions
                        <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-purple group-hover:rotate-180 transition-transform"></i>
                    </button>
                    <div class="absolute top-full left-0 pt-2 w-52 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                            <a href="<?php echo url('conditions'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">All Conditions</a>
                            <a href="<?php echo url('anxiety'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Anxiety</a>
                            <a href="<?php echo url('depression'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Depression</a>
                            <a href="<?php echo url('treatment-resistant-depression'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Treatment-Resistant Depression</a>
                            <a href="<?php echo url('ptsd'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">PTSD</a>
                            <a href="<?php echo url('adhd'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">ADHD</a>
                            <a href="<?php echo url('bipolar'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Bipolar Disorder</a>
                            <a href="<?php echo url('ocd'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">OCD</a>
                            <a href="<?php echo url('adolescent-psychiatry'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Teens &amp; Adolescents</a>
                            <a href="<?php echo url('geriatric-psychiatry'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Older Adults</a>
                            <a href="<?php echo url('veterans-mental-health'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Veterans &amp; Military</a>
                        </div>
                    </div>
                </div>

                <!-- Services Dropdown -->
                <div class="group relative py-2">
                    <button class="<?php echo $is_active(['treatments', 'medication-management', 'pharmacogenomic-testing', 'tms', 'psychiatric-evaluation', 'tms-for-ocd', 'tms-for-anxiety', 'therapy', 'cognitive-behavioral-therapy', 'trauma-therapy', 'telehealth-psychiatry']); ?> transition-colors flex items-center gap-1.5 focus:outline-none">
                        Services
                        <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-purple group-hover:rotate-180 transition-transform"></i>
                    </button>
                    <div class="absolute top-full left-0 pt-2 w-60 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                            <a href="<?php echo url('treatments'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">All Treatments</a>
                            <a href="<?php echo url('psychiatric-evaluation'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Psychiatric Evaluation</a>
                            <a href="<?php echo url('medication-management'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Medication Management</a>
                            <a href="<?php echo url('pharmacogenomic-testing'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Pharmacogenomic Testing</a>
                            <a href="<?php echo url('tms'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">TMS Therapy</a>
                            <a href="<?php echo url('tms-for-ocd'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">TMS for OCD</a>
                            <a href="<?php echo url('tms-for-anxiety'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">TMS for Anxiety</a>
                            <a href="<?php echo url('therapy'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Therapy &amp; Counseling</a>
                            <a href="<?php echo url('cognitive-behavioral-therapy'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">CBT</a>
                            <a href="<?php echo url('trauma-therapy'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Trauma Therapy</a>
                            <a href="<?php echo url('telehealth-psychiatry'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Telehealth Psychiatry</a>
                        </div>
                    </div>
                </div>

                <!-- Patient Resources Dropdown -->
                <div class="group relative py-2">
                    <button class="<?php echo $is_active(['insurance-rates', 'patient-education', 'blog', 'single-blog', 'medicare-psychiatrist', 'tricare-psychiatrist', 'iehp-psychiatrist', 'anthem-blue-cross-psychiatrist', 'blue-shield-of-california-psychiatrist', 'aetna-psychiatrist', 'cigna-psychiatrist', 'desert-oasis-healthcare-psychiatrist', 'ppo-psychiatrist', 'faq']); ?> transition-colors flex items-center gap-1.5 focus:outline-none">
                        Patient Resources
                        <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-purple group-hover:rotate-180 transition-transform"></i>
                    </button>
                    <div class="absolute top-full left-0 pt-2 w-60 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white rounded-xl shadow-xl border border-gray-100 py-2">
                            <a href="<?php echo url('insurance-rates'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Insurance & Rates</a>
                            <a href="<?php echo url('medicare-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Medicare Patients</a>
                            <a href="<?php echo url('tricare-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Tricare &amp; TriWest</a>
                            <a href="<?php echo url('iehp-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">IEHP &amp; Medi-Cal</a>
                            <a href="<?php echo url('anthem-blue-cross-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Anthem Blue Cross</a>
                            <a href="<?php echo url('blue-shield-of-california-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Blue Shield of California</a>
                            <a href="<?php echo url('ppo-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">PPO Plans</a>
                            <a href="<?php echo url('aetna-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Aetna</a>
                            <a href="<?php echo url('cigna-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Cigna &amp; Evernorth</a>
                            <a href="<?php echo url('desert-oasis-healthcare-psychiatrist'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Desert Oasis Healthcare</a>
                            <a href="<?php echo url('faq'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">FAQ</a>
                            <a href="<?php echo url('patient-education'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Patient Education</a>
                            <a href="<?php echo url('blog'); ?>" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800">Blogs</a>
                            <a href="https://sunderfoundation.org/" target="_blank" rel="noopener" class="block px-4 py-2.5 hover:bg-gray-50 hover:text-brand-purple transition-colors text-xs font-bold text-gray-800 border-t border-gray-100 mt-1 pt-3">
                                <span class="flex items-center gap-2">
                                    <i class="fas fa-heart text-brand-orange text-[10px]"></i>
                                    Foundation
                                    <i class="fas fa-external-link-alt text-gray-300 text-[9px] ml-auto"></i>
                                </span>
                                <span class="block text-[10px] font-normal text-gray-500 normal-case tracking-normal mt-0.5">Research, Arts & Mental Health</span>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="<?php echo url('research-publications'); ?>" class="<?php echo $is_active('research-publications'); ?> transition-colors">Research</a>
                <a href="<?php echo url('contact'); ?>" class="<?php echo $is_active('contact'); ?> transition-colors">Contact</a>
            </nav>

            <!-- CTA & Mobile Toggle -->
            <div class="flex items-center space-x-4">
                <a href="<?php echo url('contact'); ?>" class="hidden sm:inline-flex items-center justify-center bg-gradient-to-r from-brand-orange to-brand-orangeHover text-white px-6 py-2.5 rounded-full font-semibold  text-xs tracking-wider transition-all transform hover:-translate-y-0.5 hover:shadow-lg shadow-md">
                    Book Online
                </a>
                <button class="lg:hidden text-2xl text-gray-800 focus:outline-none p-2" id="mobile-menu-btn" aria-label="Toggle navigation menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="lg:hidden hidden bg-white absolute top-full left-0 w-full shadow-2xl h-[calc(100vh-80px)] overflow-y-auto z-40 transition-all duration-300 border-t border-gray-100" id="mobile-menu">
            <div class="flex flex-col px-6 py-8 space-y-6 font-semibold text-sm text-gray-800">
                <a href="<?php echo url('/'); ?>" class="block hover:text-brand-purple transition-colors">Home</a>
                <a href="<?php echo url('about'); ?>" class="block hover:text-brand-purple transition-colors">About Us</a>

                <!-- Conditions Accordion -->
                <details class="group border-b border-gray-100 pb-2">
                    <summary class="flex justify-between items-center w-full cursor-pointer list-none focus:outline-none hover:text-brand-purple transition-colors [&::-webkit-details-marker]:hidden">
                        <span>Conditions</span>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-50 group-hover:bg-brand-purple/10 transition-colors">
                            <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-purple transition-transform duration-300 group-open:rotate-180"></i>
                        </span>
                    </summary>
                    <div class="flex flex-col pl-4 mt-5 space-y-5 text-xs font-semibold text-gray-500 border-l border-brand-orange/30 animate-fade-in-up">
                        <a href="<?php echo url('conditions'); ?>" class="block hover:text-brand-purple transition-colors">All Conditions</a>
                        <a href="<?php echo url('anxiety'); ?>" class="block hover:text-brand-purple transition-colors">Anxiety</a>
                        <a href="<?php echo url('depression'); ?>" class="block hover:text-brand-purple transition-colors">Depression</a>
                        <a href="<?php echo url('treatment-resistant-depression'); ?>" class="block hover:text-brand-purple transition-colors">Treatment-Resistant Depression</a>
                        <a href="<?php echo url('ptsd'); ?>" class="block hover:text-brand-purple transition-colors">PTSD</a>
                        <a href="<?php echo url('adhd'); ?>" class="block hover:text-brand-purple transition-colors">ADHD</a>
                        <a href="<?php echo url('bipolar'); ?>" class="block hover:text-brand-purple transition-colors">Bipolar Disorder</a>
                        <a href="<?php echo url('ocd'); ?>" class="block hover:text-brand-purple transition-colors">OCD</a>
                        <a href="<?php echo url('adolescent-psychiatry'); ?>" class="block hover:text-brand-purple transition-colors">Teens &amp; Adolescents</a>
                        <a href="<?php echo url('geriatric-psychiatry'); ?>" class="block hover:text-brand-purple transition-colors">Older Adults</a>
                        <a href="<?php echo url('veterans-mental-health'); ?>" class="block hover:text-brand-purple transition-colors">Veterans &amp; Military</a>
                    </div>
                </details>

                <!-- Services Accordion -->
                <details class="group border-b border-gray-100 pb-2">
                    <summary class="flex justify-between items-center w-full cursor-pointer list-none focus:outline-none hover:text-brand-purple transition-colors [&::-webkit-details-marker]:hidden">
                        <span>Services</span>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-50 group-hover:bg-brand-purple/10 transition-colors">
                            <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-purple transition-transform duration-300 group-open:rotate-180"></i>
                        </span>
                    </summary>
                    <div class="flex flex-col pl-4 mt-5 space-y-5 text-xs font-semibold text-gray-500 border-l border-brand-orange/30 animate-fade-in-up">
                        <a href="<?php echo url('treatments'); ?>" class="block hover:text-brand-purple transition-colors">All Treatments</a>
                        <a href="<?php echo url('psychiatric-evaluation'); ?>" class="block hover:text-brand-purple transition-colors">Psychiatric Evaluation</a>
                        <a href="<?php echo url('medication-management'); ?>" class="block hover:text-brand-purple transition-colors">Medication Management</a>
                        <a href="<?php echo url('pharmacogenomic-testing'); ?>" class="block hover:text-brand-purple transition-colors">Pharmacogenomic Testing</a>
                        <a href="<?php echo url('tms'); ?>" class="block hover:text-brand-purple transition-colors">TMS Therapy</a>
                        <a href="<?php echo url('tms-for-ocd'); ?>" class="block hover:text-brand-purple transition-colors">TMS for OCD</a>
                        <a href="<?php echo url('tms-for-anxiety'); ?>" class="block hover:text-brand-purple transition-colors">TMS for Anxiety</a>
                        <a href="<?php echo url('therapy'); ?>" class="block hover:text-brand-purple transition-colors">Therapy &amp; Counseling</a>
                        <a href="<?php echo url('cognitive-behavioral-therapy'); ?>" class="block hover:text-brand-purple transition-colors">CBT</a>
                        <a href="<?php echo url('trauma-therapy'); ?>" class="block hover:text-brand-purple transition-colors">Trauma Therapy</a>
                        <a href="<?php echo url('telehealth-psychiatry'); ?>" class="block hover:text-brand-purple transition-colors">Telehealth Psychiatry</a>
                    </div>
                </details>

                <!-- Patient Resources Accordion -->
                <details class="group border-b border-gray-100 pb-2">
                    <summary class="flex justify-between items-center w-full cursor-pointer list-none focus:outline-none hover:text-brand-purple transition-colors [&::-webkit-details-marker]:hidden">
                        <span>Patient Resources</span>
                        <span class="flex items-center justify-center w-6 h-6 rounded-full bg-gray-50 group-hover:bg-brand-purple/10 transition-colors">
                            <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-brand-purple transition-transform duration-300 group-open:rotate-180"></i>
                        </span>
                    </summary>
                    <div class="flex flex-col pl-4 mt-5 space-y-5 text-xs font-semibold text-gray-500 border-l border-brand-orange/30 animate-fade-in-up">
                        <a href="<?php echo url('insurance-rates'); ?>" class="block hover:text-brand-purple transition-colors">Insurance & Rates</a>
                        <a href="<?php echo url('medicare-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Medicare Patients</a>
                        <a href="<?php echo url('tricare-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Tricare &amp; TriWest</a>
                        <a href="<?php echo url('iehp-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">IEHP &amp; Medi-Cal</a>
                        <a href="<?php echo url('anthem-blue-cross-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Anthem Blue Cross</a>
                        <a href="<?php echo url('blue-shield-of-california-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Blue Shield of California</a>
                        <a href="<?php echo url('ppo-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">PPO Plans</a>
                        <a href="<?php echo url('aetna-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Aetna</a>
                        <a href="<?php echo url('cigna-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Cigna &amp; Evernorth</a>
                        <a href="<?php echo url('desert-oasis-healthcare-psychiatrist'); ?>" class="block hover:text-brand-purple transition-colors">Desert Oasis Healthcare</a>
                        <a href="<?php echo url('faq'); ?>" class="block hover:text-brand-purple transition-colors">FAQ</a>
                        <a href="<?php echo url('patient-education'); ?>" class="block hover:text-brand-purple transition-colors">Patient Education</a>
                        <a href="<?php echo url('blog'); ?>" class="block hover:text-brand-purple transition-colors">Blogs</a>
                        <a href="https://sunderfoundation.org/" target="_blank" rel="noopener" class="flex items-center gap-2 hover:text-brand-purple transition-colors">
                            <i class="fas fa-heart text-brand-orange text-[10px]"></i>
                            Foundation
                            <i class="fas fa-external-link-alt text-gray-300 text-[9px]"></i>
                        </a>
                    </div>
                </details>

                <a href="<?php echo url('research-publications'); ?>" class="block hover:text-brand-purple transition-colors">Research</a>
                <a href="<?php echo url('contact'); ?>" class="block hover:text-brand-purple transition-colors">Contact</a>

                <div class="pt-6 mt-4">
                    <a href="<?php echo url('contact'); ?>" class="flex items-center justify-center w-full bg-brand-orange hover:bg-brand-orangeHover text-white py-4 rounded-xl font-bold transition-colors shadow-lg shadow-brand-orange/30 mb-4">
                        Book Online Now
                    </a>
                    <a href="tel:+19512978375" class="flex items-center justify-center w-full bg-gray-50 hover:bg-gray-100 border border-gray-200 text-brand-purple py-4 rounded-xl font-bold transition-colors mb-2">
                        <i class="fas fa-phone-alt mr-2"></i> +1 (951) 297 8375
                    </a>
                    <!--email_off--><a href="mailto:contact@karmadocs.com" class="flex items-center justify-center w-full text-gray-500 hover:text-brand-purple py-2 font-medium text-xs transition-colors lowercase">
                        <i class="fas fa-envelope mr-2"></i> contact@karmadocs.com
                    </a><!--/email_off-->
                </div>
            </div>
        </div>
    </header>
