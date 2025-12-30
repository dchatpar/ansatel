'use client'

import React, { useRef } from 'react'
import Link from 'next/link'
import Image from 'next/image'
import { ArrowRight } from 'lucide-react'
import { PiClockDuotone, PiPhoneDuotone, PiHandshakeDuotone, PiMapPinDuotone, PiEnvelopeDuotone } from 'react-icons/pi'
import { COMPANY_INFO } from '@/lib/constants'
import { motion, useScroll, useTransform, useSpring } from 'framer-motion'
import HeroSlider from '@/components/HeroSlider'
import Magnetic from '@/components/ui/Magnetic'
import { TiltCard } from '@/components/ui/TiltCard'
import { BentoGrid } from '@/components/ui/BentoGrid'
import { TabsFeatures } from '@/components/ui/TabsFeatures'
import { PartnerMarquee } from '@/components/ui/PartnerMarquee'
import { CTAStrip } from '@/components/ui/CTAStrip'
import { PromoPopup } from '@/components/ui/PromoPopup'

// Data for Service Tabs (formerly Stacking Cards)
const SERVICES = [
    {
        id: 'cloud-voip',
        title: 'Cloud VoIP Systems',
        subtitle: 'Future-Proof Communication',
        description: 'Empower your remote workforce with our UBConnect C-Series Cloud solution. Seamlessly integrate voice, video, and messaging across all devices.',
        features: [
            'Mobile App Integration',
            'Video Conferencing',
            'Visual Voicemail',
            'CRM Integration',
            'Call Recording',
            'Auto Attendant'
        ],
        image: '/images/generated/modern_voip_desk.png',
        href: '/products/voip-cloud',
        stats: [
            { value: '99.99%', label: 'Uptime' },
            { value: '24/7', label: 'Support' },
            { value: 'HD', label: 'Voice' }
        ]
    },
    {
        id: 'on-premise',
        title: 'On-Premise PBX',
        subtitle: 'Robust Internal Control',
        description: 'Take full control of your communication infrastructure with our industry-leading NEC and Panasonic on-premise systems. Ideal for businesses requiring owned hardware.',
        features: [
            'Total Data Ownership',
            'Hybrid Capabilities',
            'Analog/Digital/IP Support',
            'Paging Integration',
            'DECT Mobility',
            'Secure Conferencing'
        ],
        image: '/images/generated/modern_pbx_system.png',
        href: '/products/pbx-systems',
        stats: [
            { value: '500+', label: 'Installs' },
            { value: '40+', label: 'Years Exp.' },
            { value: 'A+', label: 'Rating' }
        ]
    },
    {
        id: 'access-control',
        title: 'Door Access Systems',
        subtitle: 'Intelligent Security',
        description: 'Advanced access control systems offering face recognition, fingerprint scanning, and real-time monitoring for total facility security.',
        features: [
            'Biometric Access',
            'Web Configuration',
            'Face Recognition',
            'Fingerprint Reader',
            'Scheduled Access',
            'Alarm Integration'
        ],
        image: '/images/generated/biometric_access_control.png',
        href: '/products/security',
        stats: [
            { value: '100%', label: 'Secure' },
            { value: 'AI', label: 'Powered' },
            { value: '24/7', label: 'Monitor' }
        ]
    },
    {
        id: 'surveillance',
        title: 'Camera Systems',
        subtitle: 'Advanced Surveillance',
        description: 'State-of-the-art CCTV and IP camera solutions with AI detection, night vision, and remote viewing capabilities to protect your assets.',
        features: [
            'Property Monitoring',
            'Panoramic Views',
            'Vandal-Resistant',
            'Night Vision',
            'AI Detection',
            'Two-Way Audio'
        ],
        image: '/images/generated/modern_cctv_room.png',
        href: '/products/cctv',
        stats: [
            { value: '4K', label: 'Quality' },
            { value: 'AI', label: 'Detection' },
            { value: 'Cloud', label: 'Storage' }
        ]
    },
    {
        id: 'networking',
        title: 'Network Infrastructure',
        subtitle: 'The Backbone of Business',
        description: 'Structured cabling and network solutions designed to support high-speed data transfer and reliable connectivity for modern enterprises.',
        features: [
            'Cat5e/Cat6/Fiber',
            'Server Room Setup',
            'Cable Management',
            'Network Testing',
            'WiFi Solutions',
            'Patch Panel Install'
        ],
        image: '/images/generated/modern_server_cabling.png',
        href: '/products/networking',
        stats: [
            { value: '10Gb+', label: 'Speed' },
            { value: '100%', label: 'Tested' },
            { value: '20yr', label: 'Warranty' }
        ]
    }
]

