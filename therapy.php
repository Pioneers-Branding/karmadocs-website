<?php
$page_key = 'therapy';
$page_title = 'Therapy & Counseling in Palm Springs | Karma Doctors';
$meta_desc = 'Talk therapy in Palm Springs for anxiety, depression and trauma with licensed therapists, in person or by telehealth. Call (951) 297-8375 to book a session.';
$breadcrumb_name = 'Therapy';
$medical_page = true;
$faqs = [
    ['q' => "What is an LMFT?", 'a' => "LMFT stands for Licensed Marriage and Family Therapist. LMFTs are licensed in California to provide psychotherapy to individuals, couples and families. They do not prescribe medication. If you need medication as well, our <a href='/medication-management'>psychiatric team</a> can see you in the same practice."],
    ['q' => "Do I have to take medication to see a therapist?", 'a' => "No. Many people come for therapy alone. If you and your therapist later feel medication might help, you can book a <a href='/psychiatric-evaluation'>psychiatric evaluation</a> with our team without starting over somewhere new."],
    ['q' => "Is therapy covered by insurance?", 'a' => "Many plans cover psychotherapy in full or in part, but benefits vary. Ask your plan whether you have mental health benefits, whether you have met your deductible, whether there is a yearly session limit and whether you need a referral. Our <a href='/insurance-rates'>insurance page</a> lists the plans we accept."],
    ['q' => "Can I do therapy sessions by telehealth?", 'a' => "Yes. We offer secure, HIPAA-compliant telehealth, and it works well for ongoing therapy sessions. Many people start in person and continue by video. See <a href='/telehealth-psychiatry'>telehealth psychiatry</a> for how to get set up."],
    ['q' => "How long will I be in therapy?", 'a' => "It depends on what you are working on. Some people come for a focused, shorter stretch around one problem. Others with long-standing trauma or anxiety stay longer. You and your therapist will check in on progress and decide together."],
    ['q' => "How do I choose between your therapists?", 'a' => "Tell our front desk what you want help with when you call (951) 297-8375. If trauma, anxiety or a recent life change is the main issue, that helps us match you. If the fit does not feel right after a few sessions, say so. That is a normal request."],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Talk Therapy</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Therapy and Counseling in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Our licensed marriage and family therapists help with anxiety, depression, trauma and hard life changes, in our Coachella Valley offices or by secure telehealth.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Talk Therapy Inside a Psychiatry Practice</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Medication can ease symptoms. Therapy is where many people work out what keeps those symptoms going and build the skills to handle what comes next. At Karma Doctors &amp; Associates, therapy sits inside a psychiatry practice, so if you see both a therapist and a prescriber, they work as one team.</p>
                <p>You do not need a diagnosis to start. People come to us for help with:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><a href="<?php echo url('anxiety'); ?>" class="text-brand-purple font-semibold underline">Anxiety</a>, constant worry and panic</li>
                    <li><a href="<?php echo url('depression'); ?>" class="text-brand-purple font-semibold underline">Depression</a> and low mood that will not lift</li>
                    <li>Trauma and <a href="<?php echo url('ptsd'); ?>" class="text-brand-purple font-semibold underline">PTSD</a>, including childhood abuse, betrayal and medical trauma</li>
                    <li>Life changes such as job loss, divorce or a move, and feelings of abandonment</li>
                    <li>Stress that spills into sleep, work and family life</li>
                    <li>Living with a condition like <a href="<?php echo url('bipolar'); ?>" class="text-brand-purple font-semibold underline">bipolar disorder</a> or <a href="<?php echo url('ocd'); ?>" class="text-brand-purple font-semibold underline">OCD</a> alongside psychiatric care</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Meet Our Therapists</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-1">Bethany Minick, LMFT</h3>
                    <p class="text-sm font-semibold text-brand-purple mb-3">Client-centered, systems, trauma-focused, CBT</p>
                    <p class="text-gray-700 leading-relaxed">Bethany has spent many years providing direct services to individuals. Her background includes people with developmental, intellectual and emotional disabilities, people who are medically fragile, disadvantaged youth, families and couples. She tailors her work to each person rather than using one fixed method.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-1">Raymond Chung, LMFT</h3>
                    <p class="text-sm font-semibold text-brand-purple mb-3">Solution-focused, CBT, DBT skills</p>
                    <p class="text-gray-700 leading-relaxed">Raymond focuses on complex trauma and anxiety. That includes trauma from childhood abuse, betrayal, affairs, medical events and job loss, plus childhood anxiety, life transitions and fear of abandonment. His goal is a space where you can name what you feel and build practical steps forward.</p>
                </div>
            </div>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed mt-8">
                <p>Read more about both therapists and the rest of the team on our <a href="<?php echo url('about'); ?>" class="text-brand-purple font-semibold underline">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">The Approaches Our Therapists Use</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>You do not need to know these terms before you start. Your therapist will choose and blend approaches based on what you are dealing with and what suits you.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Cognitive behavioral therapy (CBT)</h3>
                <p>CBT looks at the links between your thoughts, feelings and actions. You learn to spot thinking patterns that feed anxiety or low mood, test them, and practice new responses between sessions.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">DBT skills</h3>
                <p>Raymond uses skills from dialectical behavior therapy, focused on distress tolerance and emotional regulation. These are practical tools for getting through intense moments without making things worse, and for steadying your mood day to day.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Trauma-focused therapy</h3>
                <p>Trauma work starts with safety and goes at a pace you can manage. The aim is to reduce how much past events control your reactions now, without forcing you to relive everything at once.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Solution-focused brief therapy</h3>
                <p>This approach spends less time on the past and more on what you want to be different. It builds on strengths you already have and turns goals into small, concrete steps.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Client-centered and systems approaches</h3>
                <p>In client-centered therapy, you set the direction and your therapist listens without judgment. A systems approach looks at the people and settings around you, such as family, relationships and work, because problems rarely live in one person alone.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Trauma Therapy in Palm Springs</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Trauma can show up years later as anxiety, depression, poor sleep, anger or trouble trusting people. Both of our therapists have trauma-focused training, and trauma is a core part of Raymond's work.</p>
                <p>For veterans and service members, Jordan Wilkins, PA-C, a retired Navy Physician Associate and former Special Operations medic, focuses on combat trauma and PTSD on the medication side. Our Twentynine Palms office sits near the Marine Corps Air Ground Combat Center, and we accept Tricare and TriWest.</p>
                <p>Learn more about <a href="<?php echo url('the-link-between-trauma-and-depression-understanding-the-connection'); ?>" class="text-brand-purple font-semibold underline">how trauma and depression are connected</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Therapy Fits With Medication and TMS</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Many patients use more than one kind of care. For some, medication takes the edge off enough that therapy becomes possible. Your prescriber adjusts <a href="<?php echo url('medication-management'); ?>" class="text-brand-purple font-semibold underline">medication</a> while your therapist works on skills and patterns, and with your permission they can share notes.</p>
                <p>If depression or OCD has not improved with medication, our team may talk with you about <a href="<?php echo url('tms'); ?>" class="text-brand-purple font-semibold underline">TMS therapy</a>, an FDA-cleared, non-invasive treatment given in daily sessions over 4 to 6 weeks. Some patients keep seeing their therapist during and after a TMS course.</p>
                <p>If you are thinking about medication or TMS, the first step is a <a href="<?php echo url('psychiatric-evaluation'); ?>" class="text-brand-purple font-semibold underline">psychiatric evaluation</a>. If you only want therapy, just tell us when you call.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">In Person or by Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>We have offices in Palm Springs, Rancho Mirage and Twentynine Palms, and we offer secure, HIPAA-compliant <a href="<?php echo url('telehealth-psychiatry'); ?>" class="text-brand-purple font-semibold underline">telehealth</a> for ongoing therapy sessions. Ask our front desk which office or video option works for the therapist you want to see.</p>
                <p>Before you start, check your coverage. Many plans cover psychotherapy in full or in part. See <a href="<?php echo url('insurance-rates'); ?>" class="text-brand-purple font-semibold underline">insurance and rates</a> for accepted plans. If you prefer to pay privately, call us for current rates. We ask for at least 24 hours' notice to cancel a session.</p>
                <p>Therapy is not emergency care. If you are thinking about suicide or are in crisis, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related = [['cognitive-behavioral-therapy', 'Cognitive behavioral therapy (CBT)'], ['trauma-therapy', 'Trauma therapy'], ['anxiety', 'Anxiety treatment'], ['depression', 'Depression treatment'], ['adolescent-psychiatry', 'Teen psychiatry'], ['treatments', 'All treatments']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Start Therapy With Our Team'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
