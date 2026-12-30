<?php
$page_key = 'adhd';
// Visible FAQ on this page, emitted as FAQPage schema by includes/seo-head.php
$faqs = [
    ['q' => 'What is adult ADHD and how does it affect daily life?', 'a' => 'Adult ADHD is a neurodevelopmental condition that can affect attention, organization, impulse control, and time management. Symptoms may impact work performance, relationships, and daily responsibilities, even in highly capable adults.'],
    ['q' => 'How is adult ADHD diagnosed?', 'a' => 'Diagnosis typically involves a detailed clinical evaluation, review of symptom history, and assessment of how symptoms affect daily functioning. A comprehensive approach helps distinguish ADHD from other conditions with overlapping symptoms.'],
    ['q' => 'What adult ADHD treatment options are available in Palm Springs?', 'a' => 'Adult ADHD treatment in Palm Springs may include medication management, behavioral strategies, and structured follow-up care. Treatment plans are individualized based on symptom patterns, lifestyle needs, and personal goals.'],
    ['q' => 'Are there ADHD treatment centers in California for adults?', 'a' => 'Yes, ADHD treatment centers in California provide adult-focused care, including evaluation and ongoing treatment. ADHD treatment in California may vary by location and provider, but most centers follow evidence-based clinical guidelines.'],
    ['q' => 'How long does adult ADHD treatment usually last?', 'a' => 'Treatment duration varies. Some adults benefit from short-term support, while others require ongoing care to manage symptoms consistently over time, particularly during life or career transitions.'],
    ['q' => 'How do I choose ADHD treatment providers in California?', 'a' => 'When choosing ADHD treatment providers in California, it’s helpful to look for experience with adult ADHD, a thorough diagnostic process, and an approach that emphasizes personalized, evidence-based care.'],
];
require_once __DIR__ . '/includes/header.php';
?>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img width="1600" height="1067" src="<?php echo url('assets/img/ext/photo-1517245386807-bb43f82c33c4.webp'); ?>"
                alt="Focused person working" class="w-full h-full object-cover">
            <div
                class="absolute inset-0 bg-gradient-to-r from-brand-purple/95 via-brand-purple/80 to-brand-purple/60 mix-blend-multiply">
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
                Adult ADHD <br class="hidden md:block">Treatment in <span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-yellow-300">Palm
                    Springs</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-100 max-w-2xl mx-auto font-medium leading-relaxed drop-shadow-md opacity-90 hero-anim hero-up hero-d2">
                It's not just a childhood phase. Unlock your potential with our comprehensive testing and management
                strategies for adult ADHD.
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
                    <img width="1600" height="1200" src="<?php echo url('assets/img/ext/photo-1541199249251-f713e6145474.webp'); ?>"
                        alt="Productive environment"
                        class="relative rounded-2xl shadow-2xl border-4 border-white w-full object-cover h-[500px] z-10 transform transition-transform hover:scale-[1.01] duration-500">
                </div>

                <div class="lg:col-span-7" data-aos="fade-left">
                    <h4 class="text-brand-orange font-bold uppercase tracking-wider text-sm mb-2">Understanding the
                        Condition</h4>
                    <h2 class="font-sans text-4xl font-bold text-gray-900 mb-6">
                        Evidence-Based ADHD Therapy & TMS in Palm Springs, CA
                    </h2>

                    <div class="space-y-6 text-gray-600 leading-relaxed text-lg">
                        <p>
                            Attention-Deficit/Hyperactivity Disorder (ADHD) in adults can manifest as chronic lateness,
                            anxiety, disorganization, and relationship issues. Many adults remain undiagnosed, blaming
                            themselves for "laziness" or "lack of willpower."
                        </p>
                        <p>
                            At <strong class="text-brand-purple">Karma Doctors & Associates</strong>, we provide
                            clarity. We look beyond the surface to identify how your unique brain works and build a
                            treatment plan that turns your "deficit" into a strength.
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Accurate Diagnosis</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Medication Management</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Executive Coaching</span>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                            <i class="fas fa-check-circle text-green-500 text-xl"></i>
                            <span class="font-medium text-gray-700">Supportive Care</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Spectrum of ADHD Section -->
    <section class="py-24 bg-white relative overflow-hidden pattern-grid">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/80 to-white pointer-events-none"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-800 mb-4">Types of Adult ADHD</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-brand-purple to-brand-orange mx-auto rounded-full mb-6">
                </div>
                <p class="text-gray-600 text-lg">
                    ADHD isn't one-size-fits-all. It presents in three primary ways.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1: Inattentive -->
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
                            <i class="fas fa-cloud-meatball text-3xl text-brand-purple bg-clip-text"></i>
                        </div>

                        <h3
                            class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-brand-purple transition-colors">
                            Inattentive</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Often called "daydreaming." You struggle to focus, listen, or organize. You might lose
                            things constantly or make careless mistakes.
                        </p>

                        <ul class="space-y-2 mb-8 border-t border-gray-100 pt-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-purple rounded-full mr-2"></span> Disorganized</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-purple rounded-full mr-2"></span> Easily Distracted
                            </li>
                        </ul>

                        
                    </div>
                </div>

                <!-- Card 2: Hyperactive -->
                <div class="group relative bg-white rounded-[2rem] p-8 shadow-xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl border border-gray-100 overflow-hidden"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-brand-orange to-red-500"></div>
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-brand-orange/5 rounded-full group-hover:scale-150 transition-transform duration-700">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-8 border border-gray-50 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-bolt text-3xl text-brand-orange"></i>
                        </div>

                        <h3
                            class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-brand-orange transition-colors">
                            Hyperactive</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Driven by a motor. You feel restless, fidgety, and struggle to sit still. You may interrupt
                            others and act on impulse.
                        </p>
                        <ul class="space-y-2 mb-8 border-t border-gray-100 pt-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-orange rounded-full mr-2"></span> Restlessness</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-brand-orange rounded-full mr-2"></span> Impulsivity
                            </li>
                        </ul>

                        
                    </div>
                </div>

                <!-- Card 3: Combined -->
                <div class="group relative bg-white rounded-[2rem] p-8 shadow-xl transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl border border-gray-100 overflow-hidden"
                    data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-cyan-400"></div>
                    <div
                        class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/5 rounded-full group-hover:scale-150 transition-transform duration-700">
                    </div>

                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center mb-8 border border-gray-50 group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-network-wired text-3xl text-blue-500"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-blue-500 transition-colors">
                            Combined</h3>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            The most common presentation. You experience significantly both inattentive and
                            hyperactive/impulsive symptoms.
                        </p>
                        <ul class="space-y-2 mb-8 border-t border-gray-100 pt-6">
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span> Varied Symptoms</li>
                            <li class="flex items-center text-sm text-gray-500"><span
                                    class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span> Hard to Diagnose</li>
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
                        Common <br> Adult <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-pink-500">Signs</span>
                    </h2>
                    <p class="text-gray-300 text-lg leading-relaxed mb-8">
                        Symptoms in adults can be subtle and internal. You might feel "chaotic" inside even if you
                        appear calm.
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
                                    <i class="fas fa-smog text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Brain Fog</h4>
                                    <p class="text-gray-400 text-sm">Difficulty thinking clearly or starting details</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="100">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-brand-orange to-red-500 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-comment-dots text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Impulsivity</h4>
                                    <p class="text-gray-400 text-sm">Interrupting or spending rashly</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="200">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-teal-400 to-emerald-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-boxes text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Disorganization</h4>
                                    <p class="text-gray-400 text-sm">Messy spaces, lost keys, missed deadlines</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="300">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-battery-full text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Restlessness</h4>
                                    <p class="text-gray-400 text-sm">A constant motor running inside</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="400">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Time Blindness</h4>
                                    <p class="text-gray-400 text-sm">Running late, underestimating time</p>
                                </div>
                            </div>
                        </div>

                        <!-- Symptom Item -->
                        <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl hover:bg-white/10 transition-all duration-300 group cursor-default"
                            data-aos="fade-up" data-aos-delay="500">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-400 to-blue-600 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                    <i class="fas fa-theater-masks text-white"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg text-white">Mood Swings</h4>
                                    <p class="text-gray-400 text-sm">Low frustration tolerance</p>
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
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-900 mb-6">Multimodal Treatment</h2>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                    The gold standard for treating Adult ADHD combines medication with skills-based therapy.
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
                            Skills</div>
                    </div>
                    <div class="px-6 pb-8 flex-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Coaching & CBT</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            Learn practical strategies to organize your life, manage time, and emotional regulation
                            techniques.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Time Management
                            </div>
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Executive Function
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
                            Stimulant and non-stimulant options can dramatically improve focus and reduce impulsivity.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Stimulants
                            </div>
                            <div class="flex items-center text-sm text-gray-700 font-medium">
                                <i class="fas fa-check text-green-500 mr-3"></i> Non-Stimulants
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assessment Feature -->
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
                                Comprehensive</div>
                            <i
                                class="fas fa-clipboard-check text-4xl text-white/20 group-hover:text-white/40 transition-colors"></i>
                        </div>

                        <h3 class="text-3xl font-bold mb-4">QbTest Assessment</h3>
                        <p class="text-purple-100 text-sm leading-relaxed mb-8">
                            We use advanced diagnostic tools like QBTest to objectively measure attention and
                            impulsivity, ensuring an accurate diagnosis.
                        </p>

                        <div class="grid grid-cols-2 gap-4 mb-8">
                            <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm">
                                <p class="text-xs text-brand-orange font-bold uppercase">Data</p>
                                <p class="text-sm font-semibold">Objective</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm">
                                <p class="text-xs text-brand-orange font-bold uppercase">Fast</p>
                                <p class="text-sm font-semibold">Reliable</p>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo url('contact'); ?>"
                        class="block w-full text-center py-4 bg-white text-brand-purple rounded-xl font-bold uppercase tracking-wider hover:bg-brand-orange hover:text-white transition-all shadow-lg z-10">
                        Get Tested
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
                    Managing ADHD starts with the right diagnosis and a structured, evidence-based treatment plan. Here's how our board-certified team guides you from evaluation to lasting focus and clarity.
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
                        A comprehensive ADHD evaluation conducted by <strong class="text-brand-purple">board-certified psychiatrists</strong>, including clinical interviews, symptom history review, and objective testing tools to accurately diagnose inattentive, hyperactive, or combined presentations.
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
                        Plans are developed using <strong class="text-brand-purple">FDA-cleared protocols</strong> and evidence-based medicine, combining stimulant or non-stimulant medication options with CBT-based coaching strategies tailored to your specific ADHD subtype.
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
                        Administered by <strong class="text-brand-purple">certified specialists</strong> and overseen by MDs, your ADHD treatment includes executive function coaching, medication titration, and behavioral interventions designed to improve focus and impulse control.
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
                        Wellness tracking aligned with <strong class="text-brand-purple">APA (American Psychiatric Association)</strong> guidelines, including regular follow-ups to adjust medication dosages, monitor symptom improvement, and refine coping strategies as your ADHD management evolves.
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
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-900 mb-6">Real Outcomes, Real Focus</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-brand-purple to-brand-orange mx-auto rounded-full mb-6"></div>
                <p class="text-gray-600 max-w-2xl mx-auto text-lg">
                    Hear directly from individuals who partnered with us to reclaim their executive function and live more fulfilling lives.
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
                            "For years, I felt like my brain was constantly running on ten channels at once. The board-certified team at Karma Doctors not only diagnosed my ADHD through the objective QBTest but paired medication with real executive coaching. I finally feel in control of my daily focus and career."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple font-bold text-lg">
                            MS
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Michael S.</h4>
                            <p class="text-sm text-gray-500">Software Engineer</p>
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
                            "As an adult woman, my inattentive ADHD was completely overlooked for decades. Dr. Keerthy Sunder and the specialists here listened to my experience and customized a multi-modal treatment plan. The fog has cleared, and the constant restlessness is gone."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple font-bold text-lg">
                            ER
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Elena R.</h4>
                            <p class="text-sm text-gray-500">Project Manager</p>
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
                            "Highly recommended. The combination of behavioral coaching and precise medication management saved my academic career. They treat you as a whole person, not just a set of symptoms."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple font-bold text-lg">
                            JT
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Julian T.</h4>
                            <p class="text-sm text-gray-500">Graduate Student</p>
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
                    Got Questions?
                </span>
                <h2 class="font-sans text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Frequently Asked <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-orangeHover">Questions</span>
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
                            is adult ADHD and how does it affect daily life?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Adult ADHD is a neurodevelopmental condition that can affect attention, organization,
                            impulse control, and time management. Symptoms may impact work performance, relationships,
                            and daily responsibilities, even in highly capable adults.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="100">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">How
                            is adult ADHD diagnosed?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Diagnosis typically involves a detailed clinical evaluation, review of symptom history, and
                            assessment of how symptoms affect daily functioning. A comprehensive approach helps
                            distinguish ADHD from other conditions with overlapping symptoms.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="200">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans py-1">What
                            adult ADHD treatment options are available in Palm Springs?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Adult ADHD treatment in Palm Springs may include medication management, behavioral
                            strategies, and structured follow-up care. Treatment plans are individualized based on
                            symptom patterns, lifestyle needs, and personal goals.
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="300">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">Are
                            there ADHD treatment centers in California for adults?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Yes, ADHD treatment centers in California provide adult-focused care, including evaluation
                            and ongoing treatment. ADHD treatment in California may vary by location and provider, but
                            most centers follow evidence-based clinical guidelines.
                        </div>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="400">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">How
                            long does adult ADHD treatment usually last?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            Treatment duration varies. Some adults benefit from short-term support, while others require
                            ongoing care to manage symptoms consistently over time, particularly during life or career
                            transitions.
                        </div>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300"
                    data-aos="fade-up" data-aos-delay="500">
                    <button class="w-full flex justify-between items-center p-6 text-left focus:outline-none faq-btn">
                        <span
                            class="font-bold text-lg text-gray-800 group-hover:text-brand-purple transition-colors font-sans">How
                            do I choose ADHD treatment providers in California?</span>
                        <span
                            class="flex-shrink-0 ml-4 w-8 h-8 rounded-full bg-gray-50 text-brand-orange flex items-center justify-center transition-transform duration-300 transform group-hover:bg-brand-orange/10">
                            <i class="fas fa-plus transition-transform duration-300 faq-icon"></i>
                        </span>
                    </button>
                    <div
                        class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out bg-gray-50/50 faq-content">
                        <div
                            class="p-6 pt-2 text-gray-600 leading-relaxed text-sm md:text-base border-t border-gray-100">
                            When choosing ADHD treatment providers in California, it’s helpful to look for experience
                            with adult ADHD, a thorough diagnostic process, and an approach that emphasizes
                            personalized, evidence-based care.
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center" data-aos="fade-up" data-aos-delay="600">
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

                <!-- Nav Item -->
                <a href="<?php echo url('ptsd'); ?>"
                    class="group relative overflow-hidden rounded-full py-3 px-8 border border-gray-200 hover:border-brand-purple transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-brand-purple/5 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                    </div>
                    <span
                        class="relative z-10 text-gray-600 font-bold group-hover:text-brand-purple transition-colors">PTSD
                        & Trauma</span>
                </a>

                <!-- Nav Item Active -->
                <a href="#"
                    class="relative overflow-hidden rounded-full py-3 px-8 bg-brand-orange text-white shadow-lg shadow-brand-orange/30 transform scale-105 cursor-default">
                    <span class="font-bold">ADHD</span>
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
    <?php include __DIR__ . '/template-parts/care-access.php'; $related = [['adolescent-psychiatry', 'ADHD care for teens'], ['pharmacogenomic-testing', 'Pharmacogenomic testing'], ['conditions', 'All conditions we treat'], ['telehealth-psychiatry', 'Online ADHD care by telehealth'], ['psychiatric-evaluation', 'Adult ADHD evaluation'], ['medication-management', 'ADHD medication management'], ['how-do-psychiatrists-diagnose-adhd-in-adults', 'How adults are diagnosed with ADHD'], ['is-adhd-a-disability-what-you-need-to-know', 'Is ADHD a disability?'], ['faq', 'Patient FAQ']]; include __DIR__ . '/template-parts/related-links.php'; ?>
    <?php include __DIR__ . '/template-parts/cta-band.php'; ?>
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
