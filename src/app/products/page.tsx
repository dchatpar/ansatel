'use client';

import React from 'react';
import Link from 'next/link';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PRODUCT_CATEGORIES } from '@/lib/constants';
import {
    PiArrowRight,
    PiCloudArrowUpDuotone,
    PiBuildingsDuotone,
    PiPhoneDuotone,
    PiVideoCameraDuotone,
    PiUsersDuotone,
    PiShieldCheckDuotone,
    PiNetworkDuotone
} from 'react-icons/pi';

export default function ProductsPage(): JSX.Element {
    const getIcon = (iconName: string): React.ElementType => {
        switch (iconName) {
            case 'Cloud': return PiCloudArrowUpDuotone;
            case 'Building': return PiBuildingsDuotone;
            case 'Phone': return PiPhoneDuotone;
            case 'Video': return PiVideoCameraDuotone;
            case 'Users': return PiUsersDuotone;
            case 'Shield': return PiShieldCheckDuotone;
            case 'Camera': return PiVideoCameraDuotone;
            case 'Network': return PiNetworkDuotone;
            default: return PiPhoneDuotone;
        }
    };

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Our Products"
                subtitle="Industry-leading hardware and software solutions."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="mb-16 text-center">
                        <h2 className="text-3xl font-bold text-slate-900">Technology Partners & Solutions</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-slate-600">
                            We partner with global leaders like NEC, Panasonic, and Yealink to bring you the best in class technology.
                        </p>
                    </div>

                    <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        {PRODUCT_CATEGORIES.map((product) => {
                            const Icon = getIcon(product.icon || 'Phone');
                            return (
                                <Link
                                    key={product.slug}
                                    href={`/products/${product.slug}`}
                                    className="group relative flex flex-col justify-between overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition-all hover:-translate-y-1 hover:shadow-xl hover:ring-[#0096c9]/30"
                                >
                                    <div>
                                        <div className="mb-6 inline-flex size-12 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9] transition-colors group-hover:bg-[#0096c9] group-hover:text-white">
                                            <Icon className="size-6" />
                                        </div>
                                        <h3 className="mb-2 text-lg font-bold text-slate-900 transition-colors group-hover:text-[#0096c9]">
                                            {product.name}
                                        </h3>
                                        <p className="mb-6 text-sm text-slate-600">
                                            {product.description}
                                        </p>
                                    </div>
                                    <div className="mt-auto flex items-center text-sm font-bold text-[#0096c9] transition-transform group-hover:translate-x-1">
                                        View Products <PiArrowRight className="ml-2 size-4" />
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
