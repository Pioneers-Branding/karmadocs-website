<?php
$page_key = 'veterans-mental-health';
$page_title = 'Veterans Mental Health Care in Twentynine Palms | Karma Docs';
$meta_desc = 'Mental health care for veterans and military families in Twentynine Palms and the Coachella Valley: PTSD, depression, TMS. Tricare and TriWest accepted.';
$breadcrumb_name = 'Veterans Mental Health';
$medical_page = true;
$page_schema = [[
    '@type'       => 'Service',
    '@id'         => 'https://karmadocs.com/veterans-mental-health#topic',
    'name'        => 'Mental Health Care for Veterans and Military Families',
    'serviceType' => 'Psychiatric care for veterans and service members',
    'description' => 'Psychiatric evaluation, medication management, trauma-focused therapy and TMS options for veterans, service members and military families, with Tricare and TriWest accepted.',
    'provider'    => ['@id' => 'https://karmadocs.com/#organization'],
    'areaServed'  => [
        ['@type' => 'Place', 'name' => 'Twentynine Palms, CA'],
        ['@type' => 'Place', 'name' => 'Yucca Valley, CA'],
        ['@type' => 'Place', 'name' => 'Palm Springs, CA'],
        ['@type' => 'Place', 'name' => 'Rancho Mirage, CA'],
        ['@type' => 'Place', 'name' => 'Coachella Valley, CA'],
    ],
    'audience'    => ['@type' => 'PeopleAudience', 'audienceType' => 'Veterans, service members and military families'],
]];
$faqs = [
    ['q' => 'Do you see veterans and active-duty service members?', 'a' => 'Yes. We see veterans, service members and their families at our offices in Twentynine Palms, Palm Springs and Rancho Mirage, and by telehealth. Active-duty members usually need a referral from their military clinic first.'],
    ['q' => 'Do you accept Tricare and TriWest?', 'a' => 'Yes. Both are on our list of accepted plans. Rules differ by plan and status, so call us at (951) 297-8375 and we will check your coverage and referral needs. Our <a href="/tricare-psychiatrist">Tricare psychiatrist page</a> explains how it usually works.'],
    ['q' => 'Are you part of the VA or the base?', 'a' => 'No. Karma Doctors &amp; Associates is a private practice. We are not affiliated with the VA, the Department of Defense or the Marine Corps Air Ground Combat Center. Veterans who want to use VA coverage usually need an approved community care referral from the VA first.'],
    ['q' => 'Can TMS help with PTSD?', 'a' => 'TMS is FDA-cleared for major depressive disorder and OCD, not for PTSD itself. Many veterans with PTSD also live with depression, and TMS may be an option for that depression when medication has not helped enough. Your psychiatrist will tell you whether it fits.'],
    ['q' => 'Do I have to talk about combat or what happened?', 'a' => 'Not before you are ready. Trauma care starts with safety and goes at a pace you can manage. You choose what to share and when.'],
    ['q' => 'What if I am in crisis right now?', 'a' => 'Call or text 988 and press 1 for the Veterans Crisis Line, or call 911. You do not need to be enrolled in VA benefits to use the Veterans Crisis Line.'],
];
$related = [
    ['ptsd', 'PTSD treatment'],
    ['tricare-psychiatrist', 'Tricare and TriWest psychiatrist'],
    ['psychiatrist-near-twentynine-palms', 'Psychiatrist near Twentynine Palms'],
    ['trauma-therapy', 'Trauma therapy'],
    ['tms', 'TMS therapy'],
    ['depression', 'Depression treatment'],
];
require_once __DIR__ . '/includes/header.php';
?>
<main id="main">
    <section class="relative pt-32 pb-16 lg:pt-40 lg:pb-24 bg-gradient-to-br from-brand-purple to-brand-purpleLight text-white overflow-hidden">
        <div class="container mx-auto px-4 relative z-10 max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6">Veterans &amp; Military Families</span>
            <h1 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">Mental Health Care for Veterans in Twentynine Palms</h1>
            <p class="text-lg md:text-xl text-purple-100 max-w-2xl mx-auto leading-relaxed">Psychiatric care for veterans, service members and their families, from a team that includes people who have served. Offices in Twentynine Palms and the Coachella Valley.</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wide transition-colors shadow-lg"><i class="fas fa-phone-alt mr-2"></i> Call (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wide transition-colors shadow-lg">Request an Appointment</a>
            </div>
            <p class="text-sm text-purple-200 mt-6">In crisis? Call or text 988 and press 1 for the Veterans Crisis Line.</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Care Close to Base and Close to Home</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Our Twentynine Palms office is at 72724 29 Palms Hwy, Suite 107-A, a short drive from the Marine Corps Air Ground Combat Center. We also see patients in Palm Springs and Rancho Mirage, and by secure telehealth.</p>
                <p>Many of our patients have served, or love someone who has. Some are still in uniform. Others left the military years ago and are only now noticing that sleep, temper or mood never fully settled. Wherever you are in that story, you can start with a phone call.</p>
                <p>Karma Doctors &amp; Associates is a private practice. We are not part of the VA or the base. We accept Tricare and TriWest, and the details of using them are on our <a href="/tricare-psychiatrist">Tricare psychiatrist page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Clinicians Who Know Military Life</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-shield-alt text-brand-purple mr-2"></i>Jordan Wilkins, PA-C</h3>
                        <p>A retired Navy Physician Associate and former Special Operations medic. Jordan graduated from the military PA program through the University of Nebraska Medical Center and focuses on combat trauma and PTSD through a holistic approach.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="font-sans text-xl font-bold text-gray-900 mb-3"><i class="fas fa-user-md text-brand-purple mr-2"></i>Lyle Forehand, M.D.</h3>
                        <p>A U.S. Army Ranger veteran and psychiatrist, board certified in Psychiatry and Forensic Psychiatry. He was one of the first members of the American Psychiatric Association's Committee on the Psychiatric Dimensions of Disaster.</p>
                    </div>
                </div>
                <p>The wider team, led by medical director Dr. Keerthy Sunder, MD, includes psychiatrists, physician assistants, a psychiatric nurse practitioner and licensed therapists. Meet them on our <a href="/about">about page</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">What Veterans and Service Members Come to Us For</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>PTSD and combat trauma:</strong> nightmares, feeling on guard all the time, avoiding reminders, sudden anger. See our <a href="/ptsd">PTSD treatment</a> page.</li>
                    <li><strong>Trauma outside combat:</strong> training accidents, loss of friends, military sexual trauma and other events that still follow you.</li>
                    <li><strong>Depression:</strong> low mood, numbness, losing interest in things that used to matter. Read about <a href="/depression">depression treatment</a>.</li>
                    <li><strong>Anxiety and sleep problems:</strong> racing thoughts, panic, poor sleep after years of shift work or deployments.</li>
                    <li><strong>Transition stress:</strong> leaving the service, finding work, and losing the structure and team you had.</li>
                    <li><strong>Strain at home:</strong> deployments and moves wear on spouses and kids as well. Family members can be seen too.</li>
                </ul>
                <p>Many people deal with more than one of these at once. Tell us everything you are dealing with so we can build the right plan and confirm eligibility.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">How Treatment Works Here</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Care begins with a <a href="/psychiatric-evaluation">psychiatric evaluation</a>. We go over your symptoms, your service history as much as you want to share, past medications and any therapy you have tried. Then we talk through options together.</p>
                <p>Most plans combine a few of these:</p>
                <ul class="list-disc pl-6 space-y-2">
                    <li><strong>Medication management.</strong> We start with the lowest effective dose and review everything you take, which matters when you have prescriptions from several providers. See <a href="/medication-management">medication management</a>.</li>
                    <li><strong>Trauma-focused therapy.</strong> Our licensed therapists use trauma-focused work, CBT and DBT skills for intense emotions. See <a href="/trauma-therapy">trauma therapy</a>.</li>
                    <li><strong>TMS for depression.</strong> Our <a href="/tms">TMS therapy</a> is FDA-cleared for major depressive disorder and OCD, with daily sessions for about 4-6 weeks and no sedation.</li>
                </ul>
                <p>You will not be pushed to talk about what happened before you are ready. Trauma care starts with safety and goes at a pace you can manage.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">TMS, PTSD and Depression</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Veterans often ask about TMS. It is FDA-cleared for major depressive disorder and OCD. It is not cleared for PTSD itself. Depression is common alongside PTSD, though, and TMS may help with that depression when medication has not helped enough or side effects made it hard to stay on.</p>
                <p>TMS involves no anesthesia, so you can drive yourself home or back to work after each session. Some people with metal in or near the head, certain implanted devices, or a seizure history are not good candidates, and that includes some injuries from service. Your psychiatrist will screen for this.</p>
                <p>Our blog goes deeper on <a href="/benefits-of-tms-for-military-personnel-addressing-unique-challenges">how TMS is helping veterans</a>, <a href="/benefits-of-tms-for-military-personnel-addressing-unique-challenges">the benefits of TMS for military personnel</a> and <a href="/benefits-of-tms-for-military-personnel-addressing-unique-challenges">TMS for military members and dependents</a>. For a wider look, read <a href="/how-effective-are-ptsd-treatments-for-veterans-evidence-based-results">how effective PTSD treatments are for veterans</a>.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">For Spouses and Families</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Military life asks a lot of families. Spouses manage moves and long stretches alone. Kids change schools and say goodbye to friends. When a service member comes home changed, the whole house feels it.</p>
                <p>Family members can be seen for their own care, including depression, anxiety and stress. We see adolescents as well as adults. If you are supporting a veteran and not sure how to help, read <a href="/the-unique-challenges-vets-face-and-5-ways-to-support-the-vets-in-your-life">the challenges vets face and ways to support them</a>.</p>
                <p>Questions about benefits for service-connected conditions are common too. Our article <a href="/is-ptsd-a-disability">is PTSD a disability</a> covers the basics.</p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-3xl">
            <h2 class="font-sans text-3xl font-bold text-gray-900 mb-6">Getting Started</h2>
            <div class="space-y-5 text-gray-700 text-lg leading-relaxed">
                <p>Call (951) 297-8375. Our team will check your Tricare or TriWest coverage, tell you whether you need a referral, and find a time at the office closest to you. Active-duty members usually need a referral from their military clinic before seeing a civilian provider. Veterans using VA coverage usually need an approved referral from the VA first.</p>
                <p>Living in Yucca Valley, Joshua Tree or the Morongo Basin? See our page for a <a href="/psychiatrist-near-twentynine-palms">psychiatrist near Twentynine Palms</a>.</p>
                <p>If you are thinking about suicide, call or text 988 and press 1 for the Veterans Crisis Line, or call 911. You do not have to be enrolled with the VA to use it.</p>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/template-parts/faq-list.php'; ?>
    <?php include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php $cta_heading = 'Talk to a Team That Understands Service'; include __DIR__ . '/template-parts/cta-band.php'; ?>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
