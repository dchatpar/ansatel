'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiPlugsConnectedDuotone, PiCheckCircleFill, PiWifiHighDuotone, PiArrowsSplitDuotone } from 'react-icons/pi';
import Image from 'next/image';

export default function DataCablingPage(): JSX.Element {
    const services = [
        "Set up your Internet connection",
        "Prewire the entire office",
        "Install Patch Panels and Terminations",
        "Configure wireless routers, modems, and switches",
        "Provide and Install Local Area Network (LAN) cabling",
        "Complete System Testing & Certification"
    ];

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Data Cabling & LAN"
                subtitle="High-quality CAT5e/CAT6 cabling and network configuration for offices of any size."
                image="/images/slider/hero_server_cabling.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-16 lg:grid-cols-2">
                        {/* Content */}
                        <div>
                            <div className="mb-6 inline-flex size-14 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                <PiPlugsConnectedDuotone className="size-8" />
                            </div>
                            <h2 className="mb-6 text-3xl font-bold text-slate-900">Reliable Connectivity Starts Here</h2>
                            <p className="mb-6 text-lg leading-relaxed text-slate-600">
                                Whether you have a multi-floor office, an off-site event, or just a few employees who need access to the same information at the same time, Ansatel provides critical infrastructure tailored to your needs.
                            </p>
                            <p className="mb-8 text-lg leading-relaxed text-slate-600">
                                Our certified network staff handles everything from physical cabling to logic configuration, ensuring a robust and neat network environment.
                            </p>

                            <h3 className="mb-6 text-xl font-bold text-slate-900">Our Services Include:</h3>
                            <div className="grid gap-4 sm:grid-cols-2">
                                {services.map((item, index) => (
                                    <div key={index} className="flex items-start gap-3 rounded-lg bg-white p-4 shadow-sm ring-1 ring-slate-100">
                                        <PiCheckCircleFill className="mt-0.5 size-5 shrink-0 text-[#0096c9]" />
                                        <span className="font-medium text-slate-700">{item}</span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Image/Visual */}
                        <div className="relative">
                            <div className="relative h-full min-h-[400px] overflow-hidden rounded-2xl shadow-xl">
                                <Image
                                    src="/images/slider/hero_server_cabling.png"
                                    alt="Structured Cabling"
                                    fill
                                    className="object-cover"
                                />
                                <div className="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                                <div className="absolute inset-x-8 bottom-8 text-white">
                                    <h4 className="mb-2 text-xl font-bold">Certified Installations</h4>
                                    <p className="text-slate-200">Neat, labeled, and tested for maximum performance.</p>
                                </div>
                            </div>
                            {/* Floating Badges */}
                            <div className="absolute -left-6 top-10 flex animate-[float_4s_ease-in-out_infinite] items-center gap-3 rounded-xl bg-white p-3 shadow-lg ring-1 ring-slate-100">
                                <div className="flex size-10 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                    <PiWifiHighDuotone className="size-6" />
                                </div>
                                <div className="text-sm font-bold text-slate-800">Wifi Config</div>
                            </div>
                            <div className="absolute -right-6 bottom-32 flex animate-[float_5s_ease-in-out_infinite_reverse] items-center gap-3 rounded-xl bg-white p-3 shadow-lg ring-1 ring-slate-100">
                                <div className="flex size-10 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                    <PiArrowsSplitDuotone className="size-6" />
                                </div>
                                <div className="text-sm font-bold text-slate-800">Switching</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
