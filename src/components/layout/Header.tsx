'use client'

import Link from 'next/link'
import Image from 'next/image'
import { useState, useEffect } from 'react'
import { Phone, Menu, X, Mail } from 'lucide-react'
import {
    PiCloudArrowUpDuotone,
    PiHardDrivesDuotone,
    PiPhoneDuotone,
    PiShieldCheckDuotone,
    PiVideoCameraDuotone,
    PiNetworkDuotone,
    PiChatsDuotone,
    PiIdentificationCardDuotone,
    PiSirenDuotone,
    PiPlugsConnectedDuotone,
    PiHeadsetDuotone,
} from 'react-icons/pi'
import { COMPANY_INFO } from '@/lib/constants'
import { MegaDropdown } from './MegaDropdown'

export function Header(): JSX.Element {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false)
    const [isScrolled, setIsScrolled] = useState(false)

    // Detect scroll for animations
    useEffect(() => {
        const handleScroll = (): void => {
            setIsScrolled(window.scrollY > 20)
        }

        window.addEventListener('scroll', handleScroll)
        return () => window.removeEventListener('scroll', handleScroll)
    }, [])

    const SERVICE_ITEMS = [
        { title: 'Unified Messaging', description: 'Voicemail to Email integration.', href: '/services/unified-messaging', icon: PiChatsDuotone, color: '' },
        { title: 'Card Access', description: 'Secure entry management.', href: '/services/card-access', icon: PiIdentificationCardDuotone, color: '' },
        { title: 'Security Alarms', description: '24/7 commercial monitoring.', href: '/services/security-alarm', icon: PiSirenDuotone, color: '' },
        { title: 'Data Cabling', description: 'Cat5e/Cat6 & Fiber optics.', href: '/services/data-cabling', icon: PiPlugsConnectedDuotone, color: '' },
        { title: 'Video Surveillance', description: 'Installation & maintenance.', href: '/services/video-surveillance', icon: PiVideoCameraDuotone, color: '' },
        { title: 'Remote Support', description: 'Technical assistance.', href: '/customer-care', icon: PiHeadsetDuotone, color: '' },
    ]

    const linkClass = "relative px-4 py-2 text-sm font-semibold text-slate-700 transition-all duration-300 hover:text-[#0096c9] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-0 after:bg-gradient-to-r after:from-[#0096c9] after:to-blue-500 after:transition-all after:duration-300 hover:after:w-full"

    return (
        <header className={`sticky top-0 z-50 w-full bg-white/95 font-sans backdrop-blur-xl transition-all duration-500 ${isScrolled ? 'shadow-2xl' : 'shadow-md'
            }`}>
            {/* Single Clean Navigation Bar */}
            <div className="border-b border-slate-200/60">
                <div className="container mx-auto flex max-w-7xl items-center justify-between gap-8 px-6 py-4">
                    {/* Logo */}
                    <Link href="/" className="group flex items-center transition-transform duration-300 hover:scale-105">
                        <Image
                            src="/images/logo.jpg"
                            alt="Ansatel Communications Inc."
                            width={160}
                            height={40}
                            className="h-10 w-auto mix-blend-multiply transition-all duration-300 group-hover:brightness-110"
                        />
                    </Link>

                    {/* Desktop Navigation */}
                    <nav className="hidden items-center gap-1 lg:flex">
                        <Link href="/" className={linkClass}>
                            Home
                        </Link>

                        <MegaDropdown
                            label="Products"
                            items={[
                                { title: 'Cloud VoIP', description: 'Modern cloud solution.', href: '/products/voip-cloud', icon: PiCloudArrowUpDuotone, color: '' },
                                { title: 'NEC PBX', description: 'Robust on-premise.', href: '/products/pbx-systems', icon: PiHardDrivesDuotone, color: '' },
                                { title: 'Panasonic', description: 'Legacy support.', href: '/products/panasonic', icon: PiPhoneDuotone, color: '' },
                                { title: 'Yealink', description: 'SIP endpoints.', href: '/products/yealink', icon: PiPhoneDuotone, color: '' },
                                { title: 'Polycom', description: 'Voice & Video.', href: '/products/polycom', icon: PiPhoneDuotone, color: '' },
                                { title: 'Conference', description: 'Meeting room audio.', href: '/products/conference', icon: PiChatsDuotone, color: '' },
                                { title: 'Nurse Call', description: 'Healthcare systems.', href: '/products/nurse-call', icon: PiSirenDuotone, color: '' },
                                { title: 'Accessories', description: 'Headsets & more.', href: '/products/accessories', icon: PiHeadsetDuotone, color: '' },
                                { title: 'Networking', description: 'WiFi & Cabling.', href: '/products/networking', icon: PiNetworkDuotone, color: '' },
                                { title: 'Security & Access', description: 'Smart door control & alarms.', href: '/services/security-alarm', icon: PiShieldCheckDuotone, color: '' },
                                { title: 'CCTV Surveillance', description: 'AI-powered video monitoring.', href: '/services/video-surveillance', icon: PiVideoCameraDuotone, color: '' },
                            ]}
                            triggerClass={linkClass}
                            featured={{
                                title: "Cloud VoIP",
                                description: "Upgrade to the future.",
                                image: "/images/generated/modern_voip_desk.png",
                                href: "/products/voip-cloud"
                            }}
                        />

                        <MegaDropdown
                            label="Services"
                            items={SERVICE_ITEMS}
                            triggerClass={linkClass}
                        />

                        <MegaDropdown
                            label="Resources"
                            items={[
                                { title: 'Video Library', description: 'Demos & Tutorials.', href: '/videos', icon: PiVideoCameraDuotone, color: '' },
                                { title: 'Customer Care', description: 'Support & Hours.', href: '/customer-care', icon: PiHeadsetDuotone, color: '' },
                                { title: 'FAQ', description: 'Common questions.', href: '/faq', icon: PiChatsDuotone, color: '' },
                                { title: 'Terms', description: 'Legal information.', href: '/terms', icon: PiShieldCheckDuotone, color: '' },
                            ]}
                            triggerClass={linkClass}
                        />

                        <Link href="/about" className={linkClass}>
                            About
                        </Link>

                        <Link href="/contact" className={linkClass}>
                            Contact
                        </Link>
                    </nav>

                    {/* Contact Actions */}
                    <div className="hidden items-center gap-3 lg:flex">
                        {/* Email */}
                        <a
                            href={`mailto:${COMPANY_INFO.email}`}
                            className="group flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-all hover:border-[#0096c9] hover:bg-slate-50 hover:text-[#0096c9]"
                        >
                            <Mail className="size-4 transition-transform group-hover:scale-110" />
                            <span className="hidden xl:inline">Email Us</span>
                        </a>

                        {/* Phone - Premium Button */}
                        <a
                            href={`tel:${COMPANY_INFO.phoneRaw}`}
                            className="group relative flex items-center gap-2.5 overflow-hidden rounded-lg bg-gradient-to-r from-[#0096c9] to-blue-600 px-5 py-2.5 shadow-lg shadow-[#0096c9]/25 transition-all duration-300 hover:scale-105 hover:shadow-xl hover:shadow-[#0096c9]/40"
                        >
                            {/* Shine effect */}
                            <div className="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent transition-transform duration-700 group-hover:translate-x-full"></div>

                            <Phone className="relative size-4 text-white transition-transform group-hover:rotate-12" />
                            <span className="relative text-sm font-bold text-white">
                                {COMPANY_INFO.phone}
                            </span>
                        </a>
                    </div>

                    {/* Mobile Menu Button */}
                    <button
                        className="text-slate-900 lg:hidden"
                        onClick={() => setMobileMenuOpen(true)}
                    >
                        <Menu className="size-6" />
                    </button>
                </div>
            </div>

            {/* Mobile Menu Overlay */}
            {mobileMenuOpen && (
                <div className="fixed inset-0 z-50 bg-slate-900/95 backdrop-blur-xl lg:hidden">
                    <div className="flex items-center justify-end p-6">
                        <button onClick={() => setMobileMenuOpen(false)} className="text-white">
                            <X className="size-8" />
                        </button>
                    </div>
                    <div className="flex flex-col items-center gap-8 p-8 text-xl font-bold text-white">
                        <Link href="/" onClick={() => setMobileMenuOpen(false)}>Home</Link>
                        <Link href="/products/voip-cloud" onClick={() => setMobileMenuOpen(false)}>Products</Link>
                        <Link href="/services" onClick={() => setMobileMenuOpen(false)}>Services</Link>
                        <Link href="/about" onClick={() => setMobileMenuOpen(false)}>About</Link>
                        <Link href="/contact" onClick={() => setMobileMenuOpen(false)}>Contact</Link>
                        <a href={`tel:${COMPANY_INFO.phoneRaw}`} className="flex items-center gap-2 rounded-lg bg-[#0096c9] px-6 py-3">
                            <Phone className="size-5" />
                            {COMPANY_INFO.phone}
                        </a>
                    </div>
                </div>
            )}
        </header>
    )
}
