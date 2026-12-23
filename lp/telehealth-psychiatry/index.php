<?php
/**
 * Paid-traffic landing page: /lp/telehealth-psychiatry/
 *
 * Content follows KarmaDocs_Telehealth_Psychiatry_Landing_Page_Content.docx.
 * Two conversions: phone calls (every call to action is a tel: link; taps go
 * to Google as click_to_call, Meta as Contact, and the CRM via site-capture.js)
 * and the LeadConnector (GHL) form "KarmaDocs Google Telepsychiatry", in the
 * hero card and the final section. The GHL form redirects to
 * /lp/telehealth-psychiatry/thank-you, where the lead conversions fire.
 *
 * Practice policy: the practice focuses on Major Depressive Disorder (MDD);
 * the required eligibility statement is shown with the conditions list.
 */
require_once dirname(__DIR__, 2) . '/includes/config.php';

$page_key        = 'lp-telehealth-psychiatry';
$page_title      = 'Telehealth Psychiatry in California | See a Psychiatrist Within 48 Hours | Karma Doctors';
$meta_desc       = 'Connect with a psychiatrist within 48 hours through secure video visits from home. Online psychiatric evaluation, medication management and follow-ups across California.';
$canonical_url   = 'https://karmadocs.com/lp/telehealth-psychiatry/';
$breadcrumb_name = 'Telehealth Psychiatry';
$medical_page    = true;
$og_image        = '/assets/gallery/ES6A4927.webp';

$phone_display = '(951) 297-8375';
$phone_href    = 'tel:+19512978375';
$hours         = 'Monday&ndash;Friday, 9:00 AM&ndash;5:00 PM';

$faqs = [
    ['q' => 'How quickly can I connect with a psychiatrist?', 'a' => 'Our goal is to help you connect with a psychiatric care provider within 48 hours. Call our team to discuss the earliest available consultation.'],
    ['q' => 'Can I consult a psychiatrist online from home?', 'a' => 'Yes. Eligible patients located in California can access psychiatric consultations through secure video visits, depending on their clinical needs.'],
    ['q' => 'Are online psychiatric consultations confidential?', 'a' => 'KarmaDocs uses a HIPAA-compliant telehealth platform to support secure online consultations.'],
    ['q' => 'Can I receive medication through an online psychiatric consultation?', 'a' => 'Medication may be prescribed or adjusted through telehealth when clinically appropriate. Prescribing decisions depend on your evaluation, clinician judgment, and applicable regulations. Some medications require additional assessment or an in-person visit.'],
    ['q' => 'Can I continue my psychiatric treatment through telehealth?', 'a' => 'Medication management and follow-up visits may be available through video consultations, depending on your care plan.'],
    ['q' => 'Does insurance cover online psychiatry consultations?', 'a' => 'Coverage varies depending on your insurance provider and individual plan. Call our team to discuss your benefits and eligibility.'],
    ['q' => 'Do I need to visit the clinic for my first psychiatric evaluation?', 'a' => 'Some initial evaluations may be possible through video consultations. However, certain assessments require an in-person visit depending on your clinical needs.'],
    ['q' => 'Is telehealth suitable for every mental health condition?', 'a' => 'Not necessarily. Your clinician will determine whether online consultation is appropriate or whether an in-person assessment or alternative care pathway is needed.'],
];

$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

$icon_phone = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg>';
$icon_tick  = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>';

// One click-to-call button with the number shown under the label.
$call_cta = function ($label, $note = '', $align = 'center') use ($e, $phone_href, $phone_display, $icon_phone) {
    ob_start(); ?>
    <div class="mh-cta-row mh-cta-<?php echo $e($align); ?>">
        <a class="mh-btn mh-btn-primary mh-btn-call" href="<?php echo $phone_href; ?>" data-mh-call data-cta="<?php echo $e($label); ?>">
            <?php echo $icon_phone; ?>
            <span><?php echo $e($label); ?><small><?php echo $phone_display; ?></small></span>
        </a>
        <?php if ($note): ?><p class="mh-cta-note"><?php echo $note; ?></p><?php endif; ?>
    </div>
    <?php return ob_get_clean();
};

// The LeadConnector form. Each embed needs its own iframe id so
// form_embed.js can size it; UTM / click-id parameters on this page's URL are
// picked up by the embed script.
$ghl_form = function ($suffix = '') use ($e) {
    $form_id   = 'EhJPKIbosVqGb5pqM9UL';
    $iframe_id = 'inline-' . $form_id . ($suffix !== '' ? '-' . $suffix : '');
    ob_start(); ?>
    <iframe
        class="mh-ghl-form"
        src="https://api.leadconnectorhq.com/widget/form/<?php echo $form_id; ?>"
        style="width:100%;height:100%;border:none;border-radius:8px"
        id="<?php echo $e($iframe_id); ?>"
        data-layout="{'id':'INLINE'}"
        data-trigger-type="alwaysShow"
        data-trigger-value=""
        data-activation-type="alwaysActivated"
        data-activation-value=""
        data-deactivation-type="neverDeactivate"
        data-deactivation-value=""
        data-form-name="KarmaDocs Google Telepsychiatry"
        data-height="480"
        data-layout-iframe-id="<?php echo $e($iframe_id); ?>"
        data-form-id="<?php echo $form_id; ?>"
        data-cookie-consent="true"
        data-cookie-consent-provider="auto"
        title="KarmaDocs Google Telepsychiatry"></iframe>
    <?php return ob_get_clean();
};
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
    <!-- Google tag (gtag.js), loaded after first interaction or shortly after load -->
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
        function afterLoad() { setTimeout(function () { ('requestIdleCallback' in window) ? requestIdleCallback(loadGtag, { timeout: 4000 }) : loadGtag(); }, 2000); }
        if (document.readyState === 'complete') { afterLoad(); } else { window.addEventListener('load', afterLoad); }
      })();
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

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $e($page_title); ?></title>
    <meta name="description" content="<?php echo $e($meta_desc); ?>">
    <!-- Paid-traffic landing page: kept out of search so it does not compete with /telehealth-psychiatry -->
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="<?php echo $e($canonical_url); ?>">

    <link rel="icon" href="<?php echo url('favicon.ico'); ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo url('assets/favicon-32.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo url('assets/favicon-180.png'); ?>">
    <meta name="theme-color" content="#603177">

