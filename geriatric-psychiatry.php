<?php
$page_key = 'geriatric-psychiatry';
$page_title = 'Geriatric Psychiatrist in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Psychiatric care for older adults in Palm Springs and the Coachella Valley: late-life depression, anxiety and careful medication reviews. Medicare accepted.';
$breadcrumb_name = 'Geriatric Psychiatry';
$medical_page = true;
$page_schema = [[
    '@type'       => 'Service',
    '@id'         => 'https://karmadocs.com/geriatric-psychiatry#topic',
    'name'        => 'Geriatric Psychiatry for Older Adults',
    'serviceType' => 'Geriatric psychiatry',
    'description' => 'Psychiatric evaluation, medication management, therapy and TMS options for older adults with depression, anxiety and other mental health conditions, with Medicare accepted.',
    'provider'    => ['@id' => 'https://karmadocs.com/#organization'],
    'areaServed'  => [
        ['@type' => 'Place', 'name' => 'Palm Springs, CA'],
        ['@type' => 'Place', 'name' => 'Rancho Mirage, CA'],
        ['@type' => 'Place', 'name' => 'Twentynine Palms, CA'],
        ['@type' => 'Place', 'name' => 'Coachella Valley, CA'],
    ],
    'audience'    => ['@type' => 'PeopleAudience', 'audienceType' => 'Older adults and their families'],
]];
$faqs = [
    ['q' => 'Do you see older adults?', 'a' => 'Yes. We see adolescents, adults and older adults at our offices in Palm Springs, Rancho Mirage and Twentynine Palms, and by telehealth. Call (951) 297-8375 to set up a first visit.'],
    ['q' => 'Do you accept Medicare?', 'a' => 'Yes. Medicare is on our list of accepted plans, along with <a href="/desert-oasis-healthcare-psychiatrist">Desert Oasis Healthcare</a> and other insurers. Advantage plans set their own rules, so call with your card and we will check your coverage. See our <a href="/medicare-psychiatrist">Medicare psychiatrist page</a> for details.'],
    ['q' => 'Is depression a normal part of getting older?', 'a' => 'No. Losses and health changes are common later in life, and sadness after a loss is normal. But depression that lasts, drains energy and interest, or changes sleep and appetite is a medical condition, and it can be treated at any age.'],
    ['q' => 'Can a family member come to the appointment?', 'a' => 'Yes, with the patient\'s permission. A spouse, adult child or caregiver can help share history and keep track of the plan. We will still want some time with the patient on their own.'],
    ['q' => 'Is TMS an option for older adults?', 'a' => 'TMS is FDA-cleared for adults with major depressive disorder, and age alone does not rule it out. Your psychiatrist will review your health, implants and medications to decide whether it is safe and a good fit. Medicare generally covers TMS for depression when medical-necessity criteria are met.'],
    ['q' => 'Do you diagnose dementia?', 'a' => 'We focus on mental health conditions such as depression, anxiety and mood disorders. If memory problems are the main worry, we may suggest your primary care doctor or a memory specialist, and we can coordinate with them on any psychiatric care.'],
];
$related = [
    ['medicare-psychiatrist', 'Medicare psychiatrist'],
    ['desert-oasis-healthcare-psychiatrist', 'Desert Oasis Healthcare psychiatrist'],
    ['depression', 'Depression treatment'],
    ['tms', 'TMS therapy for depression'],
    ['medication-management', 'Medication management'],
    ['telehealth-psychiatry', 'Telehealth psychiatry'],
    ['psychiatric-evaluation', 'Psychiatric evaluation'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Care for Older Adults</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Geriatric Psychiatry in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Depression and anxiety later in life are common and treatable. We take time to look at the whole picture, including every medication you take. Medicare accepted.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Mental Health Care Later in Life</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Many people in the Coachella Valley are in their sixties, seventies and beyond. Retirement, a move, the loss of a spouse, chronic pain or a new diagnosis can all shake mood and sleep. Sometimes depression or anxiety shows up for the first time late in life. Sometimes an old problem comes back.</p>
                <p>None of this is just "getting older," and none of it has to be put up with. Karma Doctors &amp; Associates sees older adults at our offices in Palm Springs, Rancho Mirage and Twentynine Palms, and by secure telehealth. We accept Medicare and other plans.</p>
                <p>Care starts with a full <a href="/psychiatric-evaluation">psychiatric evaluation</a>. From there, we build a plan that fits your health, your other doctors and the way you want to live.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What We Treat in Older Adults</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-moon text-brand-purple mr-2"></i>Late-life depression</h3>
                        <p>In older adults, depression often shows up as tiredness, poor sleep, aches, low interest or "not feeling like myself" more than sadness. See <a href="/depression">depression treatment</a>.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heartbeat text-brand-purple mr-2"></i>Anxiety and worry</h3>
                        <p>Worry about health, money or family that will not switch off, panic, or fear that keeps you home. Learn about <a href="/anxiety">anxiety treatment</a>.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-leaf text-brand-purple mr-2"></i>Grief and life changes</h3>
                        <p>Loss of a partner, friends or independence. Grief is normal, but when it turns into depression that will not lift, care can help.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i>Long-standing conditions</h3>
                        <p>Ongoing care for <a href="/bipolar">bipolar disorder</a>, <a href="/ptsd">PTSD</a>, OCD and other conditions as health and medications change with age.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">A Careful Look at Every Medication</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Older adults often take several prescriptions from several doctors. Each one can affect mood, sleep, memory and balance, and they can affect each other. The body also handles medicine differently with age, so a dose that was fine at 50 may be too much at 75.</p>
                <p>That is why a medication review is part of every first visit. Please bring all of your pill bottles, or a full list, including:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Prescriptions from every doctor you see</li>
                    <li>Over-the-counter sleep aids, pain relievers and allergy pills</li>
                    <li>Vitamins, supplements and herbal products</li>
                    <li>Alcohol use, even if it is only a glass or two at night</li>
                </ul>
                <p>When psychiatric medication is the right call, we start with the lowest effective dose, go slowly, and watch for side effects such as dizziness, falls or confusion. Visits are often every few weeks when starting a medication, then about every three months once things are stable. Our <a href="/medication-management">medication management</a> page explains how follow-ups work.</p>
                <p>If you have had side effects or poor results with several medications, your clinician may also talk with you about optional pharmacogenomic testing, a genetic test that shows how your body processes certain medicines.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Working With Your Primary Care Doctor and Family</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Mood and memory problems can come from medical causes, such as thyroid problems, low vitamin levels, infections, pain or a medication side effect. With your permission, we can share notes with your primary care doctor and other specialists so everyone is working from the same list.</p>
                <p>Family can help a lot. A spouse, adult child or caregiver can come to visits if you want them there, share what they have noticed, and help keep track of the plan between appointments. We will always make time to talk with you on your own as well.</p>
                <p>We focus on mental health conditions such as depression and anxiety. If memory loss is the main worry, we may point you to your primary care doctor or a memory specialist, and coordinate on any psychiatric care.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Therapy and TMS as Options</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medication is not the only path. Our licensed therapists offer talk therapy for depression, anxiety, trauma and life changes, using approaches such as <a href="/cognitive-behavioral-therapy">cognitive behavioral therapy</a>. Therapy can help with grief, a new diagnosis, or adjusting to life after work. See <a href="/therapy">therapy and counseling</a>.</p>
                <p>For depression that has not improved with medication, or when side effects make medication hard to stay on, our team may talk with you about <a href="/tms">TMS therapy</a>. TMS is FDA-cleared for adults with major depressive disorder. It uses focused magnetic pulses, with no anesthesia and no added daily pill. Sessions run on weekdays for about four to six weeks, and you can drive yourself home afterward.</p>
                <p>TMS is not right for everyone. Certain metal implants and devices, and a history of seizures, need careful review. Medicare generally covers TMS for depression when medical-necessity criteria are met, and our intake team handles the pre-authorization.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Who You May See</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our team, led by medical director Dr. Keerthy Sunder, MD, includes psychiatrists, physician assistants, a psychiatric nurse practitioner and licensed therapists. Clinicians who list older adults in their work include:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Tracy Mason, PMHNP-BC</strong>, a board-certified psychiatric nurse practitioner with more than 15 years in psychiatry. She cares for adolescents, adults and geriatric patients, with a focus on depression, anxiety, mood disorders and PTSD.</li>
                    <li><strong>Kenneth Granados, DMSc, PA-C</strong>, who treats complex mental health conditions in adults and older adults using medication, psychotherapy and other approaches.</li>
                </ul>
                <p>You can meet everyone on our <a href="/about">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Getting Started, in Person or From Home</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call us and we will check your Medicare or other coverage before your first visit. If you have a Medicare Advantage plan, we will also check whether you need a referral. Read more on our <a href="/medicare-psychiatrist">Medicare psychiatrist page</a>.</p>
                <p>If driving is hard, many follow-up visits can happen by <a href="/telehealth-psychiatry">telehealth</a> from home. Some visits and some prescriptions may need to be in person, and we will tell you which.</p>
                <p>If you or someone you love is thinking about suicide, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Talk With a Psychiatrist About Care Later in Life'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
