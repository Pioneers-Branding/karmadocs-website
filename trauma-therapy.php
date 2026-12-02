<?php
$page_key = 'trauma-therapy';
$page_title = 'Trauma Therapist in Palm Springs, CA | Karma Doctors';
$meta_desc = 'Trauma-focused therapy in Palm Springs for childhood abuse, betrayal, medical trauma and loss, paced to what you can manage. In person or by telehealth.';
$breadcrumb_name = 'Trauma Therapy';
$medical_page = true;
$page_schema = [[
    '@type'       => 'MedicalTherapy',
    '@id'         => 'https://karmadocs.com/trauma-therapy#topic',
    'name'        => 'Trauma-Focused Therapy',
    'description' => 'Talk therapy for the lasting effects of trauma, including childhood abuse, betrayal, medical trauma and loss, using trauma-focused work, CBT, DBT skills and solution-focused approaches.',
]];
$faqs = [
    ['q' => 'Do I need a PTSD diagnosis to start trauma therapy?', 'a' => 'No. You do not need a diagnosis to start therapy. Many people come in because a past event still affects their sleep, mood, trust or reactions, whether or not it meets the criteria for PTSD.'],
    ['q' => 'Will I have to talk about everything that happened?', 'a' => 'Not all at once, and not before you are ready. Trauma work starts with safety and goes at a pace you can manage. The aim is to lessen how much the past controls you now, without forcing you to relive it.'],
    ['q' => 'What kinds of trauma do your therapists work with?', 'a' => 'Our therapists work with trauma from childhood abuse, betrayal and affairs, medical events, job loss and other life-changing experiences. Veterans and service members dealing with combat trauma can also see Jordan Wilkins, PA-C, on the medication side.'],
    ['q' => 'Do you offer EMDR?', 'a' => 'Our therapists list trauma-focused therapy, CBT, DBT skills, solution-focused brief therapy and client-centered work as their approaches. If you are looking for a specific method, ask when you call and we will tell you what is available.'],
    ['q' => 'Can I see a therapist and a psychiatrist at the same time?', 'a' => 'Yes. Therapy sits inside our psychiatry practice, so you can see a therapist alone or alongside a prescriber. With your permission, they can share notes and work as one team.'],
    ['q' => 'Is trauma therapy available by telehealth?', 'a' => 'Yes. We offer secure, HIPAA-compliant telehealth for ongoing therapy sessions, as well as in-person visits in Palm Springs, Rancho Mirage and Twentynine Palms.'],
];
$related = [
    ['ptsd', 'PTSD treatment'],
    ['therapy', 'Therapy and counseling'],
    ['cognitive-behavioral-therapy', 'Cognitive behavioral therapy'],
    ['veterans-mental-health', 'Care for veterans and military families'],
    ['the-link-between-trauma-and-depression-understanding-the-connection', 'Trauma and depression'],
    ['what-are-the-treatments-for-ptsd', 'Treatments for PTSD'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Trauma-Focused Therapy</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Trauma Therapy in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">When something that happened years ago still shapes how you sleep, react and trust, therapy can help. We go at a pace you can manage.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Trauma Shows Up Later</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Life is full of unexpected turns, and some of them leave a mark. Trauma can come from one terrible event or from years of smaller harms. It does not always look like what people expect.</p>
                <p>Long after the event, trauma can show up as:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Anxiety, feeling on edge, or being easily startled</li>
                    <li>Depression, numbness or feeling cut off from people</li>
                    <li>Poor sleep and nightmares</li>
                    <li>Anger that comes fast and feels out of proportion</li>
                    <li>Trouble trusting partners, friends or coworkers</li>
                    <li>Avoiding places, people or topics that bring it back</li>
                </ul>
                <p>Too often, people are expected to push forward without making space for what happened. The coping habits that build up can touch every part of life. Trauma therapy gives that pain a place to go.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">The Kinds of Trauma We Work With</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-home text-brand-purple mr-2"></i>Childhood abuse</h3>
                        <p>Abuse or neglect early in life can shape how safe the world feels decades later.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heart text-brand-purple mr-2"></i>Betrayal and affairs</h3>
                        <p>Betrayal by a partner or someone close can shake your sense of who to trust, including yourself.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-hand-holding-medical text-brand-purple mr-2"></i>Medical trauma</h3>
                        <p>A frightening diagnosis, an emergency, surgery or a long hospital stay can leave lasting fear.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Loss and service-related trauma</h3>
                        <p>Job loss, sudden loss of a loved one, and combat or other military trauma. See our page on <a href="/veterans-mental-health">care for veterans</a>.</p>
                    </div>
                </div>
                <p>When trauma symptoms meet the criteria for post-traumatic stress disorder, our <a href="/ptsd">PTSD treatment</a> page explains how therapy and psychiatric care work together.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Trauma-Focused Therapy Works</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Trauma work starts with safety and goes at a pace you can manage. The aim is to reduce how much past events control your reactions now, without forcing you to relive everything at once.</p>
                <p>In practice, that often moves through three stages, though not always in a straight line:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Steadying:</strong> building trust with your therapist and learning skills to calm your body and mind when memories or reminders hit.</li>
                    <li><strong>Making sense of it:</strong> looking at what happened and the beliefs it left behind, such as "it was my fault" or "no one can be trusted," in small, manageable pieces.</li>
                    <li><strong>Moving forward:</strong> putting energy back into relationships, work and the things you want your life to hold.</li>
                </ul>
                <p>You stay in charge of what you share and when. If a session feels like too much, your therapist will slow down.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Approaches Our Therapists Use</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Your therapist will choose and blend approaches based on what you are dealing with and what suits you. You do not need to know these terms before you start.</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Trauma-focused therapy:</strong> both of our therapists have trauma-focused training, and trauma is a core part of Raymond's work.</li>
                    <li><strong><a href="/cognitive-behavioral-therapy">Cognitive behavioral therapy (CBT)</a>:</strong> spotting and testing the thoughts that keep fear and shame going, and changing patterns of avoidance.</li>
                    <li><strong>DBT skills:</strong> distress tolerance and emotional regulation, for getting through intense moments without making things worse.</li>
                    <li><strong>Solution-focused brief therapy:</strong> less time on the past and more on what you want to be different, building on strengths you already have.</li>
                    <li><strong>Client-centered and systems approaches:</strong> you set the direction, and your therapist looks at the people and settings around you, such as family and work.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Our Trauma Therapists</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3">Raymond Chung, LMFT</h3>
                        <p>Raymond specializes in complex trauma, whether it stems from abuse as a child, betrayal, extramarital affairs, medical trauma, job loss or other life-altering experiences. He also works extensively with anxiety and fear of abandonment.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3">Bethany Minick, LMFT</h3>
                        <p>Bethany has spent many years providing direct services to individuals, including youth, families and people who are medically fragile. Her training includes trauma-focused therapy, CBT and client-centered work.</p>
                    </div>
                </div>
                <p>Read their full bios on our <a href="/about">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">When Therapy Is Not Enough on Its Own</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Trauma often travels with depression, anxiety and sleep problems. When those symptoms are strong enough to make therapy hard, medication can take the edge off. Because therapy sits inside our psychiatry practice, you can see a prescriber for <a href="/medication-management">medication management</a> and a therapist for the deeper work, and with your permission they can share notes.</p>
                <p>For veterans and service members, Jordan Wilkins, PA-C, a retired Navy Physician Associate and former Special Operations medic, focuses on combat trauma and PTSD on the medication side.</p>
                <p>If depression has not improved with medication, our team may also talk with you about <a href="/tms">TMS therapy</a>, which is FDA-cleared for major depressive disorder. To read more about how these problems connect, see <a href="/the-link-between-trauma-and-depression-understanding-the-connection">the link between trauma and depression</a> and <a href="/what-are-the-treatments-for-ptsd">what the treatments for PTSD are</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Starting Trauma Therapy</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We have offices in Palm Springs, Rancho Mirage and Twentynine Palms, and secure telehealth for ongoing therapy sessions. Call us and tell us you are looking for trauma therapy. You do not need to explain what happened on the phone.</p>
                <p>Many plans cover psychotherapy in full or in part. See <a href="/insurance-rates">insurance and rates</a>, or call for private pay rates. We ask for at least 24 hours' notice to cancel a session.</p>
                <p>Therapy is not emergency care. If you are thinking about suicide or are in crisis, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911. Veterans can press 1 after dialing 988.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Take the First Step at Your Own Pace'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
