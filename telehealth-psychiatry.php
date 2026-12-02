<?php
$page_key = 'telehealth-psychiatry';
$page_title = 'Online Psychiatrist in California | Karma Doctors Telehealth';
$meta_desc = 'Secure telehealth psychiatry for patients in California: medication management, follow-ups and therapy by video. Call (951) 297-8375 to book an online visit.';
$breadcrumb_name = 'Telehealth Psychiatry';
$medical_page = true;
$faqs = [
    ['q' => "Can an online psychiatric provider prescribe medication in California?", 'a' => "Yes, in many cases. Our clinicians can start and adjust many medications through telehealth visits. Some medications, including controlled substances such as stimulants, have extra federal and California rules, and your clinician may need to see you in person first. Every prescribing decision rests on your clinician's judgment."],
    ['q' => "Can I get ADHD medication through telehealth?", 'a' => "We do not promise a stimulant prescription from a video visit. ADHD care starts with a careful assessment, and some parts may happen in our office. Once a plan is in place, many follow-ups can be done online. Read more about <a href='/adhd'>ADHD treatment</a> at our practice."],
    ['q' => "Do I need to be in California for my telehealth appointment?", 'a' => "Generally, yes. Our clinicians are licensed in California, and licensing rules usually require you to be physically in the state at the time of the visit. If you will be traveling, tell our front desk before your appointment so we can plan around it."],
    ['q' => "Does insurance cover telehealth psychiatry?", 'a' => "Many plans cover telehealth mental health visits, but benefits and copays vary by plan. Call your plan to check, and see our <a href='/insurance-rates'>insurance page</a> for the plans we accept. Our team can help answer questions when you book."],
    ['q' => "Can I switch between video and office visits?", 'a' => "Yes. Many patients mix both, for example an in-person evaluation followed by video check-ins, with an office visit when something changes. Our offices are in Palm Springs, Rancho Mirage and Twentynine Palms."],
    ['q' => "Can TMS therapy be done by telehealth?", 'a' => "No. <a href='/tms'>TMS therapy</a> uses an FDA-cleared device in our office, with daily sessions over 4 to 6 weeks. Some medication or therapy follow-ups around a TMS course may still be possible by video. Ask our team."],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Telehealth</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Telehealth Psychiatry: An Online Psychiatrist in California</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Secure video visits for medication management, follow-ups and ongoing therapy with the Karma Doctors &amp; Associates team, for patients in California.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Telepsychiatry Works at Karma Doctors</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Telehealth means seeing your clinician by secure video instead of in an office. Our telehealth appointments use a HIPAA-compliant platform, and you see the same team and keep the same records as patients who come in person.</p>
                <p>For many people, video visits make care easier to keep up with. That matters, because medication and therapy tend to work best when follow-ups happen on schedule.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Who telehealth suits</h3>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Patients who are stable on a plan and need regular medication check-ins</li>
                    <li>People in the high desert, such as <a href="<?php echo url('psychiatrist-near-yucca-valley'); ?>" class="text-brand-purple font-semibold underline">Yucca Valley</a>, who would rather not drive for every follow-up</li>
                    <li>Working adults and parents who cannot easily leave for an office visit</li>
                    <li>People whose anxiety, pain or mobility makes travel hard</li>
                    <li>Military families near Twentynine Palms with busy schedules</li>
                </ul>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">When an office visit is better</h3>
                <p>Video is not right for everything. If symptoms are severe, if your clinician needs to check vital signs, or if there are safety concerns, an in-person visit is the better choice. Our clinicians will tell you when that is the case.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Can Be Done by Video</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-pills text-brand-purple mr-2"></i> Medication management</h3>
                    <p class="text-gray-700 leading-relaxed">Dose changes, side effect checks and refills. Visits are often every 2 to 4 weeks when starting a medication, then about every 3 months once stable. <a href="<?php echo url('medication-management'); ?>" class="text-brand-purple font-semibold underline">About medication management</a>.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-heart text-brand-purple mr-2"></i> Ongoing therapy</h3>
                    <p class="text-gray-700 leading-relaxed">Regular sessions with one of our licensed marriage and family therapists. <a href="<?php echo url('therapy'); ?>" class="text-brand-purple font-semibold underline">About therapy</a>.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-calendar-check text-brand-purple mr-2"></i> Follow-up visits</h3>
                    <p class="text-gray-700 leading-relaxed">Check-ins on how a plan is working for <a href="<?php echo url('depression'); ?>" class="text-brand-purple font-semibold underline">depression</a>, <a href="<?php echo url('anxiety'); ?>" class="text-brand-purple font-semibold underline">anxiety</a>, mood and trauma-related conditions.</p>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-clipboard-list text-brand-purple mr-2"></i> Some evaluations</h3>
                    <p class="text-gray-700 leading-relaxed">Depending on your needs, a first <a href="<?php echo url('psychiatric-evaluation'); ?>" class="text-brand-purple font-semibold underline">psychiatric evaluation</a> may be possible by video. Ask when you book.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Needs an In-Person Visit</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>TMS therapy.</strong> <a href="<?php echo url('tms'); ?>" class="text-brand-purple font-semibold underline">TMS</a> uses an FDA-cleared device in our office, with daily sessions over 4 to 6 weeks.</li>
                    <li><strong>Some evaluations.</strong> When in-office testing is part of the assessment, such as some ADHD testing, you will need to come in.</li>
                    <li><strong>Some controlled-substance prescriptions.</strong> Federal and California rules set limits on prescribing certain medications, such as stimulants, by telehealth, and those rules have changed in recent years. Your clinician follows the current rules and may need to see you in person.</li>
                    <li><strong>Lab work.</strong> Blood tests and other labs are done in person at a lab.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Online ADHD Treatment in California, Done Carefully</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Many adults search for online ADHD treatment hoping for a quick prescription. We take a slower path, because the right diagnosis matters. Anxiety, depression, poor sleep and substance use can all look like ADHD.</p>
                <p>A careful assessment looks at symptoms going back to childhood, how they affect work and relationships, and what else might explain them. Some parts may happen in our office. You can read how <a href="<?php echo url('how-do-psychiatrists-diagnose-adhd-in-adults'); ?>" class="text-brand-purple font-semibold underline">psychiatrists diagnose ADHD in adults</a>.</p>
                <p>Treatment can include stimulant or non-stimulant medication and skills-based support for time and task management. Prescribing decisions follow federal and California rules and your clinician's judgment, and some patients will need an in-person visit. Once a plan is working, many ADHD follow-ups can be done by video. Learn more on our <a href="<?php echo url('adhd'); ?>" class="text-brand-purple font-semibold underline">ADHD page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Our Telehealth Clinicians</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i> Nicole Wright, PA-C</h3>
                    <p class="text-gray-700 leading-relaxed">A physician assistant with seven years of experience who specializes in telepsychiatry and medication management for adults with anxiety, depression, ADHD, mood disorders and trauma-related conditions.</p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i> Rachel Parker, PA-C</h3>
                    <p class="text-gray-700 leading-relaxed">A physician assistant with more than twenty years of clinical experience who sees adults through virtual visits, with a focus on shared decision-making.</p>
                </div>
            </div>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed mt-8">
                <p>Other members of our team, including our therapists, may also offer video visits. Ask when you book. Meet everyone on our <a href="<?php echo url('about'); ?>" class="text-brand-purple font-semibold underline">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Getting Set Up: Tech and Privacy</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li>A phone, tablet or computer with a camera and microphone</li>
                    <li>A steady internet connection</li>
                    <li>A private, quiet room. Headphones help if others are at home.</li>
                    <li>Your medication list and pharmacy details</li>
                    <li>A phone number where we can reach you if the video drops</li>
                </ul>
                <p>Before your first video visit, complete your <a href="<?php echo url('client-forms'); ?>" class="text-brand-purple font-semibold underline">new patient forms</a> online. Check your coverage too. Many plans cover telehealth mental health visits, but it varies, so see <a href="<?php echo url('insurance-rates'); ?>" class="text-brand-purple font-semibold underline">insurance and rates</a>.</p>
                <p>Telehealth is not for emergencies. If you are thinking about suicide or are in crisis, call or text 988, the Suicide &amp; Crisis Lifeline, or call 911.</p>
                <p>More questions? See our <a href="<?php echo url('faq'); ?>" class="text-brand-purple font-semibold underline">patient FAQ</a>.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related = [['conditions', 'Conditions we treat'], ['treatments', 'Treatments we offer'], ['medication-management', 'Medication management'], ['therapy', 'Therapy by telehealth']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Book a Telehealth Visit'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
