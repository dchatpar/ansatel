'use client'

import Link from 'next/link'
import { COMPANY_INFO } from '@/lib/constants'
import { PiFacebookLogoDuotone, PiLinkedinLogoDuotone, PiTwitterLogoDuotone, PiInstagramLogoDuotone, PiPhoneDuotone, PiEnvelopeDuotone, PiMapPinDuotone } from 'react-icons/pi'

export function Footer(): JSX.Element {
    const currentYear = new Date().getFullYear()

    return (
        <footer className="bg-slate-950 pt-20 text-slate-400">
            <div className="container mx-auto grid max-w-7xl grid-cols-1 gap-12 px-6 pb-12 md:grid-cols-2 lg:grid-cols-4">
                {/* Brand & Info */}
                <div className="flex flex-col gap-6">
                    <Link href="/" className="flex items-center gap-2 text-2xl font-bold text-white">
                        <span className="text-[#0096c9]">Ansatel</span>
                    </Link>
                    <p className="text-sm leading-relaxed">
                        Leading provider of business communication solutions in Vancouver since 1983.
                        Empowering connections with cutting-edge technology.
                    </p>
                    <div className="flex gap-4">
                        <a href={COMPANY_INFO.social.linkedin} target="_blank" rel="noopener noreferrer" className="text-slate-400 transition-colors hover:text-white"><PiLinkedinLogoDuotone className="size-6" /></a>
                        <a href={COMPANY_INFO.social.facebook} target="_blank" rel="noopener noreferrer" className="text-slate-400 transition-colors hover:text-white"><PiFacebookLogoDuotone className="size-6" /></a>
                        <a href={COMPANY_INFO.social.twitter} target="_blank" rel="noopener noreferrer" className="text-slate-400 transition-colors hover:text-white"><PiTwitterLogoDuotone className="size-6" /></a>
                        <a href={COMPANY_INFO.social.instagram} target="_blank" rel="noopener noreferrer" className="text-slate-400 transition-colors hover:text-white"><PiInstagramLogoDuotone className="size-6" /></a>
                    </div>
                </div>

                {/* Solutions */}
                <div className="flex flex-col gap-4">
                    <h4 className="text-lg font-bold text-white">Solutions</h4>
                    <ul className="flex flex-col gap-2 text-sm">
                        <li><Link href="/products/voip-cloud" className="transition-colors hover:text-[#0096c9]">Cloud VoIP</Link></li>
                        <li><Link href="/products/pbx-systems" className="transition-colors hover:text-[#0096c9]">On-Premise PBX</Link></li>
                        <li><Link href="/products/security" className="transition-colors hover:text-[#0096c9]">Security & Access</Link></li>
                        <li><Link href="/products/cctv" className="transition-colors hover:text-[#0096c9]">Video Surveillance</Link></li>
                        <li><Link href="/products/networking" className="transition-colors hover:text-[#0096c9]">Network Infrastructure</Link></li>
                    </ul>
                </div>

                {/* Services */}
                <div className="flex flex-col gap-4">
                    <h4 className="text-lg font-bold text-white">Services</h4>
                    <ul className="flex flex-col gap-2 text-sm">
                        <li><Link href="/services/unified-messaging" className="transition-colors hover:text-[#0096c9]">Unified Messaging</Link></li>
                        <li><Link href="/services/card-access" className="transition-colors hover:text-[#0096c9]">Card Access Control</Link></li>
                        <li><Link href="/services/security-alarm" className="transition-colors hover:text-[#0096c9]">Security Alarms</Link></li>
                        <li><Link href="/services/data-cabling" className="transition-colors hover:text-[#0096c9]">Data Cabling</Link></li>
                        <li><Link href="/customer-care" className="transition-colors hover:text-[#0096c9]">Customer Care</Link></li>
                    </ul>
                </div>

                {/* Contact */}
                <div className="flex flex-col gap-6">
                    <h4 className="text-lg font-bold text-white">Contact Us</h4>
                    <ul className="flex flex-col gap-4 text-sm">
                        <li className="flex items-start gap-3">
                            <PiMapPinDuotone className="mt-1 size-5 shrink-0 text-[#0096c9]" />
                            <span>{COMPANY_INFO.address.full}</span>
                        </li>
                        <li className="flex items-center gap-3">
                            <PiPhoneDuotone className="size-5 shrink-0 text-[#0096c9]" />
                            <a href={`tel:${COMPANY_INFO.phoneRaw}`} className="hover:text-white">{COMPANY_INFO.phone}</a>
                        </li>
                        <li className="flex items-center gap-3">
                            <PiEnvelopeDuotone className="size-5 shrink-0 text-[#0096c9]" />
                            <a href={`mailto:${COMPANY_INFO.email}`} className="hover:text-white">{COMPANY_INFO.email}</a>
                        </li>
                    </ul>
                </div>
            </div>

            {/* Bottom Bar */}
            <div className="border-t border-slate-900 bg-slate-950 py-6 text-center text-xs text-slate-600">
                <div className="container mx-auto flex flex-col items-center justify-between gap-4 px-6 md:flex-row">
                    <p>&copy; {currentYear} Ansatel Communications Inc. All rights reserved.</p>
                    <div className="flex gap-6">
                        <Link href="/privacy" className="hover:text-slate-400">Privacy Policy</Link>
                        <Link href="/terms" className="hover:text-slate-400">Terms of Service</Link>
                    </div>
                </div>
            </div>
        </footer>
    )
}
