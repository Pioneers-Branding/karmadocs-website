<?php
/**
 * Town page. Needs $town_slug; copy and distances live in town-data.php.
 * We only have the three offices below, so a town page must never suggest otherwise.
 */
$towns = require __DIR__ . '/town-data.php';
$t = $towns[$town_slug];
$offices = [
    'ps' => ['Palm Springs', '560 S. Paseo Dorotea, Suite 4-A, Palm Springs, CA 92264', 'psychiatrist-near-palm-springs'],
    'rm' => ['Rancho Mirage', '35400 Bob Hope Dr., Suite 206-A, Rancho Mirage, CA 92270', 'psychiatrist-near-rancho-mirage'],
    'tp' => ['Twentynine Palms', '72724 29 Palms Hwy., Suite 107-A, Twentynine Palms, CA 92277', 'psychiatrist-near-twentynine-palms'],
];
$name = $t['name'];
$has_office = isset($t['office']);
$nearest = $offices[$t['dist'][0][0]][0];
$near_word = $has_office ? 'in' : 'near';

require_once __DIR__ . '/config.php';
$town_link = function ($s) {
    return preg_replace_callback('/\[\[([a-z0-9-]+)\|([^\]]+)\]\]/', function ($m) {
        return '<a href="' . url($m[1]) . '" class="text-brand-purple font-semibold underline">' . $m[2] . '</a>';
    }, $s);
};

$page_key = 'location';
$page_title = $has_office ? "Psychiatrist in $name, CA | Karma Doctors" : "Psychiatrist Near $name, CA" . (strlen($name) > 16 ? '' : ' | Karma Doctors');
$meta_desc = $has_office
    ? "Psychiatry office in $name, CA: evaluations, medication management, therapy and TMS. Most PPO, IEHP, Medicare and TRICARE plans. Call (951) 297-8375."
    : "Psychiatric care for $name, CA by secure video, with our nearest office in $nearest. PPO, IEHP, Medicare, TRICARE. (951) 297-8375.";
$breadcrumb_name = $name;
$breadcrumb_parent = ['Areas We Serve', '/areas-we-serve'];
$medical_page = true;
$faqs = array_map(function ($f) { return ['q' => $f[0], 'a' => $f[1]]; }, $t['faqs']);
require_once __DIR__ . '/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <nav aria-label="Breadcrumb" class="text-sm text-purple-100 mb-6"><a href="<?php echo url('areas-we-serve'); ?>" class="underline">Areas we serve</a> / <?php echo $name; ?></nav>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Psychiatrist <?php echo $near_word . ' ' . $name; ?>, CA</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed"><?php echo $t['lead']; ?></p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
            <p class="mt-6 text-base text-purple-100">Video visits within 48 hours, subject to clinician availability and eligibility.</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6"><?php echo $t['heading']; ?></h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <?php foreach ($t['paras'] as $p): ?>
                <p><?php echo $town_link($p); ?></p>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4"><?php echo $has_office ? "Getting to our $name office" : "Our offices and how far they are from $name"; ?></h2>
            <?php if (!$has_office): ?>
            <p class="text-gray-700 text-lg leading-relaxed mb-6"><strong>We do not have an office in <?php echo $name; ?>.</strong> The nearest is <?php echo $nearest; ?>.</p>
            <?php endif; ?>
            <div class="space-y-4">
                <?php foreach ($t['dist'] as $d): $o = $offices[$d[0]]; ?>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-2"><?php echo $d[0] === ($t['office'] ?? '') ? $o[0] : '<a href="' . url($o[2]) . '" class="text-brand-purple underline">' . $o[0] . '</a>'; ?></h3>
                    <p class="text-gray-700 leading-relaxed"><?php echo $o[1]; ?><?php if ($d[1]): ?><br>About <?php echo $d[1]; ?> miles from <?php echo $name; ?>, roughly <?php echo $d[2]; ?> without traffic<?php endif; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <p class="text-gray-700 text-lg leading-relaxed mt-6"><?php echo $t['route']; ?></p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Video or office visit?</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medication follow-ups and therapy can often be by <a href="<?php echo url('telehealth-psychiatry'); ?>" class="text-brand-purple font-semibold underline">secure video</a> while you are in California. Your first visit can be by video too, within 48 hours. That depends on clinician availability and whether video care is right for you, so please call to check. <a href="<?php echo url('tms'); ?>" class="text-brand-purple font-semibold underline">TMS</a>, brain mapping and some prescriptions need an office visit.</p>
                <p><strong>Insurance:</strong> we accept most <a href="<?php echo url('ppo-psychiatrist'); ?>" class="text-brand-purple font-semibold underline">PPO plans</a>, <a href="<?php echo url('iehp-psychiatrist'); ?>" class="text-brand-purple font-semibold underline">IEHP</a>, <a href="<?php echo url('medicare-psychiatrist'); ?>" class="text-brand-purple font-semibold underline">Medicare</a> and <a href="<?php echo url('tricare-psychiatrist'); ?>" class="text-brand-purple font-semibold underline">TRICARE</a>. We check your benefits before your first visit.</p>
            </div>
        </div>
    </section>

    <?php $faq_heading = "Questions from $name"; include __DIR__ . '/../template-parts/faq-list.php'; ?>
    <?php
    $related_heading = 'What we can help with';
    $related = [['depression', 'Depression'], ['treatment-resistant-depression', 'Depression that has not improved'], ['anxiety', 'Anxiety and panic'], ['ptsd', 'PTSD'], ['adhd', 'Adult ADHD'], ['bipolar', 'Bipolar disorder'], ['trauma-therapy', 'Trauma therapy']];
    foreach (require __DIR__ . '/condition-data.php' as $cond_slug => $cond) if ($cond['live']) $related[] = [$cond_slug, $cond['name']];
    $related[] = ['conditions', 'All conditions'];
    include __DIR__ . '/../template-parts/related-links.php';
    $related_heading = "Near $name";
    $related = array_map(function ($s) use ($towns) { return ["psychiatrist-near-$s", $towns[$s]['name']]; }, $t['near']);
    $related[] = ['areas-we-serve', 'All areas'];
    include __DIR__ . '/../template-parts/related-links.php';
    $cta_heading = $has_office ? "Book a visit in $name" : "Book a visit from $name";
    $cta_text = 'Call Monday to Friday, 9 to 5, or send a request online. Have your insurance card ready and we will check your benefits.';
    include __DIR__ . '/../template-parts/cta-band.php';
    ?>
</main>
<?php require_once __DIR__ . '/footer.php'; ?>
