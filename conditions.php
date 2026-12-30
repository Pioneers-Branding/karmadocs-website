<?php
$page_key = 'conditions';
$page_title = 'Conditions We Treat in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Depression, anxiety, PTSD, ADHD, bipolar disorder, OCD and more: see the outpatient conditions our Palm Springs psychiatrists evaluate. Call (951) 297-8375.';
$breadcrumb_name = 'Conditions We Treat';
$medical_page = true;
$faqs = [
    ['q' => 'Do I need a diagnosis before I book?', 'a' => 'No. Call us and describe what is going on. Your first visit is a full psychiatric evaluation, and your clinician will explain any diagnosis and your options.'],
    ['q' => 'Do you treat teens and older adults?', 'a' => 'Yes. We see adolescents, adults and older adults. A parent or guardian usually joins a teen&#8217;s first visit.'],
    ['q' => 'Can I be treated by telehealth?', 'a' => 'Many follow-up visits can be done by secure telehealth. Some medications, such as stimulants, have extra rules and may need an in-person visit first. See <a href="/telehealth-psychiatry">telehealth psychiatry</a>.'],
    ['q' => 'Which offices treat these conditions?', 'a' => 'All of them. We see patients in Palm Springs, Rancho Mirage and Twentynine Palms, and by telehealth across California.'],
];
$page_schema = [json_decode('{"@type": "ItemList", "@id": "https://karmadocs.com/conditions#list", "name": "Conditions We Treat", "itemListElement": [{"@type": "ListItem", "position": 1, "url": "https://karmadocs.com/depression", "name": "Depression"}, {"@type": "ListItem", "position": 2, "url": "https://karmadocs.com/treatment-resistant-depression", "name": "Treatment-Resistant Depression"}, {"@type": "ListItem", "position": 3, "url": "https://karmadocs.com/anxiety", "name": "Anxiety and Panic"}, {"@type": "ListItem", "position": 4, "url": "https://karmadocs.com/bipolar", "name": "Bipolar Disorder"}, {"@type": "ListItem", "position": 5, "url": "https://karmadocs.com/ocd", "name": "OCD"}, {"@type": "ListItem", "position": 6, "url": "https://karmadocs.com/ptsd", "name": "PTSD and Trauma"}, {"@type": "ListItem", "position": 7, "url": "https://karmadocs.com/adhd", "name": "ADHD"}, {"@type": "ListItem", "position": 8, "url": "https://karmadocs.com/adolescent-psychiatry", "name": "Teens and Adolescents"}, {"@type": "ListItem", "position": 9, "url": "https://karmadocs.com/geriatric-psychiatry", "name": "Older Adults"}, {"@type": "ListItem", "position": 10, "url": "https://karmadocs.com/veterans-mental-health", "name": "Veterans and Military Families"}]}', true)];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Conditions</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Conditions We Treat</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Our psychiatrists, physician assistants, nurse practitioner and therapists treat a wide range of mental health conditions for teens, adults and older adults. Find your condition below.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">Mood and Anxiety Conditions</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-8">These are the conditions most people come to us for. Each page explains symptoms, how we diagnose and the treatments we offer, from medication and therapy to TMS.</p>
            <div class="grid md:grid-cols-2 gap-6">
                <a href="<?php echo url('depression'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-cloud-rain text-brand-purple mr-2"></i>Depression</h3>
                    <p class="text-gray-700 leading-relaxed">Low mood, lost interest and exhaustion that will not lift. Medication management, therapy and FDA-cleared TMS when medication has not worked.</p>
                </a>
                <a href="<?php echo url('treatment-resistant-depression'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-sync-alt text-brand-purple mr-2"></i>Treatment-Resistant Depression</h3>
                    <p class="text-gray-700 leading-relaxed">When two or more antidepressants have not helped. A fresh evaluation, medication strategy, pharmacogenomic testing and TMS.</p>
                </a>
                <a href="<?php echo url('anxiety'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heartbeat text-brand-purple mr-2"></i>Anxiety and Panic</h3>
                    <p class="text-gray-700 leading-relaxed">Constant worry, panic attacks and physical symptoms. Careful medication choices, CBT and other therapy.</p>
                </a>
                <a href="<?php echo url('bipolar'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-balance-scale text-brand-purple mr-2"></i>Bipolar Disorder</h3>
                    <p class="text-gray-700 leading-relaxed">Mood swings between highs and lows. A careful diagnosis and steady mood-stabilizer management.</p>
                </a>
                <a href="<?php echo url('ocd'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-redo text-brand-purple mr-2"></i>OCD</h3>
                    <p class="text-gray-700 leading-relaxed">Intrusive thoughts and rituals that eat up the day. Medication, ERP-based therapy and TMS for OCD.</p>
                </a>
                <a href="<?php echo url('ptsd'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-shield text-brand-purple mr-2"></i>PTSD and Trauma</h3>
                    <p class="text-gray-700 leading-relaxed">Flashbacks, nightmares and feeling on guard. Trauma-informed medication management and therapy.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">Attention &amp; Treatment Eligibility</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-8">Some conditions need a thorough evaluation and close follow-up. Note that Karma Doctors &amp; Karma TMS focus primarily on Major Depressive Disorder (MDD) and select outpatient conditions, and do not treat schizophrenia, psychotic disorders, or substance use disorders (SUD).</p>
            <div class="grid md:grid-cols-2 gap-6">
                <a href="<?php echo url('adhd'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-bolt text-brand-purple mr-2"></i>ADHD</h3>
                    <p class="text-gray-700 leading-relaxed">Focus, restlessness and follow-through problems in teens and adults. Careful diagnosis, stimulant and non-stimulant options.</p>
                </a>
                <a href="<?php echo url('contact'); ?>" class="block bg-white rounded-2xl p-6 border border-brand-purple/20 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-info-circle text-brand-purple mr-2"></i>Treatment Policies &amp; Eligibility</h3>
                    <p class="text-gray-700 leading-relaxed">If you are seeking treatment for a condition other than Major Depressive Disorder (MDD), please contact our office to discuss our treatment policies and eligibility criteria.</p>
                </a>
            </div>
        </div>
    </section>

    <?php $complex = array_filter(require __DIR__ . '/includes/condition-data.php', function ($c) { return $c['live']; }); if ($complex): ?>
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-8">More Complex Cases</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <?php foreach ($complex as $slug => $c): ?>
                <a href="<?php echo url($slug); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><?php echo $c['name']; ?></h3>
                    <p class="text-gray-700 leading-relaxed"><?php echo $c['lead']; ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-5xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-4">Care for Specific Groups</h2>
            <p class="text-gray-700 text-lg leading-relaxed mb-8">Some people have needs that call for a slightly different approach. These pages explain how we adjust care.</p>
            <div class="grid md:grid-cols-2 gap-6">
                <a href="<?php echo url('adolescent-psychiatry'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-users text-brand-purple mr-2"></i>Teens and Adolescents</h3>
                    <p class="text-gray-700 leading-relaxed">Psychiatric care for teens, with parents involved and a conservative approach to medication.</p>
                </a>
                <a href="<?php echo url('geriatric-psychiatry'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-hand-holding-medical text-brand-purple mr-2"></i>Older Adults</h3>
                    <p class="text-gray-700 leading-relaxed">Late-life depression and anxiety, medication interactions and coordination with your primary care doctor. Medicare accepted.</p>
                </a>
                <a href="<?php echo url('veterans-mental-health'); ?>" class="block bg-white rounded-2xl p-6 border border-gray-100 hover:border-brand-purple transition-colors">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Veterans and Military Families</h3>
                    <p class="text-gray-700 leading-relaxed">PTSD, depression and the stress of service, near the Twentynine Palms base. Tricare and TriWest accepted.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Not Sure What You Have?</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed"><p>You do not need a diagnosis to call us. Many people come in knowing only that something feels wrong. Your first visit is a full <a href="/psychiatric-evaluation">psychiatric evaluation</a>, where your clinician asks about your symptoms, history, sleep, health and past treatment, then explains what they think is going on.</p><p>Conditions often overlap. Depression and anxiety travel together, ADHD can hide behind mood problems, and trauma can show up as poor sleep or anger. That is why we look at the whole picture before suggesting a plan. You can browse <a href="/treatments">all of our treatments</a>, or read our plain-language <a href="/patient-education">patient education guides</a> and <a href="/blog">articles</a>.</p><p>If you are thinking about suicide or are in crisis, call or text 988, or call 911.</p></div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $cta_heading = 'Talk to a Psychiatrist About Your Symptoms'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
