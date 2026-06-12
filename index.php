<?php include('header.php'); ?>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen w-full flex items-center justify-center overflow-hidden bg-navy">
        <!-- Background Image -->
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-40" style="background-image: url('public/hero-bg.jpg')"></div>
        <!-- Overlay Gradient -->
        <div class="absolute inset-0 bg-gradient-to-b from-navy/60 via-navy/40 to-navy/80"></div>

        <!-- Content -->
        <div class="relative z-10 max-w-[800px] mx-auto px-6 text-center pt-20">
            <!-- Rating Badge -->
            <div id="hero-badge" class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-8">
                <div class="flex items-center gap-0.5">
                    <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
                <span class="text-white font-body font-medium text-sm">5.0 Google Reviews</span>
            </div>

            <!-- Headline -->
            <h1 class="mb-6">
                <span id="hero-line1" class="block font-display font-bold text-5xl md:text-6xl lg:text-7xl text-white leading-tight tracking-tight">
                    Trusted Solutions.
                </span>
                <span id="hero-line2" class="block font-display font-bold text-5xl md:text-6xl lg:text-7xl text-gold leading-tight tracking-tight">
                    Assured Results.
                </span>
            </h1>

            <!-- Subtitle -->
            <p id="hero-subtitle" class="text-white/80 font-body text-base md:text-lg max-w-[640px] mx-auto mb-10 leading-relaxed">
                Treasure Assured Nigeria Limited delivers reliable, secure, and professional services to individuals and businesses across Nigeria.
            </p>

            <!-- CTA Buttons -->
            <div id="hero-cta" class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-8">
                <a href="#services" class="btn-primary group">
                    Get Started
                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="#contact" class="btn-ghost">Contact Us</a>
            </div>

            <!-- Location -->
            <p id="hero-location" class="text-white/60 font-body text-sm">
                Based in Abuja, FCT | Serving all of Nigeria
            </p>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce-subtle">
            <a href="#about" class="text-white/40 hover:text-white/70 transition-colors">
                <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="w-full bg-white py-24 md:py-32">
        <div class="max-w-[1280px] mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Text Column -->
                <div>
                    <span class="section-label block mb-4">About Us</span>
                    <h2 class="section-title mb-6">
                        Your Trusted Partner for Professional Excellence
                    </h2>
                    <div class="space-y-4 mb-10">
                        <p class="text-text-gray font-body text-base leading-relaxed">
                            Treasure Assured Nigeria Limited is a trusted organization built on the principles of integrity, innovation, and excellence. We provide reliable and professional services tailored to meet the unique needs of individuals and businesses across Nigeria.
                        </p>
                        <p class="text-text-gray font-body text-base leading-relaxed">
                            Our commitment to quality and customer satisfaction drives everything we do. With a team of experienced professionals, we deliver solutions that you can count on.
                        </p>
                    </div>

                    <!-- Core Values Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Value 1 -->
                        <div class="value-card p-5 rounded-xl bg-light-gray border border-border-gray hover:border-gold/50 transition-all duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 13c0 5-3.5 7.5-7.66 9.7a1 1 0 0 1-.68 0C7.5 20.5 4 18 4 13V6a1 1 0 0 1 .76-.97l8-2a1 1 0 0 1 .48 0l8 2A1 1 0 0 1 20 6z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-navy text-base mb-1">Trust</h4>
                            <p class="font-body text-text-gray text-sm leading-relaxed">We build lasting relationships through honest and dependable service.</p>
                        </div>
                        <!-- Value 2 -->
                        <div class="value-card p-5 rounded-xl bg-light-gray border border-border-gray hover:border-gold/50 transition-all duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-navy text-base mb-1">Professionalism</h4>
                            <p class="font-body text-text-gray text-sm leading-relaxed">Our team maintains the highest standards in every engagement.</p>
                        </div>
                        <!-- Value 3 -->
                        <div class="value-card p-5 rounded-xl bg-light-gray border border-border-gray hover:border-gold/50 transition-all duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/><path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h18"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-navy text-base mb-1">Integrity</h4>
                            <p class="font-body text-text-gray text-sm leading-relaxed">Ethical practices and transparency guide all our operations.</p>
                        </div>
                        <!-- Value 4 -->
                        <div class="value-card p-5 rounded-xl bg-light-gray border border-border-gray hover:border-gold/50 transition-all duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                            </div>
                            <h4 class="font-display font-semibold text-navy text-base mb-1">Customer Satisfaction</h4>
                            <p class="font-body text-text-gray text-sm leading-relaxed">Your success and satisfaction are our ultimate priorities.</p>
                        </div>
                    </div>
                </div>

                <!-- Leadership Column (MD/CEO Profile) -->
                <div id="about-visual-col" class="relative w-full max-w-[600px] mx-auto lg:max-w-none">
                    <div class="relative bg-gradient-to-br from-navy to-navy/95 text-white rounded-3xl p-8 md:p-10 shadow-card-hover border border-white/10 overflow-hidden">
                        <!-- Abstract decorative background rings -->
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 rounded-full border-4 border-gold/10 pointer-events-none"></div>
                        <div class="absolute -right-20 -bottom-20 w-60 h-60 rounded-full border-4 border-gold/5 pointer-events-none"></div>
                        
                        <div class="flex flex-col md:flex-row md:items-center gap-5 mb-8">
                            <!-- Typographic Initials Badge -->
                            <div class="w-16 h-16 rounded-2xl bg-gold/15 flex items-center justify-center border border-gold/30 flex-shrink-0 shadow-lg shadow-gold-glow/5">
                                <span class="font-display font-bold text-xl text-gold">RGM</span>
                            </div>
                            
                            <div>
                                <span class="font-body text-xs text-gold uppercase tracking-wider font-semibold block mb-1">
                                    Leadership Profile
                                </span>
                                <h3 class="font-display font-bold text-2xl text-white leading-tight">
                                    Rabi Gambo Magaji
                                </h3>
                                <p class="font-body text-xs text-white/60 font-medium">
                                    Managing Director & CEO
                                </p>
                            </div>
                        </div>

                        <!-- Bio Write-up -->
                        <div class="space-y-4 font-body text-sm text-white/80 leading-relaxed relative">
                            <span class="absolute -top-6 -left-3 text-7xl text-gold/15 font-serif select-none pointer-events-none leading-none">“</span>
                            <p class="relative z-10">
                                Rabi Gambo Magaji is the Managing Director and Chief Executive Officer of Treasure Assured Nigeria Limited. She is a visionary leader with over a decade of experience in corporate management, strategic planning, and business development.
                            </p>
                            <p class="relative z-10">
                                Under her guidance, the company has grown into a reputable service provider, driven by a commitment to excellence, transparency, and integrity. She is passionate about empowering businesses and individuals in Nigeria, ensuring the delivery of top-notch services that exceed customer expectations.
                            </p>
                            <p class="relative z-10">
                                Her leadership is defined by a strong focus on professional standards and customer-centric growth. She is dedicated to steering the organization towards achieving long-term sustainability and unparalleled value.
                            </p>
                        </div>

                        <!-- Closing statement -->
                        <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <span class="font-display text-[10px] text-white/40 uppercase tracking-widest">
                                Treasure Assured Nigeria Limited
                            </span>
                            <span class="font-body text-xs italic text-gold font-medium">
                                "Delivering excellence, assuring trust."
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="w-full bg-light-gray py-24 md:py-32">
        <div class="max-w-[1280px] mx-auto px-6">
            <!-- Header -->
            <div id="services-header" class="text-center mb-14">
                <span class="section-label block mb-4">Our Services</span>
                <h2 class="section-title">Comprehensive Solutions for Your Needs</h2>
            </div>

            <!-- Cards Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Service 1 -->
                <div class="service-card card-base group">
                    <div class="w-14 h-14 rounded-xl bg-gold/10 flex items-center justify-center mb-5 group-hover:bg-gold/20 transition-colors">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy mb-3">Community Development</h3>
                    <p class="font-body text-text-gray text-sm leading-relaxed mb-5">
                        Empowering local communities through sustainable initiatives and social programs designed for long-term impact.
                    </p>
                    <a href="#book" class="inline-flex items-center gap-1 font-body font-medium text-sm text-navy hover:text-gold transition-colors group/link">
                        Learn More
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
                
                <!-- Service 2 -->
                <div class="service-card card-base group">
                    <div class="w-14 h-14 rounded-xl bg-gold/10 flex items-center justify-center mb-5 group-hover:bg-gold/20 transition-colors">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A5 5 0 0 0 8 8c0 1 .3 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy mb-3">Organizational Consulting</h3>
                    <p class="font-body text-text-gray text-sm leading-relaxed mb-5">
                        Strategic guidance for businesses to optimize operations, enhance productivity, and achieve corporate goals.
                    </p>
                    <a href="#book" class="inline-flex items-center gap-1 font-body font-medium text-sm text-navy hover:text-gold transition-colors group/link">
                        Learn More
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Service 3 -->
                <div class="service-card card-base group">
                    <div class="w-14 h-14 rounded-xl bg-gold/10 flex items-center justify-center mb-5 group-hover:bg-gold/20 transition-colors">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M16 21v-2a4 3.87 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 3.87 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy mb-3">Strategic Partnerships</h3>
                    <p class="font-body text-text-gray text-sm leading-relaxed mb-5">
                        Bridges the gap between government, NGOs, and the private sector to create value-driven collaborations.
                    </p>
                    <a href="#book" class="inline-flex items-center gap-1 font-body font-medium text-sm text-navy hover:text-gold transition-colors group/link">
                        Learn More
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Service 4 -->
                <div class="service-card card-base group">
                    <div class="w-14 h-14 rounded-xl bg-gold/10 flex items-center justify-center mb-5 group-hover:bg-gold/20 transition-colors">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy mb-3">Project Management</h3>
                    <p class="font-body text-text-gray text-sm leading-relaxed mb-5">
                        End-to-end management of complex projects, ensuring timely delivery and budget adherence.
                    </p>
                    <a href="#book" class="inline-flex items-center gap-1 font-body font-medium text-sm text-navy hover:text-gold transition-colors group/link">
                        Learn More
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Service 5 (Request a Proposal) -->
                <div class="service-card card-base group">
                    <div class="w-14 h-14 rounded-xl bg-gold/10 flex items-center justify-center mb-5 group-hover:bg-gold/20 transition-colors">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy mb-3">Request a Proposal</h3>
                    <p class="font-body text-text-gray text-sm leading-relaxed mb-5">
                        Ready to take your organization or community to the next level? Our experts are here to help you chart the path.
                    </p>
                    <a href="#contact" class="inline-flex items-center gap-1 font-body font-medium text-sm text-navy hover:text-gold transition-colors group/link">
                        Contact Team
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                <!-- Service 6 (Business Support) -->
                <div class="service-card card-base group">
                    <div class="w-14 h-14 rounded-xl bg-gold/10 flex items-center justify-center mb-5 group-hover:bg-gold/20 transition-colors">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 14h3a2 2 0 0 1 2 1.5c0 .28-.22.5-.5.5h-2a1 1 0 0 1-1-1v-4a9 9 0 0 1 18 0v4a1 1 0 0 1-1 1h-2a.5.5 0 0 1-.5-.5V15.5c0-.83.67-1.5 1.5-1.5h3"/></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy mb-3">Business Support</h3>
                    <p class="font-body text-text-gray text-sm leading-relaxed mb-5">
                        A comprehensive suite of support services to help startups and established businesses thrive in Nigeria.
                    </p>
                    <a href="#book" class="inline-flex items-center gap-1 font-body font-medium text-sm text-navy hover:text-gold transition-colors group/link">
                        Learn More
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="why" class="w-full bg-white py-24 md:py-32">
        <div class="max-w-[1280px] mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Visual Column -->
                <div id="why-visual" class="relative flex items-center justify-center">
                    <div class="relative w-[320px] h-[320px] md:w-[380px] md:h-[380px]">
                        <!-- Outer circle -->
                        <div class="absolute inset-0 rounded-full bg-navy/5"></div>
                        <!-- Inner shield -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-24 h-24 md:w-32 md:h-32 text-gold/80" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 9.7a1 1 0 0 1-.68 0C7.5 20.5 4 18 4 13V6a1 1 0 0 1 .76-.97l8-2a1 1 0 0 1 .48 0l8 2A1 1 0 0 1 20 6z"/></svg>
                        </div>
                        <!-- Orbiting dots -->
                        <div class="absolute inset-0 animate-orbit">
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3 h-3 bg-gold rounded-full"></div>
                        </div>
                        <div class="absolute inset-0 animate-orbit" style="animation-delay: -7s; animation-duration: 25s;">
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-2 h-2 bg-gold/60 rounded-full"></div>
                        </div>
                        <div class="absolute inset-0 animate-orbit" style="animation-delay: -14s; animation-duration: 30s;">
                            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-2.5 h-2.5 bg-gold/40 rounded-full"></div>
                        </div>
                    </div>
                </div>

                <!-- Content Column -->
                <div>
                    <span class="section-label block mb-4">Why Choose Us</span>
                    <h2 class="section-title mb-4">The Partner You Can Rely On</h2>
                    <p class="text-text-gray font-body text-base leading-relaxed mb-10">
                        We combine expertise, efficiency, and dedication to deliver outstanding results for every client.
                    </p>

                    <div class="space-y-6">
                        <!-- Feature 1 -->
                        <div class="feature-item flex gap-4 p-4 rounded-xl hover:bg-light-gray transition-colors duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-navy text-base mb-1">Reliable & Transparent</h4>
                                <p class="font-body text-text-gray text-sm leading-relaxed">We keep you informed at every step with complete honesty.</p>
                            </div>
                        </div>
                        <!-- Feature 2 -->
                        <div class="feature-item flex gap-4 p-4 rounded-xl hover:bg-light-gray transition-colors duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-navy text-base mb-1">Fast Response Time</h4>
                                <p class="font-body text-text-gray text-sm leading-relaxed">Quick turnaround for all inquiries and service requests.</p>
                            </div>
                        </div>
                        <!-- Feature 3 -->
                        <div class="feature-item flex gap-4 p-4 rounded-xl hover:bg-light-gray transition-colors duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-navy text-base mb-1">Experienced Team</h4>
                                <p class="font-body text-text-gray text-sm leading-relaxed">Skilled professionals with years of industry expertise.</p>
                            </div>
                        </div>
                        <!-- Feature 4 -->
                        <div class="feature-item flex gap-4 p-4 rounded-xl hover:bg-light-gray transition-colors duration-300">
                            <div class="w-10 h-10 rounded-lg bg-gold/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <div>
                                <h4 class="font-display font-semibold text-navy text-base mb-1">Secure & Confidential</h4>
                                <p class="font-body text-text-gray text-sm leading-relaxed">Your information is protected with the highest standards.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Book Appointment Section -->
    <section id="book" class="w-full py-24 md:py-32 bg-navy text-white">
        <div class="max-w-[1280px] mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-start">
                <!-- Info Column -->
                <div id="book-info">
                    <span class="section-label block mb-4">Book an Appointment</span>
                    <h2 class="section-title-light mb-4">Let's Discuss Your Needs</h2>
                    <p class="text-white/80 font-body text-base leading-relaxed mb-10">
                        Schedule a consultation with our team. We'll get back to you promptly to confirm your appointment.
                    </p>

                    <div class="space-y-5">
                        <!-- Info item 1 -->
                        <div class="info-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Phone</p>
                                <a href="tel:+2348061562112" class="font-body text-white hover:text-gold transition-colors">
                                    0806 156 2112
                                </a>
                            </div>
                        </div>
                        <!-- Info item 2 -->
                        <div class="info-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Email</p>
                                <a href="mailto:info@treasureassured.ng" class="font-body text-white hover:text-gold transition-colors">
                                    info@treasureassured.ng
                                </a>
                            </div>
                        </div>
                        <!-- Info item 3 -->
                        <div class="info-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Address</p>
                                <p class="font-body text-white text-sm">
                                    Area 11, UYK HEXAHUB, Suite B2, Balanga Cres, Garki, Abuja
                                </p>
                            </div>
                        </div>
                        <!-- Info item 4 -->
                        <div class="info-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Working Hours</p>
                                <p class="font-body text-white text-sm">Mon - Fri: 9:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Column -->
                <div id="book-form-card">
                    <?php if (isset($_GET['success']) && $_GET['success'] === 'booking'): ?>
                        <div class="bg-white rounded-2xl p-10 text-center shadow-xl text-navy">
                            <svg class="w-16 h-16 text-green-500 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <h3 class="font-display font-bold text-xl text-navy mb-2">Thank You!</h3>
                            <p class="font-body text-text-gray text-sm">
                                Your appointment request has been submitted successfully. We'll contact you shortly.
                            </p>
                            <a href="index.php#book" class="mt-6 inline-block text-gold font-body font-medium text-sm hover:underline">
                                Book Another Appointment
                            </a>
                        </div>
                    <?php else: ?>
                        <?php if (isset($_GET['error']) && $_GET['error'] === 'missing_fields' && isset($_GET['form']) && $_GET['form'] === 'booking'): ?>
                            <div class="bg-red-500/10 border border-red-500/20 text-red-200 rounded-xl p-4 mb-4 text-sm font-body">
                                Please fill in all required fields to submit your request.
                            </div>
                        <?php endif; ?>
                        
                        <form action="send_mail.php" method="POST" class="bg-white text-navy rounded-2xl p-8 md:p-10 shadow-xl">
                            <input type="hidden" name="form_type" value="booking">
                            <h3 class="font-display font-bold text-xl mb-6">Book Your Appointment</h3>
                            
                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <input type="text" name="name" placeholder="Full Name" required class="input-field">
                                <input type="tel" name="phone" placeholder="Phone Number" required class="input-field">
                            </div>
                            <div class="grid md:grid-cols-2 gap-4 mb-4">
                                <input type="email" name="email" placeholder="Email Address" required class="input-field">
                                <select name="service" required class="input-field appearance-none bg-white">
                                    <option value="">Select Service Type</option>
                                    <option value="community-development">Community Development</option>
                                    <option value="organizational-consulting">Organizational Consulting</option>
                                    <option value="strategic-partnerships">Strategic Partnerships</option>
                                    <option value="project-management">Project Management</option>
                                    <option value="business-support">Business Support</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <input type="date" name="date" required class="input-field">
                            </div>
                            <div class="mb-6">
                                <textarea name="message" placeholder="Your Message (Optional)" rows="4" class="input-field resize-none"></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full">Book Appointment</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="w-full bg-light-gray py-24 md:py-32">
        <div class="max-w-[800px] mx-auto px-6">
            <!-- Header -->
            <div id="faq-header" class="text-center mb-12">
                <span class="section-label block mb-4">FAQ</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
            </div>

            <!-- Accordion -->
            <div class="space-y-3">
                <!-- FAQ 1 -->
                <div class="faq-item bg-white rounded-xl border border-gold shadow-card transition-all duration-300 overflow-hidden">
                    <button class="w-full flex items-center justify-between p-5 md:p-6 text-left">
                        <span class="font-display font-semibold text-navy text-base pr-4">What services do you offer?</span>
                        <svg class="chevron-icon w-5 h-5 text-navy flex-shrink-0 transition-transform duration-300 rotate-180" style="transform: rotate(180deg)" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="overflow-hidden transition-all duration-300 max-h-48">
                        <p class="px-5 md:px-6 pb-5 md:pb-6 font-body text-text-gray text-sm leading-relaxed">
                            We offer business support, consultancy, digital solutions, administrative services, and client support tailored to your needs.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item bg-white rounded-xl border border-border-gray transition-all duration-300 overflow-hidden">
                    <button class="w-full flex items-center justify-between p-5 md:p-6 text-left">
                        <span class="font-display font-semibold text-navy text-base pr-4">How can I contact you?</span>
                        <svg class="chevron-icon w-5 h-5 text-navy flex-shrink-0 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="overflow-hidden transition-all duration-300 max-h-0">
                        <p class="px-5 md:px-6 pb-5 md:pb-6 font-body text-text-gray text-sm leading-relaxed">
                            You can reach us via phone at 0806 156 2112, email, or visit our office in Abuja. WhatsApp chat is also available.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item bg-white rounded-xl border border-border-gray transition-all duration-300 overflow-hidden">
                    <button class="w-full flex items-center justify-between p-5 md:p-6 text-left">
                        <span class="font-display font-semibold text-navy text-base pr-4">Do you offer consultations?</span>
                        <svg class="chevron-icon w-5 h-5 text-navy flex-shrink-0 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="overflow-hidden transition-all duration-300 max-h-0">
                        <p class="px-5 md:px-6 pb-5 md:pb-6 font-body text-text-gray text-sm leading-relaxed">
                            Yes, we provide both in-person and virtual consultations. Book an appointment through our website or call us directly.
                        </p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item bg-white rounded-xl border border-border-gray transition-all duration-300 overflow-hidden">
                    <button class="w-full flex items-center justify-between p-5 md:p-6 text-left">
                        <span class="font-display font-semibold text-navy text-base pr-4">Is my information secure?</span>
                        <svg class="chevron-icon w-5 h-5 text-navy flex-shrink-0 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="overflow-hidden transition-all duration-300 max-h-0">
                        <p class="px-5 md:px-6 pb-5 md:pb-6 font-body text-text-gray text-sm leading-relaxed">
                            Absolutely. We maintain strict confidentiality and use secure systems to protect all client information.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="w-full bg-white py-24 md:py-32">
        <div class="max-w-[1280px] mx-auto px-6">
            <!-- Header -->
            <div class="text-center mb-14">
                <span class="section-label block mb-4">Testimonials</span>
                <h2 class="section-title">What Our Clients Say</h2>
            </div>

            <!-- Cards -->
            <div class="grid md:grid-cols-2 gap-6 max-w-[840px] mx-auto">
                <!-- Testimonial 1 -->
                <div class="testimonial-card relative bg-white border border-border-gray rounded-2xl p-8 shadow-xs hover:shadow-card transition-all duration-400 md:-mt-5">
                    <svg class="w-8 h-8 text-gold/30 mb-4 block" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1zM17 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/></svg>
                    
                    <div class="flex gap-1 mb-4">
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>

                    <p class="font-body text-navy text-base leading-relaxed italic mb-6">
                        "Treasure Assured provided professional and reliable service. Their team handled everything with great expertise and attention to detail."
                    </p>

                    <div class="flex items-center gap-3">
                        <img src="public/avatar-1.jpg" alt="A. Ibrahim" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p class="font-display font-semibold text-navy text-sm">A. Ibrahim</p>
                            <p class="font-body text-text-gray text-xs">Business Owner</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card relative bg-white border border-border-gray rounded-2xl p-8 shadow-xs hover:shadow-card transition-all duration-400 md:mt-5">
                    <svg class="w-8 h-8 text-gold/30 mb-4 block" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1zM17 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/></svg>
                    
                    <div class="flex gap-1 mb-4">
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <svg class="w-4 h-4 text-gold fill-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>

                    <p class="font-body text-navy text-base leading-relaxed italic mb-6">
                        "Fast response and excellent support. I highly recommend their services to anyone looking for dependable business solutions in Nigeria."
                    </p>

                    <div class="flex items-center gap-3">
                        <img src="public/avatar-2.jpg" alt="C. Okonkwo" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p class="font-display font-semibold text-navy text-sm">C. Okonkwo</p>
                            <p class="font-body text-text-gray text-xs">Entrepreneur</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section id="contact" class="w-full py-24 md:py-32 bg-navy text-white">
        <div class="max-w-[1280px] mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-start">
                <!-- Info Column -->
                <div id="contact-info">
                    <span class="section-label block mb-4">Contact Us</span>
                    <h2 class="section-title-light mb-4">Get in Touch</h2>
                    <p class="text-white/80 font-body text-base leading-relaxed mb-10">
                        Have questions or need assistance? Reach out to us and our team will respond promptly.
                    </p>

                    <div class="space-y-5 mb-10">
                        <!-- Address -->
                        <div class="contact-item flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider mb-1">Address</p>
                                <p class="font-body text-white text-sm leading-relaxed">
                                    Area 11, UYK HEXAHUB, Suite B2, Balanga Cres, Garki, Abuja, Nigeria
                                </p>
                            </div>
                        </div>
                        <!-- Phone -->
                        <div class="contact-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Phone</p>
                                <a href="tel:+2348061562112" class="font-body text-white hover:text-gold transition-colors">
                                    0806 156 2112
                                </a>
                            </div>
                        </div>
                        <!-- Email -->
                        <div class="contact-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Email</p>
                                <a href="mailto:info@treasureassured.ng" class="font-body text-white hover:text-gold transition-colors">
                                    info@treasureassured.ng
                                </a>
                            </div>
                        </div>
                        <!-- Working Hours -->
                        <div class="contact-item flex items-center gap-4">
                            <div class="w-10 h-10 rounded-lg bg-gold/15 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gold" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <p class="font-body text-white/50 text-xs uppercase tracking-wider">Working Hours</p>
                                <p class="font-body text-white text-sm">Open — Closes 5 PM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="social-links flex items-center gap-4">
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white hover:text-gold hover:bg-white/20 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white hover:text-gold hover:bg-white/20 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white hover:text-gold hover:bg-white/20 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-white hover:text-gold hover:bg-white/20 transition-all duration-300 hover:scale-110">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Map + Form Column -->
                <div id="contact-form-card" class="space-y-6 w-full">
                    <!-- Map -->
                    <div class="rounded-xl overflow-hidden shadow-xl">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.9!2d7.49!3d9.06!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e0ba6f5f5f5f5%3A0x5f5f5f5f5f5f5f5f!2sGarki%2C%20Abuja!5e0!3m2!1sen!2sng!4v1234567890"
                            width="100%"
                            height="300"
                            style="border: 0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Treasure Assured Location"
                            class="w-full"
                        ></iframe>
                    </div>

                    <!-- Quick Form -->
                    <?php if (isset($_GET['success']) && $_GET['success'] === 'contact'): ?>
                        <div class="bg-white/10 rounded-xl p-6 text-center border border-white/10">
                            <p class="font-body text-white text-sm">
                                Thank you! Your message has been sent successfully. We will get back to you shortly.
                            </p>
                        </div>
                    <?php else: ?>
                        <?php if (isset($_GET['error']) && $_GET['error'] === 'missing_fields' && isset($_GET['form']) && $_GET['form'] === 'contact'): ?>
                            <div class="bg-red-500/10 border border-red-500/20 text-red-200 rounded-xl p-4 text-sm font-body">
                                Please fill in all fields to send your message.
                            </div>
                        <?php endif; ?>

                        <form action="send_mail.php" method="POST" class="bg-white/5 backdrop-blur-sm rounded-xl p-6 border border-white/10 text-white">
                            <input type="hidden" name="form_type" value="contact">
                            <h4 class="font-display font-semibold text-white text-lg mb-4">Send a Message</h4>
                            
                            <div class="grid md:grid-cols-2 gap-3 mb-3">
                                <input type="text" name="name" placeholder="Your Name" required class="input-field-dark">
                                <input type="email" name="email" placeholder="Your Email" required class="input-field-dark">
                            </div>
                            <div class="mb-4">
                                <textarea name="message" placeholder="Your Message" rows="3" required class="input-field-dark resize-none"></textarea>
                            </div>
                            <button type="submit" class="btn-primary w-full">Send Message</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php include('footer.php'); ?>
