<?php
$page_key = 'ptsd';
// Visible FAQ on this page, emitted as FAQPage schema by includes/seo-head.php
$faqs = [
    ['q' => 'What is the difference between PTSD and normal stress after a trauma?', 'a' => 'It is normal to feel shaken or anxious after a traumatic event. However, if symptoms like flashbacks, nightmares, and severe anxiety persist for more than a month and interfere with your daily life, it may be PTSD requiring professional support.'],
    ['q' => 'Can PTSD be treated years after the traumatic event occurred?', 'a' => 'Absolutely. Many people live with untreated PTSD for decades before seeking help. Our treatments in Palm Springs are effective regardless of how much time has passed since the original trauma. It is never too late to heal.'],
    ['q' => 'What is Complex PTSD (C-PTSD) and do you treat it?', 'a' => 'Yes. C-PTSD typically results from prolonged trauma (like childhood abuse or long-term domestic violence) rather than a single event. It often involves difficulties with emotional regulation and relationships. We tailor our approach to address these complex needs.'],
    ['q' => 'How does TMS therapy help with PTSD symptoms?', 'a' => 'TMS (Transcranial Magnetic Stimulation) is a non-invasive treatment that targets areas of the brain that regulate mood and fear responses. It can help reduce the hyperarousal and anxiety associated with PTSD, especially when medications haven\'t provided full relief.'],
    ['q' => 'Is medication necessary for treating PTSD?', 'a' => 'Not always, but it can be a helpful tool. Medication can help stabilize severe anxiety, depression, or sleep issues, making it easier to engage in therapy. We will discuss all options with you to create a plan you are comfortable with.'],
];
require_once __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img width="1600" height="1067" src="<?php echo url('assets/img/ext/photo-1574876999742-a8be3a43f151.webp'); ?>"
                alt="Calm water ripple" class="w-full h-full object-cover">
            <div
                class="absolute inset-0 bg-gradient-to-b from-brand-purple/20 via-brand-purple/40 to-brand-purple/60 mix-blend-multiply">
            </div>
            <div class="absolute inset-0 bg-black/20"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center text-white">
            <div data-aos="fade-down">
                <span
                    class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white font-semibold text-xs uppercase tracking-widest mb-6 shadow-lg">
                    <span class="w-2 h-2 rounded-full bg-brand-orange animate-pulse"></span>
                    Conditions We Treat
                </span>
            </div>
            <h1 class="font-sans text-5xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight drop-shadow-lg tracking-tight hero-anim hero-up hero-d1">
                PTSD Treatment <br class="hidden md:block">in <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-yellow-300">Palm
                    Springs</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-100 max-w-2xl mx-auto font-medium leading-relaxed drop-shadow-md opacity-90 hero-anim hero-up hero-d2">
                Healing from the past is possible. We provide a safe, supportive environment to help you process trauma
                and reclaim your life.
            </p>

            <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center hero-anim hero-up hero-d3">
                <a href="#treatments"
                    class="px-8 py-3.5 rounded-full bg-brand-orange hover:bg-brand-orangeHover text-white font-bold uppercase tracking-wider transition-all shadow-lg hover:shadow-brand-orange/50 hover:-translate-y-1">
                    Explore FDA-Cleared Protocols
                </a>
                <a href="<?php echo url('contact'); ?>"
                    class="px-8 py-3.5 rounded-full bg-white text-brand-purple hover:bg-gray-100 font-bold uppercase tracking-wider transition-all shadow-lg hover:-translate-y-1">
                    Book an Evaluation
                </a>
                <a href="tel:+19512978375"
                    class="px-8 py-3.5 rounded-full border-2 border-white text-white hover:bg-white hover:text-brand-purple font-bold uppercase tracking-wider transition-all shadow-lg hover:-translate-y-1">
                    <i class="fas fa-phone-alt mr-2"></i>(951) 297-8375
                </a>
                
            </div>
        </div>
    </section>

    <!-- Overview Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 relative" data-aos="fade-right">
                    <div
                        class="absolute -inset-4 bg-gradient-to-br from-brand-orange/20 to-brand-purple/20 rounded-3xl blur-xl overflow-hidden">
                    </div>
                    <img width="1600" height="1007" src="<?php echo url('assets/img/ext/photo-1579208570378-8c970854bc23.webp'); ?>"
                        alt="Supportive Hands"
                        class="relative rounded-2xl shadow-2xl border-4 border-white w-full object-cover h-[500px] z-10 transform transition-transform hover:scale-[1.01] duration-500">
                </div>

                <div class="lg:col-span-7" data-aos="fade-left">
                    <h4 class="text-brand-orange font-bold uppercase tracking-wider text-sm mb-2">Understanding the
                        Condition</h4>
                    <h2 class="font-sans text-4xl font-bold text-gray-900 mb-6">
                        Evidence-Based PTSD Therapy & TMS in Palm Springs, CA
                    </h2>

                    <div class="space-y-6 text-gray-600 leading-relaxed text-lg">
                        <p>
                            Post-Traumatic Stress Disorder (PTSD) is a natural reaction to unnatural events. It can
                            occur after experiencing or witnessing severe trauma. It’s not about weakness; it’s about
                            the brain getting stuck in "survival mode."
                        </p>
                        <p>
                            At <strong class="text-brand-purple">Karma Doctors & Associates</strong>, we specialize in
                            trauma-informed care. Whether your trauma is recent or from childhood, our integrative
                            approach combines advanced neuroscience with deep compassion to help you feel safe in your
                            own skin again.
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Trauma-Informed</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">TMS Therapy</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Safe Space</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Holistic Recovery</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Spectrum of PTSD Section -->
    <section class="py-24 bg-white relative overflow-hidden pattern-grid">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/80 to-white pointer-events-none"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-800 mb-4">Spectrum of Trauma</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-brand-purple to-brand-orange mx-auto rounded-full mb-6">
                </div>
                <p class="text-gray-600 text-lg">
                    Trauma affects everyone differently. We treat the full spectrum of stress-related conditions.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1: Acute Stress -->
                <div class="group relative bg-white rounded-[2rem] p-8 shadow-xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl border border-gray-100 overflow-hidden"
                    data-aos="fade-up" data-aos-delay="0">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-purple to-indigo-500">
                    </div>
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-brand-purple/5 rounded-full group-hover:scale-150 transition-transform duration-700">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-8 border border-gray-50 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-exclamation-circle text-3xl text-brand-purple bg-clip-text"></i>
                        </div>

                        <h3
                            class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-brand-purple transition-colors">
                            Acute Stress</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Severe reaction immediately following a traumatic event. Symptoms like dissociation and
                            anxiety appear within a month.
                        </p>

                        <ul class="space-y-2 mb-8 border-t border-gray-100 pt-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-purple rounded-full mr-2"></span> Short-term Duration
                            </li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-purple rounded-full mr-2"></span> Intense Anxiety
                            </li>
                        </ul>

                        
                    </div>
                </div>

                <!-- Card 2: PTSD -->
                <div class="group relative bg-white rounded-[2rem] p-8 shadow-xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl border border-gray-100 overflow-hidden"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-orange to-red-500"></div>
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-brand-orange/5 rounded-full group-hover:scale-150 transition-transform duration-700">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-8 border border-gray-50 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-history text-3xl text-brand-orange"></i>
                        </div>

                        <h3
                            class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-brand-orange transition-colors">
                            Classic PTSD</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Symptoms persist for months or years. Reliving the event, avoiding triggers, and feeling
                            constantly on guard are common.
                        </p>
                        <ul class="space-y-2 mb-8 border-t border-gray-100 pt-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-orange rounded-full mr-2"></span> Flashbacks</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-orange rounded-full mr-2"></span> Avoidance
                            </li>
                        </ul>

                        
                    </div>
                </div>

                <!-- Card 3: Complex PTSD -->
                <div class="group relative bg-white rounded-[2rem] p-8 shadow-xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl border border-gray-100 overflow-hidden"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-cyan-400"></div>
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/5 rounded-full group-hover:scale-150 transition-transform duration-700">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-8 border border-gray-50 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-layer-group text-3xl text-blue-500"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-blue-500 transition-colors">
                            Complex PTSD</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Resulting from long-term, repeated trauma (e.g., childhood abuse). Affects emotional
                            regulation and self-identity.
                        </p>
                        <ul class="space-y-2 mb-8 border-t border-gray-100 pt-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span> Emotional Volatility</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span> Relational Issues</li>
                        </ul>

                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Symptoms Section -->
    <section class="py-24 bg-[#1a0f2e] relative overflow-hidden text-white">
        <!-- Animated Background Blobs -->
        <div
            class="absolute top-0 left-0 w-[500px] h-[500px] bg-brand-purple/30 rounded-full blur-[100px] mix-blend-screen animate-pulse">
        </div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-brand-orange/20 rounded-full blur-[100px] mix-blend-screen animate-pulse"
            style="animation-delay: 2.5s"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <!-- Left Content -->
                <div class="lg:w-1/3" data-aos="fade-right">
                    <span class="text-brand-orange font-bold uppercase tracking-widest text-sm mb-4 block">Warning
                        Signs</span>
                    <h2 class="font-sans text-4xl md:text-5xl font-bold mb-6 leading-tight">
                        Recognizing <br> the <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-pink-500">Impact</span>
                    </h2>
                    <p class="text-gray-300 text-lg leading-relaxed mb-8">
                        PTSD symptoms fall into categories: intrusive memories, avoidance, negative changes in mood, and
                        reactivity.
                    </p>

                    <a href="<?php echo url('contact'); ?>"
                        class="inline-block px-8 py-4 rounded-full bg-white text-brand-purple font-bold uppercase tracking-wider hover:bg-brand-orange hover:text-white transition-all shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-[0_0_30px_rgba(244,143,18,0.5)] transform hover:-translate-y-1">
                        Book Assessment
                    </a>
                </div>

                <!-- Right Grid -->
                <div class="lg:w-2/3">
                    <div class="grid md:grid-cols-2 gap-4">
                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="0">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-brand-purple to-indigo-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-film text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Flashbacks</h4>
                                    <p class="text-gray-400 text-sm">Reliving the trauma vividly</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="100">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-brand-orange to-red-500 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-ban text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Avoidance</h4>
                                    <p class="text-gray-400 text-sm">Avoiding reminders of the event</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="200">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-teal-400 to-emerald-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-eye text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Hypervigilance</h4>
                                    <p class="text-gray-400 text-sm">Constantly on guard</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="300">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-heart-broken text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Mood Changes</h4>
                                    <p class="text-gray-400 text-sm">Guilt, shame, or hopelessness</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="400">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-moon text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Nightmares</h4>
                                    <p class="text-gray-400 text-sm">Disturbing dreams disrupting sleep</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="500">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-400 to-blue-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-user-slash text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Detachment</h4>
                                    <p class="text-gray-400 text-sm">Feeling estranged from others</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Treatments Section -->
    <section class="py-24 bg-gray-50" id="treatments">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-brand-purple font-bold uppercase tracking-widest text-sm mb-2 block">Our
                    Approach</span>
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-900 mb-6">Integrative Trauma Care</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                    We combine evidence-based therapies with cutting-edge technology to help you process trauma and
                    rebuild resilience.
                </p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Therapy Card -->
                <div class="group bg-white rounded-[2.5rem] p-2 hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 h-full flex flex-col"
                    data-aos="fade-up">
                    <div class="relative h-48 overflow-hidden rounded-[2rem] mb-4">
                        <img width="1600" height="1067" loading="lazy" src="<?php echo url('assets/img/ext/photo-1544027993-37dbfe43562a.webp'); ?>" alt="Therapy"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors"></div>
                        <div
                            class="absolute bottom-4 left-4 bg-white/90 backdrop-blur px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-brand-purple shadow-lg">
                            Foundation</div>
                    </div>
                    <div class="px-6 pb-8 flex-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Trauma-Focused Therapy</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            Techniques like TF-CBT and EMDR help you reprocess traumatic memories without being
                            overwhelmed by them.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> EMDR
                            </div>
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Cognitive Reprocessing
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Meds Card -->
                <div class="group bg-white rounded-[2.5rem] p-2 hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 h-full flex flex-col"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="relative h-48 overflow-hidden rounded-[2rem] mb-4">
                        <img width="800" height="533" loading="lazy" src="<?php echo url('assets/img/ext/photo-1585435557343-3b092031a831.webp'); ?>"
                            alt="Medication"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors"></div>
                        <div
                            class="absolute bottom-4 left-4 bg-white/90 backdrop-blur px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-blue-600 shadow-lg">
                            Support</div>
                    </div>
                    <div class="px-6 pb-8 flex-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Medication Management</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            Medications can help alleviate severe symptoms of anxiety and sleep disturbances, creating a
                            stable foundation for therapy.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Symptom Relief
                            </div>
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Sleep Improvement
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TMS Feature -->
                <div class="group relative bg-gradient-to-br from-brand-purple to-purple-900 rounded-[2.5rem] p-8 hover:shadow-2xl transition-all duration-500 hover:-translate-y-1 h-full text-white overflow-hidden flex flex-col"
                    data-aos="fade-up" data-aos-delay="200">
                    <!-- Decor -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
                    <div
                        class="absolute bottom-0 left-0 w-64 h-64 bg-brand-orange/20 rounded-full blur-3xl -ml-32 -mb-32 animate-pulse">
                    </div>

                    <div class="relative z-10 flex-1">
                        <div class="flex justify-between items-start mb-6">
                            <div
                                class="bg-brand-orange px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg">
                                Advanced</div>
                            <i
                                class="fas fa-microchip text-4xl text-white/20 group-hover:text-white/40 transition-colors"></i>
                        </div>

                        <h3 class="text-3xl font-bold mb-4">TMS Therapy</h3>
                        <p class="text-purple-100 text-sm leading-relaxed mb-8">
                            A promising option for treatment-resistant PTSD. TMS targets brain circuits involved in fear
                            and mood regulation to reduce hyperarousal.
                        </p>

                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm">
                                <p class="text-xs text-brand-orange font-bold uppercase">Non-Drug</p>
                                <p class="text-sm font-semibold">Side-Effect Free</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm">
                                <p class="text-xs text-brand-orange font-bold uppercase">Targeted</p>
                                <p class="text-sm font-semibold">Brain Healing</p>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo url('contact'); ?>"
                        class="block w-full text-center py-4 bg-white text-brand-purple rounded-xl font-bold uppercase tracking-wider hover:bg-brand-orange hover:text-white transition-all shadow-lg z-10">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Path to Wellness Section -->
    <section class="py-24 bg-white pattern-grid relative">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <span class="text-brand-purple font-bold uppercase tracking-widest text-sm mb-2 block">Your Journey</span>
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-800 mb-4">Your Path to Wellness</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-brand-purple to-brand-orange mx-auto rounded-full mb-6">
                </div>
                <p class="text-gray-600 text-lg">
                    Healing from trauma requires a safe, clinically guided process. Here's how our board-certified team helps you move from surviving to thriving.
                </p>
                <div class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-green-50 border border-green-200 rounded-full">
                    <i class="fas fa-shield-alt text-green-600"></i>
                    <span class="text-sm font-semibold text-green-800">Medically Reviewed By <a href="<?php echo url('about'); ?>" class="text-brand-purple hover:underline">Dr. Keerthy Sunder, MD</a></span>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="group relative bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:-translate-y-2 transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="0">
                    <div class="absolute -top-6 left-8 bg-brand-purple text-white w-12 h-12 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:bg-brand-orange transition-colors">
                        1</div>
                    <div class="mt-6 mb-4">
                        <i class="fas fa-user-md text-3xl text-brand-purple mb-4 block"></i>
                        <h3 class="text-xl font-bold text-gray-900">Board-Certified Psychiatric Evaluation</h3>
                    </div>
                    <p class="text-gray-500 leading-relaxed">
                        A comprehensive trauma-informed evaluation by <strong class="text-brand-purple">board-certified psychiatrists</strong>, assessing trauma history, symptom severity, and co-occurring conditions using validated tools like the PCL-5 (PTSD Checklist).
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="group relative bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:-translate-y-2 transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute -top-6 left-8 bg-brand-purple text-white w-12 h-12 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:bg-brand-orange transition-colors">
                        2</div>
                    <div class="mt-6 mb-4">
                        <i class="fas fa-clipboard-check text-3xl text-brand-purple mb-4 block"></i>
                        <h3 class="text-xl font-bold text-gray-900">Personalized Treatment Plan</h3>
                    </div>
                    <p class="text-gray-500 leading-relaxed">
                        Plans are developed using <strong class="text-brand-purple">FDA-cleared protocols</strong> and evidence-based medicine, integrating trauma-focused CBT, EMDR, and targeted medication options tailored to your specific trauma response and triggers.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="group relative bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:-translate-y-2 transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute -top-6 left-8 bg-brand-purple text-white w-12 h-12 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:bg-brand-orange transition-colors">
                        3</div>
                    <div class="mt-6 mb-4">
                        <i class="fas fa-brain text-3xl text-brand-purple mb-4 block"></i>
                        <h3 class="text-xl font-bold text-gray-900">Expert-Led Treatment</h3>
                    </div>
                    <p class="text-gray-500 leading-relaxed">
                        Administered by <strong class="text-brand-purple">certified specialists</strong> and overseen by MDs, treatment includes guided trauma processing, EMDR sessions, medication management, and TMS protocols for treatment-resistant PTSD symptoms.
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="group relative bg-white p-8 rounded-2xl shadow-xl border border-gray-100 hover:-translate-y-2 transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute -top-6 left-8 bg-brand-purple text-white w-12 h-12 rounded-xl flex items-center justify-center font-bold text-xl shadow-lg group-hover:bg-brand-orange transition-colors">
                        4</div>
                    <div class="mt-6 mb-4">
                        <i class="fas fa-chart-line text-3xl text-brand-purple mb-4 block"></i>
                        <h3 class="text-xl font-bold text-gray-900">Ongoing Recovery & Monitoring</h3>
                    </div>
                    <p class="text-gray-500 leading-relaxed">
                        Wellness tracking aligned with <strong class="text-brand-purple">APA (American Psychiatric Association)</strong> guidelines, including regular PCL-5 reassessments, relapse prevention planning, and adaptive care to support sustained trauma recovery.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-24 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden" id="testimonials">
        <!-- Decorative subtle gradient blobs -->
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-brand-purple/5 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-brand-orange/5 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="container mx-auto px-4 relative z-10 max-w-6xl">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-brand-orange font-bold uppercase tracking-widest text-sm mb-2 block">Patient Stories</span>
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-900 mb-6">Real Outcomes, Restored Peace</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-brand-purple to-brand-orange mx-auto rounded-full mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                    Hear from patients who worked with our trauma-informed specialists to process their past and find safety in their bodies again.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl border border-gray-100/80 transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="0">
                    <div>
                        <div class="flex items-center gap-1 mb-6 text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic leading-relaxed mb-8">
                            "As a first responder, years of cumulative trauma left me with severe hyperarousal, anxiety, and nightmares that made sleep impossible. The specialists at Karma Doctors treated me with deep, professional respect. EMDR therapy combined with precise medication management completely quieted my nervous system and restored my sleep."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple font-bold text-lg">
                            BR
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Brandon R.</h4>
                            <p class="text-sm text-gray-500">First Responder</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl border border-gray-100/80 transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                    <div>
                        <div class="flex items-center gap-1 mb-6 text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic leading-relaxed mb-8">
                            "Living with complex trauma from childhood meant I never felt safe, even in my own home. Their trauma-informed team took things entirely at my pace. They helped me process deep-seated memories and learn to regulate my emotions. For the first time, I feel grounded and safe in my own body."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple font-bold text-lg">
                            CS
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Chelsea S.</h4>
                            <p class="text-sm text-gray-500">Educator</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl border border-gray-100/80 transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                    <div>
                        <div class="flex items-center gap-1 mb-6 text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic leading-relaxed mb-8">
                            "The non-judgmental atmosphere and advanced trauma protocols helped me face my flashbacks. I am no longer constantly avoiding places and reminders of the past. I feel like I finally have my future back."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple font-bold text-lg">
                            MN
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Marcus N.</h4>
                            <p class="text-sm text-gray-500">Business Owner</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-24 bg-white relative overflow-hidden" id="faq">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
            style="background-image: radial-gradient(#603177 1px, transparent 1px); background-size: 24px 24px;">
        </div>

        <div class="container mx-auto px-4 relative z-10 max-w-4xl">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-brand-purple font-bold uppercase tracking-widest text-sm mb-2 block">
                    Common Questions
                </span>
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    PTSD Treatment <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-orangeHover">FAQs</span>
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-brand-purple to-brand-orange mx-auto rounded-full mb-6">
                </div>
            </div>

            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="0">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">What
                            is the difference between PTSD and normal stress after a trauma?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            It is normal to feel shaken or anxious after a traumatic event. However, if symptoms like
                            flashbacks, nightmares, and severe anxiety persist for more than a month and interfere with
                            your daily life, it may be PTSD requiring professional support.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="100">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">Can
                            PTSD be treated years after the traumatic event occurred?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Absolutely. Many people live with untreated PTSD for decades before seeking help. Our
                            treatments in Palm Springs are effective regardless of how much time has passed since the
                            original trauma. It is never too late to heal.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="200">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans py-1">What
                            is Complex PTSD (C-PTSD) and do you treat it?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Yes. C-PTSD typically results from prolonged trauma (like childhood abuse or long-term
                            domestic violence) rather than a single event. It often involves difficulties with emotional
                            regulation and relationships. We tailor our approach to address these complex needs.
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="300">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">How
                            does TMS therapy help with PTSD symptoms?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            TMS (Transcranial Magnetic Stimulation) is a non-invasive treatment that targets areas of
                            the brain that regulate mood and fear responses. It can help reduce the hyperarousal and
                            anxiety associated with PTSD, especially when medications haven't provided full relief.
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="400">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">Is
                            medication necessary for treating PTSD?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Not always, but it can be a helpful tool. Medication can help stabilize severe anxiety,
                            depression, or sleep issues, making it easier to engage in therapy. We will discuss all
                            options with you to create a plan you are comfortable with.
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center" data-aos="fade-up" data-aos-delay="500">
                <a href="<?php echo url('contact'); ?>"
                    class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all duration-200 bg-brand-purple rounded-full hover:bg-brand-purpleLight hover:-translate-y-1 shadow-lg hover:shadow-brand-purple/30">
                    Schedule Your Assessment
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Other Conditions (Visual Nav) -->
    <section class="py-20 bg-white border-t border-gray-100">
        <div class="container mx-auto px-4">
            <h3 class="text-2xl font-bold text-gray-400 mb-10 text-center uppercase tracking-widest">Also Treating</h3>

            <div class="flex flex-wrap justify-center gap-4 md:gap-6">
                <!-- Nav Item -->
                <a href="<?php echo url('depression'); ?>"
                    class="group relative overflow-hidden rounded-full py-3 px-8 border border-gray-200 hover:border-brand-purple transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-brand-purple/5 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                    </div>
                    <span
                        class="relative z-10 text-gray-600 font-bold group-hover:text-brand-purple transition-colors">Depression</span>
                </a>

                <!-- Nav Item -->
                <a href="<?php echo url('anxiety'); ?>"
                    class="group relative overflow-hidden rounded-full py-3 px-8 border border-gray-200 hover:border-brand-purple transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-brand-purple/5 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                    </div>
                    <span
                        class="relative z-10 text-gray-600 font-bold group-hover:text-brand-purple transition-colors">Anxiety</span>
                </a>

                <!-- Nav Item Active -->
                <a href="#"
                    class="relative overflow-hidden rounded-full py-3 px-8 bg-brand-orange text-white shadow-lg shadow-brand-orange/30 transform scale-105 cursor-default">
                    <span class="font-bold">PTSD & Trauma</span>
                </a>

                <!-- Nav Item -->
                <a href="<?php echo url('adhd'); ?>"
                    class="group relative overflow-hidden rounded-full py-3 px-8 border border-gray-200 hover:border-brand-purple transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-brand-purple/5 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                    </div>
                    <span
                        class="relative z-10 text-gray-600 font-bold group-hover:text-brand-purple transition-colors">ADHD</span>
                </a>

                <!-- Nav Item -->
                <a href="<?php echo url('bipolar'); ?>"
                    class="group relative overflow-hidden rounded-full py-3 px-8 border border-gray-200 hover:border-brand-purple transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-brand-purple/5 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                    </div>
                    <span
                        class="relative z-10 text-gray-600 font-bold group-hover:text-brand-purple transition-colors">Bipolar
                        Disorder</span>
                </a>

                <!-- Nav Item -->
                <a href="<?php echo url('ocd'); ?>"
                    class="group relative overflow-hidden rounded-full py-3 px-8 border border-gray-200 hover:border-brand-purple transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-brand-purple/5 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                    </div>
                    <span
                        class="relative z-10 text-gray-600 font-bold group-hover:text-brand-purple transition-colors">OCD</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include __DIR__ . '/template-parts/care-access.php'; $related = [['trauma-therapy', 'Trauma therapy in Palm Springs'], ['veterans-mental-health', 'Care for veterans and military families'], ['conditions', 'All conditions we treat'], ['therapy', 'Trauma-focused therapy'], ['tricare-psychiatrist', 'Tricare and TriWest care for veterans'], ['medication-management', 'PTSD medication management'], ['can-tms-therapy-help-ptsd', 'Can TMS help PTSD?'], ['psychiatrist-near-twentynine-palms', 'Twentynine Palms office'], ['psychiatric-evaluation', 'Book a psychiatric evaluation']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php include __DIR__ . '/template-parts/cta-band.php'; ?>
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
