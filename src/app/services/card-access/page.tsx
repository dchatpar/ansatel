'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiIdentificationCardDuotone, PiDoorOpenDuotone, PiFingerprintDuotone } from 'react-icons/pi';

export default function CardAccessPage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Card Access Systems"
                subtitle="Control who enters your facility and when."
                image="/images/slider/hero_security_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6 text-center">
                    <div className="mb-8 inline-flex size-20 items-center justify-center rounded-full bg-blue-50 text-[#0096c9]">
                        <PiIdentificationCardDuotone className="size-10" />
                    </div>

                    <h2 className="mb-6 text-3xl font-bold text-slate-900">Secure Your Premises</h2>
                    <p className="mb-12 text-lg leading-relaxed text-slate-600">
                        Secure your office with customizable access rules that only allow authorized personnel into designated areas of your facility. Access control is the first line of defense in modern physical security.
                    </p>

                    <div className="grid gap-8 text-left sm:grid-cols-2">
                        <div className="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
                            <div className="mb-4 flex size-12 items-center justify-center rounded-lg bg-blue-50 text-[#0096c9]">
                                <PiDoorOpenDuotone className="size-6" />
                            </div>
                            <h3 className="mb-2 text-xl font-bold text-slate-900">Granular Control</h3>
                            <p className="text-slate-600">
                                Set specific times and zones for each employee. Grants access only where and when it's needed.
                            </p>
                        </div>
                        <div className="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
                            <div className="mb-4 flex size-12 items-center justify-center rounded-lg bg-blue-50 text-[#0096c9]">
                                <PiFingerprintDuotone className="size-6" />
                            </div>
                            <h3 className="mb-2 text-xl font-bold text-slate-900">Audit Trails</h3>
                            <p className="text-slate-600">
                                The system tracks all events, providing a detailed log of entry and attempts in case of a security breach.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
