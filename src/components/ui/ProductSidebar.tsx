'use client';

import React from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { motion } from 'framer-motion';
import {
    PiCloudArrowUpDuotone,
    PiHardDrivesDuotone,
    PiPhoneDuotone,
    PiShieldCheckDuotone,
    PiVideoCameraDuotone,
    PiNetworkDuotone,
    PiChatsDuotone,
    PiSirenDuotone,
    PiPlugsConnectedDuotone,
    PiHeadsetDuotone,
    PiCaretRightBold
} from 'react-icons/pi';

const LINKS = [
    {
        category: "Core Solutions", items: [
            { title: 'Cloud VoIP', href: '/products/voip-cloud', icon: PiCloudArrowUpDuotone },
            { title: 'NEC PBX', href: '/products/pbx-systems', icon: PiHardDrivesDuotone },
            { title: 'Panasonic', href: '/products/panasonic', icon: PiPhoneDuotone },
        ]
    },
    {
        category: "Endpoints", items: [
            { title: 'Yealink', href: '/products/yealink', icon: PiPhoneDuotone },
            { title: 'Polycom', href: '/products/polycom', icon: PiPhoneDuotone },
            { title: 'Conference', href: '/products/conference', icon: PiChatsDuotone },
            { title: 'Accessories', href: '/products/accessories', icon: PiHeadsetDuotone },
        ]
    },
    {
        category: "Infrastructure", items: [
            { title: 'Networking', href: '/products/networking', icon: PiNetworkDuotone },
            { title: 'Nurse Call', href: '/products/nurse-call', icon: PiSirenDuotone },
        ]
    },
    {
        category: "Services", items: [
            { title: 'Security & Access', href: '/services/security-alarm', icon: PiShieldCheckDuotone },
            { title: 'CCTV Surveillance', href: '/services/video-surveillance', icon: PiVideoCameraDuotone },
            { title: 'Data Cabling', href: '/services/data-cabling', icon: PiPlugsConnectedDuotone },
        ]
    }
];

export function ProductSidebar() {
    const pathname = usePathname();

    return (
        <aside className="w-full">
            {/* Mobile: TBD - For now hidden on small, use main menu? User asked for sidebar. 
                Let's make a horizontal scroll for mobile? */}
            <div className="no-scrollbar mb-8 flex snap-x gap-4 overflow-x-auto pb-4 lg:hidden">
                {LINKS.flatMap(cat => cat.items).map((link, i) => {
                    const isActive = pathname === link.href;
                    return (
                        <Link
                            key={i}
                            href={link.href}
                            className={`flex shrink-0 snap-start items-center gap-2 whitespace-nowrap rounded-full border px-4 py-2 text-sm font-bold transition-all ${isActive ? 'border-[#0096c9] bg-[#0096c9] text-white' : 'border-slate-200 bg-white text-slate-600'}`}
                        >
                            <link.icon className="size-4" />
                            {link.title}
                        </Link>
                    )
                })}
            </div>

            {/* Desktop Sidebar */}
            <div className="sticky top-24 hidden space-y-8 rounded-2xl border border-white/20 bg-white/50 p-6 shadow-xl ring-1 ring-slate-900/5 backdrop-blur-xl lg:block">
                <div className="text-xs font-bold uppercase tracking-widest text-[#0096c9]">
                    Quick Navigation
                </div>

                {LINKS.map((section, idx) => (
                    <div key={idx} className="space-y-3">
                        <h4 className="pl-2 text-xs font-bold uppercase tracking-wider text-slate-400">{section.category}</h4>
                        <ul className="space-y-1">
                            {section.items.map((link, i) => {
                                const isActive = pathname === link.href;
                                return (
                                    <li key={i}>
                                        <Link
                                            href={link.href}
                                            className={`group flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition-all ${isActive ? 'bg-blue-50 text-[#0096c9] shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900 hover:shadow-sm'}`}
                                        >
                                            <div className="flex items-center gap-3">
                                                <link.icon className={`size-5 transition-colors ${isActive ? 'text-[#0096c9]' : 'text-slate-400 group-hover:text-[#0096c9]'}`} />
                                                <span>{link.title}</span>
                                            </div>
                                            {isActive && (
                                                <motion.div layoutId="active-nav" className="text-[#0096c9]">
                                                    <PiCaretRightBold />
                                                </motion.div>
                                            )}
                                        </Link>
                                    </li>
                                );
                            })}
                        </ul>
                    </div>
                ))}

                {/* Promo Card in Sidebar */}
                <div className="mt-8 overflow-hidden rounded-xl bg-gradient-to-br from-[#0096c9] to-blue-600 p-5 text-white shadow-lg">
                    <h4 className="mb-2 text-lg font-bold">Need Help?</h4>
                    <p className="mb-4 text-xs text-blue-100">Our experts can help you design the perfect solution.</p>
                    <Link href="/contact" className="block w-full rounded-lg bg-white py-2 text-center text-xs font-bold text-[#0096c9] transition-colors hover:bg-blue-50">
                        Contact Us
                    </Link>
                </div>
            </div>
        </aside>
    );
}
