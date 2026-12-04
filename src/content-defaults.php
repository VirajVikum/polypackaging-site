<?php

declare(strict_types=1);

/**
 * Default editable content. These values are used to seed the site_content
 * table and as a fallback if a row is ever missing.
 */
return [
    'home.slider_images' => [
        ['src' => '/images/main-slider/slider-1.jpg', 'alt' => 'Slider 1', 'text' => 'Premium Packaging Solutions'],
        ['src' => '/images/main-slider/slider-2.jpg', 'alt' => 'Slider 2', 'text' => 'Innovative. Reliable. Sustainable.'],
        ['src' => '/images/main-slider/slider-3.jpg', 'alt' => 'Slider 3', 'text' => 'Food, Beverages, Health, Pet & Home Care'],
        ['src' => '/images/main-slider/slider-4.jpg', 'alt' => 'Slider 4', 'text' => 'Trusted by Leading Brands'],
        ['src' => '/images/main-slider/slider-5.jpg', 'alt' => 'Slider 5', 'text' => 'Polypackaging Pvt Ltd'],
    ],
    'home.who_we_are' => "With over 30 years of experience, Polypackaging Industries (Pvt) Ltd is the leading flexible packaging manufacturer in Sri Lanka's North Western Province, specializing in high-quality Roto Gravure and Flexographic printing. As an ISO 22000:2005 certified company, we provide innovative, food-safe, and cost-effective packaging solutions designed to enhance product protection and market appeal. We are committed to social responsibility and exceptional service, offering expert consultation and eco-friendly recycling initiatives to support our clients and the environment.",
    'home.testimonials' => [
        ['text' => 'Polypackaging’s quality and service are unmatched. Our products always look fantastic and arrive on time.', 'name' => 'A. Fernando', 'role' => 'Brand Manager, ', 'company' => 'SnackCo', 'companyClass' => 'text-blue-400'],
        ['text' => 'We appreciate the eco-friendly options and the team’s expert advice. Highly recommended for any business.', 'name' => 'S. Perera', 'role' => 'Procurement Lead, ', 'company' => 'GreenMart', 'companyClass' => 'text-green-300'],
        ['text' => 'Reliable, innovative, and always responsive. Polypackaging is our go-to partner for all packaging needs.', 'name' => 'M. Silva', 'role' => 'Operations Director, ', 'company' => 'PetCare', 'companyClass' => 'text-purple-300'],
        ['text' => 'Their attention to detail and fast turnaround have made a real difference for our business.', 'name' => 'D. Jayasinghe', 'role' => 'CEO, ', 'company' => 'FreshFoods', 'companyClass' => 'text-orange-300'],
        ['text' => 'Excellent customer support and top-notch packaging solutions. We trust them for every launch.', 'name' => 'R. Gunawardena', 'role' => 'Marketing Lead, ', 'company' => 'AquaPure', 'companyClass' => 'text-cyan-300'],
    ],
    'home.client_images' => ['a.png', 'a - Copy.png', 'd.png', 'd - Copy.png', 'g.png', 'g - Copy.png', 'jkj.png', 'ng.png', 'ng - Copy.png', 'sd.png', 'sd - Copy.png', '4.png'],
    'about.html' => <<<'HTML'
<!-- <section data-reveal class="relative w-full py-10 sm:py-10 md:py-10 px-6 sm:px-8 md:px-12 bg-white in-view">
    <div class="mx-auto max-w-5xl">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold mb-6 leading-tight text-red-600">A Legacy of Excellence in Flexible Packaging</h1>
        <p class="text-lg sm:text-xl md:text-2xl font-light leading-relaxed max-w-3xl text-black">With over 30 years of experience, Polypackaging Industries (Pvt) Ltd is the leading flexible packaging manufacturer in Sri Lanka's North Western Province, specializing in high-quality Roto Gravure and Flexographic printing solutions.</p>
        <div class="mt-8 flex gap-4 flex-wrap">
            <a href="/products" class="px-8 py-3 rounded-full bg-white text-red-600 font-semibold hover:bg-gray-100 transition border-2 border-red-600">Explore Products</a>
            <a href="/contact" class="px-8 py-3 rounded-full border-2 border-red-600 text-red-600 font-semibold hover:bg-red-50 transition">Get in Touch</a>
        </div>
    </div>
</section> -->

<section data-reveal class="py-10 sm:py-10 md:py-12 px-6 sm:px-8 md:px-12 bg-(--background) in-view">
    <div class="mx-auto max-w-6xl">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">Our Journey</h2>
        <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
            <div class="space-y-6 order-2 md:order-1">
                <p class="text-base sm:text-lg leading-relaxed text-(--foreground)">Since our establishment in 1994, Polypackaging Industries (Pvt) Ltd has been dedicated to providing innovative and reliable flexible packaging solutions. Our journey began with a vision to transform the packaging industry in Sri Lanka with superior quality and customer-centric service.</p>
                <p class="text-base sm:text-lg leading-relaxed text-(--foreground)">Over three decades, we have grown steadily, guided by a commitment to excellence, attention to detail, and a passion for delivering exceptional results. Today, we proudly serve clients across diverse industries including food, beverages, health, pet care, and home care sectors.</p>
                <p class="text-base sm:text-lg leading-relaxed text-(--foreground)">Our expertise in Roto Gravure and Flexographic printing, combined with our ISO 22000:2005 certification, ensures that every packaging solution we deliver meets the highest food safety and quality standards. We invest continuously in technology and innovation to stay ahead of market demands.</p>
                <p class="text-base sm:text-lg leading-relaxed text-(--foreground)">Beyond business success, we are committed to social responsibility and environmental sustainability. Through eco-friendly initiatives and recycling programs, we work toward a better future for our clients and the environment.</p>
            </div>
            <div class="order-1 md:order-2 overflow-hidden rounded-lg shadow-lg">
                <img src="/images/aboutus/our-journey.jpg" alt="Our Journey at Polypackaging" class="w-full h-auto object-cover">
            </div>
        </div>
    </div>
</section>

<section data-reveal class="py-16 sm:py-20 md:py-24 px-16 sm:px-8 md:px-12 bg-white dark:bg-white in-view">
    <div class="mx-auto max-w-5xl">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">Our Manufacturing Process</h2>
        <div class="px-10 sm:px-8 md:px-12">
            <div class="relative w-full overflow-hidden rounded-xl shadow-xl" style="padding-bottom: 56.25%;">
                <iframe class="absolute top-0 left-0 w-full h-full border-0 rounded-xl" src="https://www.youtube.com/embed/REwskyBW7ik" title="Polypackaging Manufacturing" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<section data-reveal class="py-16 sm:py-20 md:py-24 px-6 sm:px-8 md:px-12 bg-(--card) in-view">
    <div class="mx-auto max-w-5xl">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center pt-8">Our Core Values</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="stagger-item p-8 rounded-2xl bg-(--background) border-2 border-red-600/20 hover:border-red-600 hover:shadow-lg transform transition-all duration-1000">
                <div class="text-4xl mb-4 text-red-600">✓</div>
                <h3 class="text-xl font-bold mb-4 text-red-600">Quality Excellence</h3>
                <p class="text-(--foreground) leading-relaxed">We maintain the highest standards in flexible packaging with ISO 22000:2005 certification and rigorous quality control.</p>
            </div>
            <div class="stagger-item p-8 rounded-2xl bg-(--background) border-2 border-red-600/20 hover:border-red-600 hover:shadow-lg transform transition-all duration-1000">
                <div class="text-4xl mb-4 text-red-600">💡</div>
                <h3 class="text-xl font-bold mb-4 text-red-600">Innovation</h3>
                <p class="text-(--foreground) leading-relaxed">Combining decades of expertise with continuous innovation to deliver cutting-edge packaging solutions.</p>
            </div>
            <div class="stagger-item p-8 rounded-2xl bg-(--background) border-2 border-red-600/20 hover:border-red-600 hover:shadow-lg transform transition-all duration-1000">
                <div class="text-4xl mb-4 text-red-600">🌱</div>
                <h3 class="text-xl font-bold mb-4 text-red-600">Social Responsibility</h3>
                <p class="text-(--foreground) leading-relaxed">Committed to environmental sustainability and eco-friendly recycling initiatives for a better future.</p>
            </div>
        </div>
    </div>
</section>

<section data-reveal class="py-16 sm:py-20 md:py-24 px-6 sm:px-8 md:px-12 bg-(--background) in-view pt-8">
    <div class="mx-auto max-w-5xl">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">Key Milestones</h2>
        <div class="space-y-8 pl-8">
            <div class="stagger-item flex gap-6 md:gap-8 transform transition-all duration-1200 pb-2">
                <div class="flex-shrink-0"><div class="flex items-center justify-center h-16 w-16 rounded-full bg-red-600 text-white font-bold text-lg">94</div></div>
                <div class="flex-1 pt-2"><h3 class="text-xl font-bold text-red-600 mb-2">Founded</h3><p class="text-(--foreground) leading-relaxed">Polypackaging Industries (Pvt) Ltd established as a trusted flexible packaging provider</p></div>
            </div>
            <div class="stagger-item flex gap-6 md:gap-8 transform transition-all duration-1200  pb-2">
                <div class="flex-shrink-0"><div class="flex items-center justify-center h-16 w-16 rounded-full bg-red-600 text-white font-bold text-lg">05</div></div>
                <div class="flex-1 pt-2"><h3 class="text-xl font-bold text-red-600 mb-2">ISO Certification</h3><p class="text-(--foreground) leading-relaxed">Achieved ISO 22000:2005 certification for food safety standards</p></div>
            </div>
            <div class="stagger-item flex gap-6 md:gap-8 transform transition-all duration-1200 pb-2">
                <div class="flex-shrink-0"><div class="flex items-center justify-center h-16 w-16 rounded-full bg-red-600 text-white font-bold text-lg">10</div></div>
                <div class="flex-1 pt-2"><h3 class="text-xl font-bold text-red-600 mb-2">Expansion</h3><p class="text-(--foreground) leading-relaxed">Expanded operations with state-of-the-art Roto Gravure and Flexographic printing technology</p></div>
            </div>
            <div class="stagger-item flex gap-6 md:gap-8 transform transition-all duration-1200">
                <div class="flex-shrink-0"><div class="flex items-center justify-center h-16 w-16 rounded-full bg-red-600 text-white font-bold text-lg">✓</div></div>
                <div class="flex-1 pt-2"><h3 class="text-xl font-bold text-red-600 mb-2">Market Leader</h3><p class="text-(--foreground) leading-relaxed">Leading flexible packaging manufacturer in Sri Lanka's North Western Province with global reach</p></div>
            </div>
        </div>
    </div>
</section>

<section data-reveal class="py-16 sm:py-20 md:py-24 px-6 sm:px-8 md:px-12 bg-gradient-to-r from-white to-white text-black in-view pt-8">
    <div class="mx-auto max-w-4xl text-center">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">Why Choose Polypackaging?</h2>
        <p class="text-lg sm:text-xl leading-relaxed mb-8 max-w-2xl mx-auto">We combine decades of expertise with cutting-edge technology and a genuine commitment to your success. From innovative design to food-safe solutions, we deliver packaging that protects your products and enhances your brand.</p>
        <div class="grid md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white/10 backdrop-blur rounded-xl p-6"><div class="text-3xl mb-3">🏭</div><h3 class="font-bold mb-2">30+ Years Experience</h3><p>Proven track record in flexible packaging excellence</p></div>
            <div class="bg-white/10 backdrop-blur rounded-xl p-6"><div class="text-3xl mb-3">🎯</div><h3 class="font-bold mb-2">ISO Certified</h3><p>ISO 22000:2005 certified for food safety standards</p></div>
            <div class="bg-white/10 backdrop-blur rounded-xl p-6"><div class="text-3xl mb-3">🌍</div><h3 class="font-bold mb-2">Global Reach</h3><p>Serving customers across diverse international markets</p></div>
        </div>
        <!-- <a href="/contact" class="inline-block px-10 py-4 bg-white text-red-600 font-bold rounded-full hover:bg-gray-100 transition text-lg">Contact Us Today</a> -->
    </div>
</section>
HTML,
    'news_events.intro' => 'Stay up to date with the latest updates, product launches and events from Polypackaging Industries (Pvt) Ltd.',
    'news_events.html' => <<<'HTML'
<div class="mt-10 space-y-4">
    <article class="rounded-2xl border-2 border-red-600 bg-white p-6 shadow-lg">
        <p class="text-sm text-muted-foreground">2026</p>
        <h2 class="text-xl font-bold text-red-600 mt-1">New flexible packaging solutions</h2>
        <p class="mt-2 text-(--foreground)">Explore our latest food-safe and eco-friendly packaging options designed for a wide range of industries.</p>
    </article>
    <article class="rounded-2xl border-2 border-red-600 bg-white p-6 shadow-lg">
        <p class="text-sm text-muted-foreground">2026</p>
        <h2 class="text-xl font-bold text-red-600 mt-1">Commitment to sustainability</h2>
        <p class="mt-2 text-(--foreground)">Our recycling initiatives continue to help clients reduce waste while keeping their products protected.</p>
    </article>
</div>
HTML,
    'careers.intro' => 'Join a team with over 30 years of experience in flexible packaging. We value quality, innovation and social responsibility in everything we do.',
    'careers.html' => <<<'HTML'
<div class="mt-8 rounded-2xl border-2 border-red-600 bg-white p-8 shadow-lg">
    <h2 class="text-2xl font-bold text-red-600 mb-4">Get in touch</h2>
    <p class="text-(--foreground) mb-4">Interested in joining Polypackaging? Send us your details and we will be happy to hear from you.</p>
    <a href="/contact" class="inline-block px-8 py-3 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition">Contact Us</a>
</div>
HTML,
    'contact.intro' => 'Reach out to our team for quotes, product information and partnership enquiries.',
    'site.app_name' => 'Polypackaging Pvt Ltd',
    'site.support_email' => 'info@example.com',
    'site.support_phone' => '123-456-7890',
];
