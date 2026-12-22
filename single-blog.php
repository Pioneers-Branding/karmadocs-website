<?php
require_once __DIR__ . '/includes/blog-data.php';

// $slug may already be set by a root-level article stub (e.g. /does-tms-therapy-hurt.php).
// Fall back to the query string so /single-blog.php?slug=... keeps working.
if (!isset($slug) || $slug === '') {
    $slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
}
$post = get_blog_post_by_slug($slug);

// Unknown or missing slug: send a real 404 rather than silently showing another article.
if ($post === null) {
    http_response_code(404);
    $page_key = 'single-blog';
    $page_title = 'Article Not Found | Karma Doctors Blog';
    $meta_desc = 'The article you are looking for could not be found.';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="bg-gray-50 py-32">
        <div class="container mx-auto px-4 text-center max-w-xl">
            <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-purple/10 text-brand-purple mb-6">
                <i class="fas fa-file-circle-question text-2xl"></i>
            </span>
            <h1 class="font-sans text-3xl md:text-4xl font-bold text-gray-900 mb-4">Article Not Found</h1>
            <p class="text-gray-500 mb-10">
                That article may have been moved or renamed. Browse our latest mental health articles instead.
            </p>
            <a href="<?php echo url('blog'); ?>" class="inline-flex items-center justify-center bg-brand-purple hover:bg-brand-purpleLight text-white px-8 py-3.5 rounded-full font-bold uppercase text-xs tracking-wider transition-all shadow-md">
                <i class="fas fa-arrow-left mr-2"></i> Back to All Articles
            </a>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$related = get_related_blog_posts($post['slug'], 3);

/**
 * Q&A pairs from an FAQ written inside the article body (Rank Math FAQ block,
 * or a "Frequently Asked Questions" heading followed by question headings or
 * <p><strong>Question?</strong><br>Answer</p>). Text is taken as shown on the page.
 */
function kd_content_faqs($html) {
    if (stripos($html, 'rank-math-question') === false && !preg_match('/<h[2-4][^>]*>[^<]*(Frequently Asked|FAQ)/i', $html)) {
        return [];
    }
    $prev = libxml_use_internal_errors(true);
    $doc = new DOMDocument();
    $doc->loadHTML('<?xml encoding="utf-8"?><div>' . $html . '</div>');
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $xp = new DOMXPath($doc);
    $txt = function ($n) { return trim(preg_replace('/\s+/u', ' ', $n->textContent)); };
    $out = [];
    foreach ($xp->query('//*[contains(concat(" ", normalize-space(@class), " "), " rank-math-list-item ")]') as $it) {
        $q = $xp->query('.//*[contains(@class, "rank-math-question")]', $it)->item(0);
        $a = $xp->query('.//*[contains(@class, "rank-math-answer")]', $it)->item(0);
        if ($q && $a) { $out[] = [$txt($q), $txt($a)]; }
    }
    if (!$out) {
        $head = null;
        foreach ($xp->query('//h2|//h3') as $h) {
            if (preg_match('/Frequently Asked|FAQ/i', $h->textContent)) { $head = $h; break; }
        }
        if ($head) {
            $stop = (int) substr($head->nodeName, 1);
            $cur = -1;
            $walk = function ($n) use (&$walk, &$out, &$cur, $txt, $stop) {
                for (; $n; $n = $n->nextSibling) {
                    if (!($n instanceof DOMElement)) { continue; }
                    $tag = $n->nodeName;
                    if (preg_match('/^h([1-6])$/', $tag, $m)) {
                        if ((int) $m[1] <= $stop) { return false; }
                        $out[] = [$txt($n), '']; $cur = count($out) - 1;
                    } elseif ($tag === 'div' || $tag === 'section') {
                        if ($walk($n->firstChild) === false) { return false; }
                    } elseif ($tag === 'p' && $n->firstChild instanceof DOMElement && $n->firstChild->nodeName === 'strong' && substr($txt($n->firstChild), -1) === '?') {
                        $q = $txt($n->firstChild);
                        $out[] = [$q, trim(substr($txt($n), strlen($q)))]; $cur = -1;
                    } elseif ($cur >= 0 && $txt($n) !== '') {
                        $out[$cur][1] = trim($out[$cur][1] . ' ' . $txt($n));
                    }
                }
                return true;
            };
            $walk($head->nextSibling);
        }
    }
    return array_values(array_filter($out, function ($qa) { return substr($qa[0], -1) === '?' && $qa[1] !== ''; }));
}

$page_key = 'single-blog';
$page_title = !empty($post['meta_title']) ? $post['meta_title'] : $post['title'] . ' | Karma Doctors Blog';
$meta_desc = !empty($post['meta_desc']) ? $post['meta_desc'] : $post['excerpt'];
$canonical_url = 'https://karmadocs.com/' . $post['slug'];
$og_type = 'article';
$og_image = $post['image'];
$breadcrumb_parent = ['Blog', '/blog'];
$breadcrumb_name = $post['title'];
$faqs = !empty($post['faqs']) ? $post['faqs'] : [];
$page_schema = [[
    '@type'            => 'BlogPosting',
    '@id'              => $canonical_url . '#article',
    'headline'         => $post['title'],
    'description'      => $meta_desc,
    'image'            => 'https://karmadocs.com' . $post['image'],
    'datePublished'    => $post['date_iso'],
    'dateModified'     => !empty($post['modified_iso']) ? $post['modified_iso'] : $post['date_iso'],
    'author'           => ['@id' => 'https://karmadocs.com/#organization'],
    'reviewedBy'       => [
        '@type'           => 'Person',
        'name'            => 'Dr. Keerthy Sunder',
        'honorificSuffix' => 'MD',
        'jobTitle'        => 'Double Board-Certified Psychiatrist',
        'url'             => 'https://karmadocs.com/about',
    ],
    'publisher'        => ['@id' => 'https://karmadocs.com/#organization'],
    'mainEntityOfPage' => ['@id' => $canonical_url . '#webpage'],
    'inLanguage'       => 'en-US',
]];
if (empty($faqs) && strpos($post['content'], '"FAQPage"') === false) {
    $kd_body_faqs = kd_content_faqs($post['content']);
    if (count($kd_body_faqs) >= 2) {
        $page_schema[] = [
            '@type'      => 'FAQPage',
            '@id'        => $canonical_url . '#faq',
            'mainEntity' => array_map(function ($qa) {
                return ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]];
            }, $kd_body_faqs),
        ];
    }
}
if (!empty($post['review_pending'])) {
    unset($page_schema[0]['reviewedBy']);
}
$kd_updated = date('M j, Y', strtotime(!empty($post['modified_iso']) ? $post['modified_iso'] : $post['date_iso']));

