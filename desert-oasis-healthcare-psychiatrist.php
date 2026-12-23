<?php
$page_key = 'desert-oasis-healthcare-psychiatrist';
$page_title = 'Desert Oasis Healthcare Psychiatrist, CA | Karma Doctors';
$meta_desc = 'Desert Oasis Healthcare members: see a psychiatrist or therapist in Palm Springs, Rancho Mirage or Twentynine Palms. Learn the referral steps, then call us.';
$breadcrumb_name = 'Desert Oasis Healthcare Psychiatrist';
$medical_page = true;
$faqs = [
    ['q' => 'Do you accept Desert Oasis Healthcare?', 'a' => 'Yes. Desert Oasis Healthcare is on our list of accepted plans. Call (951) 297-8375 and our team will check your eligibility and any referral or authorization your plan needs before your first visit.'],
    ['q' => 'Do I need a referral from my Desert Oasis Healthcare doctor?', 'a' => 'Usually, yes. Members of a medical group or HMO usually need a referral or authorization from their primary care doctor before seeing a specialist, including a psychiatrist. Some plans handle mental health through a separate number on the card. Please call to confirm what your plan requires.'],
    ['q' => 'How long does an authorization take?', 'a' => 'It varies with the plan and the request, so we cannot promise a timeline. Asking your primary care doctor early, and calling us once you have a referral or authorization number, keeps things moving.'],
    ['q' => 'Can my referral be for therapy as well as psychiatry?', 'a' => 'Ask your primary care doctor and your plan. Some authorizations cover a psychiatric evaluation only, others include follow-up visits or therapy. We will read the authorization with you and tell you what it allows.'],
    ['q' => 'I have Medicare as well. Which card do I show?', 'a' => 'Bring every card you have. If your Medicare benefits run through a plan that uses Desert Oasis Healthcare, that plan\'s rules usually apply. See our <a href="/medicare-psychiatrist">Medicare psychiatrist page</a> for how Medicare mental health coverage works.'],
    ['q' => 'Can I have telehealth visits?', 'a' => 'We offer secure telehealth anywhere in California for therapy, follow-ups and medication management. Whether your plan covers video visits, and whether your first visit must be in person, depends on your plan and your care. We will check.'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Desert Oasis Healthcare Accepted</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Psychiatrist for Desert Oasis Healthcare Members</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Psychiatric evaluations, medication management and therapy in Palm Springs and Rancho Mirage, close to home for Coachella Valley patients. We help you sort out the referral step.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Local Mental Health Care for Desert Oasis Healthcare Patients</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Desert Oasis Healthcare is a medical group here in the Coachella Valley. If its name is on your insurance card, it is the group that coordinates your primary care and helps arrange your specialist care.</p>
                <p>Karma Doctors &amp; Associates accepts Desert Oasis Healthcare. Our Palm Springs and Rancho Mirage offices are a short drive for most valley residents, and we also have an office in Twentynine Palms and secure telehealth.</p>
                <p>If you have been putting off asking for help because the insurance side feels confusing, this page walks through it step by step. Our front desk does this every day and is glad to help.</p>
            </div>
        </div>
    </section>

    <?php $covered_plan = 'Desert Oasis Healthcare'; include __DIR__ . '/template-parts/covered-services.php'; ?>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Referrals Usually Work in a Medical Group</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>With a medical group or HMO, your primary care doctor is usually the starting point. Before you see a specialist, including a psychiatrist, the group usually needs to issue a referral or authorization. Without it, the visit may not be covered.</p>
                <p>Some plans handle mental health a little differently, through a separate behavioral health number printed on the card. That is why we always say "usually" and ask you to call to confirm.</p>
                <p>The usual path looks like this:</p>
                <ol class="list-decimal pl-6 space-y-2">
                    <li><strong>Talk to your primary care doctor.</strong> Describe what has been going on with your mood, sleep, worry or focus, and ask for a referral to Karma Doctors &amp; Associates for a psychiatric evaluation.</li>
                    <li><strong>Wait for the authorization.</strong> The group reviews the request. You or our office will get an authorization number once it is approved.</li>
                    <li><strong>Call us.</strong> Give us your member ID and authorization number. We confirm the details and book your visit.</li>
                </ol>
                <p>Not sure where to begin? Call us first. We can tell you what to ask your doctor for, and we will watch for the authorization.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Checking Your Benefits</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>A few questions worth asking your plan, or letting us ask for you:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Do I need a referral or authorization for a psychiatrist? For a therapist?</li>
                    <li>How many visits does the authorization cover, and when does it end?</li>
                    <li>What is my copay for a specialist or mental health visit?</li>
                    <li>Are video visits covered the same way as office visits?</li>
                </ul>
                <p>Authorizations often cover a set number of visits or a set time. If you are still in care when it runs out, your doctor may need to renew it, so keep an eye on the end date.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What We Treat</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our team, led by Dr. Keerthy Sunder, MD, includes psychiatrists, psychiatric nurse practitioners, physician associates and licensed marriage and family therapists. We care for:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="/depression">Depression</a>, including depression that has not improved with medication</li>
                    <li><a href="/anxiety">Anxiety</a>, panic and constant worry</li>
                    <li><a href="/ptsd">PTSD</a> and the effects of trauma</li>
                    <li><a href="/bipolar">Bipolar disorder</a>, <a href="/ocd">OCD</a> and <a href="/adhd">ADHD</a></li>
                </ul>
                <p><strong>Older adults.</strong> Depression in later life can look like poor sleep, low energy, pulling away from friends, or trouble with memory and focus. Many older adults also take several medications for other conditions. Our <a href="/geriatric-psychiatry">geriatric psychiatry</a> care reviews everything you take and starts at the lowest effective dose. With your permission, a family member is welcome at visits.</p>
                <p>Treatment can include <a href="/medication-management">medication management</a>, <a href="/therapy">therapy</a> such as <a href="/cognitive-behavioral-therapy">CBT</a>, or both. We also see <a href="/adolescent-psychiatry">teens</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Our Offices and Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="/psychiatrist-near-palm-springs">Palm Springs</a>: 560 S. Paseo Dorotea, Suite 4-A, Palm Springs, CA 92264</li>
                    <li><a href="/psychiatrist-near-rancho-mirage">Rancho Mirage</a>: 35400 Bob Hope Dr., Suite 206-A, Rancho Mirage, CA 92270</li>
                    <li><a href="/psychiatrist-near-twentynine-palms">Twentynine Palms</a>: 72724 29 Palms Hwy, Suite 107-A, Twentynine Palms, CA 92277</li>
                </ul>
                <p>We are open Monday to Friday, 9:00 AM to 5:00 PM. <a href="/telehealth-psychiatry">Telehealth psychiatry</a> by secure video is available anywhere in California, which can save a lot of driving for follow-up visits.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Your First Visit</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>The first appointment is a <a href="/psychiatric-evaluation">psychiatric evaluation</a>: a calm, unhurried conversation about your symptoms, health, medications and what you want help with. Your clinician will share what they think is going on and talk through options with you.</p>
                <p>Please bring your insurance cards (including any Medicare card), a photo ID, your authorization number, a list of current medications and doses, and the psychiatric medications you have tried before. Forms are on our <a href="/client-forms">client forms page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS and Brain Mapping</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p><a href="/tms">TMS therapy</a> for depression is delivered through our sister practice, Karma TMS, and we also offer brain mapping (qEEG). If you have Medicare, read <a href="/does-medicare-cover-tms-therapy">does Medicare cover TMS therapy</a>. For other plans, see <a href="/is-tms-therapy-covered-by-insurance-complete-guide-for">is TMS therapy covered by insurance</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Get Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM, or request a call back through our <a href="<?php echo url('contact'); ?>">contact page</a>. Tell us you have Desert Oasis Healthcare, and have your card and any authorization number ready. We will confirm what your plan needs and book your visit. Coverage depends on your plan and is confirmed before your appointment, never assumed. See all plans we take on our <a href="/insurance-rates">insurance and rates page</a>.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related_heading = 'Other Plans and Related Care'; $related = [['insurance-rates', 'Insurance we accept'], ['medicare-psychiatrist', 'Medicare'], ['geriatric-psychiatry', 'Psychiatry for older adults'], ['iehp-psychiatrist', 'IEHP and Medi-Cal'], ['anthem-blue-cross-psychiatrist', 'Anthem Blue Cross'], ['blue-shield-of-california-psychiatrist', 'Blue Shield of California'], ['aetna-psychiatrist', 'Aetna'], ['cigna-psychiatrist', 'Cigna and Evernorth'], ['tricare-psychiatrist', 'Tricare and TriWest'], ['psychiatrist-near-rancho-mirage', 'Rancho Mirage office']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Questions About Your Referral? Call Us'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
