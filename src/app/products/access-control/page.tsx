'use client';

import React, { useState } from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { motion } from 'framer-motion';
import { Button } from '@/components/ui/button';
import { ACCESS_CONTROL_PRODUCTS } from '@/lib/access-control-data';
import {
    PiPhoneCallDuotone,
    PiCheckCircleFill,
    PiDownloadSimpleBold
} from 'react-icons/pi';

const CATEGORIES = ['All', 'Card Readers', 'Biometric'] as const;

interface ProductCardProps {
    product: typeof ACCESS_CONTROL_PRODUCTS[0];
    index: number;
}

function ProductCard({ product, index }: ProductCardProps): JSX.Element {
    const isEven = index % 2 === 0;

    return (
        <motion.div
            initial={{ opacity: 0, y: 40 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ delay: index * 0.1, duration: 0.6 }}
            className={`group relative overflow-hidden rounded-3xl bg-white shadow-lg ring-1 ring-slate-900/5 transition-all hover:shadow-2xl ${isEven ? 'lg:flex-row' : 'lg:flex-row-reverse'
                } flex flex-col lg:flex`}
        >
            {/* Image Side */}
            <div className="relative h-80 w-full overflow-hidden bg-white lg:h-auto lg:w-2/5">
                {/* Subtle Decorative Elements */}
                <div className="absolute inset-0 opacity-5">
                    <div className="absolute left-0 top-0 size-64 rounded-full bg-emerald-400 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 size-64 rounded-full bg-teal-400 blur-3xl"></div>
                </div>

                <div className="absolute inset-0 flex items-center justify-center p-8">
                    <Image
                        src={product.image}
                        alt={product.name}
                        width={400}
                        height={400}
                        className="relative z-10 h-auto w-full max-w-sm object-contain transition-transform duration-700 group-hover:scale-110"
                    />
                </div>

                {/* Subtle Gradient Overlay for Depth */}
                <div className={`bg-gradient-to- absolute inset-0${isEven ? 'r' : 'l'} from-transparent via-transparent to-slate-50/50`}></div>
            </div>

            {/* Content Side */}
            <div className="flex flex-1 flex-col justify-between p-8 lg:w-3/5 lg:p-12">
                {/* Category Badge */}
                <div className="mb-4">
                    <span className="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700">
                        {product.category}
                    </span>
                </div>

                {/* Product Name */}
                <h3 className="mb-4 text-2xl font-bold text-slate-900 transition-colors group-hover:text-emerald-600 lg:text-3xl">
                    {product.name}
                </h3>

                {/* Description */}
                <p className="mb-6 text-base leading-relaxed text-slate-600">
                    {product.description}
                </p>

                {/* Features Grid */}
                <div className="mb-8 grid gap-3 sm:grid-cols-2">
                    {product.features.slice(0, 8).map((feature, idx) => (
                        <div key={idx} className="flex items-start gap-2">
                            <PiCheckCircleFill className="mt-0.5 size-5 shrink-0 text-emerald-600" />
                            <span className="text-sm text-slate-700">{feature}</span>
                        </div>
                    ))}
                    {product.features.length > 8 && (
                        <div className="text-sm italic text-slate-400">
                            +{product.features.length - 8} more features
                        </div>
                    )}
                </div>

                {/* Action Buttons */}
                <div className="flex flex-wrap gap-3">
                    <Button asChild className="bg-emerald-600 hover:bg-emerald-700">
                        <Link href="/contact">Request Quote</Link>
                    </Button>
                    {product.pdf && (
                        <Button variant="outline" asChild>
                            <a href={product.pdf} target="_blank" rel="noopener noreferrer">
                                <PiDownloadSimpleBold className="mr-2 size-4" />
                                Download Brochure
                            </a>
                        </Button>
                    )}
                </div>
            </div>
        </motion.div>
    );
}

