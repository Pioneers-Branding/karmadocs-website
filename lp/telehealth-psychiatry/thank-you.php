<?php
/**
 * Thank-you page for the paid-traffic landing page /lp/telehealth-psychiatry/.
 *
 * The LP's LeadConnector form ("KarmaDocs Google Telepsychiatry") redirects
 * here after submit. Standalone (no site nav), noindex, and this is where the
 * Google Ads and Meta lead conversions fire for the LP.
 */
require_once dirname(__DIR__, 2) . '/includes/config.php';

$page_title    = 'Thank You | Your Telehealth Consultation Request Is In | Karma Doctors';
$meta_desc     = 'Thank you for requesting an online psychiatric consultation with Karma Doctors & Associates. Our team will call you shortly.';
$canonical_url = 'https://karmadocs.com/lp/telehealth-psychiatry/thank-you';

$phone_display = '(951) 297-8375';
$phone_href    = 'tel:+19512978375';

$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script src="<?php echo url('consent.js'); ?>" data-privacy-url="<?php echo url('privacy-policy#cookies'); ?>" data-tools="Google and Meta"></script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PT6KVRGW');</script>
    <!-- End Google Tag Manager -->
    <!-- Second Google Tag Manager container (GTM-TBCLK4MG). It reads the same
         dataLayer; dataLayer, gtag() and gtag('js') are set up in the gtag block
         below, so they are not repeated here (repeating gtag('js') would fire
         the page-view event twice in the other container). -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TBCLK4MG"></script>
    <!-- Google tag (gtag.js): loaded right away here so the conversion is not lost -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-22JDJ6N3W5"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-22JDJ6N3W5');
      gtag('config', 'AW-11034311341');
    </script>
    <!-- Meta Pixel (consent-gated by consent.js) -->
    <script>
      !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
      n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
      document,'script','https://connect.facebook.net/en_US/fbevents.js');
      fbq('consent', window.ktConsent ? ktConsent.fbq() : 'revoke');
      fbq('init', '1943390473007545');
      fbq('track', 'PageView');
    </script>
    <!-- Lead conversions: fired once per browser session, so a refresh or a
         return visit to this page does not count the same lead twice. -->
    <script>
      (function () {
        var key = 'kt_tp_lead_tracked';
        try { if (sessionStorage.getItem(key)) return; sessionStorage.setItem(key, '1'); } catch (e) {}
        gtag('event', 'conversion', { 'send_to': 'AW-11034311341/J6xHCO7ty6kcEK31yI0p' });
        gtag('event', 'generate_lead', { lead_source: 'lp-telehealth-psychiatry' });
        fbq('track', 'Lead', { content_name: 'lp-telehealth-psychiatry' });
      })();
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $e($page_title); ?></title>
    <meta name="description" content="<?php echo $e($meta_desc); ?>">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="<?php echo $e($canonical_url); ?>">

    <link rel="icon" href="<?php echo url('favicon.ico'); ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo url('assets/favicon-32.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo url('assets/favicon-180.png'); ?>">
    <meta name="theme-color" content="#603177">

    <link rel="preload" as="font" type="font/woff2" href="<?php echo url('assets/fonts/montserrat.woff2'); ?>" crossorigin>
    <link rel="stylesheet" href="<?php echo url('assets/css/fonts.css'); ?>?v=20261017">

    <style>
        :root {
            --mh-purple: #603177;
            --mh-purple-dark: #3b1d4a;
            --mh-purple-deep: #2a1336;
            --mh-purple-tint: #f5edf9;
            --mh-orange: #F48F12;
            --mh-orange-dark: #d97706;
            --mh-ink: #1f1a24;
            --mh-text: #4b4453;
            --mh-muted: #6b6475;
            --mh-line: #e9e3ee;
            --mh-bg-soft: #faf7fc;
            --mh-radius: 16px;
        }

        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: 'Open Sans', system-ui, -apple-system, 'Segoe UI', sans-serif; color: var(--mh-text); background: #fff; line-height: 1.6; font-size: 16px; -webkit-text-size-adjust: 100%; }
        img { max-width: 100%; height: auto; display: block; }
        a { color: var(--mh-purple); }
        h1, h2, h3 { font-family: 'Montserrat', system-ui, sans-serif; color: var(--mh-ink); line-height: 1.2; margin: 0; }
        p { margin: 0; }
        .mh-wrap { width: 100%; max-width: 1080px; margin: 0 auto; padding: 0 20px; }
        .mh-eyebrow { display: inline-block; font-family: 'Montserrat', sans-serif; font-size: 12px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--mh-orange-dark); margin-bottom: 12px; }

        .mh-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 15px; border-radius: 999px; padding: 14px 26px; text-decoration: none; border: 2px solid transparent; cursor: pointer; transition: background .2s, color .2s, transform .2s; line-height: 1.2; }
        .mh-btn svg { width: 18px; height: 18px; fill: currentColor; flex-shrink: 0; }
        .mh-btn-primary { background: var(--mh-orange); color: #fff; box-shadow: 0 8px 20px rgba(244, 143, 18, .35); }
        .mh-btn-primary:hover { background: var(--mh-orange-dark); transform: translateY(-1px); }
        .mh-btn-ghost { background: transparent; color: #fff; border-color: rgba(255,255,255,.55); }
        .mh-btn-ghost:hover { background: #fff; color: var(--mh-purple); }
        .mh-btn:focus-visible { outline: 3px solid var(--mh-orange); outline-offset: 2px; }

        /* Header */
        .mh-header { background: #fff; border-bottom: 1px solid var(--mh-line); }
        .mh-header .mh-wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-top: 10px; padding-bottom: 10px; }
        .mh-logo img { height: 44px; width: auto; }
        .mh-header-phone { display: flex; flex-direction: column; text-align: right; text-decoration: none; line-height: 1.25; }
        .mh-header-phone small { font-size: 11px; color: var(--mh-muted); }
        .mh-header-phone span { font-weight: 700; color: var(--mh-purple); font-size: 15px; }

        /* Confirmation hero */
        .mh-hero { color: #fff; text-align: center; background: radial-gradient(1000px 500px at 85% -10%, rgba(244,143,18,.22), transparent 60%), linear-gradient(135deg, var(--mh-purple) 0%, var(--mh-purple-dark) 55%, var(--mh-purple-deep) 100%); }
        .mh-hero .mh-wrap { max-width: 760px; padding-top: 64px; padding-bottom: 72px; }
        .mh-check { width: 84px; height: 84px; margin: 0 auto 26px; border-radius: 50%; background: var(--mh-orange); display: flex; align-items: center; justify-content: center; box-shadow: 0 0 0 10px rgba(244,143,18,.18), 0 16px 36px rgba(0,0,0,.25); animation: mh-pop .5s ease-out both; }
        .mh-check svg { width: 42px; height: 42px; stroke: #fff; fill: none; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 30; stroke-dashoffset: 30; animation: mh-draw .45s .3s ease-out forwards; }
        @keyframes mh-pop { from { transform: scale(.6); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes mh-draw { to { stroke-dashoffset: 0; } }
        .mh-hero .mh-eyebrow { color: #ffc77a; }
        .mh-hero h1 { color: #fff; font-size: clamp(30px, 4.4vw, 46px); font-weight: 800; letter-spacing: -.02em; }
        .mh-hero-sub { font-size: 18px; color: #eadcf3; margin: 18px auto 0; max-width: 600px; }
        .mh-hero-note { display: inline-flex; gap: 10px; align-items: flex-start; text-align: left; margin-top: 28px; padding: 14px 18px; border-radius: 12px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.18); font-size: 15px; color: #fff; max-width: 600px; }
        .mh-hero-note svg { width: 20px; height: 20px; fill: #ffc77a; flex-shrink: 0; margin-top: 2px; }
        .mh-hero-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-top: 30px; }
        .mh-hero-hours { margin-top: 14px; font-size: 13px; color: #d9c8e6; }

        /* Next steps */
        .mh-section { padding: 72px 0; }
        .mh-soft { background: var(--mh-bg-soft); }
        .mh-center { text-align: center; }
        .mh-h2 { font-size: clamp(24px, 3.2vw, 34px); font-weight: 800; letter-spacing: -.01em; }
        .mh-lead { font-size: 17px; color: var(--mh-muted); margin: 14px auto 0; max-width: 620px; }
        .mh-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; margin-top: 44px; counter-reset: step; }
        .mh-step { position: relative; background: #fff; border: 1px solid var(--mh-line); border-radius: var(--mh-radius); padding: 30px 24px 26px; }
        .mh-step::before { counter-increment: step; content: counter(step); position: absolute; top: -18px; left: 24px; width: 36px; height: 36px; border-radius: 50%; background: var(--mh-purple); color: #fff; font-family: 'Montserrat', sans-serif; font-weight: 800; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 14px rgba(96,49,119,.3); }
        .mh-step h3 { font-size: 18px; font-weight: 800; margin-top: 6px; }
        .mh-step p { font-size: 15px; margin-top: 8px; }

        /* Checklist */
        .mh-split { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 40px; align-items: start; }
        .mh-list { list-style: none; padding: 0; margin: 22px 0 0; display: grid; gap: 14px; }
        .mh-list li { display: flex; gap: 12px; align-items: flex-start; font-size: 16px; }
        .mh-tick { flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: var(--mh-purple-tint); display: inline-flex; align-items: center; justify-content: center; margin-top: 1px; }
        .mh-tick svg { width: 14px; height: 14px; fill: var(--mh-purple); }
        .mh-box { background: var(--mh-purple-tint); border-radius: var(--mh-radius); padding: 28px; }
        .mh-box h3 { font-size: 20px; font-weight: 800; }
        .mh-box p { margin-top: 10px; font-size: 15px; }
        .mh-box .mh-btn { margin-top: 18px; }
        .mh-crisis { margin-top: 18px; padding: 14px 16px; border-radius: 12px; background: #fff; border-left: 3px solid #b42318; font-size: 14px; color: var(--mh-ink); }
        .mh-crisis a { color: #b42318; font-weight: 700; }

        /* Footer */
        .mh-footer { background: #160a1d; color: #b7abc0; font-size: 13px; padding: 30px 0; }
        .mh-footer .mh-wrap { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 14px 24px; align-items: center; }
        .mh-footer a { color: #e9dcf2; text-decoration: none; }
        .mh-footer a:hover { text-decoration: underline; }
        .mh-footer nav { display: flex; flex-wrap: wrap; gap: 8px 18px; }
        .mh-footer-crisis { width: 100%; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.08); }

        @media (max-width: 860px) {
            .mh-steps { grid-template-columns: 1fr; gap: 34px; }
            .mh-split { grid-template-columns: 1fr; gap: 28px; }
        }
        @media (max-width: 720px) {
            .mh-wrap { padding: 0 16px; }
            .mh-section { padding: 56px 0; }
            .mh-logo img { height: 38px; }
            .mh-hero .mh-wrap { padding-top: 44px; padding-bottom: 52px; }
            .mh-hero-sub { font-size: 16px; }
            .mh-hero-actions { flex-direction: column; }
            .mh-hero-actions .mh-btn { width: 100%; }
        }
        @media (prefers-reduced-motion: reduce) {
            .mh-check, .mh-check svg { animation: none; stroke-dashoffset: 0; }
            .mh-btn { transition: none; }
        }
    </style>
</head>

<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PT6KVRGW" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

    <header class="mh-header">
        <div class="mh-wrap">
            <a class="mh-logo" href="<?php echo url(''); ?>/" aria-label="Karma Doctors &amp; Associates home">
                <img src="<?php echo url('assets/cloudinary/Karma-Docs-Logo-Horizental_w48ja1.webp'); ?>" width="400" height="100" alt="Karma Doctors &amp; Associates">
            </a>
            <a class="mh-header-phone" href="<?php echo $phone_href; ?>" data-mh-call>
                <small>Questions? Call</small>
                <span><?php echo $phone_display; ?></span>
            </a>
        </div>
    </header>

    <main>
        <!-- CONFIRMATION -->
        <section class="mh-hero">
            <div class="mh-wrap">
                <div class="mh-check" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
                <span class="mh-eyebrow">Request received</span>
                <h1>Thank you. Your consultation request is in.</h1>
                <p class="mh-hero-sub">Reaching out is a real first step, and we're glad you did. Our team has your details and will call you to talk about your concerns, your insurance and the earliest video consultation available.</p>
                <p class="mh-hero-note">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
                    <span><strong>Please keep your phone nearby.</strong> Our goal is to connect you with a psychiatric care provider within 48 hours*. We'll call you, from <?php echo $phone_display; ?>. If you miss us, we'll leave a message.</span>
                </p>
                <div class="mh-hero-actions">
                    <a class="mh-btn mh-btn-primary" href="<?php echo $phone_href; ?>" data-mh-call>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>
                        Don't want to wait? Call now
                    </a>
                    <a class="mh-btn mh-btn-ghost" href="<?php echo url('telehealth-psychiatry'); ?>">How telehealth visits work</a>
                </div>
                <p class="mh-hero-hours">Phone lines open Monday to Friday, 9:00 AM to 5:00 PM (Pacific)<br>*Subject to clinician availability and eligibility.</p>
            </div>
        </section>

        <!-- WHAT HAPPENS NEXT -->
        <section class="mh-section mh-soft">
            <div class="mh-wrap mh-center">
                <span class="mh-eyebrow">What happens next</span>
                <h2 class="mh-h2">Three simple steps to your online consultation</h2>
                <p class="mh-lead">There's nothing more you need to do right now. Here's what to expect.</p>
                <div class="mh-steps" style="text-align:left">
                    <div class="mh-step">
                        <h3>We call you</h3>
                        <p>A member of our team calls to learn a little about what you're going through, answer your questions and check that telehealth suits your needs.</p>
                    </div>
                    <div class="mh-step">
                        <h3>We check your coverage</h3>
                        <p>We confirm your mental health benefits with your insurance plan, and tell you if your plan needs a referral, so there are no surprises.</p>
                    </div>
                    <div class="mh-step">
                        <h3>You meet your psychiatrist online</h3>
                        <p>Join a secure, HIPAA-compliant video visit from home, anywhere in California. Some assessments may need an in-person visit; we'll tell you if yours does.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- PREPARE -->
        <section class="mh-section">
            <div class="mh-wrap">
                <div class="mh-split">
                    <div>
                        <span class="mh-eyebrow">Before we call</span>
                        <h2 class="mh-h2">Have these handy to speed things up</h2>
                        <ul class="mh-list">
                            <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span>Your insurance card (front and back)</li>
                            <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span>A photo ID</li>
                            <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span>A list of current medications and doses</li>
                            <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span>Any past treatments you've tried, and how they went</li>
                            <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span>Days and times that suit you for a video visit</li>
                            <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span>A phone or computer with a camera, and a quiet, private spot</li>
                        </ul>
                    </div>
                    <div class="mh-box">
                        <h3>Need to change something?</h3>
                        <p>If you entered a wrong number or would rather talk now, call us and we'll update your request.</p>
                        <a class="mh-btn mh-btn-primary" href="<?php echo $phone_href; ?>" data-mh-call>Call <?php echo $phone_display; ?></a>
                        <p class="mh-crisis"><strong>In crisis or thinking about suicide?</strong> Don't wait for our call. Call or text <a href="tel:988">988</a> (Suicide &amp; Crisis Lifeline) or call <a href="tel:911">911</a>. We are not an emergency service.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="mh-footer">
        <div class="mh-wrap">
            <span>&copy; <?php echo date('Y'); ?> Karma Doctors &amp; Associates &middot; <a href="<?php echo $phone_href; ?>" data-mh-call><?php echo $phone_display; ?></a> &middot; <!--email_off--><a href="mailto:contact@karmadocs.com">contact@karmadocs.com</a><!--/email_off--></span>
            <nav aria-label="Legal">
                <a href="<?php echo url(''); ?>/">Main website</a>
                <a href="<?php echo url('privacy-policy'); ?>">Privacy policy</a>
                <a href="<?php echo url('terms-conditions'); ?>">Terms</a>
                <a href="<?php echo url('privacy-policy#your-privacy-choices'); ?>" class="kt-consent-open">Do Not Sell or Share My Personal Information</a>
            </nav>
            <p class="mh-footer-crisis">We are not an emergency service. If you are in crisis, call or text 988, or call 911. This page is for general information and is not medical advice.</p>
        </div>
    </footer>

    <script>
    (function () {
        // Track phone taps from the thank-you page as their own signal.
        document.querySelectorAll('[data-mh-call]').forEach(function (a) {
            a.addEventListener('click', function () {
                try { gtag('event', 'click_to_call', { link_url: a.href, page_location: location.href }); } catch (e) {}
                try { if (typeof fbq === 'function') fbq('track', 'Contact'); } catch (e) {}
            });
        });
    })();
    </script>
</body>

</html>
