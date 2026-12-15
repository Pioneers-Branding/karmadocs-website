<?php
$page_key = 'tms-quiz';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     HERO / QUIZ SECTION
============================================================ -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-brand-purple via-[#4a2460] to-brand-dark pt-32 pb-16">

    <!-- Decorative Background Blobs -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-brand-orange/10 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-32 -right-32 w-[600px] h-[600px] bg-brand-purpleLight/20 rounded-full blur-3xl animate-pulse" style="animation-delay:1.5s"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-white/[0.02] rounded-full border border-white/10"></div>
    </div>

    <!-- Container -->
    <div class="relative z-10 max-w-3xl w-full mx-auto px-4" data-aos="fade-up" data-aos-duration="700">

        <div class="text-center mb-8">
            <span class="inline-block text-xs font-bold uppercase tracking-widest text-brand-orange mb-3">Assessment</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold leading-tight mb-4 text-white">
                TMS Treatment &ndash; Patient Pre-Screening
            </h1>
            <p class="text-lg md:text-xl text-white/80 font-light leading-relaxed">
                Please answer a few questions to help our team understand whether TMS treatment may be an option for you.
            </p>
        </div>

        <p class="priority-commitment" style="display:flex;align-items:flex-start;gap:10px;margin:0 0 20px;padding:12px 16px;font-size:0.95rem;line-height:1.55;color:#fff;background:rgba(255,255,255,0.1);border-left:3px solid #F48F12;border-radius:10px;text-align:left;"><span aria-hidden="true" style="flex-shrink:0;color:#F48F12;font-weight:700;">&#10003;</span><span>Getting you an appointment on priority is our commitment, and detailed follow-ups with our doctors are an integral part of your care journey with us.</span></p>
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl p-4 md:p-6 text-white">
            <iframe src="https://api.leadconnectorhq.com/widget/survey/kvUSP2yeaUszFuJICuHs" style="border:none;width:100%;min-height:600px;" scrolling="no" id="kvUSP2yeaUszFuJICuHs" title="survey"></iframe>
        </div>

        <p class="mt-6 px-4 py-3 text-sm leading-relaxed text-white/80 bg-white/5 border border-white/15 rounded-xl text-left">
            <strong class="text-white">Disclaimer:</strong> This questionnaire is for preliminary screening only. It does not provide a diagnosis or confirm eligibility for TMS treatment. A qualified healthcare professional will review your medical history and determine whether TMS is appropriate for you.
        </p>
        <p class="mt-3 px-4 py-3 text-sm leading-relaxed text-white/90 bg-white/10 border border-white/20 rounded-xl text-left">
            If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please <a href="<?php echo url('contact'); ?>" class="underline font-semibold text-brand-orange hover:text-white">contact our office</a> to discuss our treatment policies and eligibility criteria.
        </p>

        <p class="text-center text-white/40 text-xs mt-6 tracking-wide">
            <i class="fas fa-lock mr-1"></i> Your information is private and protected under HIPAA guidelines.
        </p>
    </div>
</section>

<script src="https://link.msgsndr.com/js/form_embed.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>