export default function AccessControlPage(): JSX.Element {
    const [selectedCategory, setSelectedCategory] = useState<typeof CATEGORIES[number]>('All');

    const filteredProducts = selectedCategory === 'All'
        ? ACCESS_CONTROL_PRODUCTS
        : ACCESS_CONTROL_PRODUCTS.filter(p => p.category === selectedCategory);

    return (
        <main className="min-h-screen bg-slate-50">
            {/* Hero Section */}
            <section className="relative overflow-hidden bg-gradient-to-br from-slate-900 via-emerald-900 to-slate-900 py-24 text-white">
                {/* Background Image */}
                <div className="absolute inset-0">
                    <Image
                        src="/images/slider/hero_office_refined.png"
                        alt="Access Control Systems"
                        fill
                        className="object-cover opacity-20"
                        priority
                    />
                    {/* Gradient Overlay */}
                    <div className="absolute inset-0 bg-gradient-to-br from-slate-900/95 via-emerald-900/90 to-slate-900/95"></div>
                </div>

                {/* Geometric Grid Pattern */}
                <div className="absolute inset-0 opacity-10">
                    <div
                        className="size-full"
                        style={{
                            backgroundImage: `
                                linear-gradient(rgba(16, 185, 129, 0.3) 1px, transparent 1px),
                                linear-gradient(90deg, rgba(16, 185, 129, 0.3) 1px, transparent 1px)
                            `,
                            backgroundSize: '60px 60px'
                        }}
                    ></div>
                </div>

                {/* Animated Background Blurs */}
                <div className="absolute inset-0 opacity-20">
                    <div className="absolute left-1/4 top-1/4 size-96 animate-pulse rounded-full bg-emerald-500 blur-3xl"></div>
                    <div className="absolute bottom-1/4 right-1/4 size-96 animate-pulse rounded-full bg-teal-500 blur-3xl" style={{ animationDelay: '1s' }}></div>
                    <div className="absolute left-1/2 top-1/2 size-64 animate-pulse rounded-full bg-green-500 blur-3xl" style={{ animationDelay: '2s' }}></div>
                </div>

                {/* Diagonal Lines Accent */}
                <div className="absolute inset-0 opacity-5">
                    <div className="absolute left-0 top-0 h-full w-1 bg-gradient-to-b from-transparent via-emerald-400 to-transparent"></div>
                    <div className="absolute right-0 top-0 h-full w-1 bg-gradient-to-b from-transparent via-teal-400 to-transparent"></div>
                    <div className="absolute left-1/4 top-0 h-full w-px bg-gradient-to-b from-transparent via-emerald-300 to-transparent"></div>
                    <div className="absolute right-1/4 top-0 h-full w-px bg-gradient-to-b from-transparent via-teal-300 to-transparent"></div>
                </div>

                <div className="container relative mx-auto max-w-7xl px-6">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.8 }}
                        className="mx-auto max-w-4xl text-center"
                    >
                        <span className="mb-4 inline-block rounded-full bg-emerald-500/20 px-4 py-1.5 text-sm font-bold uppercase tracking-wider text-emerald-300 ring-1 ring-emerald-400/30 backdrop-blur-sm">
                            CDVI Security Solutions
                        </span>
                        <h1 className="mb-6 text-4xl font-bold leading-tight md:text-5xl lg:text-6xl">
                            Access Control & Security Systems
                        </h1>
                        <p className="mb-8 text-xl text-slate-300">
                            Award-winning proximity card readers and biometric systems for complete access control.
                        </p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button asChild size="lg" className="bg-emerald-600 hover:bg-emerald-700">
                                <Link href="/contact">Get Started</Link>
                            </Button>
                            <Button asChild size="lg" variant="outline" className="border-white/20 bg-white/10 text-white hover:bg-white/20">
                                <a href="tel:604-872-6500">
                                    <PiPhoneCallDuotone className="mr-2 size-5" />
                                    604-872-6500
                                </a>
                            </Button>
                        </div>
                    </motion.div>
                </div>
            </section>

            {/* Category Filter */}
            <section className="sticky top-0 z-10 border-b border-slate-200 bg-white/95 backdrop-blur-sm">
                <div className="container mx-auto max-w-7xl px-6 py-4">
                    <div className="flex flex-wrap justify-center gap-2">
                        {CATEGORIES.map((category) => (
                            <button
                                key={category}
                                onClick={() => setSelectedCategory(category)}
                                className={`rounded-full px-4 py-2 text-sm font-medium transition-all ${selectedCategory === category
                                        ? 'bg-emerald-600 text-white shadow-lg'
                                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                                    }`}
                            >
                                {category}
                            </button>
                        ))}
                    </div>
                </div>
            </section>

            {/* Product Showcase Catalog - Premium Design */}
            <section className="relative overflow-hidden bg-gradient-to-br from-slate-900 via-emerald-900 to-slate-900 py-20">
                {/* Animated Background Elements */}
                <div className="absolute inset-0 opacity-20">
                    <div className="absolute left-1/4 top-0 size-96 animate-pulse rounded-full bg-emerald-500 blur-3xl"></div>
                    <div className="absolute bottom-0 right-1/4 size-96 animate-pulse rounded-full bg-teal-500 blur-3xl" style={{ animationDelay: '1s' }}></div>
                    <div className="absolute left-1/2 top-1/2 size-64 animate-pulse rounded-full bg-green-500 blur-3xl" style={{ animationDelay: '2s' }}></div>
                </div>

                {/* Grid Pattern Overlay */}
                <div className="absolute inset-0 opacity-10">
                    <div
                        className="size-full"
                        style={{
                            backgroundImage: `
                                linear-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px),
                                linear-gradient(90deg, rgba(255, 255, 255, 0.1) 1px, transparent 1px)
                            `,
                            backgroundSize: '50px 50px'
                        }}
                    ></div>
                </div>

                <div className="container relative mx-auto max-w-7xl px-6">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                        className="mb-12 text-center"
                    >
                        <div className="mb-4 inline-block rounded-full bg-white/10 px-4 py-1.5 ring-1 ring-white/20 backdrop-blur-sm">
                            <span className="text-sm font-bold uppercase tracking-wider text-emerald-300">
                                {filteredProducts.length} Products Available
                            </span>
                        </div>
                        <h2 className="mb-4 bg-gradient-to-r from-white via-emerald-100 to-white bg-clip-text text-4xl font-bold text-transparent">
                            Product Catalog
                        </h2>
                        <p className="text-lg text-slate-300">
                            Click any product to view full specifications and details
                        </p>
                    </motion.div>

                    <div className="grid gap-6 sm:grid-cols-2 md:grid-cols-3">
                        {filteredProducts.map((product, index) => (
                            <motion.button
                                key={product.id}
                                initial={{ opacity: 0, y: 20 }}
                                whileInView={{ opacity: 1, y: 0 }}
                                viewport={{ once: true }}
                                transition={{ delay: index * 0.1, duration: 0.4 }}
                                whileHover={{ y: -8, scale: 1.02 }}
                                onClick={() => {
                                    const element = document.getElementById(product.id);
                                    if (element) {
                                        element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                    }
                                }}
                                className="group relative overflow-hidden rounded-2xl border border-white/20 bg-white/95 p-6 text-left backdrop-blur-md transition-all hover:border-emerald-400 hover:bg-white hover:shadow-2xl hover:shadow-emerald-500/30"
                            >
                                {/* Gradient Glow on Hover */}
                                <div className="absolute -inset-1 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 opacity-0 blur transition-opacity duration-500 group-hover:opacity-20"></div>

                                {/* Content */}
                                <div className="relative">
                                    {/* Category Badge */}
                                    <div className="mb-4">
                                        <span className="inline-block rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 px-3 py-1 text-xs font-bold text-white shadow-lg">
                                            {product.category}
                                        </span>
                                    </div>

                                    {/* Product Image */}
                                    <div className="relative mb-4 flex h-32 items-center justify-center overflow-hidden rounded-xl bg-slate-50 p-4 shadow-inner">
                                        <Image
                                            src={product.image}
                                            alt={product.name}
                                            width={140}
                                            height={140}
                                            className="h-full w-auto object-contain transition-transform duration-500 group-hover:scale-110"
                                        />
                                        {/* Image Shine Effect */}
                                        <div className="absolute inset-0 bg-gradient-to-tr from-transparent via-white/40 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                                    </div>

                                    {/* Product Name */}
                                    <h3 className="mb-2 text-base font-bold text-slate-900 transition-colors group-hover:text-emerald-600">
                                        {product.name}
                                    </h3>

                                    {/* Feature Count */}
                                    <p className="text-xs text-slate-600">
                                        {product.features.length} features
                                    </p>

                                    {/* Hover Arrow Indicator */}
                                    <div className="absolute bottom-4 right-4 flex size-8 items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 opacity-0 shadow-lg transition-all duration-300 group-hover:opacity-100">
                                        <svg className="size-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>

                                    {/* Corner Accent */}
                                    <div className="absolute -right-8 -top-8 size-24 rounded-full bg-gradient-to-br from-emerald-500/10 to-teal-500/10 blur-2xl transition-all duration-500 group-hover:scale-150"></div>
                                </div>
                            </motion.button>
                        ))}
                    </div>

                    {/* Bottom Decorative Line */}
                    <motion.div
                        initial={{ scaleX: 0 }}
                        whileInView={{ scaleX: 1 }}
                        viewport={{ once: true }}
                        transition={{ delay: 0.5, duration: 0.8 }}
                        className="mx-auto mt-16 h-1 w-64 rounded-full bg-gradient-to-r from-emerald-500 via-teal-500 to-green-500"
                    ></motion.div>
                </div>
            </section>

            {/* Products Section */}
            <section className="py-16">
                <div className="container mx-auto max-w-7xl px-6">
                    {filteredProducts.length === 0 ? (
                        <div className="py-20 text-center">
                            <p className="text-lg text-slate-600">No products found in this category.</p>
                        </div>
                    ) : (
                        <div className="space-y-8">
                            {filteredProducts.map((product, index) => (
                                <div key={product.id} id={product.id}>
                                    <ProductCard product={product} index={index} />
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </section>

            {/* Final CTA */}
            <section className="bg-slate-900 py-20">
                <div className="container mx-auto max-w-4xl px-6 text-center">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                    >
                        <h2 className="mb-4 text-3xl font-bold text-white lg:text-4xl">
                            Secure Your Facility with Professional Access Control
                        </h2>
                        <p className="mb-8 text-lg text-slate-300">
                            Our security experts will design and install the perfect access control system for your needs.
                        </p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button asChild size="lg" className="bg-emerald-600 hover:bg-emerald-700">
                                <Link href="/contact">Request Free Consultation</Link>
                            </Button>
                            <Button asChild size="lg" variant="outline" className="border-white/20 bg-white/10 text-white hover:bg-white/20">
                                <a href="tel:604-872-6500">
                                    <PiPhoneCallDuotone className="mr-2 size-5" />
                                    Call: 604-872-6500
                                </a>
                            </Button>
                        </div>
                    </motion.div>
                </div>
            </section>
        </main>
    );
}