require_once __DIR__ . '/includes/header.php';
?>

<!-- Single Post Hero -->
<section class="relative h-[50vh] min-h-[400px] flex items-end pb-12">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="<?php echo url($post['image']); ?>" alt="<?php echo htmlspecialchars(!empty($post['image_alt']) ? $post['image_alt'] : $post['title']); ?>" decoding="async" fetchpriority="high" class="w-full h-full object-cover">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 text-white">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Category -->
            <span class="inline-block py-1 px-4 rounded-full bg-brand-orange text-white text-xs font-bold uppercase tracking-widest mb-4 shadow-sm">
                <?php echo htmlspecialchars($post['category']); ?>
            </span>

            <!-- Title -->
            <h1 class="text-3xl md:text-5xl font-bold font-sans mb-4 leading-tight drop-shadow-md">
                <?php echo htmlspecialchars($post['title']); ?>
            </h1>

            <!-- Byline -->
            <p class="text-sm md:text-base font-medium text-gray-200 leading-relaxed">
                <i class="far fa-user mr-1 text-brand-orange"></i>
                Written by <?php echo htmlspecialchars($post['author']); ?>
                <span class="mx-1">&middot;</span>
                <?php if (empty($post['review_pending'])): ?>
                Medically reviewed by <a href="<?php echo url('about'); ?>" class="text-white underline">Dr. Keerthy Sunder, MD</a>
                <span class="mx-1">&middot;</span>
                <?php endif; ?>
                <i class="far fa-calendar-alt mr-1 text-brand-orange"></i>
                Updated <time datetime="<?php echo htmlspecialchars(!empty($post['modified_iso']) ? $post['modified_iso'] : $post['date_iso']); ?>"><?php echo $kd_updated; ?></time>
            </p>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="bg-gray-50 py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl p-8 md:p-12">
            <!-- Post Content -->
            <div class="prose prose-lg prose-purple max-w-none font-sans text-gray-700 leading-relaxed">
                <?php echo $post['content']; ?>
            </div>

            <!-- Tags -->
            <?php if (!empty($post['tags'])): ?>
                <div class="mt-12 pt-8 border-t border-gray-100">
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($post['tags'] as $tag): ?>
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full">
                                #<?php echo htmlspecialchars($tag); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($faqs)) { include __DIR__ . '/template-parts/faq-list.php'; } ?>

        <!-- Related Articles -->
        <?php if (!empty($related)): ?>
            <?php 
                $related_heading = !empty($post['related_heading']) ? $post['related_heading'] : $post['category'];
            ?>
            <div class="max-w-5xl mx-auto mt-20">
                <h2 class="font-sans text-2xl font-bold text-gray-900 mb-8 text-center">
                    More in <span class="text-brand-purple"><?php echo htmlspecialchars($related_heading); ?></span>
                </h2>
                <div class="grid gap-6 md:grid-cols-3">
                    <?php foreach ($related as $rel): ?>
                        <a href="<?php echo url($rel['slug']); ?>"
                           class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-gray-100 flex flex-col">
                            <div class="h-40 overflow-hidden">
                                <img src="<?php echo url($rel['image']); ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>"
                                     loading="lazy" decoding="async"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </div>
                            <div class="p-5 flex flex-col flex-grow">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-2"><?php echo htmlspecialchars($rel['date']); ?></p>
                                <h3 class="font-sans font-bold text-gray-900 leading-snug group-hover:text-brand-purple transition-colors line-clamp-3">
                                    <?php echo htmlspecialchars($rel['title']); ?>
                                </h3>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Back to Blog Button -->
        <div class="max-w-3xl mx-auto mt-12 text-center">
            <a href="<?php echo url('blog'); ?>" class="inline-flex items-center justify-center bg-brand-purple hover:bg-brand-purpleLight text-white px-8 py-3.5 rounded-full font-bold uppercase text-xs tracking-wider transition-all shadow-md">
                <i class="fas fa-arrow-left mr-2"></i> Back to All Articles
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
