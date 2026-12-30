<?php require __DIR__ . '/read-next.php'; ?>
<?php
require_once __DIR__ . '/config.php';
?>
<footer class="relative overflow-hidden font-sans">
    <!-- Gradient Background Layers -->
    <div class="absolute inset-0 bg-gradient-to-b from-gray-950 via-gray-950 to-black"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-brand-purple/10 via-transparent to-brand-orange/5"></div>

    <!-- Subtle Logo Watermark -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] opacity-[0.06] pointer-events-none" aria-hidden="true">
        <img width="1000" height="410" src="<?php echo url('assets/cloudinary/Logo-2_bchwgb.webp'); ?>" alt="Karma Doctors & Associates logo watermark" class="w-full h-full object-contain">
    </div>

    <!-- Decorative Top Border -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-brand-purple to-transparent"></div>

    <!-- Main Footer Content -->
    <div class="relative z-10 pt-16 pb-8" id="footer-location">
        <div class="container mx-auto px-4">

            <!-- Local SEO / Service Area Section -->
            <div class="bg-white/5 rounded-2xl p-6 md:p-8 mb-12 border border-white/10">
                <h4 class="text-white font-bold text-lg uppercase tracking-wider mb-6 flex items-center justify-center md:justify-start">
                    <span class="w-3 h-3 bg-gradient-to-r from-brand-orange to-brand-purple rounded-full mr-3 animate-pulse"></span>
                    Our Clinic Locations & Service Areas
                </h4>
                <div class="grid md:grid-cols-3 gap-6">
                    <!-- Location 1: Palm Springs -->
                    <div class="flex flex-col h-full bg-white/5 rounded-xl border border-white/10 overflow-hidden group hover:border-brand-purple/40 transition-all duration-300">
                        <div class="p-5 flex-grow">
                            <h5 class="text-white font-bold text-base mb-1 group-hover:text-brand-purple transition-colors flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-brand-purple"></i>
                                Palm Springs
                            </h5>
                            <p class="text-xs text-gray-400 leading-relaxed">
                                560 S. Paseo Dorotea, Suite 4-A Palm Springs, CA 92264
                            </p>
                        </div>
                        <div class="h-48 relative overflow-hidden border-t border-white/10">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3314.925876722152!2d-116.50244922375673!3d33.81422587324756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80db1d8e55ea98e3%3A0x807c8a665e925f92!2sKarma%20TMS%20PC%20-%20Palm%20Springs!5e0!3m2!1sen!2sin!4v1779297634613!5m2!1sen!2sin" width="100%" height="100%" style="border:0; position: absolute; inset: 0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>

                    <!-- Location 2: Rancho Mirage -->
                    <div class="flex flex-col h-full bg-white/5 rounded-xl border border-white/10 overflow-hidden group hover:border-brand-orange/40 transition-all duration-300">
                        <div class="p-5 flex-grow">
                            <h5 class="text-white font-bold text-base mb-1 group-hover:text-brand-orange transition-colors flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-brand-orange"></i>
                                Rancho Mirage
                            </h5>
                            <p class="text-xs text-gray-400 leading-relaxed">
                                35400 Bob Hope Dr. Suite 206-A Rancho Mirage, CA 92270
                            </p>
                        </div>
                        <div class="h-48 relative overflow-hidden border-t border-white/10">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d429.135153608562!2d-116.40525242845216!3d33.79133854907109!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80dafd05ddc703a3%3A0x891f7551331b4071!2sBrain%20Tune%20TMS%20-%20Rancho%20Mirage!5e0!3m2!1sen!2sin!4v1779297581443!5m2!1sen!2sin" width="100%" height="100%" style="border:0; position: absolute; inset: 0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>

                    <!-- Location 3: Twentynine Palms -->
                    <div class="flex flex-col h-full bg-white/5 rounded-xl border border-white/10 overflow-hidden group hover:border-brand-purple/40 transition-all duration-300">
                        <div class="p-5 flex-grow">
                            <h5 class="text-white font-bold text-base mb-1 group-hover:text-brand-purple transition-colors flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-brand-purple"></i>
                                Twentynine Palms
                            </h5>
                            <p class="text-xs text-gray-400 leading-relaxed">
                                72724 29 Palms Hwy. Suite 107-A Twentynine Palms, CA 92277
                            </p>
                        </div>
                        <div class="h-48 relative overflow-hidden border-t border-white/10">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3302.410883346241!2d-116.07819942374508!3d34.13582867312575!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80dac751d31242d7%3A0x7d17d9e80e8a6f1a!2sKarma%20TMS%20PC%20-%2029%20Palms!5e0!3m2!1sen!2sin!4v1779297610649!5m2!1sen!2sin" width="100%" height="100%" style="border:0; position: absolute; inset: 0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Grid -->
            <div class="grid md:grid-cols-12 gap-8 lg:gap-12">

                <!-- Brand Column -->
                <div class="md:col-span-4 lg:col-span-4">
                    <a href="<?php echo url('/'); ?>" class="inline-block mb-6">
                        <img width="1000" height="410" src="<?php echo url('assets/cloudinary/Logo-2_bchwgb.webp'); ?>" alt="Karma Doctors" class="w-auto h-16">
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-xs">
                        Providing top-tier psychiatric care and TMS therapy with a compassionate, integrative approach. Your journey to wellness starts here.
                    </p>

                    <!-- Contact Info Items -->
                    <div class="mt-8 space-y-3">
                        <div class="flex items-center gap-3 text-sm text-gray-400">
                            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-brand-orange flex-shrink-0">
                                <i class="fas fa-clock"></i>
                            </div>
                            <span>Mon - Fri: 9:00 AM - 5:00 PM</span>
                        </div>

                        <a href="tel:+19512978375" class="flex items-center gap-3 text-sm text-gray-400 hover:text-white transition-colors group">
                            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-brand-orange group-hover:bg-brand-orange group-hover:text-white transition-colors flex-shrink-0">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <span>+1 (951) 297-8375</span>
                        </a>

                        <div class="flex items-center gap-3 text-sm text-gray-400">
                            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-brand-orange flex-shrink-0">
                                <i class="fas fa-fax"></i>
                            </div>
                            <span>Fax: +1 (951) 602-8264</span>
                        </div>

                        <!--email_off--><a href="mailto:contact@karmadocs.com" class="flex items-center gap-3 text-sm text-gray-400 hover:text-white transition-colors group">
                            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-brand-purple group-hover:bg-brand-purple group-hover:text-white transition-colors flex-shrink-0">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <span>contact@karmadocs.com</span>
                        </a><!--/email_off-->
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="md:col-span-2 lg:col-span-2">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5 flex items-center">
                        <span class="w-2 h-2 bg-brand-orange rounded-full mr-2"></span>
                        Quick Links
                    </h4>
                    <ul class="space-y-3">
                        <li><a href="<?php echo url('/'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Home</a></li>
                        <li><a href="<?php echo url('about'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">About Us</a></li>
                        <li><a href="<?php echo url('about#team'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Our Team</a></li>
                        <li><a href="<?php echo url('tms'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">TMS Therapy</a></li>
                        <li><a href="<?php echo url('psychiatric-evaluation'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Psychiatric Evaluation</a></li>
                        <li><a href="<?php echo url('medication-management'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Medication Management</a></li>
                        <li><a href="<?php echo url('therapy'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Therapy &amp; Counseling</a></li>
                        <li><a href="<?php echo url('treatments'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">All Treatments</a></li>
                        <li><a href="<?php echo url('telehealth-psychiatry'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Telehealth Psychiatry</a></li>
                        <li><a href="<?php echo url('insurance-rates'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Insurance &amp; Rates</a></li>
                        <li><a href="<?php echo url('faq'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">FAQ</a></li>
                    </ul>
                </div>

                <!-- Conditions -->
                <div class="md:col-span-2 lg:col-span-2">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5 flex items-center">
                        <span class="w-2 h-2 bg-brand-purple rounded-full mr-2"></span>
                        Conditions
                    </h4>
                    <ul class="space-y-3">
                        <li><a href="<?php echo url('depression'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Depression</a></li>
                        <li><a href="<?php echo url('anxiety'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Anxiety</a></li>
                        <li><a href="<?php echo url('ptsd'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">PTSD</a></li>
                        <li><a href="<?php echo url('adhd'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">ADHD</a></li>
                        <li><a href="<?php echo url('bipolar'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Bipolar Disorder</a></li>
                        <li><a href="<?php echo url('ocd'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">OCD</a></li>
                        <li><a href="<?php echo url('treatment-resistant-depression'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">Treatment-Resistant Depression</a></li>
                        <li><a href="<?php echo url('conditions'); ?>" class="text-gray-400 text-sm hover:text-white transition-colors">All Conditions</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="md:col-span-4 lg:col-span-4">
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-5 flex items-center">
                        <span class="w-2 h-2 bg-brand-orange rounded-full mr-2"></span>
                        Get In Touch
                    </h4>

                    <!-- Contact Cards -->
                    <div class="space-y-3">
                        <div class="flex items-start gap-4 p-3 rounded-xl bg-white/5 border border-white/5">
                            <div class="w-10 h-10 rounded-lg bg-brand-purple/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-brand-purple text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium">Palm Springs</p>
                                <p class="text-gray-400 text-xs">560 S. Paseo Dorotea, Suite 4-A Palm Springs, CA 92264</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-3 rounded-xl bg-white/5 border border-white/5">
                            <div class="w-10 h-10 rounded-lg bg-brand-orange/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-brand-orange text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium">Rancho Mirage</p>
                                <p class="text-gray-400 text-xs">35400 Bob Hope Dr. Suite 206-A Rancho Mirage, CA 92270</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-3 rounded-xl bg-white/5 border border-white/5">
                            <div class="w-10 h-10 rounded-lg bg-brand-purple/20 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-brand-purple text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium">Twentynine Palms</p>
                                <p class="text-gray-400 text-xs">72724 29 Palms Hwy. Suite 107-A Twentynine Palms, CA 92277</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Areas We Serve Collapsible Box -->
            <?php
            $areas_part = dirname(__DIR__) . '/template-parts/areas-we-serve-links.php';
            if (file_exists($areas_part)) {
                include $areas_part;
            }
            ?>

            <!-- Decorative Divider -->
            <div class="w-full max-w-lg mx-auto mt-12 mb-6 flex justify-center opacity-30">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" class="w-48 h-4">
                    <path d="M450 65H130l-10-10h320l10 10z" fill="#ffffff" />
                    <path d="M870 65H550l10-10h320l-10 10z" fill="#ffffff" />
                    <path d="M500 15l35 35-35 35-35-35z" fill="#ffffff" />
                    <path d="M440 45H70l10-10h370l-10 10z" fill="#ffffff" />
                    <path d="M930 45H560l-10-10h370l10 10z" fill="#ffffff" />
                </svg>
            </div>

