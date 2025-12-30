'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { COMPANY_INFO } from '@/lib/constants';
import { PiClockDuotone, PiPhoneDuotone, PiLifebuoyDuotone } from 'react-icons/pi';

export default function CustomerCarePage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Customer Care"
                subtitle="Dedicated support whenever you need it. We are committed to your success."
                image="/images/slider/hero_server_cabling.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6">
                    <div className="mb-16 text-center">
                        <h2 className="mb-6 text-3xl font-bold text-slate-900 md:text-4xl">
                            We're Here for You
                        </h2>
                        <p className="mx-auto max-w-2xl text-lg text-slate-600">
                            It's very important to us that every client is satisfied with their communications project – from installation and implementation to ongoing service and support.
                        </p>
                    </div>

                    <div className="grid gap-8 md:grid-cols-3">
                        {/* Office Hours */}
                        <div className="flex flex-col items-center rounded-3xl bg-white p-8 text-center shadow-lg shadow-slate-200/50 transition-transform hover:-translate-y-1">
                            <div className="mb-6 flex size-16 items-center justify-center rounded-2xl bg-blue-50 text-[#0096c9]">
                                <PiClockDuotone className="size-8" />
                            </div>
                            <h3 className="mb-3 text-xl font-bold text-slate-900">Office Hours</h3>
                            <p className="text-slate-600">Monday - Friday</p>
                            <p className="mb-4 text-slate-600">8:30 AM to 5:00 PM</p>
                            <a href={`tel:${COMPANY_INFO.phoneRaw}`} className="text-sm font-bold text-[#0096c9] hover:underline">
                                Call {COMPANY_INFO.phone}
                            </a>
                        </div>

                        {/* Tech Support */}
                        <div className="flex flex-col items-center rounded-3xl bg-white p-8 text-center shadow-lg shadow-slate-200/50 transition-transform hover:-translate-y-1">
                            <div className="mb-6 flex size-16 items-center justify-center rounded-2xl bg-blue-50 text-[#0096c9]">
                                <PiLifebuoyDuotone className="size-8" />
                            </div>
                            <h3 className="mb-3 text-xl font-bold text-slate-900">Tech Support</h3>
                            <p className="mb-4 text-slate-600">
                                Have a question or concern? Our expert technical team is ready to assist you.
                            </p>
                            <a href={`tel:${COMPANY_INFO.phoneRaw}`} className="text-sm font-bold text-[#0096c9] hover:underline">
                                Call {COMPANY_INFO.phone}
                            </a>
                        </div>

                        {/* Emergency */}
                        <div className="flex flex-col items-center rounded-3xl border-2 border-[#0096c9] bg-blue-50/50 p-8 text-center shadow-lg transition-transform hover:-translate-y-1">
                            <div className="mb-6 flex size-16 items-center justify-center rounded-2xl bg-[#0096c9] text-white">
                                <PiPhoneDuotone className="size-8" />
                            </div>
                            <h3 className="mb-3 text-xl font-bold text-slate-900">Emergency 24/7</h3>
                            <p className="mb-4 text-slate-600">
                                Needed service after hours? Our team is available 24/7 to help.
                            </p>
                            <a href={`tel:${COMPANY_INFO.phoneRaw}`} className="text-sm font-bold text-[#0096c9] hover:underline">
                                CALL NOW: {COMPANY_INFO.phone}
                            </a>
                        </div>
                    </div>

                    <div className="mt-16 rounded-3xl bg-slate-900 p-8 text-center text-white shadow-2xl md:p-12">
                        <h3 className="mb-4 text-2xl font-bold">Need to open a support ticket?</h3>
                        <p className="mb-8 text-slate-300">
                            You can also email our service team directly. We typically respond within 1 hour during business hours.
                        </p>
                        <a
                            href={`mailto:${COMPANY_INFO.serviceEmail}`}
                            className="inline-flex items-center gap-2 rounded-full bg-white px-8 py-4 text-base font-bold text-slate-900 transition-colors hover:bg-slate-200"
                        >
                            Email Support Team
                        </a>
                    </div>
                </div>
            </section>
        </main>
    );
}
