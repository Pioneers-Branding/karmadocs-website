<?php
/**
 * Open Graph / Twitter tags and JSON-LD for every page.
 *
 * Optional variables a page may set before including header.php:
 *   $og_image        site path or absolute URL of a real photo for link previews
 *   $og_type         'website' (default) or 'article'
 *   $breadcrumb_name short page name for the breadcrumb trail (default: title before " | ")
 *   $breadcrumb_parent [name, path] for a middle crumb, e.g. ['Blog', '/blog']
 *   $faqs            [['q' => ..., 'a' => ...], ...] rendered on the page; emitted as FAQPage
 *   $page_schema     extra schema.org nodes (arrays) appended to the @graph
 *   $medical_page    true to describe the page as a MedicalWebPage
 */
$kd_site = 'https://karmadocs.com';
$kd_abs = function ($p) use ($kd_site) {
    return preg_match('#^https?://#', $p) ? $p : $kd_site . '/' . ltrim($p, '/');
};
$kd_is_404 = ($page_key === '404' || http_response_code() === 404);
$kd_og_image = $kd_abs(isset($og_image) && $og_image ? $og_image : '/assets/gallery/ES6A4927.webp');
$kd_og_type = isset($og_type) ? $og_type : 'website';
$kd_e = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
?>
    <meta property="og:site_name" content="Karma Doctors &amp; Associates">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="<?php echo $kd_e($kd_og_type); ?>">
    <meta property="og:title" content="<?php echo $kd_e($page_title); ?>">
    <meta property="og:description" content="<?php echo $kd_e($meta_desc); ?>">
<?php if (!$kd_is_404 && !empty($canonical_url)): ?>
    <meta property="og:url" content="<?php echo $kd_e($canonical_url); ?>">
<?php endif; ?>
    <meta property="og:image" content="<?php echo $kd_e($kd_og_image); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $kd_e($page_title); ?>">
    <meta name="twitter:description" content="<?php echo $kd_e($meta_desc); ?>">
    <meta name="twitter:image" content="<?php echo $kd_e($kd_og_image); ?>">
<?php
$kd_hours = [[
    '@type'     => 'OpeningHoursSpecification',
    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
    'opens'     => '09:00',
    'closes'    => '17:00',
]];
$kd_specialty = ['Psychiatry'];
$kd_clinic = function ($id, $name, $street, $city, $zip, $lat, $lng) use ($kd_site, $kd_hours, $kd_specialty) {
    return [
        '@type'          => ['MedicalClinic', 'MedicalBusiness'],
        '@id'            => $kd_site . '/#' . $id,
        'name'           => 'Karma Doctors & Associates - ' . $name,
        'url'            => $kd_site . '/',
        'telephone'      => '+1-951-297-8375',
        'faxNumber'      => '+1-951-602-8264',
        'email'          => 'contact@karmadocs.com',
        'image'          => $kd_site . '/assets/gallery/ES6A4927.webp',
        'priceRange'     => '$$',
        'medicalSpecialty' => $kd_specialty,
        'address'        => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $street,
            'addressLocality' => $city,
            'addressRegion'   => 'CA',
            'postalCode'      => $zip,
            'addressCountry'  => 'US',
        ],
        'geo'            => ['@type' => 'GeoCoordinates', 'latitude' => $lat, 'longitude' => $lng],
        'openingHoursSpecification' => $kd_hours,
        'parentOrganization' => ['@id' => $kd_site . '/#organization'],
    ];
};

