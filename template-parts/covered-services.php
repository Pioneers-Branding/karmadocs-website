<?php
/**
 * "Services covered" block for insurance pages: three commonly covered services,
 * then a call-to-action to check coverage for anything else.
 * Required: $covered_plan (plan name as shown to patients, e.g. 'Aetna').
 */
$cs_plan = htmlspecialchars(isset($covered_plan) ? $covered_plan : 'Your Insurance', ENT_QUOTES, 'UTF-8');
$cs_services = [
    ['psychiatric-evaluation', 'fa-clipboard-list', 'Psychiatric Evaluation', 'A full assessment with a psychiatric clinician to understand your symptoms, make a diagnosis and plan your care.'],
    ['medication-management', 'fa-pills', 'Medication Management', 'Follow-up visits to start, adjust and monitor psychiatric medication, in the office or by telehealth.'],
    ['tms', 'fa-brain', 'TMS Therapy', 'FDA-cleared treatment for depression that has not improved with medication. Usually needs prior authorization first.'],
];
?>
<section class="py-16 bg-purple-50">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">Services Covered With Your <?php echo $cs_plan; ?> Plan</h2>
            <p class="text-gray-600 text-lg leading-relaxed">These services are commonly covered by <?php echo $cs_plan; ?> plans when medically necessary. Your exact benefits depend on your plan, and we confirm them before your visit.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <?php foreach ($cs_services as $s) { ?>
            <a href="<?php echo url($s[0]); ?>" class="flex flex-col bg-white rounded-2xl p-8 shadow-sm hover:shadow-md transition-shadow">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-brand-purple/10 text-brand-purple text-xl mb-4"><i class="fas <?php echo $s[1]; ?>"></i></span>
                <span class="font-sans text-xl font-bold text-gray-900 mb-2"><?php echo $s[2]; ?></span>
                <span class="text-gray-600 leading-relaxed mb-4"><?php echo $s[3]; ?></span>
                <span class="mt-auto text-sm font-semibold text-brand-purple">Learn more <i class="fas fa-arrow-right ml-1"></i></span>
            </a>
            <?php } ?>
        </div>
        <div class="mt-10 bg-white rounded-2xl p-8 border-2 border-brand-purple text-center">
            <h3 class="font-sans text-2xl font-bold text-gray-900 mb-2"><i class="fas fa-info-circle text-brand-orange mr-2"></i>Need a Different Service?</h3>
            <p class="text-gray-600 text-lg leading-relaxed max-w-2xl mx-auto mb-6">If you need any other service, please contact our office to check your coverage. Our team will confirm what your <?php echo $cs_plan; ?> plan covers before you book.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-purple hover:bg-brand-purpleLight text-white font-bold tracking-wide transition-colors shadow-lg">Check My Coverage</a>
            </div>
        </div>
    </div>
</section>
