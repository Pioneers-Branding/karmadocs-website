<?php
$page_key = 'adolescent-psychiatry';
$page_title = 'Teen Psychiatrist in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Teen psychiatrist in Palm Springs for depression, anxiety, ADHD and mood changes. Careful evaluation, a conservative approach to medication. Call us today.';
$breadcrumb_name = 'Adolescent Psychiatry';
$medical_page = true;
$page_schema = [[
    '@type'       => 'Service',
    '@id'         => 'https://karmadocs.com/adolescent-psychiatry#topic',
    'name'        => 'Adolescent and Teen Psychiatry',
    'serviceType' => 'Adolescent psychiatry',
    'description' => 'Psychiatric evaluation, medication management and therapy for teenagers with depression, anxiety, ADHD and other mental health conditions, with parents involved in care.',
    'provider'    => ['@id' => 'https://karmadocs.com/#organization'],
    'areaServed'  => [
        ['@type' => 'Place', 'name' => 'Palm Springs, CA'],
        ['@type' => 'Place', 'name' => 'Rancho Mirage, CA'],
        ['@type' => 'Place', 'name' => 'Twentynine Palms, CA'],
        ['@type' => 'Place', 'name' => 'Coachella Valley, CA'],
    ],
    'audience'    => ['@type' => 'PeopleAudience', 'audienceType' => 'Adolescents and their parents or guardians'],
]];
$faqs = [
    ['q' => 'Do you see teenagers?', 'a' => 'Yes. Karma Doctors sees adolescents, adults and older adults. If your child is younger, call us at (951) 297-8375 and ask. We will tell you whether one of our clinicians is the right fit or help you think about other options.'],
    ['q' => 'Does a parent need to come to the first visit?', 'a' => 'Usually, yes. A parent or guardian normally takes part in a teen\'s first visit to share history and give consent. The clinician will also want time to hear from your teen directly, sometimes without a parent in the room.'],
    ['q' => 'Will my teen be put on medication?', 'a' => 'Not automatically. Medication is one option among several, and we take a conservative approach with younger patients, starting low and going slowly. Many teens do well with therapy alone, and some use both. Any plan is discussed with you and your teen first.'],
    ['q' => 'Can my teen see a therapist instead of a psychiatrist?', 'a' => 'Our licensed marriage and family therapists offer talk therapy, and teens can see a therapist with or without a prescriber. If you are not sure which to start with, call us and we will help you choose.'],
    ['q' => 'Do you offer telehealth for teens?', 'a' => 'We offer secure telehealth for many follow-up visits. Some visits, including some first evaluations and some prescriptions such as stimulants, may need to be in person. We will tell you what applies.'],
    ['q' => 'What if my teen is in crisis?', 'a' => 'If your teen talks about suicide, self-harm or is in danger, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911. Our office is not an emergency service.'],
];
$related = [
    ['adhd', 'ADHD treatment'],
    ['anxiety', 'Anxiety treatment'],
    ['depression', 'Depression treatment'],
    ['psychiatric-evaluation', 'Psychiatric evaluation'],
    ['medication-management', 'Medication management'],
    ['therapy', 'Therapy and counseling'],
    ['telehealth-psychiatry', 'Telehealth psychiatry'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Adolescent Psychiatry</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Teen Psychiatrist in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">When your teen is struggling with mood, worry, focus or behavior, a careful evaluation is the place to start. We work with teens and their parents, together.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Psychiatric Care for Teenagers</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>The teen years bring big changes in sleep, school, friendships and identity. Some moodiness is normal. But when sadness, anxiety, anger or trouble focusing starts to take over, it helps to get a clear picture from someone trained to look closely.</p>
                <p>Karma Doctors &amp; Associates sees adolescents, adults and older adults at our offices in Palm Springs, Rancho Mirage and Twentynine Palms, and by telehealth. For teens, we start with a full <a href="/psychiatric-evaluation">psychiatric evaluation</a>, then build a plan with you and your teen. That plan may include therapy, medication, school support, or a mix.</p>
                <p>We take a conservative approach with younger patients. Treating teens calls for extra care with medication choices and doses, and we never treat a diagnosis as a reason to reach for a prescription first.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Signs It May Be Time to Get Help</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Every teen is different, and no single sign means something is wrong. What matters is change, how long it lasts, and how much it gets in the way. Consider an evaluation if you notice:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Sadness, irritability or hopelessness that lasts most days for two weeks or more</li>
                    <li>Pulling away from friends, family or activities they used to enjoy</li>
                    <li>Big changes in sleep or appetite</li>
                    <li>Worry or panic that keeps them from school, sports or social plans</li>
                    <li>Grades slipping because of trouble focusing, finishing work or sitting still</li>
                    <li>Rituals, repeated checking or intrusive thoughts that eat up time</li>
                    <li>Very high energy and little need for sleep, swinging to low periods</li>
                    <li>Talk of feeling worthless, being a burden, or not wanting to be here</li>
                </ul>
                <p>If your teen talks about suicide or self-harm, do not wait for an appointment. Call or text 988, or call 911.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Conditions We Help Teens With</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-moon text-brand-purple mr-2"></i>Depression</h3>
                        <p>In teens, depression often looks like irritability and withdrawal more than tears. Read about our <a href="/depression">depression treatment</a>.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heartbeat text-brand-purple mr-2"></i>Anxiety</h3>
                        <p>Constant worry, panic attacks, school avoidance and physical complaints like stomachaches. See our <a href="/anxiety">anxiety treatment</a> page.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-wave-square text-brand-purple mr-2"></i>ADHD</h3>
                        <p>Trouble with focus, organization and impulse control that shows up at home and at school. Learn about <a href="/adhd">ADHD evaluation and treatment</a>.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i>Mood, OCD and trauma</h3>
                        <p>Mood swings that may point to <a href="/bipolar">bipolar disorder</a>, <a href="/ocd">OCD</a>, and the effects of <a href="/ptsd">trauma</a>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What the First Visit Looks Like</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>A parent or guardian usually takes part in a teen's first visit. You know your child's history, and in most cases you will also give consent for treatment.</p>
                <p>The clinician will want time with your teen too. Teens often share more when a parent is not in the room, and that time matters. We will explain up front what stays private and what we would need to share with you, such as anything about safety.</p>
                <p>Expect questions about:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>What has changed, and when it started</li>
                    <li>Sleep, appetite, school, friends and activities</li>
                    <li>Family history of mental health conditions</li>
                    <li>Past counseling, medications or school evaluations</li>
                    <li>Physical health and any medications or supplements</li>
                </ul>
                <p>It helps to bring report cards, any school or testing reports, and a list of past medications. At the end, the clinician will talk through what they see and the options.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Our Approach to Medication for Teens</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medication can help many teens, but it is a decision to make slowly and together. Our clinicians start with the lowest dose that is likely to help, change one thing at a time, and check in often in the early weeks.</p>
                <p>Some medications carry specific warnings for young people. Antidepressants, for example, need closer watching for mood changes or new thoughts of self-harm in the first weeks. We will explain what to look for and how to reach us.</p>
                <p>Stimulants for ADHD have extra federal and California rules, and your clinician may need to see your teen in person before prescribing. You can read more on our <a href="/medication-management">medication management</a> page.</p>
                <p>Medication is never the only tool. Sleep, routine, exercise and therapy all play a part, and we will talk about those too.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Therapy and Family Involvement</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our licensed marriage and family therapists offer talk therapy for anxiety, depression, trauma and hard life changes. Approaches include cognitive behavioral therapy (CBT), DBT skills for handling intense emotions, and trauma-focused work. See <a href="/therapy">therapy and counseling</a> for more on how they work.</p>
                <p>For teens, therapy often works best when parents are part of the plan. That might mean a few joint sessions, or simply learning how to respond at home when worry or anger spikes. Problems rarely live in one person alone, and small changes at home can make therapy stick.</p>
                <p>Raymond Chung, LMFT, works with childhood anxiety and life transitions. Bethany Minick, LMFT, has experience supporting youth and families. Your teen can see a therapist alone, or alongside a prescriber who manages medication.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Who Your Teen May See</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our team includes psychiatrists, physician assistants, a psychiatric nurse practitioner and licensed therapists, led by medical director Dr. Keerthy Sunder, MD. Clinicians who list young people in their work include:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Tracy Mason, PMHNP-BC</strong>, a board-certified psychiatric nurse practitioner with more than 15 years in psychiatry, who cares for adolescents, adults and older adults.</li>
                    <li><strong>Kenneth Granados, DMSc, PA-C</strong>, who treats mental health conditions in children, adolescents, adults and older adults using medication, psychotherapy and other approaches.</li>
                </ul>
                <p>When you call, tell us your teen's age and what is going on. We will match you with a clinician who fits. If your child is younger than a teenager, ask us first so we can tell you whether we are the right fit. You can meet the whole team on our <a href="/about">about page</a>.</p>
                <p>Many follow-up visits can happen by <a href="/telehealth-psychiatry">telehealth</a>, which helps busy families and teens in school. We accept many insurance plans; see <a href="/insurance-rates">insurance and rates</a>.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Book an Evaluation for Your Teen'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
