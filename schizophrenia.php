<?php
$page_key = 'schizophrenia';
$page_title = 'Schizophrenia Treatment in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Schizophrenia and psychosis treatment in Palm Springs: careful evaluation, antipsychotic medication management and family support. Call (951) 297-8375 today.';
$breadcrumb_name = 'Schizophrenia Treatment';
$medical_page = true;
$faqs = [
    ['q' => 'Do you treat schizophrenia and other psychotic disorders?', 'a' => 'Yes. Our psychiatric team evaluates and treats schizophrenia and related psychotic disorders with medication management and ongoing follow-up. Tracy Mason, PMHNP-BC, lists psychotic disorders among her areas of clinical focus, and our psychiatrists are part of the same team.'],
    ['q' => 'Can a family member book the first appointment?', 'a' => 'A family member can call us to ask questions and help set up a visit. For an adult patient, the person being treated needs to agree to care and to any sharing of their health information. With their permission, we are glad to include family in visits.'],
    ['q' => 'Does schizophrenia have to be treated with medication?', 'a' => 'Antipsychotic medication is the core treatment for schizophrenia, and most people need it to keep symptoms under control. Therapy, family support and help with daily routines all add to it. Your prescriber will talk through the options, the likely side effects and how to monitor them.'],
    ['q' => 'Is TMS used for schizophrenia?', 'a' => 'No. TMS therapy at Karma Doctors is FDA-cleared for major depressive disorder and obsessive-compulsive disorder, not schizophrenia. If someone with schizophrenia also has depression, the psychiatrist will look at the whole picture before suggesting any treatment.'],
    ['q' => 'What should I do if someone is in a psychiatric crisis?', 'a' => 'If anyone is in danger of hurting themselves or others, call 911. You can also call or text 988, the Suicide &amp; Crisis Lifeline, any time. Our office is for scheduled outpatient care, Monday to Friday, 9 AM to 5 PM.'],
    ['q' => 'Do you accept insurance for schizophrenia treatment?', 'a' => 'We accept many plans, including Medicare, IEHP, Tricare and most major commercial insurers. Benefits differ, so please check your mental health coverage. The full list is on our <a href="/insurance-rates">insurance and rates page</a>.'],
];
$page_schema = [[
    '@type' => 'MedicalCondition',
    '@id' => 'https://karmadocs.com/schizophrenia#topic',
    'name' => 'Schizophrenia',
    'alternateName' => ['Psychotic disorder', 'Psychosis'],
    'description' => 'A chronic mental health condition that affects how a person thinks, feels and perceives reality, with symptoms such as hallucinations, delusions and disorganized thinking.',
    'possibleTreatment' => [
        ['@type' => 'MedicalTherapy', 'name' => 'Antipsychotic medication management'],
        ['@type' => 'MedicalTherapy', 'name' => 'Psychotherapy and family support'],
    ],
]];
$related_heading = 'Related Care and Reading';
$related = [
    ['what-are-the-5-causes-of-schizophrenia', 'What causes schizophrenia?'],
    ['psychiatric-evaluation', 'Psychiatric evaluation'],
    ['medication-management', 'Medication management'],
    ['therapy', 'Therapy and counseling'],
    ['bipolar', 'Bipolar disorder treatment'],
    ['telehealth-psychiatry', 'Telehealth psychiatry'],
    ['insurance-rates', 'Insurance we accept'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Psychotic Disorders</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Schizophrenia Treatment in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Steady, long-term psychiatric care for schizophrenia and psychosis, with medication managed carefully and families welcome at the table.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Care for Schizophrenia and Psychosis</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Schizophrenia changes how a person takes in the world. Thoughts can become hard to follow, beliefs can drift away from what others see, and voices or other perceptions can feel completely real. It usually first shows up in the late teens or twenties, and it tends to come and go over a lifetime.</p>
                <p>It is also a condition that people live with, work with and raise families with when care is steady. The goal of treatment is fewer and milder episodes, fewer hospital stays, and a daily life that feels like your own again.</p>
                <p>At Karma Doctors &amp; Associates, our psychiatrists, physician assistants and psychiatric nurse practitioner see adults and adolescents with schizophrenia and other psychotic disorders at our offices in Palm Springs, Rancho Mirage and Twentynine Palms. Tracy Mason, PMHNP-BC, who has worked in inpatient, outpatient and community psychiatry, lists psychotic disorders among her clinical focus areas.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Signs That Point to Psychosis</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Clinicians often sort symptoms into three groups. Not everyone has all of them, and they can look different from one person to the next.</p>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i>Positive symptoms</h3>
                        <p>Experiences added on top of normal thinking: hearing or seeing things others do not, fixed beliefs that are not based in reality, and speech or behavior that is hard to follow.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Negative symptoms</h3>
                        <p>Things that fade: less motivation, flat facial expression, pulling away from people, and less interest in activities that used to matter. These are often mistaken for depression or laziness.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-clipboard-list text-brand-purple mr-2"></i>Cognitive symptoms</h3>
                        <p>Trouble with attention, memory and planning. These can make school, work and paperwork much harder, even when other symptoms are calm.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Early warning signs</h3>
                        <p>Families often notice changes first: poor sleep, falling grades or work, suspicion of others, odd new ideas, or a loved one who seems far away. Getting care early can matter.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How We Evaluate Psychosis</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Psychosis is a symptom, not a single diagnosis. The same hallucinations or delusions can come from schizophrenia, bipolar disorder, severe depression, substance use, some medications or a medical illness. Sorting that out is the first job.</p>
                <p>A <a href="/psychiatric-evaluation">psychiatric evaluation</a> at Karma Doctors usually covers:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>A detailed history of symptoms, when they started and how they have changed</li>
                    <li>Mood history, since <a href="/bipolar">bipolar disorder</a> and depression can both include psychotic features</li>
                    <li>Alcohol, cannabis, stimulant and other substance use, which can trigger or worsen psychosis</li>
                    <li>Current medications and any past antipsychotics, including what helped and what caused side effects</li>
                    <li>Physical health, and whether lab work or a check with your primary care doctor is needed to rule out medical causes</li>
                    <li>Input from family or others close to you, if you agree</li>
                </ul>
                <p>If you want to understand where schizophrenia comes from, our article on <a href="/what-are-the-5-causes-of-schizophrenia">the main causes of schizophrenia</a> walks through genetics, brain chemistry, development, stress and substance use.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Antipsychotic Medication Management</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Antipsychotic medication is the foundation of schizophrenia treatment. It can quiet hallucinations and delusions, lower the chance of relapse and make it easier to take part in therapy, work and family life.</p>
                <p>Our <a href="/medication-management">medication management</a> follows the same approach we use for every condition: start at the lowest effective dose, adjust slowly, and keep a close eye on side effects. For antipsychotics that means checking:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Weight, blood sugar and cholesterol, since some antipsychotics affect metabolism</li>
                    <li>Restlessness, stiffness, tremor or unusual movements</li>
                    <li>Sleepiness, dizziness and how the medicine fits into your day</li>
                    <li>Whether symptoms are improving enough to make side effects worth it</li>
                </ul>
                <p>Some people do better on a long-acting injectable form of an antipsychotic, given every few weeks or months instead of a daily pill. If daily doses are hard to keep up with, ask your prescriber whether that option fits your situation and where it can be given.</p>
                <p>Please do not stop an antipsychotic on your own, even if you feel well. Stopping suddenly is one of the most common reasons symptoms come back. If something about the medicine bothers you, tell us, and we will work on it together.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Therapy, Routine and Family Support</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medication works best with support around it. Depending on what you need, your plan may also include:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Talk therapy:</strong> our licensed therapists offer <a href="/therapy">therapy and counseling</a>, including CBT, which can help with stress, mood and coping with symptoms that linger.</li>
                    <li><strong>Sleep and routine:</strong> regular sleep, meals and activity help keep symptoms steady. Poor sleep is often an early warning sign of relapse.</li>
                    <li><strong>Avoiding triggers:</strong> cannabis, stimulants and heavy alcohol use can bring psychosis back. We talk about this openly and without judgment.</li>
                    <li><strong>A relapse plan:</strong> a short written list of your early warning signs and who to call, made while you are well.</li>
                </ul>
                <p>Families carry a lot. With your permission, we are glad to include a parent, partner or other support person in visits, answer their questions, and help everyone agree on what to watch for.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Ongoing Follow-Up in Person or by Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Schizophrenia care is long-term. Early on, follow-up visits are closer together while we find the right medicine and dose. Once things are stable, visits usually spread out, but we keep checking in on symptoms, side effects and physical health.</p>
                <p>Many follow-up visits can be done by <a href="/telehealth-psychiatry">secure telehealth</a>, which helps if driving is hard or you live farther out in the Coachella Valley or high desert. Some visits, and some lab work, will still need to be in person.</p>
                <p>We accept many insurance plans, including Medicare, IEHP, Tricare and TriWest. See <a href="/insurance-rates">insurance and rates</a> for the full list, or call and our team will help check your benefits.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">When It Is an Emergency</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We are an outpatient practice, open Monday to Friday, 9 AM to 5 PM. We are not set up for emergencies.</p>
                <p>If someone is talking about suicide, threatening to hurt anyone, or is too unwell to stay safe, call 911 or go to the nearest emergency room. You can also call or text 988, the Suicide &amp; Crisis Lifeline, at any hour. Once the crisis has passed, we can help with follow-up care.</p>
                <p>If you are worried about someone but there is no immediate danger, call us at <a href="tel:+19512978375">(951) 297-8375</a>. We can talk through what you are seeing and how to get them evaluated.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Talk to a Psychiatrist About Schizophrenia Care'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
