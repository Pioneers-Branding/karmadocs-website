<?php
/** Complex-case page. Needs $cond_slug; copy and the live switch are in condition-data.php. */
$cond = (require __DIR__ . '/condition-data.php')[$cond_slug];
require_once __DIR__ . '/config.php';
if (!$cond['live']) header('X-Robots-Tag: noindex, nofollow');
$fmt = function ($s) {
    $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
    return preg_replace_callback('/\[\[([a-z0-9-]+)\|([^\]]+)\]\]/', function ($m) {
        return '<a href="' . url($m[1]) . '" class="text-brand-purple font-semibold underline">' . $m[2] . '</a>';
    }, $s);
};
$page_key = $cond_slug;
$page_title = $cond['title'];
$meta_desc = $cond['desc'];
$breadcrumb_name = $cond['name'];
$breadcrumb_parent = ['Conditions', '/conditions'];
$medical_page = true;
$faqs = array_map(function ($f) use ($fmt) { return ['q' => $f[0], 'a' => $fmt($f[1])]; }, $cond['faqs']);
if ($cond_slug !== 'psychiatric-second-opinion') {
    $page_schema = [['@type' => 'MedicalCondition', '@id' => "https://karmadocs.com/$cond_slug#topic", 'name' => $cond['name'], 'description' => $cond['lead']]];
}
require_once __DIR__ . '/header.php';
?>
<main id="main">
    <?php if (!$cond['live']): ?><p style="position:fixed;left:16px;top:120px;z-index:60;background:#fde047;color:#111;font-weight:700;font-size:14px;padding:8px 14px;border-radius:8px">Draft for clinic review. Not on Google.</p><?php endif; ?>
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <nav aria-label="Breadcrumb" class="text-sm text-purple-100 mb-6"><a href="<?php echo url('conditions'); ?>" class="underline">Conditions</a> / <?php echo $cond['name']; ?></nav>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight"><?php echo $cond['h1']; ?></h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed"><?php echo $cond['lead']; ?></p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>
    <?php foreach ($cond['sections'] as $i => $s): ?>
    <section class="py-16 <?php echo $i % 2 ? 'bg-gray-50' : 'bg-white'; ?>">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6"><?php echo $s[0]; ?></h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <?php foreach ($s[1] as $p): if (is_array($p)): ?>
                <ul class="list-disc pl-6 space-y-2"><?php foreach ($p as $li) echo '<li>' . $fmt($li) . '</li>'; ?></ul>
                <?php else: ?>
                <p><?php echo $fmt($p); ?></p>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>
    <?php include __DIR__ . '/../template-parts/care-access.php'; ?>
    <?php include __DIR__ . '/../template-parts/faq-list.php'; ?>
    <?php $related = $cond['related']; include __DIR__ . '/../template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Talk it through with our team'; include __DIR__ . '/../template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
