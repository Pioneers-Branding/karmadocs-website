<?php
$page_key = 'faq';
$page_title = 'Psychiatrist FAQ: Palm Springs Patients | Karma Doctors';
$meta_desc = 'Answers on first visits, insurance, medication, TMS, telehealth and office hours at Karma Doctors & Associates. Still unsure? Call us at (951) 297-8375.';
$breadcrumb_name = 'FAQ';
$medical_page = true;
$faqs = [
    // Getting started
    ['group' => 'Getting Started', 'q' => "How do I book my first appointment?", 'a' => "Call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM, or send a request through our <a href='/contact'>contact page</a>. Our team will ask a few questions, match you with a clinician and pick an office or video slot. Your first visit is a full <a href='/psychiatric-evaluation'>psychiatric evaluation</a>, where your clinician learns your history before suggesting treatment."],
    ['group' => 'Getting Started', 'q' => "Do I need a referral to see a psychiatrist?", 'a' => "Usually you can call us directly. Some insurance plans require a referral from your primary care doctor before they cover mental health care, so check with your plan first. Our <a href='/insurance-rates'>insurance and rates page</a> lists the questions to ask, including deductibles and session limits."],
    ['group' => 'Getting Started', 'q' => "What forms do I fill out, and what should I bring?", 'a' => "New patients complete a patient information and consent form, an intake form and a HIPAA form. They are on our <a href='/client-forms'>client forms page</a>, and you can also fill them out at your first visit. Bring your insurance card, a photo ID, a list of current medications with doses, and any records from past mental health care."],
    ['group' => 'Getting Started', 'q' => "Do you see teenagers?", 'a' => "Yes. We see adolescents, adults and older adults. A parent or guardian usually takes part in a teen's first visit. Treating younger patients calls for extra care with medication choices and doses, and our team takes a conservative approach. Learn more on our <a href='/medication-management'>medication management page</a>."],
    ['group' => 'Getting Started', 'q' => "Do you offer talk therapy as well as medication?", 'a' => "Yes. Our licensed marriage and family therapists, Bethany Minick, LMFT and Raymond Chung, LMFT, offer talk therapy for anxiety, depression, trauma and life changes. You can see a therapist alone or alongside a prescriber. See <a href='/therapy'>therapy and counseling</a> for their approaches, which include CBT, DBT skills and trauma-focused work."],

    // Insurance & costs
    ['group' => 'Insurance & Costs', 'q' => "What insurance do you accept?", 'a' => "We accept many plans, including <a href='/aetna-psychiatrist'>Aetna</a>, <a href='/anthem-blue-cross-psychiatrist'>Anthem</a>, <a href='/blue-shield-of-california-psychiatrist'>Blue Shield of California</a>, BlueCross BlueShield, <a href='/cigna-psychiatrist'>Cigna</a>, <a href='/cigna-psychiatrist'>Evernorth</a>, <a href='/iehp-psychiatrist'>IEHP</a>, Magellan, MHN, <a href='/medicare-psychiatrist'>Medicare</a>, <a href='/desert-oasis-healthcare-psychiatrist'>Desert Oasis Healthcare</a>, <a href='/tricare-psychiatrist'>Tricare and TriWest</a>. If you have a PPO plan, see our <a href='/ppo-psychiatrist'>PPO insurance page</a>. Benefits differ between plans, so call yours to confirm your mental health coverage. The full list is on our <a href='/insurance-rates'>insurance page</a>."],
    ['group' => 'Insurance & Costs', 'q' => "What if I do not have insurance?", 'a' => "You can pay privately. Call us at (951) 297-8375 for current private pay rates. We accept cash and all major credit cards. Please cancel at least 24 hours before a session, or you may be charged the full rate. More details are on our <a href='/insurance-rates'>insurance and rates page</a>."],
    ['group' => 'Insurance & Costs', 'q' => "Does insurance cover TMS therapy?", 'a' => "Most major plans, including Medicare, cover TMS for major depressive disorder when medication trials have not worked, though each plan sets its own rules. Our intake team handles pre-authorization for you. Read <a href='/does-medicare-cover-tms-therapy'>does Medicare cover TMS</a> or see our pages for <a href='/medicare-psychiatrist'>Medicare</a> and <a href='/tricare-psychiatrist'>Tricare</a> patients."],

    // Medication management
    ['group' => 'Medication Management', 'q' => "How often will I see my prescriber?", 'a' => "When you start a new medication, follow-ups are often every 2 to 4 weeks so your clinician can check how it is working and watch for side effects. Once you are stable, visits are usually about every 3 months. Many follow-ups can be done by video. See <a href='/medication-management'>medication management</a>."],
    ['group' => 'Medication Management', 'q' => "Will I have to take medication forever?", 'a' => "Not necessarily. For many patients, medication is a bridge to stability that makes therapy and daily life easier. Others do best with longer-term treatment. Your clinician will talk about your goals over time and support a safe, gradual taper when that is appropriate. Never stop a medication on your own without talking to us first."],
    ['group' => 'Medication Management', 'q' => "What is pharmacogenomic testing?", 'a' => "It is an optional genetic test that shows how your body processes certain medications. It can help narrow choices, especially if you have had side effects or poor results with several medications. Your clinician will explain whether it makes sense for you. Learn more on our <a href='/medication-management'>medication management page</a>."],

    // TMS therapy
    ['group' => 'TMS Therapy', 'q' => "What is TMS, and what does it treat?", 'a' => "Transcranial magnetic stimulation (TMS) is an FDA-cleared, non-invasive treatment that uses focused magnetic pulses to stimulate areas of the brain involved in mood. It is cleared for major depressive disorder and OCD. It is often considered when medication has not helped enough. Take our <a href='/tms-quiz'>TMS quiz</a> or read about <a href='/tms-for-ocd'>TMS for OCD</a>."],
    ['group' => 'TMS Therapy', 'q' => "What does a course of TMS involve?", 'a' => "A typical course is daily sessions over 4 to 6 weeks. You sit in a comfortable chair, awake and alert, while a coil rests against your head. No sedation is used, so you can drive yourself home or back to work afterward. Maintenance sessions are available later if needed. See <a href='/tms'>TMS therapy</a> for details."],
    ['group' => 'TMS Therapy', 'q' => "Does TMS hurt?", 'a' => "Most patients feel a tapping sensation on the scalp. Some have mild scalp discomfort or a headache in the first few sessions, which usually eases as treatment continues. Tell your technician if anything feels uncomfortable. Read more in <a href='/does-tms-therapy-hurt'>does TMS therapy hurt</a> or compare it with medication in <a href='/tms-vs-antidepressants'>TMS vs antidepressants</a>."],

    // Telehealth
    ['group' => 'Telehealth', 'q' => "Do you offer telehealth appointments?", 'a' => "Yes. We offer secure, HIPAA-compliant video visits for patients in California. They work well for medication management, follow-ups and ongoing therapy. Nicole Wright, PA-C specializes in telepsychiatry for adults, and Rachel Parker, PA-C also sees patients virtually. TMS and some evaluations need an office visit. See <a href='/telehealth-psychiatry'>telehealth psychiatry</a>."],
    ['group' => 'Telehealth', 'q' => "Can I get ADHD medication through telehealth?", 'a' => "We do not promise stimulant prescriptions online. ADHD care starts with a careful assessment, and some parts may need an office visit. Prescribing decisions follow federal and California rules and your clinician's judgment. Once a plan is working, many follow-ups can be done by video. Learn more about <a href='/adhd'>ADHD treatment</a>."],

    // Offices & hours
    ['group' => 'Offices & Hours', 'q' => "Where are your offices?", 'a' => "We have three offices: <a href='/psychiatrist-near-palm-springs'>Palm Springs</a> at 560 S. Paseo Dorotea, Suite 4-A; <a href='/psychiatrist-near-rancho-mirage'>Rancho Mirage</a> at 35400 Bob Hope Dr. Suite 206-A; and <a href='/psychiatrist-near-twentynine-palms'>Twentynine Palms</a> at 72724 29 Palms Hwy. Suite 107-A. Patients come from across the Coachella Valley and high desert. See <a href='/areas-we-serve'>areas we serve</a>."],
    ['group' => 'Offices & Hours', 'q' => "What are your hours, and how do I reach you?", 'a' => "We are open Monday to Friday, 9:00 AM to 5:00 PM. Call (951) 297-8375, fax (951) 602-8264 or email <!--email_off-->contact@karmadocs.com<!--/email_off-->. You can also send a request through our <a href='/contact'>contact page</a>. We are not an emergency service. If you are in crisis, call or text 988, or call 911."],
];
require_once __DIR__ . '/includes/header.php';

