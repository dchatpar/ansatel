'use client';

import Link from 'next/link';
import Image from 'next/image';
import { motion, AnimatePresence } from 'framer-motion';
import { ChevronDown } from 'lucide-react';
import { useState } from 'react';

interface MegaMenuItem {
    title: string;
    description: string;
    href: string;
    icon: React.ElementType;
    color: string;
}

interface MegaDropdownProps {
    label: string;
    items: MegaMenuItem[];
    triggerClass?: string;
    featured?: {
        title: string;
        description: string;
        image: string;
        href: string;
    };
}

export function MegaDropdown({ label, items, featured, triggerClass }: MegaDropdownProps): JSX.Element {
    const [isOpen, setIsOpen] = useState(false);

    return (
        <div
            className="group"
            onMouseEnter={() => setIsOpen(true)}
            onMouseLeave={() => setIsOpen(false)}
        >
            <button className={`flex items-center gap-1.5 ${triggerClass || 'px-3 py-2 text-sm font-semibold text-slate-600 transition-colors hover:text-[#0096c9] group-hover:text-[#0096c9]'}`}>
                {label}
                <ChevronDown className={`size-4 transition-transform duration-300 ${isOpen ? 'rotate-180 text-[#0096c9]' : 'opacity-50'}`} />
            </button>

            <AnimatePresence>
                {isOpen && (
                    <motion.div
                        initial={{ opacity: 0, y: 10 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: 10 }}
                        transition={{ duration: 0.2, ease: "easeOut" }}
                        className="absolute left-0 top-full -z-10 w-full border-t border-slate-100 bg-white/95 shadow-xl backdrop-blur-xl"
                    >
                        <div className="container mx-auto max-w-7xl p-8">

                            <div className="relative flex gap-12">
                                {/* Regular Items Grid */}
                                <div className={`grid flex-1 gap-6 ${featured ? 'grid-cols-2' : 'grid-cols-3'}`}>
                                    {items.map((item, idx) => (
                                        <Link
                                            key={idx}
                                            href={item.href}
                                            className="group/item flex items-start gap-4 rounded-xl p-3 transition-all hover:bg-slate-50"
                                        >
                                            <div className="mt-1 flex size-11 shrink-0 items-center justify-center rounded-2xl bg-slate-50 text-[#0096c9] shadow-sm transition-all duration-300 group-hover/item:scale-110 group-hover/item:bg-gradient-to-br group-hover/item:from-[#0096c9] group-hover/item:to-blue-600 group-hover/item:text-white group-hover/item:shadow-lg group-hover/item:shadow-blue-500/30">
                                                <item.icon className="size-6" />
                                            </div>
                                            <div>
                                                <div className="font-bold text-slate-800 transition-colors group-hover/item:text-[#0096c9]">{item.title}</div>
                                                <div className="mt-1 text-xs leading-relaxed text-slate-500">{item.description}</div>
                                            </div>
                                        </Link>
                                    ))}
                                </div>

                                {/* Featured Side Panel (Optional) */}
                                {featured && (
                                    <div className="w-64 shrink-0 rounded-xl bg-slate-100 p-4">
                                        <div className="mb-3 text-xs font-bold uppercase tracking-wider text-slate-500">Featured</div>
                                        <div className="group/card relative overflow-hidden rounded-lg bg-white shadow-sm transition-all hover:shadow-md">
                                            <div className="aspect-video w-full overflow-hidden bg-slate-200">
                                                <Image
                                                    src={featured.image}
                                                    alt={featured.title}
                                                    fill
                                                    className="object-cover transition-transform duration-500 group-hover/card:scale-105"
                                                />
                                            </div>
                                            <div className="p-4">
                                                <h4 className="mb-1 font-bold text-slate-900">{featured.title}</h4>
                                                <p className="mb-3 text-xs text-slate-500">{featured.description}</p>
                                                <span className="text-xs font-bold text-[#0096c9] hover:underline">Learn more →</span>
                                            </div>
                                            <Link href={featured.href} className="absolute inset-0 z-10" />
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>
        </div>
    );
}
