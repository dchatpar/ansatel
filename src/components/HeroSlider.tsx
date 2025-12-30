'use client';

import { useState, useEffect } from 'react';
import Image from 'next/image';
import { motion, AnimatePresence } from 'framer-motion';
import { ChevronLeft, ChevronRight, ArrowRight } from 'lucide-react';
import { TextReveal } from './ui/TextReveal';
import Magnetic from './ui/Magnetic';

const slides = [
    {
        image: '/images/slider/hero_van_refined.png',
        title: 'Connecting Business Since 1983',
        subtitle: 'Vancouver’s trusted partner for VoIP, Cabling, and Security solutions.',
        cta: 'Get Started'
    },
    {
        image: '/images/slider/hero_office_refined.png',
        title: 'Modern Cloud Communications',
        subtitle: 'Empower your team with seamless, high-definition voice and video.',
        cta: 'View Products'
    },
    {
        image: '/images/slider/hero_server_cabling.png',
        title: 'Structured Cabling Experts',
        subtitle: 'Building the backbone of your digital infrastructure.',
        cta: 'Our Services'
    },
    {
        image: '/images/slider/hero_security_refined.png',
        title: 'Advanced Security Systems',
        subtitle: 'Protecting your assets with AI-powered surveillance and access control.',
        cta: 'Secure Your Business'
    }
];

export default function HeroSlider(): JSX.Element {
    const [currentSlide, setCurrentSlide] = useState(0);

    useEffect(() => {
        const timer = setInterval(() => {
            nextSlide();
        }, 6000);
        return () => clearInterval(timer);
    }, [currentSlide]);

    const nextSlide = (): void => {
        setCurrentSlide((prev) => (prev + 1) % slides.length);
    };

    const prevSlide = (): void => {
        setCurrentSlide((prev) => (prev - 1 + slides.length) % slides.length);
    };

    return (
        <section className="group relative h-[85vh] w-full overflow-hidden bg-slate-900">
            {/* Background Slider */}
            <AnimatePresence mode="wait">
                <motion.div
                    key={currentSlide}
                    initial={{ opacity: 0, scale: 1.05 }}
                    animate={{ opacity: 1, scale: 1 }}
                    exit={{ opacity: 0 }}
                    transition={{ duration: 1.2, ease: "easeOut" }}
                    className="absolute inset-0 z-0"
                >
                    <Image
                        src={slides[currentSlide].image}
                        alt={slides[currentSlide].title}
                        fill
                        className="object-cover"
                        priority
                        quality={100}
                    />

                    {/* Stronger Gradient for Readability */}
                    <div className="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-900/70 to-transparent"></div>
                </motion.div>
            </AnimatePresence>

            {/* Content Container - Aligned Left for Clarity */}
            <div className="relative z-10 flex h-full items-center">
                <div className="container mx-auto px-6 lg:px-12">
                    <div className="max-w-3xl">
                        <motion.div
                            key={`content-${currentSlide}`}
                            initial={{ opacity: 0, x: -50 }}
                            animate={{ opacity: 1, x: 0 }}
                            transition={{ duration: 0.8, delay: 0.2 }}
                        >
                            <div className="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-semibold text-[#0096c9] backdrop-blur-md">
                                <span className="size-2 animate-pulse rounded-full bg-[#0096c9]"></span>
                                <span>Premier Business Solutions</span>
                            </div>

                            <div className="mb-6">
                                <TextReveal
                                    text={slides[currentSlide].title}
                                    className="text-5xl font-bold leading-tight tracking-tight text-white drop-shadow-2xl lg:text-7xl"
                                    delay={0.1}
                                />
                            </div>

                            <p className="mb-10 max-w-2xl text-xl font-medium leading-relaxed text-slate-200 drop-shadow-lg lg:text-2xl">
                                {slides[currentSlide].subtitle}
                            </p>

                            <div className="flex flex-wrap gap-4">
                                <Magnetic strength={0.3}>
                                    <a
                                        href="/contact"
                                        className="inline-flex items-center gap-2 rounded-full bg-[#0096c9] px-8 py-4 text-lg font-bold text-white shadow-xl shadow-[#0096c9]/20 transition-all hover:scale-105 hover:bg-[#0078a1]"
                                    >
                                        Get Started
                                        <ArrowRight className="size-5" />
                                    </a>
                                </Magnetic>
                                <Magnetic strength={0.3}>
                                    <a
                                        href="/products"
                                        className="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/5 px-8 py-4 text-lg font-bold text-white backdrop-blur-md transition-all hover:scale-105 hover:bg-white/15"
                                    >
                                        View Solutions
                                    </a>
                                </Magnetic>
                            </div>
                        </motion.div>
                    </div>
                </div>
            </div>

            {/* Modern Controls - Bottom Right to avoid overlap */}
            <div className="absolute bottom-12 right-12 z-20 hidden items-center gap-8 lg:flex">
                {/* Slide Counter */}
                <div className="flex items-end gap-2 font-mono text-lg text-white/50">
                    <span className="text-3xl font-bold text-white">
                        {String(currentSlide + 1).padStart(2, '0')}
                    </span>
                    <span className="mb-1">/ {String(slides.length).padStart(2, '0')}</span>
                </div>

                {/* Progress Bar */}
                <div className="h-1 w-32 overflow-hidden rounded-full bg-white/10">
                    <motion.div
                        key={currentSlide}
                        initial={{ width: "0%" }}
                        animate={{ width: "100%" }}
                        transition={{ duration: 6, ease: "linear" }}
                        className="h-full bg-[#0096c9]"
                    />
                </div>

                {/* Navigation Buttons */}
                <div className="flex gap-4">
                    <button
                        onClick={prevSlide}
                        className="group flex size-14 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white backdrop-blur-sm transition-all hover:scale-110 hover:border-[#0096c9] hover:bg-[#0096c9]"
                        aria-label="Previous slide"
                    >
                        <ChevronLeft className="size-6 transition-transform group-hover:-translate-x-0.5" />
                    </button>
                    <button
                        onClick={nextSlide}
                        className="group flex size-14 items-center justify-center rounded-full border border-white/10 bg-white/5 text-white backdrop-blur-sm transition-all hover:scale-110 hover:border-[#0096c9] hover:bg-[#0096c9]"
                        aria-label="Next slide"
                    >
                        <ChevronRight className="size-6 transition-transform group-hover:translate-x-0.5" />
                    </button>
                </div>
            </div>

            {/* Mobile Indicators */}
            <div className="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 gap-2 lg:hidden">
                {slides.map((_, index) => (
                    <button
                        key={index}
                        onClick={() => setCurrentSlide(index)}
                        className={`h-1.5 rounded-full transition-all duration-300 ${index === currentSlide ? 'w-8 bg-[#0096c9]' : 'w-2 bg-white/40'
                            }`}
                    />
                ))}
            </div>
        </section>
    );
}