// Data for Bento Grid (Why Choose Us) - Updated with Phosphor Icons & Background
const BENTO_ITEMS = [
    {
        title: 'Established 1983',
        description: 'Over 40 years of trusting relationships building Vancouver\'s communication infrastructure.',
        href: '/about',
        icon: PiClockDuotone,
        className: 'md:col-span-2',
        bgImage: ''
    },
    {
        title: '24/7 Support',
        description: 'Emergency service availability around the clock for your peace of mind.',
        href: '/contact',
        icon: PiPhoneDuotone,
    },
    {
        title: 'Authorized Dealer',
        description: 'Certified partners for Panasonic, NEC, Hikvision, and more.',
        href: '/partners',
        icon: PiHandshakeDuotone,
    },
    {
        title: 'Local Expertise',
        description: 'Proudly locally owned and operated in British Columbia.',
        href: '/about',
        icon: PiMapPinDuotone,
        className: 'md:col-span-2',
        bgImage: '/images/generated/mesh_gradient.png'
    }
]

// Product Data for Tilt Grid
const PRODUCTS = [
    {
        title: 'Cloud Communications',
        subtitle: 'VoIP & UCaaS',
        description: 'Seamlessly connect your team anywhere with our advanced cloud platforms.',
        image: '/images/generated/modern_voip_desk.png',
        href: '/products/voip-cloud',
        gradient: 'from-blue-500 to-cyan-500'
    },
    {
        title: 'Premise Phone Systems',
        subtitle: 'NEC & Panasonic',
        description: 'Reliable, robust hardware solutions for businesses demanding control.',
        image: '/images/generated/modern_pbx_system.png',
        href: '/products/pbx-systems',
        gradient: 'from-indigo-500 to-purple-500'
    },
    {
        title: 'Security Solutions',
        subtitle: 'Video & Access',
        description: 'Protect your assets with 4K surveillance and biometric access control.',
        image: '/images/generated/biometric_access_control.png',
        href: '/products/security',
        gradient: 'from-rose-500 to-red-600'
    },
    {
        title: 'Network Cabling',
        subtitle: 'Fiber & Copper',
        description: 'Certified structured cabling to power your high-speed infrastructure.',
        image: '/images/generated/modern_server_cabling.png',
        href: '/products/networking',
        gradient: 'from-amber-500 to-orange-600'
    }
]

