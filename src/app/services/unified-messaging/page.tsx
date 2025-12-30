'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiChatsDuotone, PiEnvelopeDuotone, PiGlobeHemisphereWestDuotone, PiSmileyDuotone } from 'react-icons/pi';

export default function UnifiedMessagingPage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Unified Messaging"
                subtitle="Streamline your communications with integrated voicemail and email solutions."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-16 lg:grid-cols-2 lg:items-center">
                        <div>
                            <span className="mb-4 inline-block rounded-full bg-blue-50 px-4 py-1.5 text-sm font-bold text-[#0096c9]">
                                Business Efficiency
                            </span>
                            <h2 className="mb-6 text-3xl font-bold text-slate-900">More than just recording messages.</h2>
                            <p className="mb-6 text-lg leading-relaxed text-slate-600">
                                Unified Messaging systems are valuable business tools that enhance productivity by consolidating your communication channels.
                            </p>
                            <p className="mb-8 text-lg leading-relaxed text-slate-600">
                                Ansatel specializes in built-in Panasonic Unified Messaging solutions, ensuring seamless integration with your existing telephony infrastructure.
                            </p>

                            <ul className="space-y-6">
                                <li className="flex items-start gap-4">
                                    <div className="mt-1 flex size-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#0096c9]">
                                        <PiEnvelopeDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="font-bold text-slate-900">Email Integration</h3>
                                        <p className="text-slate-600">Voicemails delivered directly to your inbox as .WAV files.</p>
                                    </div>
                                </li>
                                <li className="flex items-start gap-4">
                                    <div className="mt-1 flex size-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#0096c9]">
                                        <PiGlobeHemisphereWestDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="font-bold text-slate-900">Global Retrieval</h3>
                                        <p className="text-slate-600">Access your messages from anywhere in the world via phone or email.</p>
                                    </div>
                                </li>
                                <li className="flex items-start gap-4">
                                    <div className="mt-1 flex size-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-[#0096c9]">
                                        <PiSmileyDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="font-bold text-slate-900">User-Friendly Design</h3>
                                        <p className="text-slate-600">Intuitive interfaces that make managing your communications simple.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        {/* Visual Side */}
                        <div className="relative">
                            <div className="aspect-video w-full overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/5">
                                {/* Using a fallback technology image since original was missing/commented out */}
                                <div className="flex h-full items-center justify-center bg-gradient-to-br from-slate-100 to-white">
                                    <div className="text-center">
                                        <PiChatsDuotone className="mx-auto mb-4 size-24 text-slate-200" />
                                        <p className="font-medium text-slate-400">Integrated Communications</p>
                                    </div>
                                </div>
                            </div>
                            {/* Decorative Blob */}
                            <div className="absolute -right-8 -top-8 -z-10 size-64 rounded-full bg-blue-400/20 blur-3xl"></div>
                            <div className="absolute -bottom-8 -left-8 -z-10 size-64 rounded-full bg-[#0096c9]/20 blur-3xl"></div>
                        </div>
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
