<?php
$page_key = 'psychiatric-evaluation';
$page_title = 'Psychiatric Evaluation in Palm Springs | Karma Doctors';
$meta_desc = 'New patient? Book a psychiatric evaluation in Palm Springs, Rancho Mirage or Twentynine Palms. See what to bring and what happens next. Call (951) 297-8375.';
$breadcrumb_name = 'Psychiatric Evaluation';
$medical_page = true;
$faqs = [
    ['q' => "How long does a first psychiatric evaluation take?", 'a' => "Plan for a longer visit than a usual follow-up, because your clinician needs your full history before suggesting treatment. Our front desk will tell you how much time to set aside when you book, and it helps to arrive a little early if you still have forms to complete."],
    ['q' => "Do I need a referral to see a psychiatrist?", 'a' => "You can usually call us directly at (951) 297-8375. Some insurance plans ask for a referral from your primary care doctor before they pay for mental health care, so check with your plan first. Our <a href='/insurance-rates'>insurance page</a> lists the questions worth asking."],
    ['q' => "Will I get a prescription at my first visit?", 'a' => "Sometimes. If medication fits your plan and it is safe to start, your clinician may prescribe at the first visit. Other times they may want past records, lab work or a second visit first. Prescribing decisions follow your clinician's judgment and federal and California rules."],
    ['q' => "Can I fill out the new patient forms before my appointment?", 'a' => "Yes. The patient information and consent form, intake form and HIPAA form are on our <a href='/client-forms'>client forms page</a>. Completing them ahead of time saves time at the visit, but you can also fill them out at your first appointment."],
    ['q' => "Do you evaluate teenagers?", 'a' => "Yes. We see adolescents and adults. A parent or guardian usually takes part in a teen's first visit, and the clinician will also want time to hear from the teen directly. Call us and we will match your teen with a clinician who works with that age group."],
    ['q' => "Does the evaluation check whether I can have TMS?", 'a' => "Yes. If depression or OCD has not improved with medication, your clinician will review your treatment history and screen for anything that could rule out <a href='/tms'>TMS therapy</a>. You can also take our short <a href='/tms-quiz'>TMS quiz</a> before you call."],
    ['q' => "What if I already have a therapist or another doctor?", 'a' => "Tell us at your first visit. With your written permission, your clinician can share information with other people involved in your care, such as your therapist or primary care doctor, so everyone works from the same picture."],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">New Patients</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Psychiatric Evaluation in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Every new patient at Karma Doctors &amp; Associates starts with a full psychiatric evaluation. Here is who you will see, what to bring, and what happens after.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What a Psychiatric Evaluation Is</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>A psychiatric evaluation is a longer first appointment where a clinician gets to know you before recommending any treatment. It is the starting point for every new patient, whether you called about medication, therapy or TMS.</p>
                <p>The goal is an accurate picture: what you are dealing with, how long it has been going on, what has helped and what has not. A plan built on that picture usually fits better than one built on a quick checklist.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Who you will see</h3>
                <p>Evaluations are done by our psychiatric team, led by medical director Dr. Keerthy Sunder, MD, a double board-certified psychiatrist with more than 30 years of experience. Depending on your needs, age and schedule, you may meet one of our psychiatrists, such as Lyle Forehand, M.D., Benjamin Vanderschelden, M.D. or Yucui Chen, M.D., or one of the physician assistants or the psychiatric nurse practitioner on the same team.</p>
                <p>If you have a preference, such as a clinician with experience in combat trauma, ADHD or treating teens, tell our front desk when you book.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Happens at Your First Visit</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Expect a conversation, not a test you can fail. Your clinician will ask about:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Your current symptoms and how they affect sleep, work, school and relationships</li>
                    <li>Past diagnoses, hospital stays and any therapy you have had</li>
                    <li>Every mental health medication you have tried, the dose, how long you took it and why you stopped</li>
                    <li>Your medical history, current prescriptions and supplements</li>
                    <li>Mental health conditions in your family</li>
                    <li>Alcohol, cannabis and other substance use, asked so treatment is safe, not to judge you</li>
                    <li>What you want to be different</li>
                </ul>
                <p>If <a href="<?php echo url('tms'); ?>" class="text-brand-purple font-semibold underline">TMS therapy</a> might be an option, your clinician also checks whether you are a candidate and screens for things that can rule it out, for example some metal or electronic implants in or near the head.</p>
                <p>You will have time for your own questions. Many people bring a short written list so nothing gets forgotten.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Optional genetic testing</h3>
                <p>If you have had side effects or poor results with several medications, your clinician may suggest pharmacogenomic testing. This genetic test shows how your body processes certain medications and can help narrow the choices. It is optional, and your clinician will explain whether it makes sense for you.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Prepare</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>A little preparation makes the first visit far more useful. Please bring:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>A list of everything you take now, with doses: prescriptions, over-the-counter medicines and supplements</li>
                    <li>A list of past mental health medications, even a rough one</li>
                    <li>Records from a previous psychiatrist, therapist or primary care doctor, if you can get them</li>
                    <li>Your insurance card and a photo ID</li>
                    <li>Your completed intake forms, if you filled them out ahead of time</li>
                </ul>
                <p>Our new patient forms are on the <a href="<?php echo url('client-forms'); ?>" class="text-brand-purple font-semibold underline">client forms page</a>. You can complete them before your appointment to save time, or fill them out at the first visit.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Check your insurance first</h3>
                <p>We accept many plans, including Aetna, Anthem, Blue Shield of California, Cigna, Health Net, IEHP, Magellan, Medicare, Optum, United Healthcare, Tricare and TriWest. Before your visit, call your plan and ask whether you have mental health benefits, whether you have met your deductible, whether there is a yearly session limit and whether you need a referral from your primary care doctor.</p>
                <p>The full list is on our <a href="<?php echo url('insurance-rates'); ?>" class="text-brand-purple font-semibold underline">insurance and rates page</a>. If you plan to pay privately, call us for current rates. Please give at least 24 hours' notice if you need to cancel.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Happens After the Evaluation</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Your clinician will explain what they found and suggest a plan. You decide on it together. Depending on what is going on, such as <a href="<?php echo url('depression'); ?>" class="text-brand-purple font-semibold underline">depression</a>, <a href="<?php echo url('anxiety'); ?>" class="text-brand-purple font-semibold underline">anxiety</a>, <a href="<?php echo url('ptsd'); ?>" class="text-brand-purple font-semibold underline">PTSD</a> or <a href="<?php echo url('adhd'); ?>" class="text-brand-purple font-semibold underline">ADHD</a>, a plan often includes one or more of these:</p>
            </div>
            <div class="grid md:grid-cols-2 gap-6 mt-8">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-pills text-brand-purple mr-2"></i> Medication management</h3>
                    <p class="text-gray-700 leading-relaxed">We start with the lowest effective dose and adjust slowly. Follow-ups are often every 2 to 4 weeks at first, then about every 3 months once you are stable. <a href="<?php echo url('medication-management'); ?>" class="text-brand-purple font-semibold underline">About medication management</a>.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heart text-brand-purple mr-2"></i> Therapy</h3>
                    <p class="text-gray-700 leading-relaxed">Talk therapy with one of our licensed marriage and family therapists, on its own or alongside medication. <a href="<?php echo url('therapy'); ?>" class="text-brand-purple font-semibold underline">About therapy</a>.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i> TMS therapy</h3>
                    <p class="text-gray-700 leading-relaxed">FDA-cleared, non-invasive treatment for depression and OCD, given in daily sessions over 4 to 6 weeks. Our intake team handles insurance pre-authorization.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-check-circle text-brand-purple mr-2"></i> Daily habits</h3>
                    <p class="text-gray-700 leading-relaxed">Sleep, nutrition, movement and mindfulness, built into the plan where they help.</p>
                </div>
            </div>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed mt-8">
                <p>Many follow-up visits can happen by secure video. See <a href="<?php echo url('telehealth-psychiatry'); ?>" class="text-brand-purple font-semibold underline">telehealth psychiatry</a> for what works well online and what needs an office visit.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Evaluations for Adolescents and Adults</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We see adolescents, adults and older adults. For teens, a parent or guardian usually takes part in the first visit, and the clinician will also want time to hear from the teen alone.</p>
                <p>Kenneth Granados, DMSc, PA-C and Tracy Mason, PMHNP-BC both work with adolescents. Younger patients call for extra care with medication choices and doses, and our team takes a conservative approach.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Three Offices, Plus Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We see patients Monday to Friday, 9:00 AM to 5:00 PM, at three offices:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="<?php echo url('psychiatrist-near-palm-springs'); ?>" class="text-brand-purple font-semibold underline">Palm Springs</a>: 560 S. Paseo Dorotea, Suite 4-A, Palm Springs, CA 92264</li>
                    <li><a href="<?php echo url('psychiatrist-near-rancho-mirage'); ?>" class="text-brand-purple font-semibold underline">Rancho Mirage</a>: 35400 Bob Hope Dr. Suite 206-A, Rancho Mirage, CA 92270</li>
                    <li><a href="<?php echo url('psychiatrist-near-twentynine-palms'); ?>" class="text-brand-purple font-semibold underline">Twentynine Palms</a>: 72724 29 Palms Hwy. Suite 107-A, Twentynine Palms, CA 92277</li>
                </ul>
                <p>Patients also come from Palm Desert, Cathedral City, Indio, La Quinta and Yucca Valley. See <a href="<?php echo url('areas-we-serve'); ?>" class="text-brand-purple font-semibold underline">areas we serve</a>. Ask our team whether your first evaluation can be by video or should be in person. That depends on your needs and on what may be prescribed.</p>
                <p>An evaluation is a scheduled appointment, not emergency care. If you are thinking about suicide or are in crisis, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
                <p>Have more questions? Our <a href="<?php echo url('faq'); ?>" class="text-brand-purple font-semibold underline">patient FAQ</a> covers insurance, TMS, telehealth and more.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related = [['conditions', 'Conditions we treat'], ['treatments', 'Treatments we offer'], ['pharmacogenomic-testing', 'Pharmacogenomic testing'], ['adolescent-psychiatry', 'Teen evaluations'], ['geriatric-psychiatry', 'Older adults']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Book Your Psychiatric Evaluation'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