<?php require dirname(__DIR__, 2) . '/includes/seo-head.php'; ?>

    <link rel="preload" as="font" type="font/woff2" href="<?php echo url('assets/fonts/montserrat.woff2'); ?>" crossorigin>
    <link rel="stylesheet" href="<?php echo url('assets/css/fonts.css'); ?>?v=20261017">
    <link rel="preconnect" href="https://play.gumlet.io">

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
            --mh-bg: #ffffff;
            --mh-bg-soft: #faf7fc;
            --mh-radius: 16px;
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
        body {
            margin: 0;
            font-family: 'Open Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--mh-text);
            background: var(--mh-bg);
            line-height: 1.6;
            font-size: 16px;
            overflow-x: hidden;
        }
        img { max-width: 100%; height: auto; display: block; }
        a { color: var(--mh-purple); }
        h1, h2, h3, h4 { font-family: 'Montserrat', system-ui, sans-serif; color: var(--mh-ink); line-height: 1.2; margin: 0; }
        p { margin: 0; }
        .mh-wrap { width: 100%; max-width: 1180px; margin: 0 auto; padding: 0 20px; }
        .mh-section { padding: 72px 0; }
        .mh-soft { background: var(--mh-bg-soft); }
        .mh-eyebrow { display: inline-block; font-family: 'Montserrat', sans-serif; font-size: 12px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--mh-orange-dark); margin-bottom: 12px; }
        .mh-h2 { font-size: clamp(26px, 3.4vw, 38px); font-weight: 800; letter-spacing: -.01em; }
        .mh-lead { font-size: 17px; color: var(--mh-muted); margin-top: 14px; max-width: 680px; }
        .mh-center { text-align: center; }
        .mh-center .mh-lead { margin-left: auto; margin-right: auto; }
        .mh-skip { position: absolute; left: -9999px; top: 0; background: #fff; padding: 8px 12px; z-index: 100; }
        .mh-skip:focus { left: 8px; top: 8px; }

        /* Buttons */
        .mh-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 15px; border-radius: 999px; padding: 14px 26px; text-decoration: none; border: 2px solid transparent; cursor: pointer; transition: background .2s, color .2s, transform .2s, box-shadow .2s; line-height: 1.2; }
        .mh-btn svg { width: 18px; height: 18px; fill: currentColor; flex-shrink: 0; }
        .mh-btn-primary { background: var(--mh-orange); color: #fff; box-shadow: 0 8px 20px rgba(244, 143, 18, .35); }
        .mh-btn-primary:hover { background: var(--mh-orange-dark); transform: translateY(-1px); }
        .mh-btn-ghost { background: transparent; color: #fff; border-color: rgba(255,255,255,.55); }
        .mh-btn-ghost:hover { background: #fff; color: var(--mh-purple); }
        .mh-btn-outline { background: #fff; color: var(--mh-purple); border-color: var(--mh-purple); }
        .mh-btn-outline:hover { background: var(--mh-purple); color: #fff; }
        .mh-btn-block { width: 100%; }
        .mh-btn:focus-visible, .mh-form input:focus-visible, .mh-form select:focus-visible, summary:focus-visible { outline: 3px solid var(--mh-orange); outline-offset: 2px; }

        /* Top bar + header */
        .mh-topbar { background: var(--mh-purple-deep); color: #e9dcf2; font-size: 13px; }
        .mh-topbar .mh-wrap { display: flex; justify-content: center; gap: 18px; padding-top: 8px; padding-bottom: 8px; flex-wrap: wrap; text-align: center; }
        .mh-topbar strong { color: #fff; }
        .mh-header { position: sticky; top: 0; z-index: 40; background: rgba(255,255,255,.97); border-bottom: 1px solid var(--mh-line); backdrop-filter: blur(8px); }
        .mh-header .mh-wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-top: 10px; padding-bottom: 10px; }
        .mh-logo img { height: 44px; width: auto; }
        .mh-header-cta { display: flex; align-items: center; gap: 10px; }
        .mh-header-phone { display: flex; flex-direction: column; text-align: right; text-decoration: none; line-height: 1.25; }
        .mh-header-phone small { font-size: 11px; color: var(--mh-muted); }
        .mh-header-phone span { font-weight: 600; color: var(--mh-muted); font-size: 14px; }
        .mh-header .mh-btn { padding: 11px 20px; font-size: 14px; }

        /* Hero */
        .mh-hero { position: relative; color: #fff; background: radial-gradient(1200px 600px at 85% -10%, rgba(244,143,18,.22), transparent 60%), linear-gradient(135deg, var(--mh-purple) 0%, var(--mh-purple-dark) 55%, var(--mh-purple-deep) 100%); overflow: hidden; }
        .mh-hero .mh-wrap { position: relative; z-index: 1; display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr); gap: 48px; align-items: start; padding-top: 56px; padding-bottom: 64px; }
        .mh-hero .mh-eyebrow { color: #ffc77a; }
        .mh-hero h1 { color: #fff; font-size: clamp(32px, 4.6vw, 52px); font-weight: 800; letter-spacing: -.02em; }
        .mh-hero h1 em { font-style: normal; color: #ffc77a; }
        .mh-hero-sub { font-size: 18px; color: #eadcf3; margin-top: 18px; max-width: 560px; }
        .mh-hero-list { list-style: none; padding: 0; margin: 26px 0 0; display: grid; gap: 12px; }
        .mh-hero-list li { display: flex; gap: 12px; align-items: flex-start; font-size: 16px; color: #fff; }
        .mh-tick { flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: rgba(244,143,18,.18); display: inline-flex; align-items: center; justify-content: center; margin-top: 1px; }
        .mh-tick svg { width: 14px; height: 14px; fill: #ffc77a; }
        .mh-hero-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 30px; }
        .mh-hero-rating { display: flex; align-items: center; gap: 14px; margin-top: 30px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,.15); }
        .mh-hero-rating .mh-avatars { display: flex; flex-shrink: 0; }
        .mh-hero-rating .mh-avatars img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; object-position: top; border: 2px solid var(--mh-purple-dark); margin-left: -10px; background: #fff; }
        .mh-hero-rating .mh-avatars img:first-child { margin-left: 0; }
        .mh-hero-rating p { font-size: 14px; color: #eadcf3; }
        .mh-hero-rating strong { color: #fff; }

        /* Form card */
        .mh-card { scroll-margin-top: 90px; background: #fff; color: var(--mh-text); border-radius: 20px; padding: 28px; box-shadow: 0 30px 60px rgba(20, 6, 30, .35); }
        .mh-form-title { font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 22px; color: var(--mh-ink); }
        .mh-commit { display: flex; gap: 10px; align-items: flex-start; margin: 14px 0 18px; padding: 12px 14px; font-size: 14px; line-height: 1.5; color: var(--mh-purple-dark); background: var(--mh-purple-tint); border-left: 3px solid var(--mh-purple); border-radius: 10px; }
        .mh-commit svg { width: 18px; height: 18px; fill: var(--mh-purple); flex-shrink: 0; margin-top: 1px; }
        .mh-field { margin-bottom: 14px; min-width: 0; }
        .mh-field label { display: block; font-size: 13px; font-weight: 700; color: var(--mh-ink); margin-bottom: 6px; }
        .mh-opt { font-weight: 400; color: var(--mh-muted); }
        .mh-form input, .mh-form select { width: 100%; font: inherit; font-size: 16px; color: var(--mh-ink); background: #fff; border: 1.5px solid #d9d1e0; border-radius: 10px; padding: 12px 14px; min-height: 48px; transition: border-color .2s, box-shadow .2s; }
        .mh-form select { appearance: none; -webkit-appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23603177' stroke-width='2' fill='none'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
        .mh-form input:focus, .mh-form select:focus { border-color: var(--mh-purple); box-shadow: 0 0 0 3px rgba(96, 49, 119, .15); outline: none; }
        .mh-form .mh-invalid { border-color: #c2410c; }
        .mh-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .mh-form-error { color: #b42318; background: #fef3f2; border: 1px solid #fecdca; border-radius: 10px; padding: 10px 12px; font-size: 14px; margin-bottom: 12px; }
        .mh-form .mh-btn { margin-top: 4px; font-size: 16px; padding: 16px 24px; }
        .mh-fine { display: flex; gap: 8px; align-items: flex-start; font-size: 12px; color: var(--mh-muted); margin-top: 14px; line-height: 1.5; }
        .mh-fine svg { width: 14px; height: 14px; fill: var(--mh-muted); flex-shrink: 0; margin-top: 2px; }
        .mh-card-call { text-align: center; font-size: 14px; color: var(--mh-muted); margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--mh-line); }
        .mh-card-call a { font-weight: 600; color: var(--mh-muted); }

        /* Trust stats */
        .mh-stats { background: #fff; border-bottom: 1px solid var(--mh-line); }
        .mh-stats .mh-wrap { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; }
        .mh-stat { padding: 26px 16px; text-align: center; border-right: 1px solid var(--mh-line); }
        .mh-stat:last-child { border-right: 0; }
        .mh-stat strong { display: block; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 26px; color: var(--mh-purple); }
        .mh-stat span { font-size: 13px; color: var(--mh-muted); }

        /* Insurance */
        .mh-ins { padding: 40px 0; }
        .mh-ins p.mh-ins-title { text-align: center; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 13px; letter-spacing: .12em; text-transform: uppercase; color: var(--mh-muted); margin-bottom: 22px; }
        .mh-ins-logos { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 26px 40px; }
        .mh-ins-logos img { height: 38px; width: auto; object-fit: contain; filter: grayscale(1); opacity: .75; transition: filter .2s, opacity .2s; }
        .mh-ins-logos img:hover { filter: none; opacity: 1; }
        .mh-ins-note { text-align: center; font-size: 13px; color: var(--mh-muted); margin-top: 20px; }

        /* Symptoms */
        .mh-split { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 48px; align-items: center; }
        .mh-checklist { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .mh-checklist li { display: flex; gap: 10px; align-items: flex-start; background: #fff; border: 1px solid var(--mh-line); border-radius: 12px; padding: 14px; font-size: 15px; color: var(--mh-ink); }
        .mh-checklist svg { width: 20px; height: 20px; fill: var(--mh-purple); flex-shrink: 0; margin-top: 1px; }
        .mh-callout { margin-top: 22px; padding: 16px 18px; border-radius: 12px; background: #fff7ed; border: 1px solid #fed7aa; color: #7c2d12; font-size: 15px; }
        .mh-crisis { margin-top: 14px; font-size: 14px; color: var(--mh-muted); }
        .mh-crisis strong { color: var(--mh-ink); }

        /* Videos */
        .mh-videos { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-top: 40px; }
        .mh-video { border-radius: 18px; overflow: hidden; background: #120a18; box-shadow: 0 14px 30px rgba(42, 19, 54, .18); }
        .mh-video-frame { position: relative; aspect-ratio: 9 / 16; }
        .mh-video-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
        .mh-video-cap { padding: 12px 14px; font-size: 13px; color: #e9dcf2; font-weight: 600; font-family: 'Montserrat', sans-serif; }
        .mh-review { margin: 40px auto 0; max-width: 860px; background: #fff; border-radius: var(--mh-radius); padding: 30px; border: 1px solid var(--mh-line); box-shadow: 0 10px 30px rgba(42,19,54,.06); position: relative; }
        .mh-stars { display: flex; gap: 3px; margin-bottom: 14px; }
        .mh-stars svg { width: 18px; height: 18px; fill: var(--mh-orange); }
        .mh-review blockquote { margin: 0; font-size: 17px; color: var(--mh-ink); line-height: 1.65; }
        .mh-review cite { display: block; margin-top: 16px; font-style: normal; font-weight: 700; color: var(--mh-purple); font-family: 'Montserrat', sans-serif; font-size: 15px; }
        .mh-review cite span { font-weight: 400; color: var(--mh-muted); font-family: 'Open Sans', sans-serif; font-size: 13px; }
        .mh-disclaim { text-align: center; font-size: 12px; color: var(--mh-muted); margin-top: 16px; }

        /* Treatment cards */
        .mh-cards { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-top: 40px; }
        .mh-tcard { background: #fff; border: 1px solid var(--mh-line); border-radius: var(--mh-radius); padding: 26px 22px; display: flex; flex-direction: column; transition: box-shadow .2s, transform .2s; }
        .mh-tcard:hover { box-shadow: 0 16px 36px rgba(42,19,54,.10); transform: translateY(-2px); }
        .mh-icon { width: 48px; height: 48px; border-radius: 12px; background: var(--mh-purple-tint); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; }
        .mh-icon svg { width: 24px; height: 24px; fill: var(--mh-purple); }
        .mh-tcard h3 { font-size: 18px; font-weight: 800; margin-bottom: 10px; }
        .mh-tcard p { font-size: 15px; }
        .mh-tcard .mh-tag { margin-top: auto; padding-top: 16px; font-size: 13px; font-weight: 700; color: var(--mh-orange-dark); }

        /* Why us */
        .mh-why { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-top: 30px; }
        .mh-why > div { display: flex; gap: 14px; align-items: flex-start; }
        .mh-why h3 { font-size: 16px; font-weight: 800; margin-bottom: 4px; }
        .mh-why p { font-size: 15px; }
        .mh-photo { border-radius: 20px; overflow: hidden; box-shadow: 0 24px 50px rgba(42,19,54,.18); }
        .mh-photo img { width: 100%; height: 100%; object-fit: cover; }

        /* Steps */
        .mh-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 22px; margin-top: 40px; counter-reset: step; }
        .mh-step { position: relative; background: #fff; border-radius: var(--mh-radius); padding: 30px 24px 26px; border: 1px solid var(--mh-line); }
        .mh-step::before { counter-increment: step; content: counter(step); position: absolute; top: -18px; left: 24px; width: 38px; height: 38px; border-radius: 50%; background: var(--mh-orange); color: #fff; font-family: 'Montserrat', sans-serif; font-weight: 800; display: flex; align-items: center; justify-content: center; box-shadow: 0 6px 14px rgba(244,143,18,.35); }
        .mh-step h3 { font-size: 18px; font-weight: 800; margin: 8px 0 8px; }
        .mh-step p { font-size: 15px; }

        /* Team */
        .mh-team { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px; margin-top: 40px; }
        .mh-doc { background: #fff; border-radius: var(--mh-radius); overflow: hidden; border: 1px solid var(--mh-line); }
        .mh-doc img { width: 100%; aspect-ratio: 4 / 5; object-fit: cover; object-position: top; background: var(--mh-purple-tint); }
        .mh-doc div { padding: 14px 16px 18px; }
        .mh-doc h3 { font-size: 15px; font-weight: 800; }
        .mh-doc p { font-size: 13px; color: var(--mh-muted); margin-top: 4px; line-height: 1.45; }
        .mh-doc .mh-role { color: var(--mh-orange-dark); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; margin-top: 2px; }

        /* Locations */
        .mh-locs { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; margin-top: 36px; }
        .mh-loc { background: #fff; border-radius: var(--mh-radius); padding: 22px; border: 1px solid var(--mh-line); }
        .mh-loc h3 { font-size: 17px; font-weight: 800; margin-bottom: 8px; display: flex; gap: 8px; align-items: center; }
        .mh-loc h3 svg { width: 18px; height: 18px; fill: var(--mh-orange); }
        .mh-loc p { font-size: 14px; }
        .mh-loc a { font-size: 14px; font-weight: 700; display: inline-block; margin-top: 10px; }
        .mh-hours { text-align: center; margin-top: 22px; font-size: 15px; color: var(--mh-muted); }

        /* FAQ */
        .mh-faq { max-width: 860px; margin: 36px auto 0; }
        .mh-faq details { background: #fff; border: 1px solid var(--mh-line); border-radius: 14px; margin-bottom: 12px; }
        .mh-faq summary { cursor: pointer; list-style: none; padding: 18px 54px 18px 20px; font-family: 'Montserrat', sans-serif; font-weight: 700; color: var(--mh-ink); font-size: 16px; position: relative; }
        .mh-faq summary::-webkit-details-marker { display: none; }
        .mh-faq summary::after { content: "+"; position: absolute; right: 20px; top: 50%; transform: translateY(-50%); font-size: 24px; color: var(--mh-purple); font-weight: 400; }
        .mh-faq details[open] summary::after { content: "\2013"; }
        .mh-faq details p { padding: 0 20px 18px; font-size: 15px; }

        /* Final CTA */
        .mh-final { background: linear-gradient(135deg, var(--mh-purple) 0%, var(--mh-purple-deep) 100%); color: #fff; }
        .mh-final .mh-wrap { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, .9fr); gap: 48px; align-items: center; }
        .mh-final h2 { color: #fff; }
        .mh-final .mh-lead { color: #eadcf3; }
        .mh-final .mh-hero-actions { margin-top: 26px; }
        .mh-policy { margin-top: 26px; padding: 14px 16px; border-radius: 12px; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.16); font-size: 14px; color: #eadcf3; }
        .mh-policy a { color: #ffc77a; font-weight: 700; }

        /* Inline calls to action */
        .mh-cta-row { margin-top: 36px; }
        .mh-cta-center { text-align: center; }
        .mh-cta-btns { display: flex; flex-wrap: wrap; gap: 12px; }
        .mh-cta-center .mh-cta-btns { justify-content: center; }
        .mh-cta-note { font-size: 13px; color: var(--mh-muted); margin-top: 12px; }
        .mh-cta-note a { color: var(--mh-muted); font-weight: 600; }
        .mh-call-link { margin-top: 14px; font-size: 14px; color: #d9c8e6; }
        .mh-call-link a { color: #fff; font-weight: 600; }
        .mh-band { background: linear-gradient(90deg, var(--mh-orange) 0%, #f7a33b 100%); color: #fff; }
        .mh-band .mh-wrap { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding-top: 30px; padding-bottom: 30px; flex-wrap: wrap; }
        .mh-band h2 { color: #fff; font-size: clamp(20px, 2.4vw, 26px); font-weight: 800; }
        .mh-band p { color: #fff7ed; margin-top: 6px; font-size: 15px; }
        .mh-band .mh-cta-btns .mh-btn-light { background: #fff; color: var(--mh-purple-dark); box-shadow: 0 8px 20px rgba(124, 45, 18, .25); }
        .mh-band .mh-cta-btns .mh-btn-light:hover { background: var(--mh-purple-dark); color: #fff; }
        .mh-band .mh-btn-ghost { border-color: rgba(255,255,255,.8); }
        .mh-band .mh-btn-ghost:hover { color: var(--mh-orange-dark); }
        .mh-faq-cta { max-width: 860px; margin: 28px auto 0; padding: 22px 24px; border-radius: 16px; background: var(--mh-purple-tint); display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap; }
        .mh-faq-cta h3 { font-size: 18px; font-weight: 800; }
        .mh-faq-cta p { font-size: 14px; color: var(--mh-muted); margin-top: 4px; }
        .mh-faq-cta .mh-cta-row { margin-top: 0; }

        /* Footer */
        .mh-footer { background: #160a1d; color: #b7abc0; font-size: 13px; padding: 30px 0 100px; }
        .mh-footer .mh-wrap { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 14px 24px; align-items: center; }
        .mh-footer a { color: #e9dcf2; text-decoration: none; }
        .mh-footer a:hover { text-decoration: underline; }
        .mh-footer nav { display: flex; flex-wrap: wrap; gap: 8px 18px; }
        .mh-footer-crisis { width: 100%; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.08); }

        /* Mobile sticky bar */
        .mh-sticky { position: fixed; left: 0; right: 0; bottom: 0; z-index: 50; display: none; gap: 10px; padding: 10px 12px calc(10px + env(safe-area-inset-bottom)); background: #fff; border-top: 1px solid var(--mh-line); box-shadow: 0 -8px 24px rgba(42,19,54,.12); }
        .mh-sticky .mh-btn { flex: 1; padding: 13px 12px; font-size: 15px; }
        .mh-sticky .mh-sticky-call { flex: 0 0 50px; padding: 0; }

        @media (max-width: 1024px) {
            .mh-hero .mh-wrap, .mh-final .mh-wrap, .mh-split { grid-template-columns: 1fr; gap: 36px; }
            .mh-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mh-team { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .mh-locs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mh-videos { grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: 640px; margin-left: auto; margin-right: auto; }
        }
        @media (max-width: 720px) {
            .mh-section { padding: 56px 0; }
            .mh-wrap { padding: 0 16px; }
            .mh-header-phone, .mh-hide-sm { display: none; }
            .mh-stat strong { font-size: 21px; }
            .mh-logo img { height: 38px; }
            .mh-hero .mh-wrap { padding-top: 36px; padding-bottom: 44px; }
            .mh-hero-sub { font-size: 16px; }
            .mh-card { padding: 22px 18px; }
            .mh-row, .mh-checklist, .mh-why, .mh-steps, .mh-locs { grid-template-columns: 1fr; }
            .mh-steps { gap: 30px; }
            .mh-cards { grid-template-columns: 1fr; }
            .mh-stats .mh-wrap { grid-template-columns: repeat(2, 1fr); }
            .mh-stat:nth-child(2) { border-right: 0; }
            .mh-stat:nth-child(-n+2) { border-bottom: 1px solid var(--mh-line); }
            .mh-team { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mh-ins-logos { gap: 18px 26px; }
            .mh-ins-logos img { height: 30px; }
            .mh-videos { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; gap: 14px; margin-left: -16px; margin-right: -16px; padding: 0 16px 8px; max-width: none; }
            .mh-video { flex: 0 0 72%; scroll-snap-align: center; }
            .mh-review { padding: 22px; }
            .mh-sticky { display: flex; }
            .mh-cta-btns { flex-direction: column; }
            .mh-cta-btns .mh-btn { width: 100%; }
            .mh-band .mh-wrap { flex-direction: column; align-items: stretch; text-align: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .mh-btn, .mh-tcard { transition: none; }
        }
    </style>
    <style>
        /* Telehealth page additions */
        .mh-btn-call { padding: 12px 26px 12px 20px; text-align: left; }
        .mh-btn-call svg { width: 22px; height: 22px; }
        .mh-btn-call span { display: flex; flex-direction: column; line-height: 1.2; }
        .mh-btn-call small { font-family: 'Open Sans', sans-serif; font-weight: 600; font-size: 13px; opacity: .92; margin-top: 3px; }
        .mh-cta-row { margin-top: 36px; }
        .mh-cta-center { text-align: center; }
        .mh-cta-left { text-align: left; }
        .mh-cta-note { font-size: 13px; color: var(--mh-muted); margin-top: 12px; }
        .mh-hero .mh-cta-note, .mh-final .mh-cta-note { color: #d9c8e6; }
        .mh-tagline { font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: clamp(19px, 2vw, 23px); color: #ffc77a; margin-top: 16px; }
        .mh-hero h3.mh-benefits-title { color: #fff; font-size: 15px; font-weight: 700; margin-top: 26px; text-transform: uppercase; letter-spacing: .1em; }
        .mh-hero .mh-hero-list { margin-top: 14px; }
        .mh-footnote { font-size: 12px; color: #cdb8dc; margin-top: 10px; }

        /* Call card in the hero */
        .mh-callcard { text-align: center; }
        .mh-callcard .mh-badge48 { display: inline-flex; align-items: baseline; gap: 6px; background: var(--mh-purple-tint); color: var(--mh-purple); border-radius: 999px; padding: 8px 16px; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 14px; }
        .mh-callcard .mh-badge48 strong { font-size: 22px; }
        .mh-callcard h2 { font-size: 24px; font-weight: 800; margin-top: 16px; }
        .mh-callcard p.mh-sub { color: var(--mh-muted); font-size: 15px; margin-top: 8px; }
        .mh-bignum { display: block; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: clamp(30px, 3.4vw, 38px); color: var(--mh-purple); text-decoration: none; margin-top: 18px; letter-spacing: -.01em; }
        .mh-callcard .mh-btn { width: 100%; margin-top: 16px; justify-content: center; }
        .mh-callcard .mh-hours-line { font-size: 13px; color: var(--mh-muted); margin-top: 12px; }
        .mh-callsteps { list-style: none; padding: 0; margin: 22px 0 0; text-align: left; display: grid; gap: 10px; border-top: 1px solid var(--mh-line); padding-top: 18px; }
        .mh-callsteps li { display: flex; gap: 10px; font-size: 14px; color: var(--mh-ink); align-items: flex-start; }
        .mh-callsteps li svg { width: 18px; height: 18px; fill: var(--mh-purple); flex-shrink: 0; margin-top: 2px; }

        /* Intro */
        .mh-intro { max-width: 820px; margin: 0 auto; text-align: center; }
        .mh-intro p { font-size: 17px; margin-top: 16px; }

        /* Condition cards */
        .mh-conds { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-top: 40px; }
        .mh-cond { background: #fff; border: 1px solid var(--mh-line); border-radius: var(--mh-radius); padding: 24px 22px; border-top: 4px solid var(--mh-purple); }
        .mh-cond h3 { font-size: 18px; font-weight: 800; margin-bottom: 8px; }
        .mh-cond p { font-size: 15px; }
        .mh-policy-light { max-width: 860px; margin: 28px auto 0; padding: 14px 18px; border-radius: 12px; background: #fff; border: 1px solid var(--mh-line); font-size: 14px; color: var(--mh-text); text-align: center; }

        /* Why choose: five items */
        .mh-why5 { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px; margin-top: 40px; }
        .mh-why5 .mh-tcard h3 { font-size: 16px; }

        /* Services: four cards (reuses .mh-cards / .mh-tcard) */

        /* Who can benefit */
        .mh-who { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .mh-who li { display: flex; gap: 10px; align-items: flex-start; background: #fff; border: 1px solid var(--mh-line); border-radius: 12px; padding: 14px; font-size: 15px; color: var(--mh-ink); }
        .mh-who svg { width: 20px; height: 20px; fill: var(--mh-purple); flex-shrink: 0; margin-top: 1px; }

        /* Coverage */
        .mh-coverage { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr); gap: 36px; align-items: center; margin-top: 10px; }
        .mh-coverage-main { background: linear-gradient(135deg, var(--mh-purple) 0%, var(--mh-purple-dark) 100%); color: #fff; border-radius: 20px; padding: 32px; }
        .mh-coverage-main h3 { color: #fff; font-size: 24px; font-weight: 800; }
        .mh-coverage-main p { color: #eadcf3; margin-top: 10px; }
        .mh-offices { display: grid; gap: 12px; }
        .mh-offices div { background: #fff; border: 1px solid var(--mh-line); border-radius: 14px; padding: 16px 18px; font-size: 14px; }
        .mh-offices strong { display: block; font-family: 'Montserrat', sans-serif; color: var(--mh-ink); font-size: 15px; margin-bottom: 2px; }

        /* Final */
        .mh-final .mh-wrap { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); gap: 48px; align-items: center; }
        .mh-final-inner { text-align: center; }
        .mh-ghl-form { display: block; min-height: 480px; margin-top: 18px; }
        .mh-callcard .mh-card-call { margin-top: 8px; }
        .mh-final-form h2 { color: var(--mh-ink); font-size: 22px; font-weight: 800; }
        .mh-final-form .mh-sub { color: var(--mh-muted); font-size: 15px; margin-top: 6px; }
        @media (max-width: 1024px) { .mh-final .mh-wrap { grid-template-columns: 1fr; gap: 36px; } }
        .mh-final-inner h2 { color: #fff; }
        .mh-final-inner .mh-tagline { margin-top: 10px; }
        .mh-final-inner p.mh-lead { color: #eadcf3; margin-left: auto; margin-right: auto; }
        .mh-final .mh-bignum { color: #fff; font-size: clamp(34px, 5vw, 52px); margin-top: 22px; }
        .mh-final .mh-speak { color: #ffc77a; font-family: 'Montserrat', sans-serif; font-weight: 700; margin-top: 4px; }
        .mh-final .mh-policy { text-align: left; }

        .mh-sticky .mh-btn { flex: 1; }

        @media (max-width: 1024px) {
            .mh-why5 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mh-conds { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .mh-coverage { grid-template-columns: 1fr; }
        }
        @media (max-width: 720px) {
            .mh-why5, .mh-conds, .mh-who { grid-template-columns: 1fr; }
            .mh-cta-row .mh-btn-call { width: 100%; justify-content: center; text-align: center; }
            .mh-btn-call span { align-items: center; }
            .mh-cta-left { text-align: center; }
            .mh-coverage-main { padding: 24px; }
        }
    </style>
</head>

<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PT6KVRGW" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

    <div class="mh-topbar">
        <div class="mh-wrap">
            <span><strong>Telehealth psychiatry across California</strong><span class="mh-hide-sm"> &middot; Secure video visits from home</span></span>
            <span class="mh-hide-sm"><?php echo $hours; ?></span>
        </div>
    </div>

    <header class="mh-header">
        <div class="mh-wrap">
            <a class="mh-logo" href="<?php echo url(''); ?>/" aria-label="Karma Doctors &amp; Associates home">
                <img src="<?php echo url('assets/cloudinary/Karma-Docs-Logo-Horizental_w48ja1.webp'); ?>" width="400" height="100" alt="Karma Doctors &amp; Associates">
            </a>
            <a class="mh-btn mh-btn-primary" href="<?php echo $phone_href; ?>" data-mh-call data-cta="Header">
                <?php echo $icon_phone; ?><span class="mh-hide-sm">Call </span><?php echo $phone_display; ?>
            </a>
        </div>
    </header>

    <main>
        <!-- 1. HERO -->
        <section class="mh-hero">
            <div class="mh-wrap">
                <div>
                    <span class="mh-eyebrow">Telehealth psychiatry &middot; California</span>
                    <h1>Mental Health Support Made Accessible Through <em>Teleconsultation</em></h1>
                    <p class="mh-tagline">Connect with a Psychiatrist Within 48 Hours*</p>
                    <p class="mh-hero-sub">Get professional mental health support through convenient online psychiatric consultations. Speak with an experienced psychiatrist, discuss your concerns, and explore a care plan that suits your needs &ndash; all from the comfort of your home.</p>
                    <h3 class="mh-benefits-title">Key benefits</h3>
                    <ul class="mh-hero-list">
                        <?php foreach (['Psychiatrist consultation within 48 hours*', 'Convenient online consultations', 'Personalized mental health care', 'Professional psychiatric evaluation and guidance'] as $b): ?>
                        <li><span class="mh-tick"><?php echo $icon_tick; ?></span><span><?php echo $e($b); ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php echo $call_cta('Call Now – Connect Within 48 Hours', 'Take the first step towards better mental health. Call our team to discuss your consultation.', 'left'); ?>
                    <p class="mh-footnote">*Subject to clinician availability and eligibility.</p>
                </div>

                <aside class="mh-card mh-callcard" id="request" aria-label="Request a consultation">
                    <span class="mh-badge48"><strong>48</strong> hours</span>
                    <h2>Request Your Online Consultation</h2>
                    <p class="mh-sub">Share a few details and our team will call you about your concerns, availability and insurance.</p>
                    <?php echo $ghl_form(); ?>
                    <p class="mh-card-call">Prefer to talk now? <a href="<?php echo $phone_href; ?>" data-mh-call data-cta="Hero card number">Call <?php echo $phone_display; ?></a><br><?php echo $hours; ?></p>
                    <ul class="mh-callsteps">
                        <li><?php echo $icon_tick; ?><span>Getting you an appointment on priority is our commitment, and detailed follow-ups with our doctors are an integral part of your care journey with us.</span></li>
                        <li><?php echo $icon_tick; ?><span>Secure, HIPAA-compliant video visits</span></li>
                        <li><?php echo $icon_tick; ?><span>Most major insurance plans accepted, including Medicare</span></li>
                    </ul>
                </aside>
            </div>
        </section>

        <!-- INSURANCE STRIP -->
        <section class="mh-ins" aria-label="Insurance plans we accept">
            <div class="mh-wrap">
                <p class="mh-ins-title">Most major insurance plans accepted</p>
                <div class="mh-ins-logos">
                    <?php
                    $plans = ['medicare.webp' => 'Medicare', 'tricare.webp' => 'Tricare', 'triwest.png' => 'TriWest', 'iehp.webp' => 'IEHP', 'aetna.webp' => 'Aetna', 'anthem.webp' => 'Anthem', 'blue-california.webp' => 'Blue Shield of California', 'cigna.webp' => 'Cigna', 'evernorth.png' => 'Evernorth', 'megallan-health-logo.png' => 'Magellan Health', 'mhn.webp' => 'MHN', 'desert-oasis-logo.webp' => 'Desert Oasis Healthcare'];
                    foreach ($plans as $img => $alt): ?>
                    <img loading="lazy" src="<?php echo url('assets/insurances/' . $img); ?>" alt="<?php echo $e($alt); ?>">
                    <?php endforeach; ?>
                </div>
                <p class="mh-ins-note">Coverage varies by insurance provider and plan. Call our team to discuss your benefits and eligibility.</p>
            </div>
        </section>

        <!-- 2. WITHOUT DELAYS -->
        <section class="mh-section mh-soft" id="timely">
            <div class="mh-wrap">
                <div class="mh-intro">
                    <span class="mh-eyebrow">Mental health support without unnecessary delays</span>
                    <h2 class="mh-h2">Your Mental Health Deserves Timely Attention</h2>
                    <p>Mental health concerns can affect your emotions, relationships, work, sleep, and everyday life. Whether you are experiencing persistent anxiety, changes in mood, difficulty concentrating, or ongoing emotional distress, getting professional guidance can help you understand your concerns.</p>
                    <p>KarmaDocs makes accessing psychiatric support more convenient through telehealth consultations. Connect with a psychiatrist within 48 hours and discuss your mental health concerns without the need to travel to a clinic.</p>
                </div>
                <?php echo $call_cta('Speak with Our Team'); ?>
            </div>
        </section>

        <!-- 3. CONDITIONS -->
        <section class="mh-section" id="conditions">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Conditions we can help you with</span>
                    <h2 class="mh-h2">Online Psychiatric Consultation for Various Mental Health Conditions</h2>
                    <p class="mh-lead">Mental health concerns can present differently in every individual. Our telehealth psychiatry service provides an opportunity to discuss your symptoms and explore appropriate professional support.</p>
                </div>
                <div class="mh-conds">
                    <?php
                    $conds = [
                        ['Depression', 'Persistent sadness, loss of interest, low motivation, and changes in daily functioning.'],
                        ['Anxiety Disorders', 'Excessive worry, nervousness, panic symptoms, and difficulty managing everyday stress.'],
                        ['ADHD', 'Difficulties with attention, concentration, impulsivity, and executive functioning.'],
                        ['Bipolar Disorder', 'Changes in mood, energy levels, and activity that may affect everyday functioning.'],
                        ['PTSD (Post-Traumatic Stress Disorder)', 'Trauma-related distress, intrusive memories, and emotional difficulties.'],
                        ['OCD (Obsessive-Compulsive Disorder)', 'Recurrent unwanted thoughts and repetitive behaviours that can interfere with daily life.'],
                    ];
                    foreach ($conds as $c): ?>
                    <article class="mh-cond">
                        <h3><?php echo $e($c[0]); ?></h3>
                        <p><?php echo $e($c[1]); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
                <p class="mh-policy-light">If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please contact our office to discuss our treatment policies and eligibility criteria.</p>
                <?php echo $call_cta('Call for Mental Health Support'); ?>
            </div>
        </section>

        <!-- 4. WHY CHOOSE -->
        <section class="mh-section mh-soft" id="why">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Why choose telehealth psychiatry at KarmaDocs?</span>
                    <h2 class="mh-h2">Mental Health Care That Fits Your Life</h2>
                </div>
                <div class="mh-why5">
                    <?php
                    $why = [
                        ['Connect Within 48 Hours', 'Get connected with a psychiatric care provider within 48 hours of contacting our team, subject to appointment availability.', 'M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V9h14zm-8.5-2.6-3.5-3.5 1.4-1.4 2.1 2.1 4.6-4.6 1.4 1.4z'],
                        ['Consult from Home', 'Attend your scheduled consultation through a secure video platform without travelling to a clinic.', 'M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z'],
                        ['Personalized Care Approach', 'Discuss your symptoms, mental health history, and concerns to explore an appropriate care plan.', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm0 2c-2.7 0-8 1.3-8 4v2h16v-2c0-2.7-5.3-4-8-4z'],
                        ['Convenient Follow-Up Consultations', 'Stay connected with your care team for ongoing medication management and follow-up appointments, where clinically appropriate.', 'M12 4V1L8 5l4 4V6a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z'],
                        ['Confidential Online Consultations', 'Discuss your concerns through a secure, HIPAA-compliant telehealth platform.', 'M12 1 3 5v6c0 5.6 3.8 10.7 9 12 5.2-1.3 9-6.4 9-12V5zm-1.5 15.5-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z'],
                    ];
                    foreach ($why as $w): ?>
                    <article class="mh-tcard">
                        <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo $w[2]; ?>"/></svg></span>
                        <h3><?php echo $e($w[0]); ?></h3>
                        <p><?php echo $e($w[1]); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php echo $call_cta('Get Connected – Call Now'); ?>
            </div>
        </section>

        <!-- PATIENT STORIES -->
        <section class="mh-section" id="stories">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Real patients, in their own words</span>
                    <h2 class="mh-h2">Hear from people who&rsquo;ve been where you are</h2>
                </div>
                <div class="mh-videos">
                    <?php
                    $videos = ['Tonee' => '6a3ccfebef9fc24d68951726', 'Jessica' => '6a3ccfeb5c2245e4675224c8', 'Clifton' => '6a3ccfeba79fd7da337d904a', 'Maureen' => '6a3ccfebef9fc24d68951724'];
                    foreach ($videos as $who => $vid): ?>
                    <figure class="mh-video" style="margin:0">
                        <div class="mh-video-frame">
                            <iframe loading="lazy" title="Karma patient story: <?php echo $e($who); ?>" src="https://play.gumlet.io/embed/<?php echo $e($vid); ?>" referrerpolicy="origin" allow="accelerometer; gyroscope; autoplay; encrypted-media; picture-in-picture; fullscreen; clipboard-write;" allowfullscreen></iframe>
                        </div>
                        <figcaption class="mh-video-cap"><?php echo $e($who); ?>&rsquo;s story</figcaption>
                    </figure>
                    <?php endforeach; ?>
                </div>
                <p class="mh-disclaim">Individual experiences vary. Testimonials reflect each patient&rsquo;s own experience and are not a guarantee of results.</p>
            </div>
        </section>

        <!-- 5. SERVICES -->
        <section class="mh-section mh-soft" id="services">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Psychiatric services available through telehealth</span>
                    <h2 class="mh-h2">Professional Psychiatric Support, Wherever You Are in California</h2>
                    <p class="mh-lead">Our telehealth services make it easier to stay connected with your mental health care team. Depending on your clinical needs, consultations may include:</p>
                </div>
                <div class="mh-cards">
                    <?php
                    $services = [
                        ['Psychiatric Evaluation', 'An initial assessment to understand your symptoms, medical history, previous treatments, and mental health concerns.', 'M19 3h-4.2A3 3 0 0 0 12 1a3 3 0 0 0-2.8 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z'],
                        ['Medication Management', 'Discuss medication effectiveness, dosage adjustments, side effects, and ongoing treatment with your prescribing clinician.', 'M4.2 19.8a6 6 0 0 1 0-8.5l7.1-7.1a6 6 0 0 1 8.5 8.5l-7.1 7.1a6 6 0 0 1-8.5 0zm1.4-7.1a4 4 0 0 0 5.7 5.7l3.5-3.5-5.7-5.7z'],
                        ['Ongoing Therapy and Counselling', 'Access ongoing therapy through video consultations with available licensed therapists.', 'M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM8 11a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z'],
                        ['Mental Health Follow-Up', 'Stay connected with your clinician to review progress and discuss changes in your care plan.', 'M12 4V1L8 5l4 4V6a6 6 0 1 1-6 6H4a8 8 0 1 0 8-8z'],
                    ];
                    foreach ($services as $s): ?>
                    <article class="mh-tcard">
                        <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo $s[2]; ?>"/></svg></span>
                        <h3><?php echo $e($s[0]); ?></h3>
                        <p><?php echo $e($s[1]); ?></p>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php echo $call_cta('Call to Explore Your Options'); ?>
            </div>
        </section>

        <!-- 6. HOW IT WORKS -->
        <section class="mh-section" id="how">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">How online psychiatric consultation works</span>
                    <h2 class="mh-h2">Get Started with Telehealth Psychiatry in 3 Simple Steps</h2>
                </div>
                <div class="mh-steps">
                    <div class="mh-step">
                        <h3>Call Our Team</h3>
                        <p>Contact KarmaDocs to discuss your concerns, availability, and insurance-related questions.</p>
                    </div>
                    <div class="mh-step">
                        <h3>Schedule Your Consultation</h3>
                        <p>Our team will help identify an available appointment within 48 hours, subject to clinician availability and eligibility.</p>
                    </div>
                    <div class="mh-step">
                        <h3>Connect with Your Clinician</h3>
                        <p>Join your scheduled secure video consultation and discuss your mental health concerns and appropriate next steps.</p>
                    </div>
                </div>
                <?php echo $call_cta('Schedule Your Consultation'); ?>
            </div>
        </section>

        <!-- 7. WHO CAN BENEFIT -->
        <section class="mh-section mh-soft" id="who">
            <div class="mh-wrap mh-split">
                <div>
                    <span class="mh-eyebrow">Who can benefit from telehealth psychiatry?</span>
                    <h2 class="mh-h2">Online Mental Health Support Designed Around Your Schedule</h2>
                    <p class="mh-lead">Telehealth psychiatry can be a convenient option for individuals who need ongoing mental health support but find in-person appointments difficult to manage.</p>
                    <?php echo $call_cta('Speak with Our Team Today', '', 'left'); ?>
                </div>
                <ul class="mh-who">
                    <?php foreach ([
                        'Working professionals with busy schedules.',
                        'Parents and caregivers with limited time.',
                        'People living in areas far from physical clinics.',
                        'Individuals who prefer consulting from home.',
                        'Existing patients requiring medication management or follow-up visits.',
                        'Individuals who find travelling difficult because of anxiety or mobility concerns.',
                    ] as $w): ?>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-2 15-5-5 1.4-1.4L10 14.2l7.6-7.6L19 8z"/></svg><span><?php echo $e($w); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- LOCATION COVERAGE -->
        <section class="mh-section" id="coverage">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Location coverage</span>
                    <h2 class="mh-h2">Telehealth Across California, Offices in the Desert</h2>
                </div>
                <div class="mh-coverage">
                    <div class="mh-coverage-main">
                        <h3>See a psychiatrist from anywhere in California</h3>
                        <p>Video visits are available to eligible patients located in California. If your clinician decides an assessment should happen in person, you can visit one of our three offices.</p>
                        <?php echo $call_cta('Check Availability – Call Now', '', 'left'); ?>
                    </div>
                    <div class="mh-offices">
                        <div><strong>Palm Springs</strong>560 S. Paseo Dorotea, Suite 4-A, Palm Springs, CA 92264</div>
                        <div><strong>Rancho Mirage</strong>35400 Bob Hope Dr., Suite 206-A, Rancho Mirage, CA 92270</div>
                        <div><strong>Twentynine Palms</strong>72724 29 Palms Hwy., Suite 107-A, Twentynine Palms, CA 92277</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. FAQ -->
        <section class="mh-section mh-soft" id="faq">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Frequently asked questions</span>
                    <h2 class="mh-h2">Before You Call</h2>
                </div>
                <div class="mh-faq">
                    <?php foreach ($faqs as $i => $f): ?>
                    <details<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary><?php echo $e($f['q']); ?></summary>
                        <p><?php echo $e($f['a']); ?></p>
                    </details>
                    <?php endforeach; ?>
                </div>
                <?php echo $call_cta('Have Questions? Call Us'); ?>
            </div>
        </section>

        <!-- 9. FINAL -->
        <section class="mh-section mh-final" id="call">
            <div class="mh-wrap">
                <div class="mh-final-inner">
                    <h2 class="mh-h2">Your Mental Health Matters. Let&rsquo;s Talk.</h2>
                    <p class="mh-tagline">Connect with a Psychiatrist Within 48 Hours.</p>
                    <p class="mh-lead">You don&rsquo;t have to navigate your mental health concerns alone. Take the first step towards professional support with convenient online psychiatric consultations from KarmaDocs.</p>
                    <a class="mh-bignum" href="<?php echo $phone_href; ?>" data-mh-call data-cta="Final number">CALL <?php echo $phone_display; ?></a>
                    <p class="mh-speak">Speak with Our Team Today &middot; <?php echo $hours; ?></p>
                    <?php echo $call_cta('Call Now – Get Started'); ?>
                    <p class="mh-policy">If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please contact our office to discuss our treatment policies and eligibility criteria. Appointments within 48 hours are subject to clinician availability and eligibility.</p>
                </div>
                <div class="mh-card mh-final-form" aria-label="Request a consultation">
                    <h2>Or Request a Callback</h2>
                    <p class="mh-sub">Leave your details and our team will call you.</p>
                    <?php echo $ghl_form('final'); ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="mh-footer">
        <div class="mh-wrap">
            <span>&copy; <?php echo date('Y'); ?> Karma Doctors &amp; Associates &middot; <a href="<?php echo $phone_href; ?>" data-mh-call data-cta="Footer"><?php echo $phone_display; ?></a></span>
            <nav aria-label="Legal">
                <a href="<?php echo url(''); ?>/">Main website</a>
                <a href="<?php echo url('privacy-policy'); ?>">Privacy policy</a>
                <a href="<?php echo url('terms-conditions'); ?>">Terms</a>
                <a href="<?php echo url('privacy-policy#your-privacy-choices'); ?>" class="kt-consent-open">Do Not Sell or Share My Personal Information</a>
            </nav>
            <p class="mh-footer-crisis">We are not an emergency service. If you are in crisis, call or text 988, or call 911. This page is for general information and is not medical advice.</p>
        </div>
    </footer>

    <div class="mh-sticky" aria-label="Call us">
        <a class="mh-btn mh-btn-primary" href="<?php echo $phone_href; ?>" data-mh-call data-cta="Mobile sticky bar"><?php echo $icon_phone; ?> Call Now &ndash; <?php echo $phone_display; ?></a>
    </div>

    <script>
    (function () {
        // Report each phone tap with the CTA that was used.
        document.querySelectorAll('[data-mh-call]').forEach(function (a) {
            a.addEventListener('click', function () {
                var cta = a.getAttribute('data-cta') || '';
                try { gtag('event', 'click_to_call', { link_url: a.href, cta_label: cta, page_location: location.href }); } catch (e) {}
                try { if (typeof fbq === 'function') fbq('track', 'Contact', { content_name: cta }); } catch (e) {}
            });
        });
    })();
    </script>
    <script src="https://link.msgsndr.com/js/form_embed.js"></script>
    <script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>
