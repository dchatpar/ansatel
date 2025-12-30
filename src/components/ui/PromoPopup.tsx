'use client';

import React, { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { X, ArrowRight, Phone } from 'lucide-react';
import Image from 'next/image';
import Link from 'next/link';

export function PromoPopup(): JSX.Element {
    const [isVisible, setIsVisible] = useState(false);
    const [hasScrolled, setHasScrolled] = useState(false);

    useEffect(() => {
        const handleScroll = (): void => {
            // Show when user scrolls down 300px
            if (window.scrollY > 300 && !hasScrolled) {
                setHasScrolled(true);
                setIsVisible(true);
            }
        };

        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, [hasScrolled]);

    if (!isVisible) { return <></>; }

    return (
        <AnimatePresence>
            <motion.div
                initial={{ x: 400, opacity: 0 }}
                animate={{ x: 0, opacity: 1 }}
                exit={{ x: 400, opacity: 0 }}
                transition={{ type: "spring", stiffness: 100, damping: 20 }}
                className="fixed right-6 top-24 z-[100] w-80 overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-900/10"
            >
                {/* Close Button */}
                <button
                    onClick={() => setIsVisible(false)}
                    className="absolute right-3 top-3 z-20 rounded-full bg-white/90 p-1.5 text-slate-600 shadow-sm backdrop-blur-md transition-all hover:bg-white hover:text-slate-900 hover:shadow-md"
                >
                    <X className="size-4" />
                </button>

                {/* Header with Gradient */}
                <div className="relative h-32 w-full overflow-hidden bg-gradient-to-br from-[#0096c9] via-blue-600 to-[#0077a3]">
                    {/* Animated background pattern */}
                    <div className="absolute inset-0 opacity-20">
                        <div className="absolute inset-0" style={{
                            backgroundImage: `radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.3) 0%, transparent 50%),
                                             radial-gradient(circle at 80% 50%, rgba(255, 255, 255, 0.2) 0%, transparent 50%)`
                        }}></div>
                    </div>

                    {/* Logo Badge */}
                    <div className="absolute left-4 top-3 rounded-lg bg-white px-2.5 py-1 shadow-md">
                        <Image
                            src="/images/logo.jpg"
                            alt="Ansatel"
                            width={80}
                            height={20}
                            className="h-4 w-auto mix-blend-multiply"
                        />
                    </div>

                    {/* Live Badge */}
                    <div className="absolute right-4 top-3 flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 backdrop-blur-md">
                        <span className="flex size-2">
                            <span className="absolute inline-flex size-2 animate-ping rounded-full bg-green-400 opacity-75"></span>
                            <span className="relative inline-flex size-2 rounded-full bg-green-500"></span>
                        </span>
                        <span className="text-xs font-bold text-white">Live Offer</span>
                    </div>

                    {/* Title */}
                    <div className="absolute bottom-4 left-4 right-4">
                        <h3 className="text-xl font-black leading-tight text-white drop-shadow-lg">
                            UNIVERGE BLUE®<br />CONNECT
                        </h3>
                    </div>
                </div>

                {/* Content */}
                <div className="p-5">
                    <p className="mb-4 text-sm font-medium leading-relaxed text-slate-600">
                        Upgrade your business communication to the cloud. Work from anywhere, anytime.
                    </p>

                    {/* CTA Buttons */}
                    <div className="space-y-2.5">
                        <Link
                            href="/contact"
                            className="group flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0096c9] to-blue-600 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition-all hover:scale-[1.02] hover:shadow-xl hover:shadow-blue-500/40"
                        >
                            Get Free Quote
                            <ArrowRight className="size-4 transition-transform group-hover:translate-x-1" />
                        </Link>

                        <a
                            href="tel:604-872-6500"
                            className="flex w-full items-center justify-center gap-2 rounded-xl border-2 border-slate-200 bg-white py-3 text-sm font-bold text-slate-700 transition-all hover:border-[#0096c9] hover:bg-slate-50 hover:text-[#0096c9]"
                        >
                            <Phone className="size-4" />
                            Call: 604-872-6500
                        </a>

                        <button
                            onClick={() => setIsVisible(false)}
                            className="w-full text-center text-xs font-medium text-slate-400 transition-colors hover:text-slate-600"
                        >
                            Maybe later
                        </button>
                    </div>
                </div>

                {/* Decorative bottom accent */}
                <div className="h-1 w-full bg-gradient-to-r from-[#0096c9] via-blue-500 to-[#0096c9]"></div>
            </motion.div>
        </AnimatePresence>
    );
}
