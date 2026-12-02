<?php
/**
 * Configuration & SEO Helper Functions
 * Karma Doctors & Associates - Standalone PHP Site
 */

// Define Base URL for the SITE ROOT.
//
// This must be derived from where the project lives relative to the web root,
// NOT from the running script's directory. Pages in sub-directories such as
// areas-we-serve/ would otherwise get a BASE_URL of "/areas-we-serve", which
// breaks every asset path and nav link that url() builds.
if (!defined('BASE_URL')) {
    $base         = '';
    $project_root = realpath(dirname(__DIR__));
    $doc_root     = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;

    if ($project_root !== false && $doc_root !== false) {
        $project_root = rtrim(str_replace('\\', '/', $project_root), '/');
        $doc_root     = rtrim(str_replace('\\', '/', $doc_root), '/');
        if ($doc_root !== '' && strpos($project_root . '/', $doc_root . '/') === 0) {
            $base = rtrim(substr($project_root, strlen($doc_root)), '/');
        }
    }

    define('BASE_URL', $base);
}

/**
 * Helper to generate root-relative URLs
 */
function url($path = '') {
    if ($path === '' || $path === false || $path === null) {
        return BASE_URL;
    }
    $clean_path = '/' . ltrim($path, '/');
    return BASE_URL . $clean_path;
}

/**
 * Get dynamic page titles based on current page key or custom title
 */
function get_page_title($page_key = '', $custom_title = '') {
    if (!empty($custom_title)) {
        return $custom_title;
    }

    $titles = [
        'home' => 'Psychiatrist in Palm Springs, CA | TMS | Karma Doctors',
        'patient-education' => 'Mental Health Resources & Patient Education | Karma Doctors',
        'about' => 'About Our Palm Springs Psychiatrists | Karma Doctors',
        'team' => 'Meet Our Expert Psychiatrists in California | Karma Doctors Team',
        'contact' => 'Book a Psychiatrist in Palm Springs, CA | Karma Doctors',
        'anxiety' => 'Anxiety Treatment in Palm Springs, CA | Karma Doctors',
        'depression' => 'Depression Treatment in Palm Springs, CA | Karma Doctors',
        'ptsd' => 'PTSD & Trauma Treatment in Palm Springs, CA | Karma Doctors',
        'adhd' => 'ADHD Treatment for Adults in Palm Springs | Karma Doctors',
        'bipolar' => 'Bipolar Disorder Treatment in Palm Springs | Karma Doctors',
        'ocd' => 'OCD Treatment & TMS for OCD in Palm Springs | Karma Doctors',
        'medication-management' => 'Medication Management in Palm Springs, CA | Karma Doctors',
        'tms' => 'TMS Therapy in Palm Springs, CA | FDA-Cleared | KarmaDocs',
        'privacy-policy' => 'Privacy Policy & HIPAA Notice | Karma Doctors & Associates',
        'terms-conditions' => 'Terms & Conditions | Karma Doctors & Associates, CA',
        'insurance-rates' => 'Insurance Accepted for Psychiatry & TMS | Karma Doctors',
        'areas-we-serve' => 'Psychiatrists Serving the Coachella Valley | Karma Doctors',
        'research-publications' => 'TMS & Psychiatry Research and Publications | Karma Doctors',
        'blog' => 'Mental Health Blog: TMS, ADHD & Anxiety | Karma Doctors',
        'thank-you' => 'Thank You for Contacting Us | Karma Doctors & Associates',
        'tms-quiz' => 'Is TMS Right for You? Free TMS Pre-Screening Quiz | KDA',
        'client-forms' => 'New Patient Forms | Karma Doctors & Associates, Palm Springs',
        'karma-psychiatric-and-medicine-management' => 'Psychiatric Care & Medicine Management | Karma Doctors',
        '404' => 'Page Not Found | Karma Doctors & Associates'
    ];

    return isset($titles[$page_key]) ? $titles[$page_key] : 'Karma Doctors & Associates | Psychiatry & TMS Therapy';
}

/**
 * Get dynamic meta description based on current page key or custom description
 */
