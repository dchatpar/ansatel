'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiSirenDuotone, PiDeviceMobileDuotone, PiGlobeDuotone, PiCheckCircleFill } from 'react-icons/pi';
import Image from 'next/image';

export default function SecurityAlarmPage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Security Alarms"
                subtitle="24/7 Monitoring and Smart Control for Total Peace of Mind."
                image="/images/slider/hero_security_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-16 lg:grid-cols-2">
                        {/* Main Content */}
                        <div>
                            <div className="mb-6 inline-flex size-14 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                <PiSirenDuotone className="size-8" />
                            </div>
                            <h2 className="mb-6 text-3xl font-bold text-slate-900">Commercial Alarm Systems</h2>
                            <p className="mb-6 text-lg leading-relaxed text-slate-600">
                                Keep your business secure with our top-of-the-line alarm systems featuring 24/7 monitoring. We can also setup a remote app on your smartphone to monitor and control your alarm from anywhere.
                            </p>

                            <div className="mt-12 rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
                                <h3 className="mb-6 text-2xl font-bold text-slate-900">EnvisaLink™ EVL-4EZR</h3>
                                <p className="mb-6 text-slate-600">
                                    A powerful TCP-IP based interface for DSC PowerSeries and Honeywell Vista panels.
                                </p>

                                <div className="space-y-8">
                                    <div className="flex gap-4">
                                        <div className="mt-1 text-[#0096c9]"><PiDeviceMobileDuotone className="size-6" /></div>
                                        <div>
                                            <h4 className="font-bold text-slate-900">Take Control</h4>
                                            <p className="text-sm text-slate-600">View status and control your panel via web-browser or smartphone. VoIP Friendly.</p>
                                        </div>
                                    </div>
                                    <div className="flex gap-4">
                                        <div className="mt-1 text-[#0096c9]"><PiGlobeDuotone className="size-6" /></div>
                                        <div>
                                            <h4 className="font-bold text-slate-900">Fully Upgradeable</h4>
                                            <p className="text-sm text-slate-600">Updates automatically over the network for new features.</p>
                                        </div>
                                    </div>
                                </div>

                                <div className="mt-8 border-t border-slate-100 pt-8">
                                    <h4 className="mb-4 font-bold text-slate-900">EnvisAlerts Service</h4>
                                    <ul className="grid gap-2 sm:grid-cols-2">
                                        {['Remote Arm/Disarm', 'Event Logging', 'Email/SMS Alerts', 'Network Supervision'].map((item, i) => (
                                            <li key={i} className="flex items-center gap-2 text-sm text-slate-600">
                                                <PiCheckCircleFill className="text-[#0096c9]" /> {item}
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {/* Image Side */}
                        <div className="flex flex-col gap-6">
                            <div className="relative h-64 w-full overflow-hidden rounded-2xl bg-slate-900 shadow-xl sm:h-80">
                                {/* Using existing security image if available or hero fallback */}
                                <Image
                                    src="/images/slider/hero_security_refined.png"
                                    alt="Security System"
                                    fill
                                    className="object-cover"
                                />
                            </div>
                            <div className="rounded-2xl bg-[#0096c9] p-8 text-white shadow-lg">
                                <h3 className="mb-4 text-xl font-bold">EnvisAlarm Service</h3>
                                <p className="mb-4 text-blue-100">
                                    Full ULC grade alarm monitoring over your EnvisaLink 4.
                                </p>
                                <ul className="space-y-2">
                                    <li className="flex items-center gap-2">
                                        <div className="size-1.5 rounded-full bg-white"></div> Full IP-Based monitoring
                                    </li>
                                    <li className="flex items-center gap-2">
                                        <div className="size-1.5 rounded-full bg-white"></div> Insurance discounts available
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