$kd_graph = [
    [
        '@type'     => 'MedicalOrganization',
        '@id'       => $kd_site . '/#organization',
        'name'      => 'Karma Doctors & Associates',
        'url'       => $kd_site . '/',
        'logo'      => $kd_site . '/assets/cloudinary/Logo-2_bchwgb.webp',
        'telephone' => '+1-951-297-8375',
        'email'     => 'contact@karmadocs.com',
        'medicalSpecialty' => $kd_specialty,
        'founder'   => ['@id' => $kd_site . '/#dr-sunder'],
        'department' => [
            ['@id' => $kd_site . '/#palm-springs'],
            ['@id' => $kd_site . '/#rancho-mirage'],
            ['@id' => $kd_site . '/#twentynine-palms'],
        ],
    ],
    $kd_clinic('palm-springs', 'Palm Springs', '560 S Paseo Dorotea, Suite 4-A', 'Palm Springs', '92264', 33.8142, -116.5024),
    $kd_clinic('rancho-mirage', 'Rancho Mirage', '35400 Bob Hope Dr, Suite 206-A', 'Rancho Mirage', '92270', 33.7913, -116.4053),
    $kd_clinic('twentynine-palms', 'Twentynine Palms', '72724 29 Palms Hwy, Suite 107-A', 'Twentynine Palms', '92277', 34.1358, -116.0782),
    [
        '@type'      => 'Physician',
        '@id'        => $kd_site . '/#dr-sunder',
        'name'       => 'Dr. Keerthy Sunder, MD',
        'description' => 'Double board-certified psychiatrist and medical director of Karma Doctors & Associates, with more than 30 years of clinical experience.',
        'image'      => $kd_site . '/assets/cloudinary/4990c7a6-07b7-48c2-9a5f-cd188d2ad944.webp',
        'medicalSpecialty' => $kd_specialty,
        'url'        => $kd_site . '/about',
        'alumniOf'   => ['@type' => 'EducationalOrganization', 'name' => 'Mayo Clinic'],
        'worksFor'   => ['@id' => $kd_site . '/#organization'],
        'sameAs'     => ['https://www.healthgrades.com/physician/dr-rajagopal-keerthy-sunder-yhxfj'],
    ],
];

if (!$kd_is_404 && !empty($canonical_url)) {
    $kd_name = isset($breadcrumb_name) && $breadcrumb_name !== ''
        ? $breadcrumb_name
        : trim(preg_split('/\s+[|]\s+/', $page_title)[0]);

    $kd_graph[] = [
        '@type'      => !empty($medical_page) ? 'MedicalWebPage' : ($kd_og_type === 'article' ? 'WebPage' : 'WebPage'),
        '@id'        => $canonical_url . '#webpage',
        'url'        => $canonical_url,
        'name'       => $page_title,
        'description' => $meta_desc,
        'isPartOf'   => ['@type' => 'WebSite', '@id' => $kd_site . '/#website', 'url' => $kd_site . '/', 'name' => 'Karma Doctors & Associates'],
        'about'      => ['@id' => $kd_site . '/#organization'],
        'primaryImageOfPage' => $kd_og_image,
        'inLanguage' => 'en-US',
    ];

    if ($canonical_url !== $kd_site . '/') {
        $kd_crumbs = [['Home', $kd_site . '/']];
        if (!empty($breadcrumb_parent)) {
            $kd_crumbs[] = [$breadcrumb_parent[0], $kd_abs($breadcrumb_parent[1])];
        }
        $kd_crumbs[] = [$kd_name, $canonical_url];
        $kd_items = [];
        foreach ($kd_crumbs as $i => $c) {
            $kd_items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]];
        }
        $kd_graph[] = ['@type' => 'BreadcrumbList', '@id' => $canonical_url . '#breadcrumb', 'itemListElement' => $kd_items];
    }

    if (!empty($faqs) && is_array($faqs)) {
        $kd_q = [];
        foreach ($faqs as $f) {
            $kd_q[] = [
                '@type' => 'Question',
                'name'  => strip_tags($f['q']),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(preg_replace('/\s+/', ' ', strip_tags($f['a'])))],
            ];
        }
        $kd_graph[] = ['@type' => 'FAQPage', '@id' => $canonical_url . '#faq', 'mainEntity' => $kd_q];
    }
}

if (!empty($page_schema) && is_array($page_schema)) {
    foreach ($page_schema as $node) {
        $kd_graph[] = $node;
    }
}
?>
    <script type="application/ld+json"><?php echo json_encode(['@context' => 'https://schema.org', '@graph' => $kd_graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
