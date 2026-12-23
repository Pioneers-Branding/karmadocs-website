<?php
/**
 * Consultation & Benefits Review modal popup.
 * Excluded on booking/intake/thank-you/error pages.
 */
$kd_popup_skip = isset($page_key) && in_array($page_key, [
    'contact',
    'thank-you',
    'client-forms',
    '404',
    'karma-psychiatric-and-medicine-management',
], true);

if (!$kd_popup_skip):
?>
<div id="kd-consult-popup" class="kd-popup-backdrop" role="dialog" aria-modal="true" aria-labelledby="kd-popup-title" aria-hidden="true" hidden>
    <div class="kd-popup-dialog">
        <div class="kd-popup-header">
            <button type="button" class="kd-popup-close" id="kd-popup-close" aria-label="Close popup">
                <span aria-hidden="true">&times;</span>
            </button>
            <p class="kd-popup-eyebrow">Free Consultation &amp; Benefits Review</p>
            <h2 id="kd-popup-title" class="kd-popup-title">
                Ready for <span class="kd-popup-accent">next steps</span> in your care?
            </h2>
        </div>

        <div class="kd-popup-body">
            <p class="kd-popup-copy">
                Speak with our Palm Springs, Rancho Mirage, or Twentynine Palms team for psychiatric care, Major Depressive Disorder (MDD) &amp; TMS consultations, or insurance benefits checks.
            </p>

            <div class="kd-popup-actions">
                <a href="<?php echo url('contact'); ?>" class="kd-popup-btn kd-popup-btn-primary">
                    Book Consultation <span aria-hidden="true">&rarr;</span>
                </a>
                <a href="<?php echo url('insurance-rates'); ?>" class="kd-popup-btn kd-popup-btn-secondary">
                    Check Your Benefits <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <p class="kd-popup-meta">
                Mon&ndash;Fri 9 AM &ndash; 5 PM &middot;
                <a href="tel:+19512978375">(951) 297-8375</a> &middot;
                California Telehealth Available
            </p>

            <p class="kd-popup-policy">
                If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please contact our office to discuss our treatment policies and eligibility criteria.
            </p>
        </div>
    </div>
</div>
<?php endif; ?>
