<?php
/**
 * Dynamic XML Sitemap served at /sitemap.xml
 */
require_once __DIR__ . '/includes/blog-data.php';

header('Content-Type: application/xml; charset=UTF-8');

$base = 'https://karmadocs.com';

$static_pages = [
    ['path' => '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
    ['path' => '/tms', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/medication-management', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/depression', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/anxiety', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/ptsd', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/adhd', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/bipolar', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/ocd', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/about', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/contact', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/insurance-rates', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/patient-education', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/areas-we-serve', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/research-publications', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/blog', 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['path' => '/psychiatric-evaluation', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/therapy', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/telehealth-psychiatry', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/tms-for-ocd', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/tms-vs-antidepressants', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/medicare-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/tricare-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/iehp-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/anthem-blue-cross-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/blue-shield-of-california-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/aetna-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/cigna-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/desert-oasis-healthcare-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/ppo-psychiatrist', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/conditions', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/treatments', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/treatment-resistant-depression', 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['path' => '/tms-for-anxiety', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/pharmacogenomic-testing', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/adolescent-psychiatry', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/geriatric-psychiatry', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/veterans-mental-health', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/cognitive-behavioral-therapy', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/trauma-therapy', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/faq', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['path' => '/tms-quiz', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['path' => '/client-forms', 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['path' => '/privacy-policy', 'changefreq' => 'yearly', 'priority' => '0.3'],
    ['path' => '/terms-conditions', 'changefreq' => 'yearly', 'priority' => '0.3'],
];

foreach (require __DIR__ . '/includes/condition-data.php' as $slug => $c) {
    if ($c['live']) $static_pages[] = ['path' => "/$slug", 'changefreq' => 'monthly', 'priority' => '0.9'];
}

$area_files = glob(__DIR__ . '/locations/location-psychiatrist-near-*.php');
sort($area_files);

$posts = get_all_blog_posts();

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($static_pages as $page) {
    $file = __DIR__ . ($page['path'] === '/' ? '/index' : $page['path']) . '.php';
    if (!is_file($file)) {
        continue;
    }
    $loc = htmlspecialchars($base . $page['path'], ENT_XML1, 'UTF-8');
    echo "  <url>\n";
    echo "    <loc>{$loc}</loc>\n";
    echo "    <lastmod>" . date('Y-m-d', filemtime($file)) . "</lastmod>\n";
    echo "    <changefreq>{$page['changefreq']}</changefreq>\n";
    echo "    <priority>{$page['priority']}</priority>\n";
    echo "  </url>\n";
}

foreach ($area_files as $file) {
    $slug = str_replace(['location-', '.php'], '', basename($file));
    $loc = htmlspecialchars($base . '/' . $slug, ENT_XML1, 'UTF-8');
    echo "  <url>\n";
    echo "    <loc>{$loc}</loc>\n";
    echo "    <lastmod>" . date('Y-m-d', filemtime($file)) . "</lastmod>\n";
    echo "    <changefreq>monthly</changefreq>\n";
    echo "    <priority>0.7</priority>\n";
    echo "  </url>\n";
}

// Blog listing pages: pagination and category views (self-canonical listing URLs).
$listing = [];
$blog_total = get_blog_posts_paged(1, 9, '')['total_pages'];
for ($i = 2; $i <= $blog_total; $i++) { $listing[] = '/blog?' . http_build_query(['paged' => $i]); }
foreach (get_blog_categories() as $cat_name => $cat_count) {
    $pages_in_cat = get_blog_posts_paged(1, 9, $cat_name)['total_pages'];
    for ($i = 1; $i <= $pages_in_cat; $i++) {
        $q = ['cat' => $cat_name];
        if ($i > 1) { $q['paged'] = $i; }
        $listing[] = '/blog?' . http_build_query($q);
    }
}
$blog_mod = !empty($posts[0]['date_iso']) ? $posts[0]['date_iso'] : date('Y-m-d');
foreach ($listing as $path) {
    $loc = htmlspecialchars($base . $path, ENT_XML1, 'UTF-8');
    echo "  <url>\n    <loc>{$loc}</loc>\n    <lastmod>{$blog_mod}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>0.4</priority>\n  </url>\n";
}

foreach ($posts as $post) {
    $loc = htmlspecialchars($base . '/' . $post['slug'], ENT_XML1, 'UTF-8');
    $lastmod = $post['modified_iso'] ?? $post['date_iso'] ?? '';
    echo "  <url>\n";
    echo "    <loc>{$loc}</loc>\n";
    if ($lastmod !== '') {
        echo "    <lastmod>" . htmlspecialchars($lastmod, ENT_XML1, 'UTF-8') . "</lastmod>\n";
    }
    echo "    <changefreq>monthly</changefreq>\n";
    echo "    <priority>0.7</priority>\n";
    echo "  </url>\n";
}

echo "</urlset>\n";
