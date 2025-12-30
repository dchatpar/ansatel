'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiVideoCameraDuotone, PiMonitorPlayDuotone, PiDeviceMobileDuotone } from 'react-icons/pi';
import Image from 'next/image';

export default function VideoSurveillancePage(): JSX.Element {
    // Generate array for 12 images
    const images = Array.from({ length: 12 }, (_, i) => i + 1);

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Video Surveillance"
                subtitle="High-Definition monitoring accessible from anywhere in the world."
                image="/images/slider/hero_security_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-16 lg:grid-cols-2 lg:items-center">
                        <div>
                            <div className="mb-6 inline-flex size-14 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                <PiVideoCameraDuotone className="size-8" />
                            </div>
                            <h2 className="mb-6 text-3xl font-bold text-slate-900">Eye on Your Business, 24/7</h2>
                            <p className="mb-6 text-lg leading-relaxed text-slate-600">
                                Video surveillance is one of the most effective security solutions available. We provide complete solutions for property-wide access control, remote viewing, mobile access, and HD surveillance.
                            </p>

                            <ul className="space-y-4">
                                <li className="flex items-center gap-3">
                                    <PiMonitorPlayDuotone className="size-6 text-[#0096c9]" />
                                    <span className="font-bold text-slate-700">Remote Camera Viewing</span>
                                </li>
                                <li className="flex items-center gap-3">
                                    <PiDeviceMobileDuotone className="size-6 text-[#0096c9]" />
                                    <span className="font-bold text-slate-700">Mobile Access (iOS/Android)</span>
                                </li>
                                <li className="flex items-center gap-3">
                                    <PiVideoCameraDuotone className="size-6 text-[#0096c9]" />
                                    <span className="font-bold text-slate-700">HD & 4K Recording</span>
                                </li>
                            </ul>
                        </div>

                        {/* Featured Image (First from collection or hero) */}
                        <div className="overflow-hidden rounded-2xl shadow-xl ring-1 ring-slate-900/5">
                            <Image
                                src="/images/video-surveillance-system/1.jpg"
                                alt="Surveillance Camera"
                                width={600}
                                height={400}
                                className="size-full object-cover"
                            />
                        </div>
                    </div>

                    {/* Gallery Grid */}
                    <div className="mt-24">
                        <h3 className="mb-8 text-center text-2xl font-bold text-slate-900">Equipment Showcase</h3>
                        <div className="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                            {images.map((num) => (
                                <div key={num} className="group relative aspect-square overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-100 transition-all hover:shadow-lg">
                                    <Image
                                        src={`/images/video-surveillance-system/${num}.jpg`}
                                        alt={`Surveillance Equipment ${num}`}
                                        fill
                                        className="object-cover transition-transform duration-500 group-hover:scale-110"
                                    />
                                    <div className="absolute inset-0 bg-black/0 transition-colors group-hover:bg-black/10"></div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
