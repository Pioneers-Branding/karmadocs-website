<?php
$page_key = 'medicare-psychiatrist';
$page_title = 'Medicare Psychiatrist in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Psychiatrist that accepts Medicare in Palm Springs and Coachella Valley: evaluations, medication management, therapy, telehealth and TMS. Call to verify.';
$breadcrumb_name = 'Medicare Psychiatrist';
$medical_page = true;
$faqs = [
    ['q' => 'Does Karma Doctors accept Medicare?', 'a' => 'Yes. Medicare is on our list of accepted plans, along with Desert Oasis Healthcare and other major insurers. Call (951) 297-8375 and our team will check your coverage before your first visit.'],
    ['q' => 'Does Medicare cover a psychiatrist visit?', 'a' => 'Medicare Part B generally covers outpatient mental health care, including psychiatric evaluations, medication management and therapy. You usually pay the yearly Part B deductible and a share of the cost, unless a supplement or your Medicare Advantage plan covers it differently.'],
    ['q' => 'Does Medicare cover TMS therapy?', 'a' => 'Medicare generally covers TMS for major depressive disorder when medical-necessity criteria are met, which usually includes medication trials that did not help enough. Our intake team handles the pre-authorization. Read more in <a href="/does-medicare-cover-tms-therapy">does Medicare cover TMS therapy</a>.'],
    ['q' => 'Can I see a psychiatrist by telehealth with Medicare?', 'a' => 'Medicare covers mental health visits by telehealth, and we offer secure, HIPAA-compliant telehealth appointments. Some visits, including first evaluations or certain prescriptions, may need to be in person. We will tell you what applies to you.'],
    ['q' => 'I have a Medicare Advantage plan. Can I still come?', 'a' => 'Often, yes, but Advantage plans set their own networks, referral rules and approvals. Call us with your plan card and we will check whether we are in network and what you need before booking.'],
    ['q' => 'Do you see older adults with memory concerns?', 'a' => 'We evaluate mood, anxiety and other mental health concerns in older adults, including when memory or focus seems off. Depression can affect memory, and an evaluation helps sort out what is going on and whether other specialists should be involved.'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Medicare Accepted</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Psychiatrist That Accepts Medicare in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Psychiatric evaluations, medication management, therapy, telehealth and Medicare-covered TMS for depression, across the Coachella Valley. We check your benefits before you come in.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Medicare Psychiatry in the Coachella Valley</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Finding a psychiatrist who takes Medicare can be harder than it should be. Karma Doctors &amp; Associates accepts Medicare, and we see patients at our offices in Palm Springs, Rancho Mirage and Twentynine Palms, and by telehealth.</p>
                <p>Below is how Medicare coverage for mental health generally works, what to check with your plan, and what to bring. Coverage rules change and every plan is a little different, so treat this as a guide and let our team confirm your benefits.</p>
            </div>
        </div>
    </section>

    <?php $covered_plan = 'Medicare'; include __DIR__ . '/template-parts/covered-services.php'; ?>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Medicare Part B Typically Covers</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Original Medicare covers outpatient mental health care under Part B. With a provider who accepts Medicare, that generally includes:</p>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-clipboard-list text-brand-purple mr-2"></i>Psychiatric evaluation</h3>
                        <p>A full diagnostic visit covering your history, symptoms, past medications and goals. At our practice this is always the first step.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-pills text-brand-purple mr-2"></i>Medication management</h3>
                        <p>Follow-up visits to start, adjust and monitor psychiatric medication. Part D, or your Advantage plan, covers the prescriptions themselves.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heart text-brand-purple mr-2"></i>Psychotherapy</h3>
                        <p>Individual therapy with licensed clinicians. Our therapists use approaches such as CBT and trauma-focused care; ask us which clinicians can see you under your plan.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Telehealth</h3>
                        <p>Medicare covers mental health visits by video. Rules on in-person visits have changed over time, so we check what applies to you.</p>
                    </div>
                </div>
                <p>You usually pay the yearly Part B deductible, then a share of the Medicare-approved amount. A Medigap supplement or secondary insurance may pick up some or all of that share. Our <a href="/medication-management">medication management page</a> explains how visits are spaced: often every 2-4 weeks when starting a medication, then about every 3 months once things are stable.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Medicare TMS in the Coachella Valley</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our <a href="/tms">TMS therapy</a> is FDA-cleared and non-invasive. Medicare generally covers TMS for major depressive disorder when medical-necessity criteria are met. In practice, that usually means:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>A diagnosis of major depressive disorder from a qualified provider</li>
                    <li>Prior antidepressant trials that did not help enough or caused side effects you could not tolerate</li>
                    <li>Records that show those trials, often along with therapy history</li>
                    <li>No medical reason that makes TMS unsafe, such as certain metal implants or a seizure history that has not been reviewed</li>
                </ul>
                <p>Our intake team handles the pre-authorization and tells you what Medicare approved before your course starts. Sessions happen on weekdays for about 4-6 weeks, with no sedation, so you can drive yourself home. That matters for many older adults who want to avoid adding another daily pill.</p>
                <p>For the details, read <a href="/does-medicare-cover-tms-therapy">does Medicare cover TMS therapy</a>, or compare <a href="/tms-vs-antidepressants">TMS vs antidepressants</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Medicare Advantage and Supplement Plans</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medicare Advantage (Part C) plans are run by private insurers. They cover the same basic services as Original Medicare, but each plan sets its own network, referral rules and prior-authorization steps. Some ask for a referral from your primary care provider before you see a specialist.</p>
                <p><a href="/desert-oasis-healthcare-psychiatrist">Desert Oasis Healthcare</a> is on our list of accepted plans. If your coverage runs through a medical group or Advantage plan, call us with your card in hand. We will check whether we are in network and whether you need a referral first.</p>
                <p>If you have both Medicare and Medi-Cal through IEHP, see our <a href="/iehp-psychiatrist">IEHP psychiatrist page</a>.</p>
                <p>Medigap plans work differently. They sit on top of Original Medicare and help with your share of costs, so they usually do not change which providers you can see.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What to Bring and What to Verify</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li>Your red, white and blue Medicare card, plus any Advantage, supplement or Part D card</li>
                    <li>A photo ID</li>
                    <li>A list of current medications and doses, including vitamins and over-the-counter products</li>
                    <li>Past psychiatric medications: name, dose, how long, and why you stopped</li>
                    <li>A referral, if your plan requires one</li>
                    <li>Names of your primary care provider and other specialists, so we can coordinate care</li>
                </ul>
                <p>Before your first visit, it helps to ask your plan the same questions listed on our <a href="/insurance-rates">insurance and rates page</a>: do you have mental health benefits, have you met your deductible, are there visit limits, and do you need a referral? We will check too. Intake forms can be done at your first visit, or ahead of time from our <a href="/client-forms">client forms page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Care for Older Adults</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Depression and anxiety in later life often look different. They can show up as poor sleep, low energy, pulling away from people, or trouble with memory and focus rather than obvious sadness. Grief, health changes and retirement can all play a part.</p>
                <p>Two of our clinicians work with older adults. Tracy Mason, PMHNP-BC, a board-certified psychiatric nurse practitioner, cares for adolescents, adults and geriatric patients. Kenneth Granados, DMSc, PA-C, treats children, adolescents, adults and older adults.</p>
                <p>Many older adults take several medications for other conditions. Our team reviews everything you take, watches for interactions, and follows a lowest-effective-dose approach. With your permission, a family member or caregiver is welcome to join visits.</p>
                <p>If you or someone you care for is thinking about suicide, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Get Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM. Have your Medicare and any other insurance cards ready. We will verify coverage, explain anything you may owe, and book a <a href="/psychiatric-evaluation">psychiatric evaluation</a> at the office closest to you or by <a href="/telehealth-psychiatry">telehealth</a>. If you serve or served in the military and also have TRICARE, see our <a href="/tricare-psychiatrist">TRICARE psychiatry page</a>.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related = [['geriatric-psychiatry', 'Psychiatry for older adults'], ['tms', 'TMS therapy'], ['medication-management', 'Medication management'], ['insurance-rates', 'Insurance we accept'], ['desert-oasis-healthcare-psychiatrist', 'Desert Oasis Healthcare'], ['iehp-psychiatrist', 'IEHP and Medi-Cal'], ['aetna-psychiatrist', 'Aetna'], ['anthem-blue-cross-psychiatrist', 'Anthem Blue Cross'], ['blue-shield-of-california-psychiatrist', 'Blue Shield of California'], ['cigna-psychiatrist', 'Cigna and Evernorth'], ['tricare-psychiatrist', 'Tricare and TriWest']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Check Your Medicare Coverage with Our Team'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
