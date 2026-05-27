import { Head, Link } from '@inertiajs/react';
import React, { useState, useEffect } from 'react';
import { useIntersectionObserver } from '@/hooks/use-intersection-observer';

export default function AboutUs() {
  const heroRef = useIntersectionObserver();
  const journeyRef = useIntersectionObserver();
  const videoRef = useIntersectionObserver();
  const valuesRef = useIntersectionObserver();
  const milestonesRef = useIntersectionObserver();
  const ctaRef = useIntersectionObserver();
  
  const [visibleItems, setVisibleItems] = useState<number[]>([]);
  const [visibleMilestones, setVisibleMilestones] = useState<number[]>([]);

  // Trigger staggered animations for values
  useEffect(() => {
    if (valuesRef.isVisible) {
      values.forEach((_, idx) => {
        setTimeout(() => {
          setVisibleItems((prev) => [...new Set([...prev, idx])]);
        }, idx * 150);
      });
    }
  }, [valuesRef.isVisible]);

  // Trigger staggered animations for milestones
  useEffect(() => {
    if (milestonesRef.isVisible) {
      milestones.forEach((_, idx) => {
        setTimeout(() => {
          setVisibleMilestones((prev) => [...new Set([...prev, idx])]);
        }, idx * 150);
      });
    }
  }, [milestonesRef.isVisible]);

  const values = [
    {
      title: 'Quality Excellence',
      description: 'We maintain the highest standards in flexible packaging with ISO 22000:2005 certification and rigorous quality control.',
      icon: '✓'
    },
    {
      title: 'Innovation',
      description: 'Combining decades of expertise with continuous innovation to deliver cutting-edge packaging solutions.',
      icon: '💡'
    },
    {
      title: 'Social Responsibility',
      description: 'Committed to environmental sustainability and eco-friendly recycling initiatives for a better future.',
      icon: '🌱'
    }
  ];

  const milestones = [
    { year: '1994', title: 'Founded', description: 'Polypackaging Industries (Pvt) Ltd established as a trusted flexible packaging provider' },
    { year: '2005', title: 'ISO Certification', description: 'Achieved ISO 22000:2005 certification for food safety standards' },
    { year: '2010', title: 'Expansion', description: 'Expanded operations with state-of-the-art Roto Gravure and Flexographic printing technology' },
    { year: 'Today', title: 'Market Leader', description: 'Leading flexible packaging manufacturer in Sri Lanka\'s North Western Province with global reach' }
  ];

  return (
    <>
      <Head title="About Us" />
      <div className="w-full bg-(--background) text-(--foreground)">
        
        {/* Hero Section */}
        <section
          ref={heroRef.ref}
          className={`relative w-full py-10 sm:py-10 md:py-10 px-4 sm:px-6 md:px-8 bg-white transition-all duration-1000 ${
            heroRef.isVisible ? 'opacity-100' : 'opacity-0'
          }`}
        >
          <div className="mx-auto max-w-5xl">
            <h1 className="text-4xl sm:text-5xl md:text-6xl font-extrabold mb-6 leading-tight text-red-600">
              A Legacy of Excellence in Flexible Packaging
            </h1>
            <p className="text-lg sm:text-xl md:text-2xl font-light leading-relaxed max-w-3xl text-black">
              With over 30 years of experience, Polypackaging Industries (Pvt) Ltd is the leading flexible packaging manufacturer in Sri Lanka's North Western Province, specializing in high-quality Roto Gravure and Flexographic printing solutions.
            </p>
            <div className="mt-8 flex gap-4 flex-wrap">
              <Link
                href="/products"
                className="px-8 py-3 rounded-full bg-white text-red-600 font-semibold hover:bg-gray-100 transition border-2 border-red-600"
              >
                Explore Products
              </Link>
              <Link
                href="/contact"
                className="px-8 py-3 rounded-full border-2 border-red-600 text-red-600 font-semibold hover:bg-red-50 transition"
              >
                Get in Touch
              </Link>
            </div>
          </div>
        </section>

        {/* Our Journey Section with Image */}
        <section
          ref={journeyRef.ref}
          className={`py-10 sm:py-10 md:py-12 px-4 sm:px-6 md:px-8 bg-(--background) transition-all duration-1000 ${
            journeyRef.isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'
          }`}
        >
          <div className="mx-auto max-w-6xl">
            <h2 className="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">
              Our Journey
            </h2>
            <div className="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
              <div 
                className={`space-y-6 order-2 md:order-1 transform transition-all duration-1200 ${
                  journeyRef.isVisible ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-96'
                }`}
              >
                <p className="text-base sm:text-lg leading-relaxed text-(--foreground)">
                  Since our establishment in 1994, Polypackaging Industries (Pvt) Ltd has been dedicated to providing innovative and reliable flexible packaging solutions. Our journey began with a vision to transform the packaging industry in Sri Lanka with superior quality and customer-centric service.
                </p>
                <p className="text-base sm:text-lg leading-relaxed text-(--foreground)">
                  Over three decades, we have grown steadily, guided by a commitment to excellence, attention to detail, and a passion for delivering exceptional results. Today, we proudly serve clients across diverse industries including food, beverages, health, pet care, and home care sectors.
                </p>
                <p className="text-base sm:text-lg leading-relaxed text-(--foreground)">
                  Our expertise in Roto Gravure and Flexographic printing, combined with our ISO 22000:2005 certification, ensures that every packaging solution we deliver meets the highest food safety and quality standards. We invest continuously in technology and innovation to stay ahead of market demands.
                </p>
                <p className="text-base sm:text-lg leading-relaxed text-(--foreground)">
                  Beyond business success, we are committed to social responsibility and environmental sustainability. Through eco-friendly initiatives and recycling programs, we work toward a better future for our clients and the environment.
                </p>
              </div>
              <div 
                className={`order-1 md:order-2 overflow-hidden rounded-lg shadow-lg transform transition-all duration-1200 ${
                  journeyRef.isVisible ? 'scale-100 opacity-100 translate-x-0' : 'scale-95 opacity-0 translate-x-96'
                }`}
              >
                <img 
                  src="/images/aboutus/our-journey.jpg" 
                  alt="Our Journey at Polypackaging" 
                  className="w-full h-auto object-cover"
                />
              </div>
            </div>
          </div>
        </section>

        {/* Video Section */}
        <section
          ref={videoRef.ref}
          className={`py-16 sm:py-20 md:py-24 px-4 sm:px-6 md:px-8 bg-gray-50 dark:bg-gray-900 transition-all duration-1000 ${
            videoRef.isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'
          }`}
        >
          <div className="mx-auto max-w-5xl">
            <h2 className="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">
              Our Manufacturing Process
            </h2>
            <div className="relative w-full overflow-hidden rounded-xl shadow-xl" style={{ paddingBottom: '56.25%' }}>
              <iframe
                className="absolute top-0 left-0 w-full h-full border-0 rounded-xl"
                src="https://www.youtube.com/embed/REwskyBW7ik"
                title="Polypackaging Manufacturing"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowFullScreen
              />
            </div>
          </div>
        </section>

        {/* Values Section */}
        <section
          ref={valuesRef.ref}
          className={`py-16 sm:py-20 md:py-24 px-4 sm:px-6 md:px-8 bg-(--card) transition-all duration-1000`}
        >
          <div className="mx-auto max-w-5xl">
            <h2 className="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">
              Our Core Values
            </h2>
            <div className="grid md:grid-cols-3 gap-8">
              {values.map((value, index) => (
                <div
                  key={index}
                  className={`p-8 rounded-2xl bg-(--background) border-2 border-red-600/20 hover:border-red-600 hover:shadow-lg transform transition-all duration-1000 ${
                    visibleItems.includes(index)
                      ? 'opacity-100 translate-y-0 scale-100'
                      : 'opacity-0 translate-y-32 scale-75'
                  }`}
                >
                  <div className="text-4xl mb-4 text-red-600">{value.icon}</div>
                  <h3 className="text-xl font-bold mb-4 text-red-600">{value.title}</h3>
                  <p className="text-(--foreground) leading-relaxed">{value.description}</p>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Milestones Section */}
        <section
          ref={milestonesRef.ref}
          className={`py-16 sm:py-20 md:py-24 px-4 sm:px-6 md:px-8 bg-(--background) transition-all duration-1000`}
        >
          <div className="mx-auto max-w-5xl">
            <h2 className="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-12 text-red-600 text-center">
              Key Milestones
            </h2>
            <div className="space-y-8">
              {milestones.map((milestone, index) => (
                <div 
                  key={index} 
                  className={`flex gap-6 md:gap-8 transform transition-all duration-1200 ${
                    visibleMilestones.includes(index)
                      ? 'opacity-100 translate-x-0'
                      : 'opacity-0 -translate-x-96'
                  }`}
                >
                  <div className="flex-shrink-0">
                    <div className="flex items-center justify-center h-16 w-16 rounded-full bg-red-600 text-white font-bold text-lg">
                      {milestone.year.length > 4 ? '✓' : milestone.year.slice(-2)}
                    </div>
                  </div>
                  <div className="flex-1 pt-2">
                    <h3 className="text-xl font-bold text-red-600 mb-2">{milestone.title}</h3>
                    <p className="text-(--foreground) leading-relaxed">{milestone.description}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Why Choose Us Section */}
        <section
          ref={ctaRef.ref}
          className={`py-16 sm:py-20 md:py-24 px-4 sm:px-6 md:px-8 bg-gradient-to-r from-white to-white text-black transition-all duration-1000 ${
            ctaRef.isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'
          }`}
        >
          <div className="mx-auto max-w-4xl text-center">
            <h2 className="text-3xl sm:text-4xl md:text-5xl font-extrabold mb-6">
              Why Choose Polypackaging?
            </h2>
            <p className="text-lg sm:text-xl leading-relaxed mb-8 max-w-2xl mx-auto">
              We combine decades of expertise with cutting-edge technology and a genuine commitment to your success. From innovative design to food-safe solutions, we deliver packaging that protects your products and enhances your brand.
            </p>
            <div className="grid md:grid-cols-3 gap-6 mb-12">
              <div className="bg-white/10 backdrop-blur rounded-xl p-6">
                <div className="text-3xl mb-3">🏭</div>
                <h3 className="font-bold mb-2">30+ Years Experience</h3>
                <p>Proven track record in flexible packaging excellence</p>
              </div>
              <div className="bg-white/10 backdrop-blur rounded-xl p-6">
                <div className="text-3xl mb-3">🎯</div>
                <h3 className="font-bold mb-2">ISO Certified</h3>
                <p>ISO 22000:2005 certified for food safety standards</p>
              </div>
              <div className="bg-white/10 backdrop-blur rounded-xl p-6">
                <div className="text-3xl mb-3">🌍</div>
                <h3 className="font-bold mb-2">Global Reach</h3>
                <p>Serving customers across diverse international markets</p>
              </div>
            </div>
            <Link
              href="/contact"
              className="inline-block px-10 py-4 bg-white text-red-600 font-bold rounded-full hover:bg-gray-100 transition text-lg"
            >
              Contact Us Today
            </Link>
          </div>
        </section>
      </div>
    </>
  );
}