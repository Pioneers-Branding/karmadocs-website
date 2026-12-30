<?php
/** Articles to read next, on service pages. Printed by footer.php; path => article slugs. */
$rn_map = [
    'depression' => ['can-depression-come-back-after-treatment', 'treatment-resistant-depression-when-medication-stops-working', 'understanding-your-options-for-atypical-depression-treatment', 'feeling-weighed-down-by-depression-you-can-feel-better-heres-how'],
    'anxiety' => ['physical-symptoms-of-anxiety-most-people-dont-recognize', 'how-to-deal-with-anxiety-when-it-affects-daily-life', 'what-are-the-best-treatments-for-anxiety', 'is-anxiety-a-disability-the-legal-and-medical-truth'],
    'ptsd' => ['what-are-the-treatments-for-ptsd', 'can-tms-therapy-help-ptsd', 'is-ptsd-a-disability', 'how-effective-are-ptsd-treatments-for-veterans-evidence-based-results'],
    'adhd' => ['adhd-online-doctors', 'how-do-psychiatrists-diagnose-adhd-in-adults', 'does-adhd-get-worse-without-treatment-long-term-effects', 'how-does-adhd-treatment-work'],
    'bipolar' => ['how-do-i-know-if-i-have-bipolar-disorder-early-warning-signs', 'bipolar-disorder-vs-mood-swings-whats-the-difference'],
    'ocd' => ['does-ocd-go-away-without-treatment'],
    'tms' => ['what-are-tms-treatments', 'how-many-tms-sessions-do-you-need', 'does-tms-therapy-hurt', 'what-are-the-side-effects-of-tms-things-you-must-know', 'the-pros-cons-of-tms-therapy', 'what-is-deep-tms-therapy-process-benefits-treatment-overview'],
    'insurance-rates' => ['does-cigna-cover-tms-therapy', 'does-anthem-blue-cross-cover-therapy-and-psychiatry', 'is-tms-therapy-covered-by-insurance-complete-guide-for', 'does-medicare-cover-tms-therapy', 'does-insurance-cover-depression-treatment', 'tms-cost-without-insurance-what-you-need-to-know-before-starting-treatment', 'tms-therapy-near-me-that-accepts-medicaid'],
    'veterans-mental-health' => ['benefits-of-tms-for-military-personnel-addressing-unique-challenges', 'the-unique-challenges-vets-face-and-5-ways-to-support-the-vets-in-your-life'],
    'psychiatric-evaluation' => ['best-psychiatrist-california-how-to-find-expert-mental-health-care', 'does-psychiatric-treatment-work-evidence-success-rates-real-results', 'how-much-does-a-psychiatrist-cost-a-complete-guide-to-mental-health-care'],
    'therapy' => ['benefits-of-therapy-for-anxiety-how-professional-support-can-transform-mental-health', 'the-link-between-trauma-and-depression-understanding-the-connection'],
];
$rn = $rn_map[trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/')] ?? [];
if ($rn) {
    require_once __DIR__ . '/blog-data.php';
    $rn_titles = array_column(get_all_blog_posts(), 'title', 'slug');
    $related_heading = 'Read next';
    $related = [];
    foreach ($rn as $s) if (isset($rn_titles[$s])) $related[] = [$s, html_entity_decode($rn_titles[$s], ENT_QUOTES, 'UTF-8')];
    include __DIR__ . '/../template-parts/related-links.php';
}
