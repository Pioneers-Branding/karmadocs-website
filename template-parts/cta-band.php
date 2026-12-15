<?php
/**
 * Closing call-to-action band: phone + the existing contact/booking form.
 * Optional: $cta_heading, $cta_text (set before including).
 */
$cta_h = isset($cta_heading) ? $cta_heading : 'Ready to Talk to Someone?';
$cta_t = isset($cta_text) ? $cta_text : 'Call our Palm Springs team or send a request online. We see patients in Palm Springs, Rancho Mirage and Twentynine Palms, and by telehealth.';
?>
<section class="py-16 bg-brand-purple text-white">
    <div class="container mx-auto px-4 max-w-4xl text-center">
        <h2 class="font-sans text-3xl md:text-4xl font-bold mb-4"><?php echo htmlspecialchars($cta_h, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="text-lg text-purple-100 mb-8 leading-relaxed"><?php echo htmlspecialchars($cta_t, ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg">
                <i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375
            </a>
            <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">
                Request an Appointment
            </a>
        </div>
        <p class="text-sm text-purple-100/95 bg-white/10 border border-white/20 rounded-xl px-4 py-3 mt-6 max-w-2xl mx-auto leading-relaxed">
            If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please contact our office to discuss our treatment policies and eligibility criteria.
        </p>
        <p class="text-sm text-purple-200 mt-4">Mon - Fri, 9:00 AM - 5:00 PM. If you are in crisis, call or text 988, or call 911.</p>
    </div>
</section>
