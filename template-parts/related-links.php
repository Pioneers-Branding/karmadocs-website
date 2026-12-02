<?php
/** Pill list of related pages. Set $related = [['path', 'Descriptive anchor'], ...] before including. */
if (!empty($related)):
?>
<section class="py-12 bg-white border-t border-gray-100">
    <div class="container mx-auto px-4 max-w-5xl text-center">
        <h2 class="font-sans text-2xl font-bold text-gray-900 mb-6"><?php echo htmlspecialchars(isset($related_heading) ? $related_heading : 'Related Care at Karma Doctors', ENT_QUOTES, 'UTF-8'); ?></h2>
        <div class="flex flex-wrap justify-center gap-3">
            <?php foreach ($related as $r): ?>
            <a href="<?php echo url($r[0]); ?>" class="px-5 py-2.5 rounded-full border border-gray-200 text-gray-700 font-semibold text-sm hover:border-brand-purple hover:text-brand-purple transition-colors"><?php echo htmlspecialchars($r[1], ENT_QUOTES, 'UTF-8'); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
