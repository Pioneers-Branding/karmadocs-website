<?php
$page_key = 'tricare-psychiatrist';
$page_title = 'Tricare Psychiatrist in Twentynine Palms, CA | Karma Doctors';
$meta_desc = 'Tricare and TriWest psychiatrist in Twentynine Palms and the Coachella Valley. PTSD care, TMS and medication management for military families. Call today.';
$breadcrumb_name = 'Tricare Psychiatrist';
$medical_page = true;
$faqs = [
    ['q' => 'Do you accept Tricare and TriWest?', 'a' => 'Yes. Tricare and TriWest are both on our list of accepted plans. Call (951) 297-8375 and our team will check your coverage, referral and authorization needs before your first visit.'],
    ['q' => 'Do I need a referral to see you with Tricare?', 'a' => 'It depends on your plan and status. Active-duty service members usually need a referral from their military clinic before seeing a civilian provider. Other beneficiaries may not need one for routine outpatient mental health visits, but services like TMS need prior authorization. Check with your plan, and we will check too.'],
    ['q' => 'How do veterans use TriWest to see you?', 'a' => 'Veterans usually go through the VA first. The VA decides whether you qualify for community care and sends an approved referral. Once that referral is in place, we can schedule you. Ask your VA care team about community care if you want to be seen here.'],
    ['q' => 'Is Karma Doctors part of the VA or the base?', 'a' => 'No. We are a private practice. We are not affiliated with the VA, the Department of Defense or the Marine Corps Air Ground Combat Center. We accept Tricare and TriWest as insurance.'],
    ['q' => 'Can TMS help with PTSD?', 'a' => 'TMS is FDA-cleared for major depression and OCD, not for PTSD itself. Many people with PTSD also live with depression, and TMS may be an option for that depression. Our psychiatrists will explain what fits your situation. Read more in <a href="/can-tms-therapy-help-ptsd">can TMS therapy help PTSD</a>.'],
    ['q' => 'Will seeing a psychiatrist affect my military career?', 'a' => 'This is a common worry. Rules about what is shared with a command depend on your status and situation, so ask your military clinic or a trusted resource such as Military OneSource. We can explain our own privacy practices at your first visit.'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Tricare and TriWest Accepted</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Tricare Psychiatrist in Twentynine Palms</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Psychiatric care for service members, veterans and military families in the Morongo Basin and Coachella Valley, from clinicians who have served themselves.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">A Twentynine Palms Office Close to Base</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our Twentynine Palms office is at 72724 29 Palms Hwy, Suite 107-A, a short drive from the Marine Corps Air Ground Combat Center. We also see patients in Palm Springs and Rancho Mirage, and by secure telehealth.</p>
                <p>Karma Doctors &amp; Associates accepts Tricare and TriWest. We are a private practice, not part of the VA, the Department of Defense or the base. What we offer is local psychiatric care from a team that includes military veterans, with a path to use the coverage you already have.</p>
                <p>Living in Yucca Valley or Joshua Tree? See our page for a <a href="/psychiatrist-near-yucca-valley">psychiatrist near Yucca Valley</a>, or learn more about our <a href="/psychiatrist-near-twentynine-palms">psychiatrist near Twentynine Palms</a> services.</p>
            </div>
        </div>
    </section>

    <?php $covered_plan = 'Tricare'; include __DIR__ . '/template-parts/covered-services.php'; ?>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Clinicians Who Understand Military Life</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-shield text-brand-purple mr-2"></i>Jordan Wilkins, PA-C</h3>
                        <p>A retired Navy Physician Associate and former Special Operations medic. Jordan focuses on the treatment of combat trauma and PTSD.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Lyle Forehand, M.D.</h3>
                        <p>A U.S. Army Ranger veteran and psychiatrist, board certified in Psychiatry and Forensic Psychiatry.</p>
                    </div>
                </div>
                <p>The rest of our team, led by medical director Dr. Keerthy Sunder, MD, a double board-certified psychiatrist, includes psychiatrists, physician associates, a psychiatric nurse practitioner and licensed therapists. You can meet them on our <a href="/about">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What We Treat for Service Members and Families</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">PTSD and combat trauma</h3>
                <p>Nightmares, feeling on guard all the time, avoiding reminders, anger that comes out of nowhere. Our <a href="/ptsd">PTSD treatment</a> combines trauma-focused therapy, medication management and, where it fits, advanced options. Trauma is not only combat. Training accidents, loss, and military sexual trauma count too.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Depression and anxiety</h3>
                <p>Deployments, moves and long hours wear on service members and spouses alike. We treat <a href="/depression">depression</a>, anxiety, sleep problems and the stress of transition out of the military.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">TMS therapy</h3>
                <p>Our <a href="/tms">TMS therapy</a> is FDA-cleared for major depressive disorder and OCD. It is not cleared for PTSD itself, but depression often comes with PTSD, and TMS may help with that depression when medication has not helped enough. Daily sessions run about 4-6 weeks with no sedation. Our blog covers <a href="/benefits-of-tms-for-military-personnel-addressing-unique-challenges">how TMS helps military members and dependents</a> and <a href="/benefits-of-tms-for-military-personnel-addressing-unique-challenges">the benefits of TMS for military personnel</a>.</p>
                <h3 class="font-sans text-xl font-bold text-gray-900 pt-2">Medication management and therapy</h3>
                <p>We start with the lowest effective dose and review everything you take, which matters for those juggling prescriptions from several providers. Our licensed therapists offer approaches such as CBT, trauma-focused therapy and DBT skills for distress and emotional regulation. See <a href="/medication-management">medication management</a> for how follow-ups work.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Using Tricare for Psychiatric Care</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Tricare rules depend on your plan and who you are in the system. In general:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Active-duty service members</strong> usually need a referral from their military clinic before seeing a civilian provider for mental health care.</li>
                    <li><strong>Family members and retirees</strong> on plans like Tricare Prime or Tricare Select may not need a referral for routine outpatient mental health visits, but rules vary.</li>
                    <li><strong>TMS</strong> needs prior authorization, usually with records of medication trials for depression.</li>
                </ul>
                <p>Please check your own plan before your first visit. Our team will also verify benefits and handle TMS pre-authorization. Our article <a href="/does-tricare-cover-tms-therapy-everything-you-need-to-know">does Tricare cover TMS therapy</a> goes into the plan details.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TriWest and VA Community Care for Veterans</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>TriWest Healthcare Alliance manages community care for many veterans in the western U.S. For veterans, care through TriWest generally starts with the VA. Your VA care team decides whether you are eligible for community care and sends an approved referral. Once that referral is in place, we can book your visit.</p>
                <p>If you are a veteran who wants to be seen in Twentynine Palms or the Coachella Valley, ask your VA provider about a community care referral and mention us by name. Then call us so we can watch for it.</p>
                <p>We accept TriWest as insurance. That does not make us part of the VA, and we cannot approve VA referrals ourselves.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Telehealth for Military Families</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>The drive across the desert adds up. We offer secure, HIPAA-compliant <a href="/telehealth-psychiatry">telehealth psychiatry</a> for follow-ups, medication management and ongoing therapy. Prescribing decisions follow federal and California rules and your clinician's judgment, and some patients may need an in-person visit, especially for certain controlled medications.</p>
                <p>If you or someone you know is in crisis, call or text 988 and press 1 for the Veterans Crisis Line, or call 911.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How to Get Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375, Monday to Friday, 9:00 AM to 5:00 PM. Have your Tricare or TriWest details and any referral number ready. We will check your coverage and book a <a href="/psychiatric-evaluation">psychiatric evaluation</a> in Twentynine Palms, Palm Springs, Rancho Mirage or by telehealth. If you also have Medicare, see our <a href="/medicare-psychiatrist">Medicare psychiatry page</a>.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php $related = [['veterans-mental-health', 'Care for veterans and military families'], ['ptsd', 'PTSD treatment'], ['trauma-therapy', 'Trauma therapy'], ['psychiatrist-near-twentynine-palms', 'Twentynine Palms office'], ['insurance-rates', 'Insurance we accept'], ['iehp-psychiatrist', 'IEHP and Medi-Cal'], ['medicare-psychiatrist', 'Medicare']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Get Care Close to Base'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
