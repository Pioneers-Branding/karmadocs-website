<?php
/**
 * Renders $faqs (the same array header.php turns into FAQPage schema).
 * Optional: $faq_heading.
 */
if (!empty($faqs)):
?>
<section class="py-16 bg-gray-50" id="faq">
    <div class="container mx-auto px-4 max-w-3xl">
        <h2 class="font-sans text-3xl md:text-4xl font-bold text-gray-900 mb-8 text-center"><?php echo htmlspecialchars(isset($faq_heading) ? $faq_heading : 'Frequently Asked Questions', ENT_QUOTES, 'UTF-8'); ?></h2>
        <div class="space-y-4">
            <?php foreach ($faqs as $f): ?>
            <details class="group bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                <summary class="flex justify-between items-center gap-4 cursor-pointer list-none font-bold text-gray-900 [&::-webkit-details-marker]:hidden">
                    <h3 class="text-base md:text-lg font-bold"><?php echo $f['q']; ?></h3>
                    <i class="fas fa-chevron-down text-brand-purple transition-transform group-open:rotate-180"></i>
                </summary>
                <div class="faq-answer mt-3 text-gray-600 leading-relaxed"><?php echo $f['a']; ?></div>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
