<?php
$page_key = 'cigna-psychiatrist';
$page_title = 'Cigna & Evernorth Psychiatrist, Palm Springs | Karma Doctors';
$meta_desc = 'Cigna and Evernorth Behavioral Health psychiatrist and therapist in Palm Springs, Rancho Mirage and Twentynine Palms, plus telehealth. Call to verify benefits.';
$breadcrumb_name = 'Cigna Psychiatrist';
$medical_page = true;
$faqs = [
    ['q' => 'Do you accept Cigna and Evernorth?', 'a' => 'Cigna and Evernorth are both on our list of accepted plans. Networks vary by plan, so call (951) 297-8375 with your member ID and we will confirm that we are in network for yours before your first visit.'],
    ['q' => 'What is Evernorth Behavioral Health?', 'a' => 'Evernorth Behavioral Health is the behavioral health part of The Cigna Group. For many Cigna medical plans, it runs the mental health benefits, so your card may show Cigna for medical care and Evernorth for behavioral health. Some employers also use Evernorth for behavioral health alongside a different medical insurer.'],
    ['q' => 'Do I need a referral to see a psychiatrist with Cigna?', 'a' => 'Many Cigna plans, including open access and PPO plans, do not require one for outpatient mental health visits. HMO-style plans may. Some services need prior authorization whatever your plan. We check this for you.'],
    ['q' => 'Can I use my employer\'s EAP sessions with you?', 'a' => 'Employee assistance program (EAP) counseling is separate from your health plan benefits and has its own rules and provider list. Call us before your first visit and we will check whether we can see you under the EAP or under your health plan.'],
    ['q' => 'Can I see you by telehealth with Cigna?', 'a' => 'Many Cigna and Evernorth plans cover mental health visits by video. We offer secure telehealth anywhere in California, as long as you are in California at the time of the visit.'],
    ['q' => 'Does Cigna cover TMS?', 'a' => 'Cigna reviews TMS for depression on a case-by-case basis, usually after medication trials. Our article <a href="/does-cigna-cover-tms-therapy">does Cigna cover TMS therapy</a> explains what that review usually looks at.'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Cigna and Evernorth Accepted</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Cigna Psychiatrist and Therapist in Palm Springs</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Psychiatric care, medication management and therapy for Cigna and Evernorth Behavioral Health members, at three desert offices or by telehealth anywhere in California.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Mental Health Care for Cigna Members</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Cigna and Evernorth are both on Karma Doctors &amp; Associates' list of accepted plans. We see Cigna members for psychiatric evaluations, medication management and therapy in Palm Springs, Rancho Mirage and Twentynine Palms, and by secure video.</p>
                <p>If you have looked at your card and wondered why it says Evernorth, you are not alone. The next section explains it.</p>
            </div>
        </div>
    </section>

    <?php $covered_plan = 'Cigna'; include __DIR__ . '/template-parts/covered-services.php'; ?>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Cigna and Evernorth Behavioral Health</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Cigna Healthcare and Evernorth Health Services are both part of The Cigna Group. Evernorth Behavioral Health is the arm that handles behavioral health benefits. In practice, that means:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Many Cigna members</strong> have medical care through Cigna and behavioral health through Evernorth. The behavioral health phone number on your card may connect you to Evernorth.</li>
                    <li><strong>Some employers</strong> use Evernorth for behavioral health even though their medical plan is with another company.</li>
                    <li><strong>Older paperwork</strong> may still say Cigna Behavioral Health. It refers to the same benefits.</li>
                </ul>
                <p>What this means for you: when you call about a therapist or psychiatrist, give us the member ID and both phone numbers from your card. We will contact the right place.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Cigna Mental Health Coverage Usually Works</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p><strong>Referrals.</strong> Many Cigna plans, such as open access and PPO plans, let you book outpatient mental health care without a referral. Plans built around a primary care doctor or a narrow local network may need one.</p>
                <p><strong>In network or out.</strong> In-network care costs you less. Some plans pay part of out-of-network care, and some pay nothing outside emergencies. We confirm our network status for your exact plan.</p>
                <p><strong>Prior authorization.</strong> Regular therapy and medication visits often go ahead without it. TMS, intensive programs and certain medications usually need approval, and our team sends Evernorth or Cigna the records they ask for.</p>
                <p><strong>EAP sessions.</strong> Some employers offer a limited number of counseling sessions through an employee assistance program run by Evernorth. Those sessions follow different rules from your health plan, so please call us before using them here.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">A Cigna Therapist and Psychiatric Team Under One Roof</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our clinicians, led by Dr. Keerthy Sunder, MD, include psychiatrists, psychiatric nurse practitioners, physician associates and licensed marriage and family therapists. You can start with <a href="/therapy">therapy</a>, with a <a href="/psychiatric-evaluation">psychiatric evaluation</a>, or with both.</p>
                <p>We help people with <a href="/depression">depression</a>, <a href="/anxiety">anxiety</a>, <a href="/ptsd">PTSD</a>, <a href="/bipolar">bipolar disorder</a>, <a href="/adhd">ADHD</a> and <a href="/ocd">OCD</a>. Therapy options include <a href="/cognitive-behavioral-therapy">CBT</a>, <a href="/trauma-therapy">trauma-focused therapy</a> and DBT skills. <a href="/medication-management">Medication management</a> follows a lowest-effective-dose approach, with regular check-ins while things settle.</p>
                <p>We see <a href="/adolescent-psychiatry">teens</a> with a parent or guardian involved, adults, and <a href="/geriatric-psychiatry">older adults</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Offices and Telehealth</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our offices are in <a href="/psychiatrist-near-palm-springs">Palm Springs</a> (560 S. Paseo Dorotea, Suite 4-A), <a href="/psychiatrist-near-rancho-mirage">Rancho Mirage</a> (35400 Bob Hope Dr., Suite 206-A) and <a href="/psychiatrist-near-twentynine-palms">Twentynine Palms</a> (72724 29 Palms Hwy, Suite 107-A). We are open Monday to Friday, 9:00 AM to 5:00 PM.</p>
                <p>If getting to an office is hard, <a href="/telehealth-psychiatry">telehealth psychiatry</a> by secure video is available anywhere in California for therapy, follow-ups and medication management.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Your First Visit and What to Bring</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>The first appointment is a conversation about what is going on, your health and treatment history, and what you want help with. Your clinician will explain what they think is happening and the options that fit, and you decide the next step together.</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Your Cigna or Evernorth card, and a photo ID</li>
                    <li>Your current medications and doses</li>
                    <li>Psychiatric medications you have tried, and why you stopped</li>
                    <li>Any referral or authorization number</li>
                </ul>
                <p>Forms are available on our <a href="/client-forms">client forms page</a> if you want to finish them at home.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS and Brain Mapping</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p><a href="/tms">TMS therapy</a> for depression is delivered through our sister practice, Karma TMS, and we also offer brain mapping (qEEG). Cigna members can read <a href="/does-cigna-cover-tms-therapy">does Cigna cover TMS therapy</a> for the coverage side.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Get Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375 or request a call back through our <a href="<?php echo url('contact'); ?>">contact page</a>. We will check your Cigna or Evernorth benefits, tell you what we found, and book your visit. Plans differ, so coverage is confirmed only once your plan says so. Our <a href="/insurance-rates">insurance and rates page</a> lists the other plans we take.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related_heading = 'Other Plans and Related Care'; $related = [['insurance-rates', 'Insurance we accept'], ['ppo-psychiatrist', 'PPO plans'], ['does-cigna-cover-tms-therapy', 'Does Cigna cover TMS?'], ['aetna-psychiatrist', 'Aetna'], ['anthem-blue-cross-psychiatrist', 'Anthem Blue Cross'], ['blue-shield-of-california-psychiatrist', 'Blue Shield of California'], ['iehp-psychiatrist', 'IEHP and Medi-Cal'], ['desert-oasis-healthcare-psychiatrist', 'Desert Oasis Healthcare'], ['medicare-psychiatrist', 'Medicare'], ['tricare-psychiatrist', 'Tricare and TriWest'], ['therapy', 'Therapy and counseling']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Check Your Cigna Benefits with Our Team'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
