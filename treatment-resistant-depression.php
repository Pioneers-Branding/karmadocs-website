<?php
$page_key = 'treatment-resistant-depression';
$page_title = 'Treatment-Resistant Depression in Palm Springs, CA | KDA';
$meta_desc = 'Still depressed after two or more antidepressants? Palm Springs psychiatrists offer TMS, medication review and optional genetic testing. Call (951) 297-8375.';
$breadcrumb_name = 'Treatment-Resistant Depression';
$medical_page = true;
$faqs = [
    ['q' => 'What counts as treatment-resistant depression?', 'a' => 'Most clinicians use the term when major depression has not improved enough after at least two antidepressants, each taken at a proper dose for long enough. Insurance plans often use a similar rule when deciding whether to cover TMS.'],
    ['q' => 'Is TMS covered by insurance for treatment-resistant depression?', 'a' => 'Most major plans, including Medicare, cover TMS for major depressive disorder when medication has not worked. Plans usually ask for records of past medication trials and sometimes therapy. Our intake team checks your benefits and handles pre-authorization. See <a href="/insurance-rates">insurance and rates</a>.'],
    ['q' => 'Do I have to stop my antidepressant to start TMS?', 'a' => 'No. Many people stay on their current medication during a TMS course. Any change to medication is made with your prescriber. Please do not stop or change medication on your own.'],
    ['q' => 'Do you offer ketamine or Spravato?', 'a' => 'Our team can talk with you about every option that may fit, including newer medications for treatment-resistant depression. Call us to ask what is available for your situation and, if it is not something we provide, where you can be referred.'],
    ['q' => 'Can genetic testing tell me which antidepressant will work?', 'a' => 'Not exactly. Pharmacogenomic testing shows how your body is likely to process certain medications, which can help narrow choices and avoid some side effects. It cannot promise which medicine will work. It is optional. Read more on our <a href="/pharmacogenomic-testing">pharmacogenomic testing page</a>.'],
    ['q' => 'What should I bring to my first visit?', 'a' => 'A list of every antidepressant and other psychiatric medication you have tried, with doses and how long you took each one, plus any side effects. Pharmacy printouts and names of past prescribers and therapists help a lot, especially for insurance approval.'],
];
$page_schema = [[
    '@type' => 'MedicalCondition',
    '@id' => 'https://karmadocs.com/treatment-resistant-depression#topic',
    'name' => 'Treatment-resistant depression',
    'alternateName' => 'Treatment-resistant major depressive disorder',
    'description' => 'Major depression that has not improved enough after two or more adequate antidepressant trials.',
    'possibleTreatment' => [
        ['@type' => 'MedicalTherapy', 'name' => 'Transcranial magnetic stimulation (TMS)'],
        ['@type' => 'MedicalTherapy', 'name' => 'Psychiatric medication management'],
        ['@type' => 'MedicalTherapy', 'name' => 'Psychotherapy'],
    ],
]];
$related_heading = 'Related Care and Reading';
$related = [
    ['tms', 'TMS therapy for depression'],
    ['tms-vs-antidepressants', 'TMS vs antidepressants'],
    ['depression', 'Depression treatment'],
    ['pharmacogenomic-testing', 'Pharmacogenomic testing'],
    ['treatment-resistant-depression-when-medication-stops-working', 'When medication stops working'],
    ['the-effectiveness-of-tms-on-treatment-resistant-depression', 'How well TMS works for TRD'],
    ['can-depression-come-back-after-treatment', 'Can depression come back?'],
    ['insurance-rates', 'Insurance we accept'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">When Medication Has Not Worked</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Treatment-Resistant Depression Care in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">If you have tried two or more antidepressants and still feel stuck, there are more options. Our psychiatrists take a fresh look and build a plan that includes FDA-cleared TMS.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">You Are Not Out of Options</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Many people come to us after years of trying one antidepressant after another. Some helped a little. Some caused side effects that were worse than the low mood. Some stopped working after a while. By then it is easy to feel like nothing will help.</p>
                <p>That experience has a name: treatment-resistant depression. It usually means major depression that has not improved enough after at least two antidepressants, each taken at a proper dose for long enough. It is common, and it is not a sign that you did something wrong.</p>
                <p>At Karma Doctors &amp; Associates, treatment-resistant depression is a large part of what we do. Yucui Chen, M.D., a board-certified psychiatrist on our team, specializes in treatment-resistant depression using advanced TMS protocols. Our medical director, Dr. Keerthy Sunder, MD, is a double board-certified psychiatrist with more than three decades of clinical experience.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Step One: A Fresh Look at the Diagnosis</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Before adding another medicine, we check whether the earlier ones had a fair chance, and whether something else is getting in the way. A <a href="/psychiatric-evaluation">psychiatric evaluation</a> for treatment-resistant depression looks at:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Your medication history:</strong> each drug, the dose, how long you took it and why it stopped</li>
                    <li><strong>The diagnosis itself:</strong> bipolar depression, for example, often responds poorly to antidepressants alone</li>
                    <li><strong>Other conditions:</strong> anxiety, PTSD, ADHD and sleep problems can all keep depression going</li>
                    <li><strong>Physical health:</strong> thyroid problems, chronic pain and some medications can drag mood down</li>
                    <li><strong>Life load:</strong> grief, trauma, money and relationship stress, which medication alone will not fix</li>
                </ul>
                <p>Sometimes this review changes the plan completely. More often it narrows down what to try next and why.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS Therapy for Treatment-Resistant Depression</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p><a href="/tms">Transcranial magnetic stimulation (TMS)</a> is an FDA-cleared, non-invasive treatment for major depressive disorder. A magnetic coil placed against the head sends focused pulses to the area of the brain tied to mood regulation. There is no anesthesia, and you can drive yourself home or back to work after each session.</p>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-clipboard-list text-brand-purple mr-2"></i>The schedule</h3>
                        <p>Sessions on most weekdays for about four to six weeks. Each session is short, and you are awake and seated the whole time.</p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i>How it feels</h3>
                        <p>A tapping on the scalp and a clicking sound. Mild scalp discomfort or headache is common early and usually eases as the course goes on.</p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Who oversees it</h3>
                        <p>Certified TMS technicians run each session, overseen by our physicians, with mood checks along the way using validated depression scales.</p>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Coverage</h3>
                        <p>Most major plans, including Medicare, cover TMS for major depression when medication has not worked. We handle the pre-authorization.</p>
                    </div>
                </div>
                <p>On our TMS page we share our numbers: 58% of patients respond, and 37% reach full remission. Results differ from person to person, and no treatment works for everyone. To compare it with another medication trial, read <a href="/tms-vs-antidepressants">TMS vs antidepressants</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Rethinking Medication</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>TMS is not the only next step. Depending on your history, your prescriber may suggest:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Raising a dose that was never pushed high enough, or giving a medicine more time</li>
                    <li>Switching to an antidepressant from a different class</li>
                    <li>Adding a second medicine to boost the first, such as an atypical antipsychotic used in a low, add-on dose</li>
                    <li>Simplifying a regimen that has grown too complicated, so side effects are easier to sort out</li>
                </ul>
                <p>If you have had side effects or poor results with several medications, we may suggest optional <a href="/pharmacogenomic-testing">pharmacogenomic testing</a>. It shows how your body processes certain drugs and can help narrow the choices.</p>
                <p>Some people ask about ketamine or esketamine. These are newer treatments for treatment-resistant depression. Your psychiatrist can talk through whether they make sense for you and, if needed, where they are available.</p>
                <p>All of this runs through our <a href="/medication-management">medication management</a> service: lowest effective dose, slow changes and close follow-up.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Therapy Still Matters</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Long depression changes habits: sleep slips, people pull back from friends, small tasks feel huge. Even when mood starts to lift, those patterns can hang on. Our licensed therapists offer <a href="/therapy">talk therapy</a>, including CBT, alongside medication or TMS, and with your permission your therapist and prescriber share notes.</p>
                <p>After a good response, the goal shifts to staying well. Our article on <a href="/can-depression-come-back-after-treatment">whether depression can come back after treatment</a> explains the warning signs and how maintenance care works. We also offer maintenance TMS sessions when they are needed.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Getting Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call us at <a href="tel:+19512978375">(951) 297-8375</a> or <a href="/contact">request an appointment</a>. We see patients in Palm Springs, Rancho Mirage and Twentynine Palms, and many follow-up visits can be done by telehealth.</p>
                <p>Gather what you can before your first visit: a list of medications you have tried, pharmacy records, and names of past prescribers and therapists. Plans that cover TMS usually ask for this history, so it speeds up approval. Our plans list is on the <a href="/insurance-rates">insurance and rates page</a>.</p>
                <p>Want more background first? Read <a href="/treatment-resistant-depression-when-medication-stops-working">what to do when medication stops working</a> and <a href="/the-effectiveness-of-tms-on-treatment-resistant-depression">how well TMS works for treatment-resistant depression</a>, or take our short <a href="/tms-quiz">TMS quiz</a>.</p>
                <p>If you are thinking about suicide, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/care-access.php'; ?>
    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Take the Next Step With Treatment-Resistant Depression'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
