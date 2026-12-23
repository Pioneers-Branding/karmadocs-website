<?php
$page_key = 'aetna-psychiatrist';
$page_title = 'Aetna Psychiatrist & Therapist, Palm Springs | Karma Doctors';
$meta_desc = 'Aetna psychiatrist and therapist in Palm Springs, Rancho Mirage and Twentynine Palms. Evaluations, medication, therapy and telehealth. Call to verify benefits.';
$breadcrumb_name = 'Aetna Psychiatrist';
$medical_page = true;
$faqs = [
    ['q' => 'Do you accept Aetna?', 'a' => 'Aetna is on our list of accepted plans. Because Aetna offers many plans with different networks, call (951) 297-8375 with your member ID and we will confirm that we are in network for yours.'],
    ['q' => 'Do I need a referral to see a psychiatrist with Aetna?', 'a' => 'Many Aetna PPO and open access plans do not require one. Aetna HMO plans more often do. Some services need prior authorization whatever your plan. We check before your first visit so there are no surprises.'],
    ['q' => 'Does Aetna cover therapy?', 'a' => 'Most Aetna plans include outpatient mental health benefits, which usually cover therapy with an in-network clinician. What you pay depends on your copay, coinsurance and deductible. We can look this up for you.'],
    ['q' => 'My Aetna plan is from my employer in another state. Can I use it here?', 'a' => 'Often, yes, since many Aetna plans use a national network. Call us with your card and we will check your plan\'s rules for care in California.'],
    ['q' => 'Can I see you by telehealth with Aetna?', 'a' => 'Many Aetna plans cover mental health visits by video. We offer secure telehealth anywhere in California. You need to be in California at the time of each video visit.'],
    ['q' => 'Does Aetna cover TMS?', 'a' => 'Aetna reviews TMS for depression case by case, usually after medication trials. Read <a href="/does-aetna-cover-tms-therapy">does Aetna cover TMS therapy</a> for what that review usually involves.'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Aetna Accepted</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Aetna Psychiatrist and Therapist in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Psychiatric evaluations, medication management and therapy with your Aetna plan, at three desert offices or by telehealth anywhere in California. We check your benefits before your first visit.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Aetna Mental Health Care in the Desert</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Aetna is on Karma Doctors &amp; Associates' list of accepted plans. Many people in the Coachella Valley and the Morongo Basin carry Aetna through an employer, a former employer, or a Medicare Advantage plan.</p>
                <p>That variety is why we verify every plan. Two people can both have Aetna cards and have very different networks, referral rules and costs. A quick call with your member ID tells us which one you have.</p>
            </div>
        </div>
    </section>

    <?php $covered_plan = 'Aetna'; include __DIR__ . '/template-parts/covered-services.php'; ?>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Aetna Behavioral Health Coverage Usually Works</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-door-open text-brand-purple mr-2"></i>PPO and open access</h3>
                        <p>Usually no referral needed. You can see in-network clinicians directly, and out-of-network care may be partly covered at a higher cost.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-check text-brand-purple mr-2"></i>HMO</h3>
                        <p>You choose a primary care doctor. Specialist visits more often need a referral, and care usually has to stay in network.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-file-signature text-brand-purple mr-2"></i>Prior authorization</h3>
                        <p>Routine therapy and psychiatry visits often go ahead without it. TMS, intensive programs and some medications usually need approval first.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-phone text-brand-purple mr-2"></i>Behavioral health line</h3>
                        <p>Many Aetna cards list a behavioral health phone number. That line can explain your mental health benefits in detail.</p>
                    </div>
                </div>
                <p>Most plans charge a copay or coinsurance per visit, and many have a deductible to meet first. Medicare Advantage plans from Aetna follow their own network and approval rules, so bring that card along with your Medicare information. Our <a href="/medicare-psychiatrist">Medicare psychiatrist page</a> explains the Medicare side.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Part-Year Residents and Out-of-State Aetna Plans</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Plenty of our patients split the year between the desert and somewhere else, or keep an Aetna plan from an employer back home. Many Aetna plans use a national network, so the card may work here. Some do not. Call us and we will check how your plan treats care in California.</p>
                <p>One more thing for part-year residents: telehealth visits with our clinicians generally need you to be in California at the time of the visit. If you will be away for a stretch, plan your in-state visits with your clinician ahead of time.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Seeing an Aetna Therapist or Psychiatrist with Us</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our team, led by Dr. Keerthy Sunder, MD, includes psychiatrists, psychiatric nurse practitioners, physician associates and licensed marriage and family therapists. That means you can get a diagnosis, <a href="/medication-management">medication management</a> and <a href="/therapy">therapy</a> in one place, with clinicians who talk to each other.</p>
                <p>People come to us for:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="/depression">Depression</a> and <a href="/treatment-resistant-depression">treatment-resistant depression</a></li>
                    <li><a href="/anxiety">Anxiety</a>, worry and panic attacks</li>
                    <li><a href="/ptsd">PTSD</a> and trauma, with <a href="/trauma-therapy">trauma-focused therapy</a></li>
                    <li><a href="/adhd">ADHD</a> in teens and adults</li>
                    <li><a href="/bipolar">Bipolar disorder</a> and <a href="/ocd">OCD</a></li>
                </ul>
                <p>If you have tried several medications without much luck, your clinician may suggest <a href="/pharmacogenomic-testing">pharmacogenomic testing</a>, an optional genetic test that shows how your body processes certain drugs.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Offices and Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="/psychiatrist-near-palm-springs">Palm Springs</a>: 560 S. Paseo Dorotea, Suite 4-A, Palm Springs, CA 92264</li>
                    <li><a href="/psychiatrist-near-rancho-mirage">Rancho Mirage</a>: 35400 Bob Hope Dr., Suite 206-A, Rancho Mirage, CA 92270</li>
                    <li><a href="/psychiatrist-near-twentynine-palms">Twentynine Palms</a>: 72724 29 Palms Hwy, Suite 107-A, Twentynine Palms, CA 92277</li>
                </ul>
                <p>Secure <a href="/telehealth-psychiatry">telehealth psychiatry</a> is available anywhere in California for therapy, follow-ups and medication management.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Your First Visit</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We begin with a <a href="/psychiatric-evaluation">psychiatric evaluation</a>. Your clinician asks what has been hard lately, how long it has been going on, what has helped and what has not, and what you would like to change. There are no wrong answers. Many people bring a short list of questions so nothing gets forgotten.</p>
                <p>Bring your Aetna card, a photo ID, your current medications and doses, any psychiatric medications you have tried before, and a referral or authorization number if your plan gave you one. Intake forms are on our <a href="/client-forms">client forms page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS and Brain Mapping</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>For depression that has not responded to medication, <a href="/tms">TMS therapy</a> is delivered through our sister practice, Karma TMS. We also offer brain mapping (qEEG). If you have Aetna, our article <a href="/does-aetna-cover-tms-therapy">does Aetna cover TMS therapy</a> covers the details.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Get Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM, or ask for a call back through our <a href="<?php echo url('contact'); ?>">contact page</a>. Have your Aetna member ID handy. We will check your network status, referral needs and visit costs, then book you in. Plans differ, so nothing is final until Aetna confirms it. For other plans we take, see <a href="/insurance-rates">insurance and rates</a>.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related_heading = 'Other Plans and Related Care'; $related = [['insurance-rates', 'Insurance we accept'], ['ppo-psychiatrist', 'PPO plans'], ['does-aetna-cover-tms-therapy', 'Does Aetna cover TMS?'], ['cigna-psychiatrist', 'Cigna and Evernorth'], ['anthem-blue-cross-psychiatrist', 'Anthem Blue Cross'], ['blue-shield-of-california-psychiatrist', 'Blue Shield of California'], ['iehp-psychiatrist', 'IEHP and Medi-Cal'], ['desert-oasis-healthcare-psychiatrist', 'Desert Oasis Healthcare'], ['medicare-psychiatrist', 'Medicare'], ['tricare-psychiatrist', 'Tricare and TriWest'], ['psychiatrist-near-palm-springs', 'Palm Springs office']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Check Your Aetna Benefits with Our Team'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
