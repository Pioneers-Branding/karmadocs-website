<?php
$page_key = 'tms-for-anxiety';
$page_title = 'TMS for Anxiety in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Can TMS help anxiety? What the FDA clearance covers, how TMS helps anxious depression, and who may be a candidate in Palm Springs. Call (951) 297-8375 to ask.';
$breadcrumb_name = 'TMS for Anxiety';
$medical_page = true;
$faqs = [
    ['q' => 'Is TMS FDA-cleared for anxiety?', 'a' => 'Not for anxiety disorders on their own, such as generalized anxiety disorder or panic disorder. TMS is FDA-cleared for major depressive disorder and OCD, and one deep TMS system is also cleared to reduce anxiety symptoms in adults who have major depression. Any other use for anxiety is off-label.'],
    ['q' => 'What is anxious depression?', 'a' => 'It is major depression with strong anxiety alongside it: constant worry, restlessness, tension and trouble relaxing. It is very common, and it can make depression harder to treat with medication alone.'],
    ['q' => 'Will insurance pay for TMS for anxiety?', 'a' => 'Plans usually cover TMS for major depression after medication trials, and that can include depression with anxiety. TMS for an anxiety disorder alone is off-label and usually not covered. Our intake team checks your benefits before anything starts. See <a href="/insurance-rates">insurance and rates</a>.'],
    ['q' => 'Can I keep taking my anxiety medication during TMS?', 'a' => 'Usually, yes. Most people continue their medication and therapy during a TMS course. Some medications need review first, so bring a full list to your evaluation and do not change anything without your prescriber.'],
    ['q' => 'Does TMS make anxiety worse at first?', 'a' => 'The tapping and clicking can feel strange in the first session or two, and some people feel a little on edge until they know what to expect. Our technicians explain each step, and you can pause if you need to. Scalp discomfort and headache are the most common side effects and usually ease over the course.'],
    ['q' => 'How long does a course take?', 'a' => 'A typical course runs four to six weeks, with short sessions on most weekdays. Your psychiatrist will explain the plan for your situation.'],
];
$page_schema = [[
    '@type' => 'MedicalTherapy',
    '@id' => 'https://karmadocs.com/tms-for-anxiety#topic',
    'name' => 'Transcranial magnetic stimulation (TMS) for anxiety symptoms',
    'alternateName' => 'TMS for anxious depression',
    'description' => 'Non-invasive magnetic stimulation of brain circuits. FDA-cleared for major depressive disorder and OCD; one deep TMS system is also cleared to reduce anxiety symptoms in adults with major depression.',
    'relevantSpecialty' => 'Psychiatric',
]];
$related_heading = 'Related Care and Reading';
$related = [
    ['anxiety', 'Anxiety treatment'],
    ['tms', 'TMS therapy'],
    ['tms-for-ocd', 'TMS for OCD'],
    ['treatment-resistant-depression', 'Treatment-resistant depression'],
    ['what-are-the-best-treatments-for-anxiety', 'Best treatments for anxiety'],
    ['physical-symptoms-of-anxiety-most-people-dont-recognize', 'Physical symptoms of anxiety'],
    ['tms-quiz', 'Take the TMS quiz'],
    ['insurance-rates', 'Insurance we accept'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">TMS Therapy</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">TMS for Anxiety in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">When worry and tension come with depression that medication has not fixed, TMS may help with both. Here is what it can and cannot do, explained plainly.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Can TMS Help Anxiety?</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>It depends on what kind of anxiety you have. That is the honest answer, and it matters for both your care and your insurance.</p>
                <p><a href="/tms">TMS therapy</a> uses focused magnetic pulses to stimulate brain circuits from outside the head. At Karma Doctors &amp; Associates it is FDA-cleared for two conditions: major depressive disorder and <a href="/tms-for-ocd">obsessive-compulsive disorder</a>. On top of that, one deep TMS system has FDA clearance to reduce anxiety symptoms in adults who have major depression, often called anxious depression.</p>
                <p>TMS is not FDA-cleared for generalized anxiety disorder, panic disorder or social anxiety on their own. Some clinicians use it for these off-label, and research is ongoing, but off-label TMS is usually not covered by insurance.</p>
                <p>Yucui Chen, M.D., a board-certified psychiatrist on our team, specializes in treatment-resistant depression and anxiety disorders using advanced TMS protocols. She and our other psychiatrists will tell you plainly which group you fall into.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Anxiety and Depression Often Travel Together</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Many people who come to us for depression also live with heavy anxiety. They wake up already worried. Their chest is tight, their shoulders ache, and their mind will not slow down at night. Some do not realize how much of what they feel is anxiety until someone asks.</p>
                <p>If that sounds familiar, our article on <a href="/physical-symptoms-of-anxiety-most-people-dont-recognize">physical symptoms of anxiety most people miss</a> is a useful read.</p>
                <p>Anxious depression tends to be harder to treat with medication alone. People may cycle through several antidepressants, or stop them because side effects made the anxiety worse. When that happens, TMS for depression with anxiety symptoms is one of the options worth asking about.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Who May Be a Candidate</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>TMS for anxiety symptoms is usually considered for adults who:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Have a diagnosis of major depressive disorder, with significant anxiety alongside it</li>
                    <li>Have tried antidepressants at a proper dose and for long enough without enough relief</li>
                    <li>Could not stay on medication because of side effects</li>
                    <li>Want to add a non-medication option to their current care</li>
                </ul>
                <p>Some people are not good candidates. Non-removable metal in or near the head, certain implanted devices and a history of seizures all need careful review.</p>
                <p>If your main problem is anxiety without depression, TMS is usually not the first step. Therapy and medication come first, and our <a href="/anxiety">anxiety treatment page</a> explains those options. For an overview of what works, read <a href="/what-are-the-best-treatments-for-anxiety">the best treatments for anxiety</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Treatment Looks Like</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Evaluation</h3>
                        <p>A psychiatric evaluation confirms the diagnosis, reviews past medications and screens for anything that would make TMS unsafe.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i>First session</h3>
                        <p>The team measures the right strength for your brain, called your motor threshold, and fits the coil or helmet.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-clipboard-list text-brand-purple mr-2"></i>The course</h3>
                        <p>Short sessions on most weekdays for about four to six weeks. You stay awake, and you can drive yourself home after.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Tracking</h3>
                        <p>We check depression and anxiety scores along the way, so you and your psychiatrist can see what is changing.</p>
                    </div>
                </div>
                <p>The most common side effects are scalp discomfort and headache, which usually ease as the course goes on. Serious side effects are rare.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS Works Best Alongside Other Care</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>TMS is one part of a plan, not a replacement for everything else. Most patients keep their current medication during a course, and any change is made with their prescriber through our <a href="/medication-management">medication management</a> service.</p>
                <p>Therapy matters too. Our licensed therapists use CBT and DBT skills that teach you to catch anxious thinking, ride out intense moments and get back to the things anxiety made you avoid. Some patients find therapy easier to use once their mood starts to lift. See <a href="/therapy">therapy and counseling</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Insurance and Getting Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Most major plans, including Medicare, cover TMS for major depression when medication has not worked, and that can include depression with strong anxiety. Plans usually want records of the medications you tried. TMS for an anxiety disorder alone is off-label and usually not covered.</p>
                <p>Our intake team checks your benefits and handles pre-authorization. If your plan will not cover TMS, we will tell you before anything starts and talk through other options, including private pay. Accepted plans are on our <a href="/insurance-rates">insurance and rates page</a>.</p>
                <p>For a quick first read, take our <a href="/tms-quiz">TMS quiz</a>. Then call <a href="tel:+19512978375">(951) 297-8375</a> to book an evaluation at our Palm Springs, Rancho Mirage or Twentynine Palms office.</p>
                <p>If anxiety ever comes with thoughts of harming yourself, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Ask Whether TMS Fits Your Anxiety'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
