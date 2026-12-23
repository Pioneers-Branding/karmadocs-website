<?php
$page_key = 'iehp-psychiatrist';
$page_title = 'IEHP Psychiatrist & Therapist, Palm Springs | Karma Doctors';
$meta_desc = 'IEHP psychiatrist and therapist in Palm Springs, Rancho Mirage and Twentynine Palms. If your Medi-Cal is through IEHP, we accept it. Call to check benefits.';
$breadcrumb_name = 'IEHP Psychiatrist';
$medical_page = true;
$faqs = [
    ['q' => 'Do you accept IEHP?', 'a' => 'Yes. IEHP is on our list of accepted plans, so if your Medi-Cal is through IEHP, we accept it. Call (951) 297-8375 and our team will confirm your eligibility and anything your plan needs before your first visit.'],
    ['q' => 'Do you accept every Medi-Cal plan?', 'a' => 'No. We accept Medi-Cal through IEHP. If your Medi-Cal is through a different health plan, or you are not sure which plan you have, please call before you book and we will check for you. The plan name is printed on your health plan card, which is separate from your state Medi-Cal card.'],
    ['q' => 'Do I need a referral from my IEHP doctor?', 'a' => 'Often not for outpatient mental health visits, but it depends on your plan and the service. Some services need approval from IEHP first. Call the member services number on your IEHP card, or call us, and we will check what applies to you before you come in.'],
    ['q' => 'Can I see a therapist, not only a psychiatrist?', 'a' => 'We offer therapy as well as psychiatric care. Our licensed therapists use approaches such as CBT and trauma-focused therapy. When you call, ask which therapists can see you under your IEHP benefits.'],
    ['q' => 'Can I use IEHP for telehealth visits?', 'a' => 'Medi-Cal covers many mental health visits by video, and we offer secure telehealth anywhere in California. Some visits, such as a first evaluation or certain prescriptions, may need to be in person. We will tell you what applies to you.'],
    ['q' => 'What if I need more help than office visits?', 'a' => 'Medi-Cal provides more intensive mental health care through each county\'s behavioral health department. If your clinician thinks you need that level of care, we will explain why and help you connect with it. If you are in crisis, call or text 988, or call 911.'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">IEHP Accepted</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">IEHP Psychiatrist and Therapist in Palm Springs and Twentynine Palms</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">If your Medi-Cal is through IEHP, we accept it. Psychiatric evaluations, medication management, therapy and telehealth from three desert offices. We check your benefits before you come in.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">IEHP Mental Health Care Close to Home</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>IEHP (Inland Empire Health Plan) is a not-for-profit health plan for Medi-Cal members in Riverside and San Bernardino counties. It also has a plan for people who have both Medicare and Medi-Cal.</p>
                <p>Karma Doctors &amp; Associates accepts IEHP. All three of our offices sit inside IEHP's service area: Palm Springs and Rancho Mirage in Riverside County, and Twentynine Palms in San Bernardino County. We also see patients by secure telehealth.</p>
                <p>Calling about mental health care for the first time can feel like a lot. You do not need to have the right words or know your diagnosis. Tell us what has been going on, and our front desk will sort out the insurance side with you.</p>
            </div>
        </div>
    </section>

    <?php $covered_plan = 'IEHP'; include __DIR__ . '/template-parts/covered-services.php'; ?>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">A Psychiatrist That Accepts Medi-Cal Through IEHP</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medi-Cal is California's Medicaid program. Most Medi-Cal members get their care through a managed care health plan, and in our area IEHP is one of those plans.</p>
                <p>Here is the plain answer. <strong>If your Medi-Cal is through IEHP, we accept it.</strong> If your Medi-Cal is through a different plan, or you are not sure, please call us before booking. We do not accept every Medi-Cal plan, and we would rather tell you that on the phone than at the front desk.</p>
                <p>Not sure which plan you have? Most Medi-Cal members carry two cards: the state Medi-Cal card (the Benefits Identification Card) and a separate card from their health plan. If the second card says IEHP, you are in the right place.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How IEHP Behavioral Health Usually Works</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medi-Cal splits mental health care into two parts, which confuses a lot of people:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Your health plan (IEHP)</strong> covers outpatient care for mild to moderate symptoms: psychiatric evaluations, medication management and therapy. This is the care we provide.</li>
                    <li><strong>Your county's behavioral health department</strong> covers specialty mental health services for more serious or complex needs.</li>
                </ul>
                <p>You do not have to figure out which side you belong on before you call. If our clinician thinks county services would serve you better, we will say so and help you connect.</p>
                <p><strong>Referrals and approvals.</strong> Many IEHP members can start behavioral health care without a referral from their primary doctor, but some services need IEHP's approval first. We check this for you before your visit.</p>
                <p><strong>Prescriptions.</strong> Medi-Cal prescriptions are filled through Medi-Cal Rx, the state's pharmacy program, rather than through IEHP. A few psychiatric medications need extra approval there, and our team handles that paperwork when it comes up.</p>
                <p><strong>Medicare and Medi-Cal together.</strong> If you have both, IEHP may manage both benefits through its dual plan, often called IEHP DualChoice. Bring both cards, and see our <a href="/medicare-psychiatrist">Medicare psychiatrist page</a> for how Medicare mental health coverage works.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Medi-Cal Therapist and Psychiatric Care: What We Treat</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our clinicians treat adults, teens and older adults for:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="/depression">Depression</a>, including <a href="/treatment-resistant-depression">depression that has not responded to treatment</a></li>
                    <li><a href="/anxiety">Anxiety</a> and panic</li>
                    <li><a href="/ptsd">PTSD</a> and the effects of trauma</li>
                    <li><a href="/bipolar">Bipolar disorder</a> and other mood problems</li>
                    <li><a href="/adhd">ADHD</a> in teens and adults</li>
                    <li><a href="/ocd">OCD</a></li>
                </ul>
                <p>For many people, the best plan is a mix of <a href="/medication-management">medication management</a> and <a href="/therapy">therapy</a>. Our therapy team includes licensed marriage and family therapists who use <a href="/cognitive-behavioral-therapy">cognitive behavioral therapy</a>, <a href="/trauma-therapy">trauma-focused therapy</a> and DBT skills. If you mainly want a therapist, say so when you call, and ask which therapists can see you under your IEHP benefits.</p>
                <p>We also care for <a href="/adolescent-psychiatry">teens</a> with a parent or guardian involved, and for <a href="/geriatric-psychiatry">older adults</a>, who often juggle several medications from different doctors.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Our Offices and Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Palm Springs:</strong> 560 S. Paseo Dorotea, Suite 4-A, Palm Springs, CA 92264. See our <a href="/psychiatrist-near-palm-springs">Palm Springs psychiatrist page</a>.</li>
                    <li><strong>Rancho Mirage:</strong> 35400 Bob Hope Dr., Suite 206-A, Rancho Mirage, CA 92270. See our <a href="/psychiatrist-near-rancho-mirage">Rancho Mirage psychiatrist page</a>.</li>
                    <li><strong>Twentynine Palms:</strong> 72724 29 Palms Hwy, Suite 107-A, Twentynine Palms, CA 92277. See our <a href="/psychiatrist-near-twentynine-palms">Twentynine Palms psychiatrist page</a>.</li>
                </ul>
                <p>The distances out here are real, and not everyone can take an afternoon off to drive. Our <a href="/telehealth-psychiatry">telehealth psychiatry</a> visits work for follow-ups, medication management and therapy from anywhere in California. Some first visits and some prescriptions need to happen in person, and we will let you know when that applies.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Your First Visit and What to Bring</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Your first appointment is a <a href="/psychiatric-evaluation">psychiatric evaluation</a>. It is a conversation, not a test. Your clinician will ask about your symptoms, sleep, work and relationships, past treatment, every psychiatric medication you have tried, your medical history and what you want to be different. You will have time for your own questions, and you will leave with a plan you helped shape.</p>
                <p>Please bring:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Your IEHP card and your state Medi-Cal card</li>
                    <li>A photo ID</li>
                    <li>A list of the medications you take now, with doses</li>
                    <li>Past psychiatric medications, how long you took them and why you stopped</li>
                    <li>The name of your IEHP primary care doctor, and any approval or referral number</li>
                </ul>
                <p>You can fill in intake paperwork ahead of time on our <a href="/client-forms">client forms page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS and Brain Mapping</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>For depression that has not improved with medication, our clinicians may talk with you about <a href="/tms">TMS therapy</a>, which is delivered through our sister practice, Karma TMS. Brain mapping (qEEG) is also part of the care we offer. Coverage for TMS is decided plan by plan. Our article <a href="/is-tms-therapy-covered-by-insurance-complete-guide-for">is TMS therapy covered by insurance</a> explains how that review usually goes.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Get Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM, with your IEHP card in hand. We will confirm your plan, check whether IEHP needs anything first, and book you at the office closest to you or by telehealth. You can also send a request through our <a href="<?php echo url('contact'); ?>">contact page</a> and we will call you back.</p>
                <p>Coverage depends on your plan and eligibility on the day of your visit, so we verify it every time. Have a different plan? See our <a href="/insurance-rates">insurance and rates page</a> for the full list.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related_heading = 'Other Plans and Related Care'; $related = [['insurance-rates', 'Insurance we accept'], ['medicare-psychiatrist', 'Medicare psychiatrist'], ['desert-oasis-healthcare-psychiatrist', 'Desert Oasis Healthcare'], ['anthem-blue-cross-psychiatrist', 'Anthem Blue Cross'], ['blue-shield-of-california-psychiatrist', 'Blue Shield of California'], ['aetna-psychiatrist', 'Aetna'], ['cigna-psychiatrist', 'Cigna and Evernorth'], ['tricare-psychiatrist', 'Tricare and TriWest'], ['therapy', 'Therapy and counseling'], ['psychiatrist-near-twentynine-palms', 'Twentynine Palms office']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Check Your IEHP Benefits with Our Team'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
