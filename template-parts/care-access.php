<?php
/** Where and how to be seen, for condition pages: offices, video, insurance, Inland towns and any live complex-case pages. */
$ca_link = 'class="text-brand-purple font-semibold underline"';
$ca_towns = ['temecula' => 'Temecula', 'murrieta' => 'Murrieta', 'menifee' => 'Menifee', 'hemet' => 'Hemet', 'redlands' => 'Redlands', 'riverside' => 'Riverside', 'moreno-valley' => 'Moreno Valley', 'san-bernardino' => 'San Bernardino'];
$ca_more = array_filter(require __DIR__ . '/../includes/condition-data.php', function ($c) { return $c['live']; });
unset($ca_more[$page_key]);
?>
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-3xl">
        <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Where and how you can be seen</h2>
        <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
            <p><strong>In person:</strong> our offices are in <a href="<?php echo url('psychiatrist-near-palm-springs'); ?>" <?php echo $ca_link; ?>>Palm Springs</a>, <a href="<?php echo url('psychiatrist-near-rancho-mirage'); ?>" <?php echo $ca_link; ?>>Rancho Mirage</a> and <a href="<?php echo url('psychiatrist-near-twentynine-palms'); ?>" <?php echo $ca_link; ?>>Twentynine Palms</a>.</p>
            <p><strong>By video:</strong> <a href="<?php echo url('telehealth-psychiatry'); ?>" <?php echo $ca_link; ?>>video visits</a> are available across California within 48 hours, subject to clinician availability and eligibility. We see people by video from <?php $ca_l = []; foreach ($ca_towns as $s => $n) $ca_l[] = '<a href="' . url("psychiatrist-near-$s") . "\" $ca_link>$n</a>"; $ca_last = array_pop($ca_l); echo implode(', ', $ca_l) . ' and ' . $ca_last; ?>. We do not have offices in those cities.</p>
            <p><strong>Insurance:</strong> we accept most PPO plans, IEHP, Medicare and TRICARE, and check your benefits before the first visit. See <a href="<?php echo url('insurance-rates'); ?>" <?php echo $ca_link; ?>>insurance and rates</a>.</p>
            <?php if ($ca_more): ?><p><strong>More complex cases:</strong> <?php echo implode(', ', array_map(function ($s, $c) use ($ca_link) { return '<a href="' . url($s) . "\" $ca_link>{$c['name']}</a>"; }, array_keys($ca_more), $ca_more)); ?>.</p><?php endif; ?>
        </div>
    </div>
</section>