function get_meta_description($page_key = '', $custom_desc = '') {
    if (!empty($custom_desc)) {
        return $custom_desc;
    }

    $descriptions = [
        'home' => 'Board-certified psychiatrists and FDA-cleared TMS therapy in Palm Springs, Rancho Mirage and Twentynine Palms. Most major plans accepted. Call (951) 297-8375.',
        'patient-education' => 'Plain-language guides on depression, anxiety, PTSD, ADHD, OCD and bipolar disorder from Karma Doctors in Palm Springs, plus support resources and next steps.',
        'about' => 'Meet the psychiatrists, physician assistants, nurse practitioner and therapists at Karma Doctors & Associates, led by double board-certified Dr. Keerthy Sunder.',
        'team' => 'Meet our experienced psychiatry team providing compassionate, evidence-based mental health care across California. Personalized treatment you can trust.',
        'contact' => 'Request an appointment with Karma Doctors & Associates in Palm Springs, Rancho Mirage or Twentynine Palms. Call (951) 297-8375, Mon-Fri 9 AM to 5 PM.',
        'anxiety' => 'Anxiety and panic treatment in Palm Springs: psychiatric evaluation, medication management, therapy and TMS options at Karma Doctors. Call (951) 297-8375.',
        'depression' => 'Depression treatment in Palm Springs, including FDA-cleared TMS for depression that has not responded to medication. Book an evaluation: (951) 297-8375.',
        'ptsd' => 'Trauma-informed PTSD treatment in Palm Springs: medication management, trauma-focused therapy and TMS options for veterans and civilians. Call (951) 297-8375.',
        'adhd' => 'ADHD evaluation and treatment in Palm Springs for adults and teens: careful diagnosis, stimulant and non-stimulant options and follow-up. Call (951) 297-8375.',
        'bipolar' => 'Bipolar disorder treatment in Palm Springs: careful diagnosis, mood stabilizer management and ongoing follow-up with board-certified psychiatrists. Book today.',
        'ocd' => 'OCD treatment in Palm Springs with medication management, ERP-based therapy and FDA-cleared TMS for OCD. Talk to Karma Doctors today at (951) 297-8375.',
        'medication-management' => 'Psychiatric medication management in Palm Springs for depression, anxiety, ADHD, bipolar and PTSD, using the lowest effective dose. Call (951) 297-8375.',
        'tms' => 'FDA-cleared TMS therapy in Palm Springs for depression that has not improved with medication. Non-invasive, no sedation. Ask about insurance: (951) 297-8375.',
        'insurance-rates' => 'Karma Doctors accepts Medicare, Tricare, TriWest, IEHP, Aetna, Cigna, Blue Shield and more for psychiatry and TMS. We help verify benefits: (951) 297-8375.',
        'areas-we-serve' => 'Karma Doctors serves patients across the Coachella Valley, Morongo Basin and Inland Empire from offices in Palm Springs, Rancho Mirage and Twentynine Palms.',
        'research-publications' => 'Clinical research, peer-reviewed publications and neuroscience updates on TMS therapy and interventional psychiatry from Karma Doctors & Associates.',
        'blog' => 'Articles from the Karma Doctors psychiatry team on TMS therapy, depression, anxiety, ADHD, PTSD, insurance and finding mental health care in Palm Springs.',
        'thank-you' => 'Thank you for contacting Karma Doctors & Associates. Our Palm Springs psychiatric intake team will reach out shortly to confirm your appointment.',
        'tms-quiz' => 'Take a 2-minute, confidential pre-screening quiz to see whether TMS therapy for depression or OCD may be worth discussing with a Karma Doctors psychiatrist.',
        'client-forms' => 'New patient forms for Karma Doctors & Associates in Palm Springs: what to complete before your first psychiatric visit and how to get help with paperwork.',
        'karma-psychiatric-and-medicine-management' => 'Psychiatric care at Karma Doctors: TMS therapy, medication management and talk therapy for depression, anxiety, OCD, PTSD and ADHD in Palm Springs, CA.',
        '404' => 'The requested page could not be found. Explore psychiatry, TMS therapy, and mental health care services at Karma Doctors & Associates.',
        'privacy-policy' => 'How Karma Doctors & Associates collects, uses and protects your personal and health information, including our HIPAA notice and your privacy choices.',
        'terms-conditions' => 'The terms that govern use of the Karma Doctors & Associates website and clinic communications, including appointment, cancellation and SMS messaging terms.'
    ];

    return isset($descriptions[$page_key]) ? $descriptions[$page_key] : 'Karma Doctors & Associates provides double board-certified psychiatry and FDA-cleared TMS therapy in Palm Springs, Rancho Mirage, and Twentynine Palms, CA.';
}

/**
 * Escapes values to prevent XSS and undefined WordPress function errors
 */
if (!function_exists('esc_url')) {
    function esc_url($url) {
        return htmlspecialchars((string)$url, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('add_filter')) {
    function add_filter($tag, $callback, $priority = 10, $accepted_args = 1) {
        return true;
    }
}
if (!function_exists('language_attributes')) {
    function language_attributes() {
        echo 'lang="en"';
    }
}
if (!function_exists('bloginfo')) {
    function bloginfo($show = '') {
        if ($show === 'charset') echo 'UTF-8';
        else echo '';
    }
}
if (!function_exists('wp_title')) {
    function wp_title($sep = '&raquo;', $display = true, $seplocation = '') {
        $title = 'Karma Doctors & Associates';
        if ($display) echo $title;
        return $title;
    }
}
if (!function_exists('body_class')) {
    function body_class($class = '') {
        $classes = is_array($class) ? implode(' ', $class) : (string)$class;
        echo 'class="' . htmlspecialchars($classes, ENT_QUOTES, 'UTF-8') . '"';
    }
}

