'use client';

import React from 'react';
import { Phone, Mail, ArrowRight } from 'lucide-react';
import Link from 'next/link';
import Magnetic from '@/components/ui/Magnetic';

export function CTAStrip() {
    return (
        <section className="relative overflow-hidden bg-[#0096c9] py-16">
            {/* Background Pattern */}
            <div className="absolute inset-0 opacity-10" style={{ backgroundImage: 'radial-gradient(circle at 2px 2px, white 1px, transparent 0)', backgroundSize: '30px 30px' }}></div>

            <div className="container relative mx-auto px-6">
                <div className="flex flex-col items-center justify-between gap-8 md:flex-row">
                    <div className="text-center md:text-left">
                        <h2 className="text-3xl font-bold text-white md:text-4xl">Ready to Upgrade Your Business?</h2>
                        <p className="mt-2 text-lg font-medium text-blue-100">Get a free consultation and customized quote in minutes.</p>
                    </div>

                    <div className="flex flex-col gap-4 sm:flex-row">
                        <Magnetic strength={0.2}>
                            <a
                                href="tel:+16048726500"
                                className="group flex items-center justify-center gap-3 rounded-full bg-white px-8 py-4 text-base font-bold text-[#0096c9] shadow-xl transition-transform hover:scale-105 active:scale-95"
                            >
                                <Phone className="size-5 fill-current" />
                                <span>Call (604) 872-6500</span>
                            </a>
                        </Magnetic>
                        <Magnetic strength={0.2}>
                            <Link
                                href="/contact"
                                className="group flex items-center justify-center gap-3 rounded-full border-2 border-white/30 bg-white/10 px-8 py-4 text-base font-bold text-white backdrop-blur-sm transition-all hover:bg-white/20"
                            >
                                <Mail className="size-5" />
                                <span>Get a Quote</span>
                                <ArrowRight className="size-5 transition-transform group-hover:translate-x-1" />
                            </Link>
                        </Magnetic>
                    </div>
                </div>
            </div>
        </section>
    );
}
