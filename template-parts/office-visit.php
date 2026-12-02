<?php
/**
 * Office details, the team, care offered and local FAQs for a city page.
 * Set before including:
 *   $ov_office  'palm-springs' | 'rancho-mirage' | 'twentynine-palms'
 *   $ov_heading section H2
 *   $ov_intro   one or two paragraphs of page-specific HTML
 *   $ov_faqs    [['q' => ..., 'a' => ...], ...] (HTML allowed in 'a')
 */
$ov_offices = [
    'palm-springs'     => ['Palm Springs', '560 S. Paseo Dorotea, Suite 4-A', 'Palm Springs, CA 92264'],
    'rancho-mirage'    => ['Rancho Mirage', '35400 Bob Hope Dr., Suite 206-A', 'Rancho Mirage, CA 92270'],
    'twentynine-palms' => ['Twentynine Palms', '72724 29 Palms Hwy., Suite 107-A', 'Twentynine Palms, CA 92277'],
];
$ov_o = $ov_offices[$ov_office];
$ov_map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Karma Doctors & Associates, ' . $ov_o[1] . ', ' . $ov_o[2]);
$ov_care = [
    ['psychiatric-evaluation', 'Psychiatric evaluation'], ['medication-management', 'Medication management'],
    ['tms', 'TMS therapy'], ['tms-for-ocd', 'TMS for OCD'], ['therapy', 'Therapy and counseling'],
    ['telehealth-psychiatry', 'Telehealth visits'], ['conditions', 'All conditions we treat'], ['treatments', 'All treatments'],
];
?>
<section class="py-16 bg-white" id="office">
    <div class="container mx-auto px-4 max-w-5xl">
        <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6"><?php echo htmlspecialchars($ov_heading, ENT_QUOTES, 'UTF-8'); ?></h2>
        <div class="space-y-5 text-gray-700 text-lg leading-relaxed mb-10"><?php echo $ov_intro; ?></div>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-map-marker-alt text-brand-purple mr-2"></i>Our <?php echo $ov_o[0]; ?> office</h3>
                <p class="text-gray-700 leading-relaxed mb-3">Karma Doctors &amp; Associates<br><?php echo $ov_o[1]; ?><br><?php echo $ov_o[2]; ?></p>
                <ul class="space-y-2 text-gray-700">
                    <li><i class="fas fa-phone-alt text-brand-purple mr-2"></i><a href="tel:+19512978375" class="font-semibold text-brand-purple">(951) 297-8375</a></li>
                    <li><i class="fas fa-fax text-brand-purple mr-2"></i>Fax (951) 602-8264</li>
                    <li><i class="fas fa-clock text-brand-purple mr-2"></i>Monday to Friday, 9:00 AM to 5:00 PM</li>
                    <li><i class="fas fa-comment-dots text-brand-purple mr-2"></i>Secure <a href="<?php echo url('telehealth-psychiatry'); ?>" class="text-brand-purple font-semibold">telehealth</a> anywhere in California</li>
                    <li><i class="fas fa-car text-brand-purple mr-2"></i><a href="<?php echo htmlspecialchars($ov_map, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="text-brand-purple font-semibold">Get directions</a></li>
                </ul>
            </div>
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Who you will see</h3>
                <p class="text-gray-700 leading-relaxed mb-3">Our practice is led by medical director Dr. Keerthy Sunder, MD, a double board-certified psychiatrist. The care team includes:</p>
                <ul class="list-disc pl-6 space-y-1 text-gray-700">
                    <li>Psychiatrists Lyle Forehand, M.D., Benjamin Vanderschelden, M.D. and Yucui Chen, M.D.</li>
                    <li>Physician assistants and a board-certified psychiatric nurse practitioner for medication management</li>
                    <li>Licensed marriage and family therapists Bethany Minick and Raymond Chung for talk therapy</li>
                </ul>
                <p class="text-gray-700 leading-relaxed mt-3">If you want a particular clinician, tell us when you call. <a href="<?php echo url('about'); ?>#team" class="text-brand-purple font-semibold">Meet the whole team</a>.</p>
            </div>
        </div>
        <div class="mt-10">
            <h3 class="font-sans text-xl font-bold text-gray-900 mb-4">Care available to you</h3>
            <div class="flex flex-wrap gap-3">
                <?php foreach ($ov_care as $c): ?>
                <a href="<?php echo url($c[0]); ?>" class="px-5 py-2.5 rounded-full border border-gray-200 text-gray-700 font-semibold text-sm hover:border-brand-purple hover:text-brand-purple transition-colors"><?php echo $c[1]; ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php if (!empty($ov_faqs)): ?>
        <div class="mt-10 space-y-4">
            <?php foreach ($ov_faqs as $f): ?>
            <details class="group bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <summary class="flex justify-between items-center gap-4 cursor-pointer list-none font-bold text-gray-900 [&::-webkit-details-marker]:hidden">
                    <h3 class="text-base md:text-lg font-bold"><?php echo $f['q']; ?></h3>
                    <i class="fas fa-chevron-down text-brand-purple transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="mt-3 text-gray-600 leading-relaxed"><?php echo $f['a']; ?></div>
            </details>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="mt-10 flex flex-col sm:flex-row gap-4">
            <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
            <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-purple text-white font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
        </div>
    </div>
</section>
