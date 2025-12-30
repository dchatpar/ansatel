'use client';

import React from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { cn } from '@/lib/utils';
import {
    PiCloudSunDuotone,
    PiPhoneCallDuotone,
    PiVideoCameraDuotone,
    PiLockKeyDuotone,
    PiSirenDuotone,
    PiNetworkDuotone,
    PiHeadsetDuotone,
    PiUsersThreeDuotone,
    PiHeartbeatDuotone,
    PiPackageDuotone,
    PiSquaresFourDuotone,
    PiCaretRightBold
} from 'react-icons/pi';

interface SidebarItem {
    title: string;
    href: string;
    icon: React.ElementType;
}

const SIDEBAR_ITEMS: SidebarItem[] = [
    { title: 'VOIP & Cloud Phone Systems', href: '/products/voip-cloud', icon: PiCloudSunDuotone },
    { title: 'In-House PBX Systems', href: '/products/pbx-systems', icon: PiPhoneCallDuotone },
    { title: 'Panasonic Systems', href: '/products/panasonic', icon: PiPackageDuotone },
    { title: 'CCTV & Surveillance', href: '/products/cctv', icon: PiVideoCameraDuotone },
    { title: 'Access Control Systems', href: '/products/access-control', icon: PiLockKeyDuotone },
    { title: 'Security Alarm Systems', href: '/products/security-alarm', icon: PiSirenDuotone },
    { title: 'Network & Data Cabling', href: '/products/networking', icon: PiNetworkDuotone },
    { title: 'Accessories & Headsets', href: '/products/accessories', icon: PiHeadsetDuotone },
    { title: 'Conference Phones', href: '/products/conference', icon: PiUsersThreeDuotone },
    { title: 'Nurse Call Systems', href: '/products/nurse-call', icon: PiHeartbeatDuotone },
    { title: 'Yealink Products', href: '/products/yealink', icon: PiSquaresFourDuotone },
    // { title: 'Polycom Products', href: '/products/polycom', icon: PiSquaresFourDuotone },
];

export function ProductSidebar(): JSX.Element {
    const pathname = usePathname();

    return (
        <nav className="w-full shrink-0 lg:w-80">
            <div className="sticky top-24 rounded-2xl bg-white p-6 shadow-lg ring-1 ring-slate-100">
                <h3 className="mb-6 px-2 text-sm font-bold uppercase tracking-wider text-slate-400">
                    Product Categories
                </h3>
                <ul className="flex flex-col gap-2">
                    {SIDEBAR_ITEMS.map((item) => {
                        const isActive = pathname === item.href;
                        const Icon = item.icon;

                        return (
                            <li key={item.href}>
                                <Link
                                    href={item.href}
                                    className={cn(
                                        "group flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200",
                                        isActive
                                            ? "bg-[#0096c9] text-white shadow-md shadow-blue-500/20"
                                            : "text-slate-600 hover:bg-slate-50 hover:text-[#0096c9]"
                                    )}
                                >
                                    <div className="flex items-center gap-3">
                                        <Icon className={cn("size-5", isActive ? "text-white" : "text-slate-400 group-hover:text-[#0096c9]")} />
                                        <span>{item.title}</span>
                                    </div>
                                    {isActive && <PiCaretRightBold className="size-4 animate-in slide-in-from-left-1" />}
                                </Link>
                            </li>
                        );
                    })}
                </ul>

                {/* Quick Contact Box */}
                <div className="mt-8 rounded-xl bg-slate-900 p-6 text-center text-white">
                    <h4 className="mb-2 text-lg font-bold">Need Help?</h4>
                    <p className="mb-4 text-sm text-slate-300">
                        Our experts can help you find the perfect solution.
                    </p>
                    <Link
                        href="/contact"
                        className="inline-block w-full rounded-lg bg-white py-2.5 text-sm font-bold text-slate-900 transition-colors hover:bg-slate-100"
                    >
                        Contact Us
                    </Link>
                </div>
            </div>
        </nav>
    );
}
