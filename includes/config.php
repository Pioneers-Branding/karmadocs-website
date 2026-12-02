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
        'home' => 'Karma Doctors & Associates | Psychiatry & TMS Palm Springs',
        'patient-education' => 'Mental Health Resources & Support | Patient Education Library',
        'about' => 'About Karma Doctors | Expert Psychiatrists in Palm Springs, CA',
        'team' => 'Meet Our Expert Psychiatrists in California | Karma Doctors Team',
        'contact' => 'Contact Psychiatrist in Palm Springs, CA | Book Appointment',
        'anxiety' => 'Anxiety Treatment in Palm Springs, CA | Expert Psychiatric Care',
        'depression' => 'Depression Treatment in Palm Springs | TMS Therapy Available',
        'ptsd' => 'PTSD Treatment in Palm Springs, CA | Trauma-Informed Care',
        'adhd' => 'ADHD Treatment in Palm Springs | Adult & Child Psychiatry',
        'bipolar' => 'Bipolar Disorder Treatment in Palm Springs, CA',
        'ocd' => 'OCD Treatment in Palm Springs | Evidence-Based OCD Care',
        'medication-management' => 'Psychiatric Medication Management in Palm Springs, CA',
        'tms' => 'TMS Therapy in Palm Springs, CA | Drug-Free Depression Treatment',
        'privacy-policy' => 'Privacy Policy | Karma Doctors & Associates',
        'terms-conditions' => 'Terms & Conditions | Karma Doctors & Associates',
        'insurance-rates' => 'Insurance & Rates | Karma Doctors & Associates',
        'areas-we-serve' => 'Areas We Serve | Karma Doctors & Associates',
        'research-publications' => 'Research & Publications | Karma Doctors & Associates',
        'blog' => 'Mental Health Blog & Insights | Karma Doctors & Associates',
        'thank-you' => 'Thank You | Karma Doctors & Associates',
        'tms-quiz' => 'TMS Therapy Quiz | Karma Doctors & Associates',
        'client-forms' => 'Patient & Client Forms | Karma Doctors & Associates',
        'karma-psychiatric-and-medicine-management' => 'Psychiatric & Medication Management | Karma Doctors',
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
        'home' => 'Karma Doctors & Associates provides double board-certified psychiatry and FDA-cleared TMS therapy in Palm Springs, Rancho Mirage, and Twentynine Palms, CA.',
        'patient-education' => 'Explore trusted mental health resources, support groups, and expert information on depression, anxiety, PTSD, ADHD, and more. Learn and take control today.',
        'about' => 'Learn about Karma Doctors, a Palm Springs psychiatry practice specializing in depression, anxiety, ADHD, and TMS therapy with personalized care.',
        'team' => 'Meet our experienced psychiatry team providing compassionate, evidence-based mental health care across California. Personalized treatment you can trust.',
        'contact' => 'Contact Karma Doctors to book psychiatry, therapy, or TMS treatment in Palm Springs, Rancho Mirage & Twentynine Palms. Start your mental wellness journey today.',
        'anxiety' => 'Struggling with anxiety? Get expert diagnosis and personalized treatment in Palm Springs with therapy, medication, and TMS options available.',
        'depression' => 'Advanced depression treatment in Palm Springs, including FDA-approved TMS therapy and personalized psychiatric care. Book an evaluation today.',
        'ptsd' => 'Find relief from PTSD with compassionate, trauma-informed psychiatric care. Proven treatments for lasting recovery in Palm Springs. Get help today.',
        'adhd' => 'Comprehensive ADHD diagnosis and treatment for children and adults. Improve focus, productivity, and daily life with expert care in Palm Springs.',
        'bipolar' => 'Stabilize mood and regain control with expert bipolar disorder treatment. Personalized medication and therapy plans in Palm Springs. Book today.',
        'ocd' => 'Effective OCD treatment with evidence-based therapy and medication management. Reduce intrusive thoughts and regain control. Start treatment today.',
        'medication-management' => 'Safe, personalized psychiatric medication management for depression, anxiety, ADHD & more. Ongoing monitoring for better outcomes. Book today.',
        'tms' => 'FDA-approved TMS therapy for treatment-resistant depression. Non-invasive, medication-free solution available in Palm Springs. Verify insurance today.',
        'insurance-rates' => 'View accepted mental health insurance plans, TMS coverage verification, and transparent self-pay rates at Karma Doctors & Associates in Southern California.',
        'areas-we-serve' => 'Explore the Southern California cities and Coachella Valley communities served by Karma Doctors & Associates for psychiatry and TMS therapy.',
        'research-publications' => 'Read clinical research, peer-reviewed publications, and neuroscience updates on TMS therapy and interventional psychiatry from Karma Doctors.',
        'blog' => 'Expert articles on TMS therapy, depression, anxiety, ADHD, PTSD, and mental health from the psychiatric team at Karma Doctors & Associates.',
        'thank-you' => 'Thank you for contacting Karma Doctors & Associates. Our Palm Springs psychiatric intake team will reach out shortly to confirm your appointment.',
        'tms-quiz' => 'Take our quick, confidential TMS therapy assessment quiz to see if Transcranial Magnetic Stimulation may be right for your depression or OCD.',
        'client-forms' => 'Access new patient intake forms, consent documents, and HIPAA paperwork for your visit with Karma Doctors & Associates in Palm Springs, CA.',
        'karma-psychiatric-and-medicine-management' => 'Personalized psychiatric care including TMS therapy, medication management, and talk therapy for depression, anxiety, OCD, PTSD, and ADHD.',
        '404' => 'The requested page could not be found. Explore psychiatry, TMS therapy, and mental health care services at Karma Doctors & Associates.',
        'privacy-policy' => 'Read the Privacy Policy of Karma Doctors & Associates. Understand how we collect, protect, and safeguard your personal information and clinical data.',
        'terms-conditions' => 'Read the Terms & Conditions of Karma Doctors & Associates. Understand the terms, protocols, and SMS guidelines governing our clinic services.'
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

