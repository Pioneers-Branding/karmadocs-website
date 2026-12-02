<?php
$page_key = 'cognitive-behavioral-therapy';
$page_title = 'Cognitive Behavioral Therapy in Palm Springs | Karma Doctors';
$meta_desc = 'Cognitive behavioral therapy (CBT) and DBT skills in Palm Springs for anxiety, depression and trauma, with licensed therapists in person or by telehealth.';
$breadcrumb_name = 'Cognitive Behavioral Therapy';
$medical_page = true;
$page_schema = [[
    '@type'       => 'MedicalTherapy',
    '@id'         => 'https://karmadocs.com/cognitive-behavioral-therapy#topic',
    'name'        => 'Cognitive Behavioral Therapy (CBT)',
    'alternateName' => 'CBT',
    'description' => 'A structured talk therapy that looks at the links between thoughts, feelings and actions, used at Karma Doctors for anxiety, depression, trauma and life changes, alongside DBT skills.',
]];
$faqs = [
    ['q' => 'What is CBT used for?', 'a' => 'CBT is used for many problems, including anxiety, panic, depression, trauma-related symptoms, OCD and stress. At Karma Doctors, our therapists use it for anxiety, depression, trauma and hard life changes.'],
    ['q' => 'How long does CBT take?', 'a' => 'It depends on what you are working on. CBT is usually more structured and goal-focused than open-ended talk therapy, and your therapist will review progress with you along the way so you can decide together how long to continue.'],
    ['q' => 'Is CBT the same as DBT?', 'a' => 'They are related but not the same. CBT focuses on thoughts and behaviors. DBT, dialectical behavior therapy, adds skills for distress tolerance and emotional regulation. Raymond Chung, LMFT, uses DBT skills alongside CBT.'],
    ['q' => 'Can I do CBT by telehealth?', 'a' => 'Yes. We offer secure, HIPAA-compliant telehealth for ongoing therapy sessions, as well as in-person visits at our Coachella Valley offices. Ask our front desk which option works for the therapist you want to see.'],
    ['q' => 'Do I need to see a psychiatrist before starting therapy?', 'a' => 'No. You do not need a diagnosis or a psychiatrist visit to start therapy. If you are also thinking about medication or TMS, the first step on that side is a psychiatric evaluation.'],
    ['q' => 'Does insurance cover CBT?', 'a' => 'Many plans cover psychotherapy in full or in part. See <a href="/insurance-rates">insurance and rates</a> for the plans we accept, or call (951) 297-8375 for private pay rates. Please give at least 24 hours\' notice to cancel a session.'],
];
$related = [
    ['therapy', 'Therapy and counseling'],
    ['anxiety', 'Anxiety treatment'],
    ['depression', 'Depression treatment'],
    ['ocd', 'OCD treatment'],
    ['trauma-therapy', 'Trauma therapy'],
    ['benefits-of-therapy-for-anxiety-how-professional-support-can-transform-mental-health', 'Benefits of therapy for anxiety'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Talk Therapy</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Cognitive Behavioral Therapy in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Practical, skills-based therapy for anxiety, depression and trauma with licensed marriage and family therapists, in our Coachella Valley offices or by telehealth.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What CBT Is</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Cognitive behavioral therapy, or CBT, looks at how your thoughts, feelings and actions feed each other. A worried thought leads to a tight chest, which leads to avoiding the thing you fear, which makes the next worry stronger. CBT helps you spot that loop and step out of it.</p>
                <p>It is practical. You and your therapist pick specific problems to work on, try new ways of thinking and acting, and check what changes. Much of the progress happens between sessions, when you practice in real life.</p>
                <p>At Karma Doctors &amp; Associates, CBT is one of several approaches our licensed therapists use. It sits inside a psychiatry practice, so if you also see a prescriber, your therapist and prescriber can work as one team. You can read about all of our approaches on our <a href="/therapy">therapy and counseling</a> page.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What CBT Can Help With</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heartbeat text-brand-purple mr-2"></i>Anxiety and panic</h3>
                        <p>Constant worry, panic attacks and avoiding places or people. CBT helps you test fearful thoughts and face what you have been avoiding, step by step. See <a href="/anxiety">anxiety treatment</a>.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-moon text-brand-purple mr-2"></i>Depression</h3>
                        <p>Harsh self-talk, low energy and pulling away from life. CBT works on both the thinking and small daily actions that rebuild momentum. See <a href="/depression">depression treatment</a>.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-brain text-brand-purple mr-2"></i>OCD</h3>
                        <p>Exposure and response prevention (ERP) is a form of CBT used for OCD. Learn more about <a href="/ocd">OCD treatment</a> at our practice.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Trauma and stress</h3>
                        <p>CBT is often part of trauma-focused care, alongside other approaches. See <a href="/trauma-therapy">trauma therapy</a>.</p>
                    </div>
                </div>
                <p>People also come to us for help with life changes such as job loss, divorce or a move, and stress that spills into sleep, work and family life.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What a CBT Session Looks Like</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>The first sessions are about getting to know you: what brings you in, what you want to be different, and what you have tried. From there, sessions usually follow a simple rhythm.</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Check in:</strong> how the week went and how you are feeling now.</li>
                    <li><strong>Review practice:</strong> what you tried since last time, and what you noticed.</li>
                    <li><strong>Work on one thing:</strong> a thought pattern, a situation you avoid, or a skill to build.</li>
                    <li><strong>Plan the next step:</strong> one small, doable task to try before the next session.</li>
                </ul>
                <p>Common tools include writing down thoughts and testing how accurate they are, planning activities that bring back a sense of pleasure or purpose, and gradually facing feared situations instead of avoiding them. Your therapist will explain each one in plain language. You do not need to know any of the terms before you start.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">DBT Skills for Intense Emotions</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Dialectical behavior therapy (DBT) grew out of CBT. It adds skills for moments when emotions feel too big to think straight. Raymond Chung, LMFT, uses DBT skills in his work, focused on two areas:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Distress tolerance:</strong> ways to get through a crisis moment without making things worse, such as grounding, pausing and self-soothing.</li>
                    <li><strong>Emotional regulation:</strong> understanding your emotions, lowering how vulnerable you are to big swings, and steadying your mood day to day.</li>
                </ul>
                <p>These skills can help people whose anger, panic or sadness comes on fast and strong. They are often used together with CBT rather than on their own.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Our Therapists</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3">Bethany Minick, LMFT</h3>
                        <p>Bethany has spent many years providing direct services to individuals. She draws on client-centered therapy, systems theories, trauma-focused therapy and CBT, and tailors her work to each person rather than using one fixed method.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3">Raymond Chung, LMFT</h3>
                        <p>Raymond's approach is rooted in solution-focused brief therapy and CBT, with DBT skills for distress tolerance and emotional regulation. He works extensively with anxiety and complex trauma.</p>
                    </div>
                </div>
                <p>Both are licensed marriage and family therapists. Read their full bios on our <a href="/about">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">CBT Alongside Medication or TMS</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Many patients use more than one kind of care. For some, medication takes the edge off enough that CBT becomes possible. Your prescriber adjusts <a href="/medication-management">medication</a> while your therapist works on skills and patterns, and with your permission they can share notes.</p>
                <p>If depression or OCD has not improved with medication, our team may talk with you about <a href="/tms">TMS therapy</a>, an FDA-cleared, non-invasive treatment. Some patients keep seeing their therapist during and after a TMS course.</p>
                <p>If you want to learn more about why therapy helps with anxiety in particular, read <a href="/benefits-of-therapy-for-anxiety-how-professional-support-can-transform-mental-health">the benefits of therapy for anxiety</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Starting CBT in the Coachella Valley</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We have offices in Palm Springs, Rancho Mirage and Twentynine Palms, and we offer secure telehealth for ongoing therapy sessions. Call us and tell us you are interested in CBT. Our front desk will help you find a therapist and a time that work.</p>
                <p>Many plans cover psychotherapy in full or in part. See <a href="/insurance-rates">insurance and rates</a>, or call for private pay rates. We ask for at least 24 hours' notice to cancel a session.</p>
                <p>Therapy is not emergency care. If you are thinking about suicide or are in crisis, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Start CBT With a Licensed Therapist'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