$faq_groups = [];
foreach ($faqs as $f) {
    $faq_groups[$f['group']][] = $f;
}
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Patient Questions</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Psychiatrist FAQ for Palm Springs Patients</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Straight answers about first visits, insurance, medication, TMS, telehealth and our offices in Palm Springs, Rancho Mirage and Twentynine Palms.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>These are the questions our front desk hears most from new and current patients at Karma Doctors &amp; Associates. Each answer links to a page with more detail.</p>
                <p>If your question is not here, call us at (951) 297-8375. Medical questions about your own care are best answered by your clinician at your next visit.</p>
            </div>
        </div>
    </section>

    <?php $faq_i = 0; foreach ($faq_groups as $group => $items): ?>
    <section class="py-12 <?php echo ($faq_i++ % 2 === 0) ? 'bg-gray-50' : 'bg-white'; ?>">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6"><?php echo htmlspecialchars($group, ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="space-y-4">
                <?php foreach ($items as $f): ?>
                <details class="group bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <summary class="flex justify-between items-center gap-4 cursor-pointer list-none font-bold text-gray-900 [&::-webkit-details-marker]:hidden">
                        <h3 class="text-base md:text-lg font-bold"><?php echo $f['q']; ?></h3>
                        <i class="fas fa-chevron-down text-brand-purple transition-transform group-open:rotate-180"></i>
                    </summary>
                    <div class="mt-3 text-gray-600 leading-relaxed"><?php echo $f['a']; ?></div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endforeach; ?>

    <?php $cta_heading = 'Still Have a Question?'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