<div class="tmslist-badge" style="display:flex;justify-content:center;padding:0 0 20px"><a href="https://tmslist.com/clinic/karma-doctors-associates-palm-springs-ca/" title="Karma Doctors &amp; Associates on TMS List" style="display:inline-block;line-height:0"><img src="https://tmslist.com/badge/karma-doctors-associates-palm-springs-ca.svg?theme=dark&amp;layout=pill" width="180" height="40" alt="Karma Doctors &amp; Associates is listed on TMS List" loading="lazy" style="border:0;max-width:100%;height:auto"></a></div>
            <!-- Bottom Bar -->
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
                <p class="text-gray-500 text-xs">
                    &copy; <?php echo date('Y'); ?> Karma Doctors & Associates. All rights reserved.
                </p>
                <div class="flex items-center gap-6 text-xs">
                    <a href="<?php echo url('privacy-policy'); ?>" class="text-gray-500 hover:text-white transition-colors">Privacy Policy</a>
                    <a href="<?php echo url('privacy-policy#your-privacy-choices'); ?>" class="text-gray-500 hover:text-white transition-colors kt-consent-open">Do Not Sell or Share My Personal Information</a>
                    <a href="<?php echo url('terms-conditions'); ?>" class="text-gray-500 hover:text-white transition-colors">Terms & Conditions</a>
                    <a href="<?php echo url('privacy-policy#hipaa-notice'); ?>" class="text-gray-500 hover:text-white transition-colors">HIPAA Compliance</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Sticky mobile call / book bar -->
<div class="h-16 lg:hidden" aria-hidden="true"></div>
<div class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-white border-t border-gray-200 shadow-[0_-4px_12px_rgba(0,0,0,0.08)] grid grid-cols-2 gap-2 p-2">
    <a href="tel:+19512978375" class="flex items-center justify-center rounded-xl bg-brand-orange text-white font-bold text-sm py-3"><i class="fas fa-phone-alt mr-2"></i> Call Now</a>
    <a href="<?php echo url('contact'); ?>" class="flex items-center justify-center rounded-xl bg-brand-purple text-white font-bold text-sm py-3">Book Online</a>
</div>

<!-- Consultation & Benefits Review Popup -->
<?php
$popup_part = dirname(__DIR__) . '/template-parts/consultation-popup.php';
if (file_exists($popup_part)) {
    include $popup_part;
}
?>

<!-- Scripts -->
<script src="<?php echo url('assets/vendor/aos/aos.js'); ?>?v=20261017" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100,
                easing: 'ease-out-cubic',
                disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            });
        }
    });
</script>
<script src="<?php echo url('script.js'); ?>?v=20261223" defer></script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>
