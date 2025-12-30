'use client';

import { useState } from 'react';
import Image from 'next/image';
import { motion, AnimatePresence } from 'framer-motion';
import { Check, ArrowRight } from 'lucide-react';
import Link from 'next/link';

interface TabItem {
    id: string;
    title: string;
    subtitle: string;
    description: string;
    features: string[];
    image: string;
    href: string;
    stats: { value: string; label: string }[];
}

interface TabsFeaturesProps {
    items: TabItem[];
}

export function TabsFeatures({ items }: TabsFeaturesProps): JSX.Element {
    const [activeTab, setActiveTab] = useState(0);

    return (
        <div className="w-full py-12">
            {/* Tabs Navigation */}
            <div className="mb-12 flex flex-wrap justify-center gap-2 px-4 lg:mb-16">
                {items.map((item, index) => (
                    <button
                        key={item.id}
                        onClick={() => setActiveTab(index)}
                        className={`rounded-full px-6 py-3 text-sm font-bold transition-all duration-300 ${activeTab === index
                            ? 'bg-[#0096c9] text-white shadow-lg shadow-[#0096c9]/25 ring-2 ring-[#0096c9] ring-offset-2'
                            : 'bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                            }`}
                    >
                        {item.title}
                    </button>
                ))}
            </div>

            {/* Content Display */}
            <div className="relative mx-auto min-h-[600px] max-w-7xl overflow-hidden rounded-3xl bg-white shadow-2xl">
                <AnimatePresence mode="wait">
                    <motion.div
                        key={activeTab}
                        initial={{ opacity: 0, x: 20 }}
                        animate={{ opacity: 1, x: 0 }}
                        exit={{ opacity: 0, x: -20 }}
                        transition={{ duration: 0.3 }}
                        className="flex flex-col lg:flex-row"
                    >
                        {/* Left Content */}
                        <div className="flex flex-col justify-center p-8 lg:w-1/2 lg:p-16">
                            <div className="mb-4 inline-block w-fit rounded-lg bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#0096c9]">
                                {items[activeTab].subtitle}
                            </div>
                            <h3 className="mb-6 text-3xl font-bold text-slate-900 lg:text-4xl">
                                {items[activeTab].title}
                            </h3>
                            <p className="mb-8 text-lg leading-relaxed text-slate-600">
                                {items[activeTab].description}
                            </p>

                            <div className="mb-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {items[activeTab].features.map((feature, idx) => (
                                    <div key={idx} className="flex items-center gap-2">
                                        <div className="flex size-5 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">
                                            <Check className="size-3" />
                                        </div>
                                        <span className="text-sm font-medium text-slate-700">{feature}</span>
                                    </div>
                                ))}
                            </div>

                            <div className="mb-10 flex gap-6 border-y border-slate-100 py-6">
                                {items[activeTab].stats.map((stat, idx) => (
                                    <div key={idx}>
                                        <div className="text-2xl font-bold text-[#0096c9]">{stat.value}</div>
                                        <div className="text-xs font-semibold uppercase text-slate-400">{stat.label}</div>
                                    </div>
                                ))}
                            </div>

                            <div>
                                <Link
                                    href={items[activeTab].href}
                                    className="group inline-flex items-center gap-2 text-lg font-bold text-[#0096c9] transition-colors hover:text-[#0078a1]"
                                >
                                    Explore Solution
                                    <ArrowRight className="size-5 transition-transform group-hover:translate-x-1" />
                                </Link>
                            </div>
                        </div>

                        {/* Right Image */}
                        <div className="relative min-h-[300px] bg-slate-100 lg:min-h-full lg:w-1/2">
                            <Image
                                src={items[activeTab].image}
                                alt={items[activeTab].title}
                                fill
                                className="object-cover"
                            />
                            {/* Gradient Overlay for blending */}
                            <div className="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent lg:bg-gradient-to-l"></div>
                        </div>
                    </motion.div>
                </AnimatePresence>
            </div>
        </div>
    );
}
