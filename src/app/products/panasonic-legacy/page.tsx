'use client';

import React, { useState } from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { motion } from 'framer-motion';
import { Button } from '@/components/ui/button';
import { PANASONIC_LEGACY_PRODUCTS } from '@/lib/panasonic-legacy-data';
import { PiPhoneCallDuotone, PiCheckCircleFill, PiDownloadSimpleBold, PiArchiveDuotone } from 'react-icons/pi';

// Extract unique categories from products
const categories = ['All', ...Array.from(new Set(PANASONIC_LEGACY_PRODUCTS.map(p => {
    if (p.subtitle.includes('Wireless') || p.subtitle.includes('DECT')) { return 'Wireless'; }
    if (p.subtitle.includes('IP')) { return 'IP Phones'; }
    if (p.subtitle.includes('Digital')) { return 'Digital Phones'; }
    if (p.subtitle.includes('SIP')) { return 'SIP Phones'; }
    if (p.subtitle.includes('PBX') || p.subtitle.includes('System') || p.subtitle.includes('Platform')) { return 'Systems'; }
    return 'Other';
})))] as const;

type Category = typeof categories[number];

interface ProductCardProps {
    product: typeof PANASONIC_LEGACY_PRODUCTS[0];
    index: number;
}

function ProductCard({ product, index }: ProductCardProps): JSX.Element {
    const isEven = index % 2 === 0;
    return (
        <motion.div initial={{ opacity: 0, y: 40 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: (index % 5) * 0.1, duration: 0.6 }}
            className={`group relative overflow-hidden rounded-3xl bg-white shadow-lg ring-1 ring-slate-900/5 transition-all hover:shadow-2xl ${isEven ? 'lg:flex-row' : 'lg:flex-row-reverse'} flex flex-col lg:flex`}>
            <div className="relative h-80 w-full overflow-hidden bg-slate-50 lg:h-auto lg:w-2/5">
                <div className="absolute inset-0 opacity-5">
                    <div className="absolute left-0 top-0 size-64 rounded-full bg-slate-400 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 size-64 rounded-full bg-gray-400 blur-3xl"></div>
                </div>
                <div className="absolute inset-0 flex items-center justify-center p-8">
                    <Image src={product.image} alt={product.title} width={400} height={400} className="relative z-10 h-auto w-full max-w-sm object-contain transition-transform duration-700 group-hover:scale-110" />
                </div>
            </div>
            <div className="flex flex-1 flex-col justify-between p-8 lg:w-3/5 lg:p-12">
                <div className="mb-4"><span className="inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-slate-700">Legacy Product</span></div>
                <h3 className="mb-2 text-2xl font-bold text-slate-900 transition-colors group-hover:text-slate-600 lg:text-3xl">{product.title}</h3>
                <p className="mb-4 text-sm font-medium text-slate-500">{product.subtitle}</p>
                <p className="mb-6 text-base leading-relaxed text-slate-600">{product.description}</p>
                <div className="mb-8 grid gap-3 sm:grid-cols-2">
                    {product.features.slice(0, 6).map((feature, idx) => (
                        <div key={idx} className="flex items-start gap-2">
                            <PiCheckCircleFill className="mt-0.5 size-5 shrink-0 text-slate-600" />
                            <span className="text-sm text-slate-700">{feature}</span>
                        </div>
                    ))}
                </div>
                <div className="flex flex-wrap gap-3">
                    <Button asChild className="bg-slate-600 hover:bg-slate-700"><Link href="/contact">Request Quote</Link></Button>
                    {product.brochure && <Button variant="outline" asChild><a href={product.brochure} target="_blank" rel="noopener noreferrer"><PiDownloadSimpleBold className="mr-2 size-4" />Download Brochure</a></Button>}
                </div>
            </div>
        </motion.div>
    );
}

