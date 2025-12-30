'use client';

import React from 'react';
import Link from 'next/link';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { SERVICE_CATEGORIES } from '@/lib/constants';
import { PiArrowRight, PiChatsDuotone, PiIdentificationCardDuotone, PiSirenDuotone, PiPlugsConnectedDuotone, PiVideoCameraDuotone, PiHeadsetDuotone } from 'react-icons/pi';

export default function ServicesPage(): JSX.Element {
    // Map icons manually since constants only store string names or nothing
    const getIcon = (slug: string): React.ElementType => {
        switch (slug) {
            case 'unified-messaging': return PiChatsDuotone;
            case 'card-access': return PiIdentificationCardDuotone;
            case 'security-alarm': return PiSirenDuotone;
            case 'data-cabling': return PiPlugsConnectedDuotone;
            case 'video-surveillance': return PiVideoCameraDuotone;
            default: return PiHeadsetDuotone;
        }
    };

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Our Services"
                subtitle="Comprehensive communication and security solutions for modern businesses."
                image="/images/slider/hero_server_cabling.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="mb-16 text-center">
                        <h2 className="text-3xl font-bold text-slate-900">One-Stop Shop for Communications</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-slate-600">
                            Ansatel offers a number of integrated services to keep your business connected, secure, and efficient.
                        </p>
                    </div>

                    <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                        {SERVICE_CATEGORIES.map((service) => {
                            const Icon = getIcon(service.slug);
                            return (
                                <Link
                                    key={service.slug}
                                    href={`/services/${service.slug}`}
                                    className="group relative overflow-hidden rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100 transition-all hover:-translate-y-1 hover:shadow-xl hover:ring-[#0096c9]/30"
                                >
                                    <div className="mb-6 inline-flex size-14 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9] transition-colors group-hover:bg-[#0096c9] group-hover:text-white">
                                        <Icon className="size-7" />
                                    </div>
                                    <h3 className="mb-3 text-xl font-bold text-slate-900 transition-colors group-hover:text-[#0096c9]">
                                        {service.name}
                                    </h3>
                                    <p className="mb-6 text-slate-600">
                                        {service.description}
                                    </p>
                                    <div className="flex items-center text-sm font-bold text-[#0096c9] transition-transform group-hover:translate-x-1">
                                        Learn More <PiArrowRight className="ml-2 size-4" />
                                    </div>
                                </Link>
                            );
                        })}
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
