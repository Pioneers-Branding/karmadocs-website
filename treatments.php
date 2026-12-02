<?php
$page_key = 'treatments';
$page_title = 'Psychiatry Treatments in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Psychiatric evaluation, medication management, TMS therapy, CBT, trauma therapy, pharmacogenomic testing and telehealth in Palm Springs. Call (951) 297-8375.';
$breadcrumb_name = 'Treatments';
$medical_page = true;
$faqs = [
    ['q' => 'Where do I start?', 'a' => 'With a psychiatric evaluation. If you only want therapy, tell us when you call and we will book you with a therapist.'],
    ['q' => 'Does insurance cover these treatments?', 'a' => 'Most plans cover psychiatric evaluation, medication management and therapy. TMS for depression is covered by most major plans after medication trials, with pre-authorization. We accept Medicare, Tricare, TriWest and many commercial plans.'],
    ['q' => 'Can I combine TMS with medication and therapy?', 'a' => 'Yes. Most TMS patients keep their medication and therapy during a course. Do not stop any medication on your own; talk with your prescriber first.'],
    ['q' => 'Do you offer telehealth?', 'a' => 'Yes. Many evaluations, medication follow-ups and therapy sessions can be done by secure video. TMS sessions are in person.'],
];
$page_schema = [json_decode('{"@type": "ItemList", "@id": "https://karmadocs.com/treatments#list", "name": "Treatments", "itemListElement": [{"@type": "ListItem", "position": 1, "url": "https://karmadocs.com/psychiatric-evaluation", "name": "Psychiatric Evaluation"}, {"@type": "ListItem", "position": 2, "url": "https://karmadocs.com/medication-management", "name": "Medication Management"}, {"@type": "ListItem", "position": 3, "url": "https://karmadocs.com/pharmacogenomic-testing", "name": "Pharmacogenomic Testing"}, {"@type": "ListItem", "position": 4, "url": "https://karmadocs.com/telehealth-psychiatry", "name": "Telehealth Psychiatry"}, {"@type": "ListItem", "position": 5, "url": "https://karmadocs.com/tms", "name": "TMS Therapy for Depression"}, {"@type": "ListItem", "position": 6, "url": "https://karmadocs.com/tms-for-ocd", "name": "TMS for OCD"}, {"@type": "ListItem", "position": 7, "url": "https://karmadocs.com/tms-for-anxiety", "name": "TMS for Anxiety"}, {"@type": "ListItem", "position": 8, "url": "https://karmadocs.com/tms-vs-antidepressants", "name": "TMS vs Antidepressants"}, {"@type": "ListItem", "position": 9, "url": "https://karmadocs.com/therapy", "name": "Therapy and Counseling"}, {"@type": "ListItem", "position": 10, "url": "https://karmadocs.com/cognitive-behavioral-therapy", "name": "Cognitive Behavioral Therapy (CBT)"}, {"@type": "ListItem", "position": 11, "url": "https://karmadocs.com/trauma-therapy", "name": "Trauma Therapy"}]}', true)];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Treatments</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Our Treatments and Services</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">From your first evaluation to medication, therapy and FDA-cleared TMS, every treatment we offer is listed here with a short note on who it is for.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">Evaluation and Medication</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-8">Most care starts with a full evaluation and, for many people, carefully managed medication.</p>
            <div class="grid md:grid-cols-2 gap-6">
                <a href="<?php echo url('psychiatric-evaluation'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-clipboard-list text-brand-purple mr-2"></i>Psychiatric Evaluation</h3>
                    <p class="text-gray-700 leading-relaxed">Your first visit: a full review of symptoms, history and past treatment, ending with a clear plan.</p>
                </a>
                <a href="<?php echo url('medication-management'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-pills text-brand-purple mr-2"></i>Medication Management</h3>
                    <p class="text-gray-700 leading-relaxed">Starting, adjusting and monitoring psychiatric medication, aiming for the lowest effective dose.</p>
                </a>
                <a href="<?php echo url('pharmacogenomic-testing'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-flask text-brand-purple mr-2"></i>Pharmacogenomic Testing</h3>
                    <p class="text-gray-700 leading-relaxed">An optional genetic test that shows how your body processes certain medications, useful after side effects or poor results.</p>
                </a>
                <a href="<?php echo url('telehealth-psychiatry'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-globe text-brand-purple mr-2"></i>Telehealth Psychiatry</h3>
                    <p class="text-gray-700 leading-relaxed">Secure video visits for evaluations and follow-ups anywhere in California.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">TMS Therapy</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-8">Transcranial magnetic stimulation is a non-invasive treatment given in daily sessions over several weeks, with no sedation.</p>
            <div class="grid md:grid-cols-2 gap-6">
                <a href="<?php echo url('tms'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-magnet text-brand-purple mr-2"></i>TMS Therapy for Depression</h3>
                    <p class="text-gray-700 leading-relaxed">FDA-cleared for major depressive disorder when medication has not worked. Insurance often covers it.</p>
                </a>
                <a href="<?php echo url('tms-for-ocd'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-redo text-brand-purple mr-2"></i>TMS for OCD</h3>
                    <p class="text-gray-700 leading-relaxed">Deep TMS, FDA-cleared for adults with OCD, added to medication and ERP.</p>
                </a>
                <a href="<?php echo url('tms-for-anxiety'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heartbeat text-brand-purple mr-2"></i>TMS for Anxiety</h3>
                    <p class="text-gray-700 leading-relaxed">What TMS can and cannot do for anxiety, including anxiety that comes with depression.</p>
                </a>
                <a href="<?php echo url('tms-vs-antidepressants'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-balance-scale text-brand-purple mr-2"></i>TMS vs Antidepressants</h3>
                    <p class="text-gray-700 leading-relaxed">A side-by-side look at how the two compare, to help you decide what to ask about.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">Therapy and Counseling</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-8">Our licensed marriage and family therapists offer talk therapy on its own or alongside medication.</p>
            <div class="grid md:grid-cols-2 gap-6">
                <a href="<?php echo url('therapy'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-comment-dots text-brand-purple mr-2"></i>Therapy and Counseling</h3>
                    <p class="text-gray-700 leading-relaxed">An overview of our therapists and the approaches they use for anxiety, depression, trauma and life changes.</p>
                </a>
                <a href="<?php echo url('cognitive-behavioral-therapy'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-sliders-h text-brand-purple mr-2"></i>Cognitive Behavioral Therapy (CBT)</h3>
                    <p class="text-gray-700 leading-relaxed">Practical, skills-based therapy for anxiety, depression and OCD, plus DBT skills for intense emotions.</p>
                </a>
                <a href="<?php echo url('trauma-therapy'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-hands-helping text-brand-purple mr-2"></i>Trauma Therapy</h3>
                    <p class="text-gray-700 leading-relaxed">Trauma-focused therapy that starts with safety and moves at a pace you can manage.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How We Choose a Treatment With You</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed"><p>There is no single right treatment for everyone. Your clinician looks at your diagnosis, what you have already tried, side effects you want to avoid, your health and your schedule. Then you decide together.</p><p>Many patients use more than one kind of care. Medication can ease symptoms enough for therapy to work. TMS may be added when depression or OCD has not improved with medication. Your prescriber and therapist can share notes, with your permission, so care stays joined up.</p><p>Not sure where to start? See <a href="/conditions">the conditions we treat</a>, check <a href="/insurance-rates">insurance and rates</a>, or read our <a href="/faq">frequently asked questions</a>.</p></div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $cta_heading = 'Find the Right Treatment for You'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