export default function PanasonicLegacyPage(): JSX.Element {
    const [selectedCategory, setSelectedCategory] = useState<Category>('All');

    const getProductCategory = (product: typeof PANASONIC_LEGACY_PRODUCTS[0]): string => {
        if (product.subtitle.includes('Wireless') || product.subtitle.includes('DECT')) { return 'Wireless'; }
        if (product.subtitle.includes('IP')) { return 'IP Phones'; }
        if (product.subtitle.includes('Digital')) { return 'Digital Phones'; }
        if (product.subtitle.includes('SIP')) { return 'SIP Phones'; }
        if (product.subtitle.includes('PBX') || product.subtitle.includes('System') || product.subtitle.includes('Platform')) { return 'Systems'; }
        return 'Other';
    };

    const filteredProducts = selectedCategory === 'All'
        ? PANASONIC_LEGACY_PRODUCTS
        : PANASONIC_LEGACY_PRODUCTS.filter(p => getProductCategory(p) === selectedCategory);

    return (
        <main className="min-h-screen bg-slate-50">
            <section className="relative overflow-hidden bg-gradient-to-br from-slate-900 via-gray-800 to-slate-900 py-24 text-white">
                <div className="absolute inset-0"><Image src="/images/slider/hero_office_refined.png" alt="Panasonic Legacy Products" fill className="object-cover opacity-10" priority /><div className="absolute inset-0 bg-gradient-to-br from-slate-900/95 via-gray-900/90 to-slate-900/95"></div></div>
                <div className="absolute inset-0 opacity-10"><div className="h-full w-full" style={{ backgroundImage: `linear-gradient(rgba(148, 163, 184, 0.3) 1px, transparent 1px), linear-gradient(90deg, rgba(148, 163, 184, 0.3) 1px, transparent 1px)`, backgroundSize: '60px 60px' }}></div></div>
                <div className="absolute inset-0 opacity-10">
                    <div className="absolute left-1/4 top-1/4 size-96 rounded-full bg-slate-500 blur-3xl animate-pulse"></div>
                    <div className="absolute bottom-1/4 right-1/4 size-96 rounded-full bg-gray-500 blur-3xl animate-pulse" style={{ animationDelay: '1s' }}></div>
                </div>
                <div className="container relative mx-auto max-w-7xl px-6">
                    <motion.div initial={{ opacity: 0, y: 20 }} animate={{ opacity: 1, y: 0 }} transition={{ duration: 0.8 }} className="mx-auto max-w-4xl text-center">
                        <span className="mb-4 inline-flex items-center gap-2 rounded-full bg-slate-500/20 px-4 py-1.5 text-sm font-bold uppercase tracking-wider text-slate-300 backdrop-blur-sm ring-1 ring-slate-400/30">
                            <PiArchiveDuotone className="size-4" /> Legacy Products
                        </span>
                        <h1 className="mb-6 text-4xl font-bold leading-tight md:text-5xl lg:text-6xl">Panasonic Legacy Systems</h1>
                        <p className="mb-8 text-xl text-slate-300">Proven reliable communication systems with continued support and service.</p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button asChild size="lg" className="bg-slate-600 hover:bg-slate-700"><Link href="/contact">Get Support</Link></Button>
                            <Button asChild size="lg" variant="outline" className="border-white/20 bg-white/10 text-white hover:bg-white/20"><a href="tel:604-872-6500"><PiPhoneCallDuotone className="mr-2 size-5" />604-872-6500</a></Button>
                        </div>
                    </motion.div>
                </div>
            </section>

            <section className="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
                <div className="container mx-auto max-w-7xl px-6 py-4">
                    <div className="flex flex-wrap justify-center gap-2">
                        {categories.map((category) => (
                            <button key={category} onClick={() => setSelectedCategory(category)} className={`rounded-full px-4 py-2 text-sm font-medium transition-all ${selectedCategory === category ? 'bg-slate-600 text-white shadow-lg' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'}`}>{category}</button>
                        ))}
                    </div>
                </div>
            </section>

            <section className="relative overflow-hidden bg-gradient-to-br from-slate-900 via-gray-800 to-slate-900 py-20">
                <div className="absolute inset-0 opacity-10"><div className="absolute left-1/4 top-0 size-96 rounded-full bg-slate-500 blur-3xl animate-pulse"></div></div>
                <div className="absolute inset-0 opacity-10"><div className="h-full w-full" style={{ backgroundImage: `linear-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.1) 1px, transparent 1px)`, backgroundSize: '50px 50px' }}></div></div>
                <div className="container relative mx-auto max-w-7xl px-6">
                    <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} className="mb-12 text-center">
                        <div className="mb-4 inline-block rounded-full bg-white/10 px-4 py-1.5 backdrop-blur-sm ring-1 ring-white/20"><span className="text-sm font-bold uppercase tracking-wider text-slate-300">{filteredProducts.length} Products Available</span></div>
                        <h2 className="mb-4 bg-gradient-to-r from-white via-slate-100 to-white bg-clip-text text-4xl font-bold text-transparent">Product Catalog</h2>
                    </motion.div>
                    <div className="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                        {filteredProducts.map((product, index) => (
                            <motion.button key={product.id} initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }} transition={{ delay: (index % 8) * 0.05, duration: 0.4 }} whileHover={{ y: -8, scale: 1.02 }}
                                onClick={() => { const element = document.getElementById(product.id); if (element) { element.scrollIntoView({ behavior: 'smooth', block: 'center' }); } }}
                                className="group relative overflow-hidden rounded-2xl border border-white/20 bg-white/95 p-6 text-left backdrop-blur-md transition-all hover:border-slate-400 hover:bg-white hover:shadow-2xl hover:shadow-slate-500/30">
                                <div className="absolute -inset-1 rounded-2xl bg-gradient-to-r from-slate-600 to-gray-600 opacity-0 blur transition-opacity duration-500 group-hover:opacity-20"></div>
                                <div className="relative">
                                    <div className="mb-4"><span className="inline-block rounded-full bg-gradient-to-r from-slate-500 to-gray-500 px-3 py-1 text-xs font-bold text-white shadow-lg">Legacy</span></div>
                                    <div className="relative mb-4 flex h-32 items-center justify-center overflow-hidden rounded-xl bg-slate-50 p-4 shadow-inner">
                                        <Image src={product.image} alt={product.title} width={140} height={140} className="h-full w-auto object-contain transition-transform duration-500 group-hover:scale-110" />
                                    </div>
                                    <h3 className="mb-1 text-base font-bold text-slate-900 transition-colors group-hover:text-slate-600">{product.title}</h3>
                                    <p className="text-xs text-slate-600">{product.subtitle}</p>
                                </div>
                            </motion.button>
                        ))}
                    </div>
                </div>
            </section>

            <section className="py-16">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="space-y-8">{filteredProducts.map((product, index) => (<div key={product.id} id={product.id}><ProductCard product={product} index={index} /></div>))}</div>
                </div>
            </section>

            <section className="bg-slate-900 py-20">
                <div className="container mx-auto max-w-4xl px-6 text-center">
                    <motion.div initial={{ opacity: 0, y: 20 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true }}>
                        <h2 className="mb-4 text-3xl font-bold text-white lg:text-4xl">Need Support for Legacy Systems?</h2>
                        <p className="mb-8 text-lg text-slate-300">Our experts provide continued support and service for all Panasonic legacy products.</p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button asChild size="lg" className="bg-slate-600 hover:bg-slate-700"><Link href="/contact">Request Support</Link></Button>
                            <Button asChild size="lg" variant="outline" className="border-white/20 bg-white/10 text-white hover:bg-white/20"><a href="tel:604-872-6500"><PiPhoneCallDuotone className="mr-2 size-5" />Call: 604-872-6500</a></Button>
                        </div>
                    </motion.div>
                </div>
            </section>
        </main>
    );
}
