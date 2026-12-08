<?php
$page_key = 'insurance-rates';
require_once __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
    <section class="relative h-[50vh] min-h-[400px] flex items-center justify-center">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img width="1600" height="1067" decoding="async" src="<?php echo url('assets/img/ext/photo-1554224155-8d04cb21cd6c.webp'); ?>"
                alt="Insurance and Rates" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-brand-purple/50 mix-blend-multiply"></div>
            <div class="absolute inset-0 bg-black/40"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <h1 class="font-sans text-4xl md:text-6xl font-bold mb-4 text-white drop-shadow-lg hero-anim hero-up">
                Insurance &amp; Rates for Psychiatry and TMS
            </h1>
            <p class="text-xl text-gray-100 max-w-2xl mx-auto font-medium hero-anim hero-up hero-d1">
                Transparent information about our pricing, accepted insurance plans, and payment policies.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:+19512978375" class="px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold tracking-wider transition-all shadow-lg"><i class="fas fa-phone-alt mr-2"></i>Verify Benefits: (951) 297-8375</a>
                <a href="<?php echo url('contact'); ?>" class="px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold tracking-wider transition-all shadow-lg">Request an Appointment</a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">

            <div class="grid md:grid-cols-2 gap-10 max-w-5xl mx-auto">
                <!-- Rates & Insurance -->
                <div class="bg-gray-50 p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow"
                    data-aos="fade-up">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-brand-purple/10 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-file-invoice-dollar text-brand-purple"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Rates & Payment</h3>
                    </div>
                    <p class="text-gray-600 mb-4">Please contact us for private pay sessions details and current rates.
                    </p>
                    <p class="text-gray-600 mb-4">We accept cash & all major credit cards as forms of payment.</p>

                    <h4 class="font-bold text-gray-800 mt-6 mb-2">Cancellation Policy</h4>
                    <p class="text-gray-600 text-sm">
                        If you are unable to attend a session, please make sure you cancel at least 24 hours beforehand.
                        Otherwise, you may be charged for the full rate of the session.
                    </p>
                </div>

                <!-- Insurance Info -->
                <div class="bg-gray-50 p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-brand-orange/10 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-shield-alt text-brand-orange"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Insurance</h3>
                    </div>
                    <p class="text-gray-600 mb-4 text-sm">
                        Depending on your current health insurance provider or employee benefit plan, it is possible for
                        services to be covered in full or in part. Please contact your provider to verify how your plan
                        compensates you for psychiatry & psychotherapy services.
                    </p>
                    <div class="bg-white p-4 rounded-xl border border-gray-200">
                        <p class="font-semibold text-xs uppercase text-gray-400 mb-2">Questions to ask your provider:
                        </p>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li class="flex items-start"><i
                                    class="fas fa-check-circle text-brand-purple mt-1 mr-2 text-xs"></i> Does my plan
                                include mental health benefits?</li>
                            <li class="flex items-start"><i
                                    class="fas fa-check-circle text-brand-purple mt-1 mr-2 text-xs"></i> Do I have a
                                deductible? Have I met it?</li>
                            <li class="flex items-start"><i
                                    class="fas fa-check-circle text-brand-purple mt-1 mr-2 text-xs"></i> Is there a
                                session limit per calendar year?</li>
                            <li class="flex items-start"><i
                                    class="fas fa-check-circle text-brand-purple mt-1 mr-2 text-xs"></i> Do I need
                                approval from my primary care physician?</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Insurance Logos -->
            <div class="mt-16 text-center">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-8">We Accept Major Plans</p>
                <div
                    class="flex flex-wrap justify-center items-center gap-8 md:gap-12 max-w-6xl mx-auto opacity-80 grayscale hover:grayscale-0 transition-all duration-500">
                    <img width="127" height="68" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/aetna.webp"
                        alt="Aetna" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="204" height="68" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/anthem.webp"
                        alt="Anthem" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="104" height="104" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/blue-california.webp"
                        alt="Blue Shield of California" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="139" height="78" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/cigna.webp"
                        alt="Cigna" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="128" height="128" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/unitedhealthcare.png"
                        alt="United Healthcare" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="167" height="96" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/medicare.webp"
                        alt="Medicare" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="152" height="152" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/optum.webp"
                        alt="Optum" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="1513" height="756" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/tricare.webp"
                        alt="Tricare" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="800" height="300" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/triwest.png"
                        alt="TriWest" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="128" height="128" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/iehp.webp"
                        alt="IEHP" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="458" height="218" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/health-net.png"
                        alt="Health Net" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="128" height="128" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/evernorth.png"
                        alt="Evernorth" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="418" height="142" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/megallan-health-logo.png"
                        alt="Magellan Health" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="328" height="89" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/mhn.webp"
                        alt="MHN" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                    <img width="950" height="350" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/desert-oasis-logo.webp"
                        alt="Desert Oasis Healthcare" class="w-auto h-12 md:h-14 object-contain hover:scale-110 transition-transform mix-blend-multiply">
                    <img width="170" height="170" loading="lazy" decoding="async" src="<?php echo url(''); ?>/assets/insurances/livewell-logo.png"
                        alt="Live Well" class="w-auto h-10 md:h-12 object-contain hover:scale-110 transition-transform">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php $related = [['medicare-psychiatrist', 'Psychiatrist that accepts Medicare'], ['tricare-psychiatrist', 'Tricare and TriWest psychiatry'], ['iehp-psychiatrist', 'IEHP and Medi-Cal psychiatrist'], ['anthem-blue-cross-psychiatrist', 'Anthem Blue Cross psychiatrist'], ['blue-shield-of-california-psychiatrist', 'Blue Shield of California psychiatrist'], ['aetna-psychiatrist', 'Aetna psychiatrist'], ['cigna-psychiatrist', 'Cigna and Evernorth psychiatrist'], ['desert-oasis-healthcare-psychiatrist', 'Desert Oasis Healthcare psychiatrist'], ['does-medicare-cover-tms-therapy', 'Does Medicare cover TMS?'], ['does-aetna-cover-tms-therapy', 'Does Aetna cover TMS?'], ['does-cigna-cover-tms-therapy', 'Does Cigna cover TMS?'], ['faq', 'Insurance FAQ']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php include __DIR__ . '/template-parts/cta-band.php'; ?>
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
