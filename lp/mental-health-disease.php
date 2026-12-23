<?php
/**
 * Paid-traffic landing page: /lp/mental-health-disease
 *
 * Standalone page (no site nav) built to turn ad clicks into appointment
 * requests. Leads reach the CRM through mykohi site-capture.js in "direct"
 * mode: the forms post nowhere, the script sends them, then follows the
 * hidden _next field to /lp/mental-health-disease-thank-you (where the
 * conversion tags fire).
 *
 * Practice policy: the practice focuses on Major Depressive Disorder (MDD);
 * it does not treat schizophrenia, psychotic disorders or substance use
 * disorders, so none of them are marketed here.
 */
require_once dirname(__DIR__) . '/includes/config.php';

$page_key        = 'lp-mental-health-disease';
$page_title      = 'Depression & Mental Health Treatment in Palm Springs | Karma Doctors';
$meta_desc       = 'Struggling with depression? Get a priority appointment with a board-certified psychiatry team in Palm Springs, Rancho Mirage or by telehealth. Most major plans accepted.';
$canonical_url   = 'https://karmadocs.com/lp/mental-health-disease';
$breadcrumb_name = 'Depression & Mental Health Care';
$medical_page    = true;
$og_image        = '/assets/gallery/ES6A4927.webp';

$phone_display = '(951) 297-8375';
$phone_href    = 'tel:+19512978375';

$faqs = [
    ['q' => 'How quickly can I get an appointment?', 'a' => 'Getting you an appointment on priority is our commitment. Send the form or call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM. Our intake team will check your insurance and offer the earliest office or video slot that fits you.'],
    ['q' => 'Do you take my insurance?', 'a' => 'We accept many plans, including Aetna, Anthem, Blue Shield of California, BlueCross BlueShield, Cigna, Evernorth, IEHP, Magellan, MHN, Medicare, Desert Oasis Healthcare, Tricare and TriWest. Benefits differ between plans, so our team helps you confirm your mental health coverage before your visit. Private pay is also available.'],
    ['q' => 'Do I need a referral?', 'a' => 'Usually you can contact us directly. Some insurance plans require a referral from your primary care doctor before they cover mental health care, so we will let you know if your plan asks for one.'],
    ['q' => 'What happens at my first visit?', 'a' => 'Your first visit is a full psychiatric evaluation. Your clinician learns your history, current symptoms, past treatments and goals before suggesting a plan, which may include medication, therapy, TMS or a combination. Bring your insurance card, a photo ID and a list of current medications with doses.'],
    ['q' => 'What if antidepressants have not worked for me?', 'a' => 'That is common, and it does not mean you are out of options. Your clinician may adjust or change medication, suggest optional pharmacogenomic testing, add therapy, or talk with you about TMS. TMS is an FDA-cleared, non-invasive treatment for major depressive disorder that is often considered when medication has not helped enough.'],
    ['q' => 'Does insurance cover TMS therapy?', 'a' => 'Most major plans, including Medicare, cover TMS for major depressive disorder when medication trials have not worked, though each plan sets its own rules. Our intake team handles pre-authorization for you.'],
    ['q' => 'Do you offer telehealth?', 'a' => 'Yes. We offer secure, HIPAA-compliant video visits for patients in California. They work well for medication management, follow-ups and ongoing therapy. TMS and some evaluations need an office visit.'],
    ['q' => 'What conditions do you treat?', 'a' => 'Our practice focuses on Major Depressive Disorder (MDD) and select outpatient mood and anxiety conditions. If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please contact our office to discuss our treatment policies and eligibility criteria.'],
];

$e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };

// A call to action: the booking button (scrolls to the form), with the
// phone number as a quiet secondary text link.
$cta_row = function ($book_label, $note = '', $align = 'center') use ($e, $phone_href, $phone_display) {
    ob_start(); ?>
    <div class="mh-cta-row mh-cta-<?php echo $e($align); ?>">
        <div class="mh-cta-btns">
            <a class="mh-btn mh-btn-primary" href="#book"><?php echo $e($book_label); ?>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l-1.4 1.4 5.6 5.6H4v2h12.2l-5.6 5.6L12 20l8-8z"/></svg></a>
        </div>
        <p class="mh-cta-note"><?php if ($note): ?><?php echo $note; ?> &middot; <?php endif; ?>Prefer to talk? <a href="<?php echo $phone_href; ?>" data-mh-call>Call <?php echo $phone_display; ?></a></p>
    </div>
    <?php return ob_get_clean();
};