export default function HomePage(): JSX.Element {
    const containerRef = useRef(null)
    const { scrollYProgress } = useScroll({
        target: containerRef,
        offset: ["start start", "end start"]
    })

    const smoothProgress = useSpring(scrollYProgress, {
        stiffness: 100,
        damping: 30,
        restDelta: 0.001
    })

    const y = useTransform(smoothProgress, [0, 1], ["0%", "50%"])
    const opacity = useTransform(smoothProgress, [0, 0.5], [1, 0])

    return (
        <div ref={containerRef} className="min-h-screen overflow-hidden bg-slate-50">
            {/* Split Screen Hero Slider with Parallax effect */}
            <motion.div style={{ y, opacity }} className="relative z-0">
                <HeroSlider />
            </motion.div>

            {/* Premium Contact Floating Bar */}
            <section className="pointer-events-none relative z-30 -mt-24 px-6 pb-20">
                <div className="container pointer-events-auto mx-auto max-w-6xl">
                    <motion.div
                        initial={{ opacity: 0, y: 40 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 1, delay: 0.2, ease: [0.22, 1, 0.36, 1] }}
                        className="relative mx-auto overflow-hidden rounded-2xl bg-[#0B1120] p-1 shadow-2xl ring-1 ring-white/10 backdrop-blur-2xl"
                    >
                        {/* Shimmer Effect */}
                        <div className="absolute inset-0 skew-x-12 bg-gradient-to-r from-transparent via-white/5 to-transparent opacity-20" />

                        <div className="relative grid grid-cols-1 items-center divide-y divide-white/10 rounded-xl bg-[#0f172a]/50 md:grid-cols-4 md:divide-x md:divide-y-0">
                            {[
                                {
                                    icon: PiPhoneDuotone,
                                    label: 'Direct Line',
                                    value: COMPANY_INFO.phone,
                                    sub: '24/7 Support',
                                    href: `tel:${COMPANY_INFO.phone}`,
                                    color: 'text-sky-400'
                                },
                                {
                                    icon: PiEnvelopeDuotone,
                                    label: 'Email Support',
                                    value: 'info@ansatel.com',
                                    sub: 'Response < 15m',
                                    href: `mailto:${COMPANY_INFO.email}`,
                                    color: 'text-purple-400'
                                },
                                {
                                    icon: PiMapPinDuotone,
                                    label: 'Headquarters',
                                    value: 'Burnaby, BC',
                                    sub: 'Visit Our Lab',
                                    href: '/contact',
                                    color: 'text-amber-400'
                                },
                                {
                                    icon: PiClockDuotone,
                                    label: 'Business Hours',
                                    value: 'Mon-Fri: 8am-5pm',
                                    sub: 'Emergency: 24/7',
                                    href: '/contact',
                                    color: 'text-emerald-400'
                                }
                            ].map((item, index) => (
                                <a
                                    key={index}
                                    href={item.href}
                                    className="group relative flex items-center gap-5 p-6 transition-all hover:bg-white/5"
                                >
                                    <div className={`relative flex size-14 items-center justify-center rounded-2xl bg-white/5 ring-1 ring-white/10 transition-all group-hover:scale-110 group-hover:bg-white/10 group-hover:ring-white/20 ${item.color}`}>
                                        <item.icon className="size-7 transition-colors" />
                                    </div>
                                    <div className="flex flex-col">
                                        <span className="text-[10px] font-bold uppercase tracking-widest text-slate-400 group-hover:text-slate-300">
                                            {item.label}
                                        </span>
                                        <span className="text-sm font-bold text-white group-hover:text-blue-200">
                                            {item.value}
                                        </span>
                                        <span className="mt-0.5 text-xs text-slate-500 group-hover:text-slate-400">
                                            {item.sub}
                                        </span>
                                    </div>

                                    {/* Hover Glow */}
                                    <div className={`absolute right-4 top-1/2 -translate-y-1/2 opacity-0 transition-opacity group-hover:opacity-100`}>
                                        <ArrowRight className={`size-4 ${item.color} -ml-2 translate-x-0 transition-transform group-hover:translate-x-1`} />
                                    </div>
                                </a>
                            ))}
                        </div>
                    </motion.div>
                </div>
            </section>

            {/* Why Choose Us - Bento Grid */}
            <section className="relative z-10 py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="mb-16 text-center">
                        <span className="mb-4 inline-block rounded-full bg-[#0096c9]/10 px-4 py-1.5 text-sm font-bold text-[#0096c9]">
                            Why Choose Ansatel
                        </span>
                        <h2 className="text-4xl font-bold text-slate-900 lg:text-5xl">
                            A Legacy of Trust & Innovation
                        </h2>
                    </div>
                    <BentoGrid items={BENTO_ITEMS} />
                </div>
            </section>

            {/* Partners Marquee */}
            <PartnerMarquee />

            {/* Unified Service Tabs (Replaces Stacking Cards) */}
            <section className="relative z-10 bg-slate-50 py-20">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="mb-12 text-center">
                        <h2 className="text-4xl font-bold text-slate-900">Our Expertise</h2>
                        <p className="mt-4 text-lg text-slate-600">Comprehensive solutions tailored to your business needs.</p>
                    </div>
                    {/* New Tabs Features Component */}
                    <TabsFeatures items={SERVICES} />
                </div>
            </section>

            {/* Product Showcase Grid */}
            {/* Mid-Page Call to Action */}
            <CTAStrip />

            <section className="relative overflow-hidden bg-white py-32">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="mb-16 text-center">
                        <span className="mb-4 inline-block rounded-full bg-blue-100 px-4 py-1.5 text-sm font-bold text-blue-600">
                            Our Solutions
                        </span>
                        <h2 className="text-4xl font-bold text-slate-900 lg:text-5xl">
                            Comprehensive Technology Ecosystem
                        </h2>
                    </div>

                    <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                        {PRODUCTS.map((product, index) => (
                            <TiltCard key={index} className="h-[400px]">
                                <Link href={product.href} className="group relative block size-full overflow-hidden rounded-3xl bg-white shadow-xl hover:shadow-2xl">
                                    <Image
                                        src={product.image}
                                        alt={product.title}
                                        fill
                                        className="object-cover transition-transform duration-700 group-hover:scale-110"
                                    />
                                    <div className="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-60 transition-opacity group-hover:opacity-80"></div>
                                    <div className="absolute inset-0 flex flex-col justify-end p-8">
                                        <span className={`mb-2 inline-flex w-fit rounded-lg bg-gradient-to-r ${product.gradient} px-3 py-1 text-xs font-bold text-white shadow-lg`}>
                                            {product.subtitle}
                                        </span>
                                        <h3 className="mb-2 max-w-[80%] text-2xl font-bold text-white">{product.title}</h3>
                                        <p className="mb-4 line-clamp-2 text-sm text-slate-200">{product.description}</p>
                                        <div className="flex items-center gap-2 text-sm font-bold text-white">
                                            Learn More <ArrowRight className="size-4" />
                                        </div>
                                    </div>
                                </Link>
                            </TiltCard>
                        ))}
                    </div>
                </div>
            </section>

            {/* CTA Section */}
            <section className="relative overflow-hidden bg-slate-900 py-32">
                <div className="absolute inset-0">
                    <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-blue-500/20 via-slate-900 to-slate-900"></div>
                    <div className="absolute -left-40 -top-40 size-96 rounded-full bg-blue-500/20 blur-3xl"></div>
                    <div className="absolute -bottom-40 -right-40 size-96 rounded-full bg-indigo-500/20 blur-3xl"></div>
                </div>

                <div className="container relative mx-auto max-w-5xl px-6 text-center">
                    <h2 className="mb-8 text-4xl font-bold text-white lg:text-6xl">
                        Ready to Transform Your Communication?
                    </h2>
                    <p className="mb-12 text-xl text-slate-300">
                        Join hundreds of Vancouver businesses that trust Ansatel for their voice, data, and security needs.
                    </p>
                    <div className="flex flex-wrap justify-center gap-6">
                        <Magnetic strength={0.3}>
                            <Link
                                href="/contact"
                                className="inline-block rounded-full bg-[#0096c9] px-10 py-5 text-lg font-bold text-white shadow-xl shadow-[#0096c9]/20 transition-all hover:bg-[#0078a1] hover:shadow-2xl hover:shadow-[#0096c9]/40"
                            >
                                Contact Our Experts
                            </Link>
                        </Magnetic>
                        <Magnetic strength={0.3}>
                            <Link
                                href="/products"
                                className="inline-block rounded-full border border-white/20 bg-white/5 px-10 py-5 text-lg font-bold text-white backdrop-blur-md transition-all hover:bg-white/10"
                            >
                                View Solutions
                            </Link>
                        </Magnetic>
                        <PromoPopup />
                    </div>
                </div>
            </section>
        </div>
    )
}