/**
 * One appointment form. Field names and labels are chosen so site-capture.js
 * maps them: name, tel, email, "concern" -> service, "location" -> city;
 * insurance and the UTM/click-id hidden fields land in the lead's notes.
 */
$render_form = function ($id, $heading, $button) use ($e) {
    $concerns = [
        'Depression',
        "Depression that hasn't improved with medication",
        'Interested in TMS therapy',
        'Anxiety or panic',
        'PTSD or trauma',
        'Bipolar disorder',
        'OCD',
        'ADHD',
        'Not sure yet',
    ];
    $offices = [
        'Palm Springs'     => 'Palm Springs office',
        'Rancho Mirage'    => 'Rancho Mirage office',
        'Twentynine Palms' => 'Twentynine Palms office',
        'Telehealth'       => 'Telehealth (video visit)',
    ];
    $plans = [
        'Medicare', 'Tricare / TriWest', 'IEHP', 'Aetna', 'Anthem', 'Blue Shield of California',
        'BlueCross BlueShield', 'Cigna / Evernorth', 'Magellan', 'MHN', 'Desert Oasis Healthcare',
        'Other plan', 'Self-pay / no insurance',
    ];
    ob_start(); ?>
    <form class="mh-form" id="<?php echo $e($id); ?>" method="post" novalidate data-mh-form>
        <p class="mh-form-title"><?php echo $e($heading); ?></p>
        <div class="mh-commit">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg>
            <span>Getting you an appointment on priority is our commitment, and detailed follow-ups with our doctors are an integral part of your care journey with us.</span>
        </div>
        <div class="mh-field">
            <label for="<?php echo $e($id); ?>-fullname">Full name</label>
            <input id="<?php echo $e($id); ?>-fullname" name="name" type="text" autocomplete="name" required maxlength="120" placeholder="First and last name">
        </div>
        <div class="mh-row">
            <div class="mh-field">
                <label for="<?php echo $e($id); ?>-phone">Phone</label>
                <input id="<?php echo $e($id); ?>-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" placeholder="(555) 555-5555">
            </div>
            <div class="mh-field">
                <label for="<?php echo $e($id); ?>-email">Email <span class="mh-opt">(optional)</span></label>
                <input id="<?php echo $e($id); ?>-email" name="email" type="email" autocomplete="email" maxlength="200" placeholder="you@example.com">
            </div>
        </div>
        <div class="mh-field">
            <label for="<?php echo $e($id); ?>-concern">What would you like help with?</label>
            <select id="<?php echo $e($id); ?>-concern" name="concern" required>
                <option value="">Choose one</option>
                <?php foreach ($concerns as $c): ?>
                <option value="<?php echo $e($c); ?>"><?php echo $e($c); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mh-row">
            <div class="mh-field">
                <label for="<?php echo $e($id); ?>-location">Preferred location</label>
                <select id="<?php echo $e($id); ?>-location" name="location" required>
                    <option value="">Choose one</option>
                    <?php foreach ($offices as $v => $t): ?>
                    <option value="<?php echo $e($v); ?>"><?php echo $e($t); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mh-field">
                <label for="<?php echo $e($id); ?>-insurance">Insurance</label>
                <select id="<?php echo $e($id); ?>-insurance" name="insurance">
                    <option value="">Choose one</option>
                    <?php foreach ($plans as $p): ?>
                    <option value="<?php echo $e($p); ?>"><?php echo $e($p); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <input type="hidden" name="_next" value="<?php echo $e(url('lp/mental-health-disease-thank-you')); ?>">
        <input type="hidden" name="utm_source" data-mh-param="utm_source">
        <input type="hidden" name="utm_medium" data-mh-param="utm_medium">
        <input type="hidden" name="utm_campaign" data-mh-param="utm_campaign">
        <input type="hidden" name="utm_term" data-mh-param="utm_term">
        <input type="hidden" name="utm_content" data-mh-param="utm_content">
        <input type="hidden" name="gclid" data-mh-param="gclid">
        <input type="hidden" name="fbclid" data-mh-param="fbclid">

        <p class="mh-form-error" role="alert" hidden></p>
        <button type="submit" class="mh-btn mh-btn-primary mh-btn-block"><?php echo $e($button); ?></button>
        <p class="mh-fine">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1 3 5v6c0 5.6 3.8 10.7 9 12 5.2-1.3 9-6.4 9-12V5l-9-4zm0 6a2 2 0 0 1 2 2v2h1v6H9v-6h1V9a2 2 0 0 1 2-2zm0 1.5a.5.5 0 0 0-.5.5v2h1V9a.5.5 0 0 0-.5-.5z"/></svg>
            <span>Private and secure. By submitting, you agree that our team may call, text or email you about your appointment. See our <a href="<?php echo $e(url('privacy-policy')); ?>">privacy policy</a> and <a href="<?php echo $e(url('terms-conditions')); ?>">terms</a>.</span>
        </p>
    </form>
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
    <!-- Paid-traffic landing page: kept out of search so it does not compete with /depression -->
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="<?php echo $e($canonical_url); ?>">

    <link rel="icon" href="<?php echo url('favicon.ico'); ?>" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo url('assets/favicon-32.png'); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo url('assets/favicon-180.png'); ?>">
    <meta name="theme-color" content="#603177">

<?php require dirname(__DIR__) . '/includes/seo-head.php'; ?>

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
</head>

<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PT6KVRGW" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <a class="mh-skip" href="#book">Skip to appointment form</a>

    <div class="mh-topbar">
        <div class="mh-wrap">
            <span><strong>Now accepting new patients</strong><span class="mh-hide-sm"> &middot; In-person and telehealth visits</span></span>
            <span class="mh-hide-sm">Mon&ndash;Fri, 9:00 AM &ndash; 5:00 PM</span>
        </div>
    </div>

    <header class="mh-header">
        <div class="mh-wrap">
            <a class="mh-logo" href="<?php echo url(''); ?>/" aria-label="Karma Doctors &amp; Associates home">
                <img src="<?php echo url('assets/cloudinary/Karma-Docs-Logo-Horizental_w48ja1.webp'); ?>" width="400" height="100" alt="Karma Doctors &amp; Associates">
            </a>
            <div class="mh-header-cta">
                <a class="mh-header-phone" href="<?php echo $phone_href; ?>" data-mh-call>
                    <small>Or call</small>
                    <span><?php echo $phone_display; ?></span>
                </a>
                <a class="mh-btn mh-btn-primary" href="#book">Book<span class="mh-hide-sm"> an appointment</span></a>
            </div>
        </div>
    </header>

    <main>
        <!-- HERO -->
        <section class="mh-hero">
            <div class="mh-wrap">
                <div>
                    <span class="mh-eyebrow">Depression &amp; mental health care &middot; Coachella Valley</span>
                    <h1>Depression is treatable. <em>Get seen by a psychiatry team</em> that follows up.</h1>
                    <p class="mh-hero-sub">If low mood, exhaustion or loss of interest has taken over your days, you don&rsquo;t have to push through it alone. Our board-certified team in Palm Springs, Rancho Mirage and Twentynine Palms builds a plan around you, and keeps checking in.</p>
                    <ul class="mh-hero-list">
                        <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span><span><strong>Priority appointments</strong> with detailed follow-ups from your doctor</span></li>
                        <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span><span>Medication management, talk therapy and <strong>FDA-cleared TMS</strong> under one roof</span></li>
                        <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span><span><strong>Most major plans accepted</strong>, including Medicare, Tricare and IEHP. We help check your benefits</span></li>
                        <li><span class="mh-tick"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg></span><span>Office visits or secure video visits anywhere in California</span></li>
                    </ul>
                    <div class="mh-hero-actions">
                        <a class="mh-btn mh-btn-primary" href="#book">Request my appointment</a>
                    </div>
                    <p class="mh-call-link">or call <a href="<?php echo $phone_href; ?>" data-mh-call><?php echo $phone_display; ?></a></p>
                    <div class="mh-hero-rating">
                        <div class="mh-avatars" aria-hidden="true">
                            <img src="<?php echo url('assets/cloudinary/4990c7a6-07b7-48c2-9a5f-cd188d2ad944.webp'); ?>" width="40" height="40" alt="">
                            <img src="<?php echo url('assets/team/dr-ben.webp'); ?>" width="40" height="40" alt="">
                            <img src="<?php echo url('assets/team/dr-chen.webp'); ?>" width="40" height="40" alt="">
                            <img src="<?php echo url('assets/team/nicole-wright.webp'); ?>" width="40" height="40" alt="">
                        </div>
                        <p><strong>Trusted by 10,000+ patients.</strong> Led by double board-certified psychiatrist Dr. Keerthy Sunder.</p>
                    </div>
                </div>

                <div class="mh-card" id="book">
                    <?php echo $render_form('mh-form-top', 'Request your appointment', 'Request My Priority Appointment'); ?>
                    <p class="mh-card-call">Prefer to talk? Call <a href="<?php echo $phone_href; ?>" data-mh-call><?php echo $phone_display; ?></a></p>
                </div>
            </div>
        </section>

        <!-- TRUST STATS -->
        <section class="mh-stats" aria-label="Why patients trust us">
            <div class="mh-wrap">
                <div class="mh-stat"><strong>10,000+</strong><span>Patients cared for</span></div>
                <div class="mh-stat"><strong>30+ yrs</strong><span>Medical director&rsquo;s experience</span></div>
                <div class="mh-stat"><strong>3 offices</strong><span>Plus telehealth across California</span></div>
                <div class="mh-stat"><strong>FDA-cleared</strong><span>TMS therapy for depression</span></div>
            </div>
        </section>

        <!-- INSURANCE -->
        <section class="mh-ins" aria-label="Insurance plans we accept">
            <div class="mh-wrap">
                <p class="mh-ins-title">Most major insurance plans accepted</p>
                <div class="mh-ins-logos">
                    <img loading="lazy" src="<?php echo url('assets/insurances/medicare.webp'); ?>" alt="Medicare">
                    <img loading="lazy" src="<?php echo url('assets/insurances/tricare.webp'); ?>" alt="Tricare">
                    <img loading="lazy" src="<?php echo url('assets/insurances/triwest.png'); ?>" alt="TriWest">
                    <img loading="lazy" src="<?php echo url('assets/insurances/iehp.webp'); ?>" alt="IEHP">
                    <img loading="lazy" src="<?php echo url('assets/insurances/aetna.webp'); ?>" alt="Aetna">
                    <img loading="lazy" src="<?php echo url('assets/insurances/anthem.webp'); ?>" alt="Anthem">
                    <img loading="lazy" src="<?php echo url('assets/insurances/blue-california.webp'); ?>" alt="Blue Shield of California">
                    <img loading="lazy" src="<?php echo url('assets/insurances/cigna.webp'); ?>" alt="Cigna">
                    <img loading="lazy" src="<?php echo url('assets/insurances/evernorth.png'); ?>" alt="Evernorth">
                    <img loading="lazy" src="<?php echo url('assets/insurances/megallan-health-logo.png'); ?>" alt="Magellan Health">
                    <img loading="lazy" src="<?php echo url('assets/insurances/mhn.webp'); ?>" alt="MHN">
                    <img loading="lazy" src="<?php echo url('assets/insurances/desert-oasis-logo.webp'); ?>" alt="Desert Oasis Healthcare">
                </div>
                <p class="mh-ins-note">Benefits differ between plans. Our intake team helps you confirm your mental health coverage before your first visit. Private pay is also available.</p>
            </div>
        </section>

        <!-- SYMPTOMS -->
        <section class="mh-section mh-soft" id="signs">
            <div class="mh-wrap mh-split">
                <div>
                    <span class="mh-eyebrow">Is it more than a rough patch?</span>
                    <h2 class="mh-h2">Signs of depression that deserve a closer look</h2>
                    <p class="mh-lead">Depression is a medical condition, not a weakness. It can show up as sadness, but also as exhaustion, irritability, poor sleep or a sense that nothing matters. If several of these have lasted two weeks or more, it&rsquo;s worth talking to a psychiatrist.</p>
                    <div class="mh-callout"><strong>Already tried antidepressants?</strong> Many people need more than one approach. A full evaluation can look at what has and hasn&rsquo;t worked, and whether options like TMS make sense for you.</div>
                    <?php echo $cta_row('Book a depression evaluation', '', 'left'); ?>
                    <p class="mh-crisis"><strong>In crisis or thinking about suicide?</strong> Call or text <a href="tel:988">988</a> (Suicide &amp; Crisis Lifeline) or call 911. We are not an emergency service.</p>
                </div>
                <ul class="mh-checklist">
                    <?php
                    $signs = [
                        'Sad, empty or hopeless most of the day',
                        'Lost interest in things you used to enjoy',
                        'Sleeping too much, or not enough',
                        'Tired and low on energy, even after rest',
                        'Changes in appetite or weight',
                        'Trouble focusing or making decisions',
                        'Feeling worthless or weighed down by guilt',
                        'Pulling away from friends and family',
                    ];
                    foreach ($signs as $s): ?>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-2 15-5-5 1.4-1.4L10 14.2l7.6-7.6L19 8z"/></svg><span><?php echo $e($s); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <!-- VIDEO TESTIMONIALS -->
        <section class="mh-section" id="stories">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Real patients, in their own words</span>
                    <h2 class="mh-h2">Hear from people who&rsquo;ve been where you are</h2>
                    <p class="mh-lead">These are real Karma patients sharing their experience with our care and TMS therapy.</p>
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

                <div class="mh-review">
                    <div class="mh-stars" aria-label="5 out of 5 stars">
                        <?php for ($i = 0; $i < 5; $i++): ?><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 17.3 18.2 21l-1.6-7 5.4-4.7-7.2-.6L12 2 9.2 8.7 2 9.3 7.4 14l-1.6 7z"/></svg><?php endfor; ?>
                    </div>
                    <blockquote>&ldquo;I am a 69 year old retired RN who has been under a psychiatrist&rsquo;s care for 39 years&hellip; Karma has been so helpful these last couple years. The best I&rsquo;ve been with is my Dr Nicole Wright. She is so attentive, professional and helpful&hellip; All the office ladies are always helping me with something. I just can&rsquo;t say enough.&rdquo;</blockquote>
                    <cite>Christina <span>&middot; Karma patient</span></cite>
                </div>
                <p class="mh-disclaim">Individual experiences vary. Testimonials reflect each patient&rsquo;s own experience and are not a guarantee of results.</p>
                <?php echo $cta_row('Start your own care journey', 'Priority appointments &middot; In person or by video'); ?>
            </div>
        </section>

        <!-- TREATMENTS -->
        <section class="mh-section mh-soft" id="treatment">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">How we help</span>
                    <h2 class="mh-h2">Every option, one coordinated care team</h2>
                    <p class="mh-lead">Many people do best with more than one kind of care. Having medication, therapy and TMS in one practice means your clinicians share notes and stay on the same page.</p>
                </div>
                <div class="mh-cards">
                    <article class="mh-tcard">
                        <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3h-4.2A3 3 0 0 0 12 1a3 3 0 0 0-2.8 2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></span>
                        <h3>Psychiatric evaluation</h3>
                        <p>A full first visit where your clinician learns your history, symptoms, past treatments and goals before recommending anything.</p>
                        <span class="mh-tag">Where every plan starts</span>
                    </article>
                    <article class="mh-tcard">
                        <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.2 19.8a6 6 0 0 1 0-8.5l7.1-7.1a6 6 0 0 1 8.5 8.5l-7.1 7.1a6 6 0 0 1-8.5 0zm1.4-7.1a4 4 0 0 0 5.7 5.7l3.5-3.5-5.7-5.7z"/></svg></span>
                        <h3>Medication management</h3>
                        <p>The lowest effective dose, with follow-ups every 2&ndash;4 weeks while a new medication settles. Optional pharmacogenomic testing if past medications didn&rsquo;t work.</p>
                        <span class="mh-tag">In person or by video</span>
                    </article>
                    <article class="mh-tcard">
                        <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zM8 11a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm4 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/></svg></span>
                        <h3>Talk therapy</h3>
                        <p>Licensed therapists offering CBT, DBT skills and trauma-focused work, on their own or alongside a prescriber.</p>
                        <span class="mh-tag">Practical, structured support</span>
                    </article>
                    <article class="mh-tcard">
                        <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 2.4 1.2 4.5 3 5.7V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.3a7 7 0 0 0 3-5.7 7 7 0 0 0-7-7zM9 20h6v1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1z"/></svg></span>
                        <h3>TMS therapy</h3>
                        <p>FDA-cleared, non-invasive magnetic stimulation for depression that hasn&rsquo;t improved enough with medication. No sedation, so you can drive yourself home.</p>
                        <span class="mh-tag">Often covered, incl. Medicare</span>
                    </article>
                </div>
                <?php echo $cta_row('Find the right treatment for me', 'Not sure which option fits? Your first visit is where we work that out together.'); ?>
            </div>
        </section>

        <!-- WHY US -->
        <section class="mh-section" id="why">
            <div class="mh-wrap mh-split">
                <div class="mh-photo">
                    <img loading="lazy" src="<?php echo url('assets/gallery/ES6A4927.webp'); ?>" width="2400" height="1629" alt="Karma Doctors &amp; Associates office wall: When you tune your brain, you tune your life">
                </div>
                <div>
                    <span class="mh-eyebrow">Why patients choose Karma</span>
                    <h2 class="mh-h2">Care that doesn&rsquo;t stop after the first visit</h2>
                    <div class="mh-why">
                        <div>
                            <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V9h14zm-8.5-2.6-3.5-3.5 1.4-1.4 2.1 2.1 4.6-4.6 1.4 1.4z"/></svg></span>
                            <div><h3>Priority scheduling</h3><p>We work to get you seen on priority, not months from now.</p></div>
                        </div>
                        <div>
                            <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2zm0-8h-2V7h2z"/></svg></span>
                            <div><h3>Detailed follow-ups</h3><p>Regular check-ins with your doctor are part of every care plan.</p></div>
                        </div>
                        <div>
                            <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1 3 5v6c0 5.6 3.8 10.7 9 12 5.2-1.3 9-6.4 9-12V5zm-1.5 15.5-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4z"/></svg></span>
                            <div><h3>Insurance help</h3><p>We check your benefits and handle TMS pre-authorization for you.</p></div>
                        </div>
                        <div>
                            <span class="mh-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 6h-7.6l3.3-3.3-.7-.7L12 6 8 2l-.7.7L10.6 6H3a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2zm0 14H3V8h18z"/></svg></span>
                            <div><h3>Office or video</h3><p>Three offices in the desert, plus secure telehealth across California.</p></div>
                        </div>
                    </div>
                    <div class="mh-hero-actions">
                        <a class="mh-btn mh-btn-primary" href="#book">Request an appointment</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- STEPS -->
        <section class="mh-section mh-soft" id="steps">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Getting started</span>
                    <h2 class="mh-h2">Three simple steps to your first visit</h2>
                </div>
                <div class="mh-steps">
                    <div class="mh-step">
                        <h3>Send a request</h3>
                        <p>Fill in the short form or call <?php echo $phone_display; ?>. It takes about a minute.</p>
                    </div>
                    <div class="mh-step">
                        <h3>We call you back</h3>
                        <p>Our intake team checks your insurance, answers questions and books a priority slot at an office or by video.</p>
                    </div>
                    <div class="mh-step">
                        <h3>Your evaluation and plan</h3>
                        <p>Meet your clinician, agree on a plan together, and get regular follow-ups as you go.</p>
                    </div>
                </div>
                <?php echo $cta_row('Start step one now', 'It takes about a minute.'); ?>
            </div>
        </section>

        <!-- TEAM -->
        <section class="mh-section" id="team">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Your care team</span>
                    <h2 class="mh-h2">Experienced, board-certified clinicians</h2>
                    <p class="mh-lead">Our psychiatrists, physician assistants and therapists work together on your care.</p>
                </div>
                <div class="mh-team">
                    <?php
                    $team = [
                        ['assets/cloudinary/4990c7a6-07b7-48c2-9a5f-cd188d2ad944.webp', 'Dr. Keerthy Sunder, MD', 'Medical Director', 'Double board-certified psychiatrist with over three decades of clinical experience.'],
                        ['assets/team/dr-ben.webp', 'Benjamin Vanderschelden, MD', 'Psychiatrist', 'Board-certified, with training in neuromodulation and interventional psychiatry.'],
                        ['assets/team/dr-chen.webp', 'Yucui Chen, MD', 'Psychiatrist', 'Focuses on treatment-resistant depression and anxiety, including TMS.'],
                        ['assets/team/dr-lyle-forehand.webp', 'Lyle Forehand, MD', 'Psychiatrist', 'U.S. Army Ranger veteran with advanced training in psychiatry.'],
                        ['assets/team/nicole-wright.webp', 'Nicole Wright, PA-C', 'Physician Assistant', 'Telepsychiatry and medication management for adults.'],
                    ];
                    foreach ($team as $t): ?>
                    <article class="mh-doc">
                        <img loading="lazy" src="<?php echo url($t[0]); ?>" width="400" height="500" alt="<?php echo $e($t[1]); ?>">
                        <div>
                            <h3><?php echo $e($t[1]); ?></h3>
                            <p class="mh-role"><?php echo $e($t[2]); ?></p>
                            <p><?php echo $e($t[3]); ?></p>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                <?php echo $cta_row('Book with our team'); ?>
            </div>
        </section>

        <!-- INSURANCE CHECK BAND -->
        <section class="mh-band" aria-label="Insurance check">
            <div class="mh-wrap">
                <div>
                    <h2>Not sure your insurance covers it?</h2>
                    <p>Send your details and our intake team will check your mental health benefits for you, before your first visit.</p>
                </div>
                <div class="mh-cta-btns">
                    <a class="mh-btn mh-btn-light" href="#book">Check my coverage</a>
                </div>
            </div>
        </section>

        <!-- LOCATIONS -->
        <section class="mh-section mh-soft" id="locations">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Locations</span>
                    <h2 class="mh-h2">Close to home, or on your screen</h2>
                </div>
                <div class="mh-locs">
                    <?php
                    $pin = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>';
                    $locs = [
                        ['Palm Springs', '560 S. Paseo Dorotea, Suite 4-A', 'Palm Springs, CA 92264', 'https://maps.google.com/?q=560+S+Paseo+Dorotea+Suite+4-A+Palm+Springs+CA+92264'],
                        ['Rancho Mirage', '35400 Bob Hope Dr., Suite 206-A', 'Rancho Mirage, CA 92270', 'https://maps.google.com/?q=35400+Bob+Hope+Dr+Suite+206-A+Rancho+Mirage+CA+92270'],
                        ['Twentynine Palms', '72724 29 Palms Hwy., Suite 107-A', 'Twentynine Palms, CA 92277', 'https://maps.google.com/?q=72724+29+Palms+Hwy+Suite+107-A+Twentynine+Palms+CA+92277'],
                    ];
                    foreach ($locs as $l): ?>
                    <div class="mh-loc">
                        <h3><?php echo $pin . $e($l[0]); ?></h3>
                        <p><?php echo $e($l[1]); ?><br><?php echo $e($l[2]); ?></p>
                        <a href="<?php echo $e($l[3]); ?>" target="_blank" rel="noopener">Get directions</a>
                    </div>
                    <?php endforeach; ?>
                    <div class="mh-loc">
                        <h3><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 10.5V7a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-3.5l4 4v-11z"/></svg>Telehealth</h3>
                        <p>Secure, HIPAA-compliant video visits for patients anywhere in California.</p>
                        <a href="#book">Request a video visit</a>
                    </div>
                </div>
                <?php echo $cta_row('Book at the office nearest you'); ?>
                <p class="mh-hours">Open Monday to Friday, 9:00 AM &ndash; 5:00 PM &middot; Call <a href="<?php echo $phone_href; ?>" data-mh-call><?php echo $phone_display; ?></a></p>
            </div>
        </section>

        <!-- FAQ -->
        <section class="mh-section" id="faq">
            <div class="mh-wrap">
                <div class="mh-center">
                    <span class="mh-eyebrow">Questions</span>
                    <h2 class="mh-h2">Before you book</h2>
                </div>
                <div class="mh-faq">
                    <?php foreach ($faqs as $i => $f): ?>
                    <details<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary><?php echo $e($f['q']); ?></summary>
                        <p><?php echo $e($f['a']); ?></p>
                    </details>
                    <?php endforeach; ?>
                </div>
                <div class="mh-faq-cta">
                    <div>
                        <h3>Still have questions?</h3>
                        <p>Talk to our intake team. Monday to Friday, 9:00 AM &ndash; 5:00 PM.</p>
                    </div>
                    <?php echo $cta_row('Request a call back', '', 'left'); ?>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="mh-section mh-final" id="book-now">
            <div class="mh-wrap">
                <div>
                    <span class="mh-eyebrow" style="color:#ffc77a">Take the first step today</span>
                    <h2 class="mh-h2">You&rsquo;ve carried this long enough. Let&rsquo;s talk.</h2>
                    <p class="mh-lead">Send a request and our team will call you to check your insurance and book a priority appointment, in person or by video.</p>
                    <p class="mh-call-link">Fill in the form, or call <a href="<?php echo $phone_href; ?>" data-mh-call><?php echo $phone_display; ?></a> if you prefer.</p>
                    <p class="mh-policy">If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please <a href="<?php echo url('contact'); ?>">contact our office</a> to discuss our treatment policies and eligibility criteria.</p>
                </div>
                <div class="mh-card">
                    <?php echo $render_form('mh-form-bottom', 'Request your appointment', 'Request My Priority Appointment'); ?>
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

    <div class="mh-sticky" aria-label="Quick actions">
        <a class="mh-btn mh-btn-primary" href="#book">Book my appointment</a>
        <a class="mh-btn mh-btn-outline mh-sticky-call" href="<?php echo $phone_href; ?>" data-mh-call aria-label="Call <?php echo $phone_display; ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg></a>
    </div>

    <script>
    (function () {
        // Carry ad parameters into every form so the CRM sees the campaign.
        var params = new URLSearchParams(location.search);
        document.querySelectorAll('[data-mh-param]').forEach(function (el) {
            var v = params.get(el.getAttribute('data-mh-param'));
            if (v) el.value = v.slice(0, 200);
        });

        // Track phone taps as their own conversion signal.
        document.querySelectorAll('[data-mh-call]').forEach(function (a) {
            a.addEventListener('click', function () {
                try { gtag('event', 'click_to_call', { link_url: a.href, page_location: location.href }); } catch (e) {}
                try { if (typeof fbq === 'function') fbq('track', 'Contact'); } catch (e) {}
            });
        });

        // Validate in the capture phase, before site-capture.js takes the form,
        // so an incomplete form is never sent.
        function fieldsOk(form) {
            var bad = null;
            form.querySelectorAll('[required]').forEach(function (el) {
                var ok = el.value.trim() !== '';
                if (ok && el.type === 'tel') ok = el.value.replace(/\D/g, '').length >= 10;
                el.classList.toggle('mh-invalid', !ok);
                el.setAttribute('aria-invalid', ok ? 'false' : 'true');
                if (!ok && !bad) bad = el;
            });
            var email = form.querySelector('input[type=email]');
            if (email && email.value.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                email.classList.add('mh-invalid');
                if (!bad) bad = email;
            }
            var msg = form.querySelector('.mh-form-error');
            if (bad) {
                msg.textContent = 'Please add your name, a 10-digit phone number, what you need help with and a location.';
                msg.hidden = false;
                bad.focus();
                return false;
            }
            msg.hidden = true;
            return true;
        }
        window.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.hasAttribute || !form.hasAttribute('data-mh-form')) return;
            if (!fieldsOk(form)) { e.preventDefault(); e.stopImmediatePropagation(); }
        }, true);

        // Fallback: this only runs when site-capture.js did not take the form
        // (blocked by an ad blocker, or not loaded yet). Never lose the visitor.
        document.querySelectorAll('[data-mh-form]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var msg = form.querySelector('.mh-form-error');
                msg.innerHTML = 'Sorry, we couldn’t send your request from this browser. Please call us at <a href="<?php echo $phone_href; ?>"><?php echo $phone_display; ?></a> (Mon–Fri, 9–5) and we’ll book you on priority.';
                msg.hidden = false;
            });
        });
    })();
    </script>
    <script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>
