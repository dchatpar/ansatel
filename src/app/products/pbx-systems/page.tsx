'use client';

import React from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { motion } from 'framer-motion';
import { Button } from '@/components/ui/button';
import { PBX_PRODUCTS } from '@/lib/pbx-data';
import {
    PiDatabaseDuotone,
    PiShieldCheckDuotone,
    PiCpuDuotone,
    PiArrowsSplitDuotone,
    PiDownloadSimpleBold,
    PiCheckCircleFill,
    PiPhoneCallDuotone,
    PiCloudArrowUpDuotone
} from 'react-icons/pi';

const PBX_FEATURES = [
    {
        icon: PiDatabaseDuotone,
        title: 'Total Data Ownership',
        desc: 'Your data stays on your premises with complete control and security.',
        bg: 'bg-blue-50',
        color: 'text-blue-600'
    },
    {
        icon: PiShieldCheckDuotone,
        title: 'Enterprise Security',
        desc: 'Military-grade encryption and secure on-premise infrastructure.',
        bg: 'bg-purple-50',
        color: 'text-purple-600'
    },
    {
        icon: PiCpuDuotone,
        title: 'Hybrid Capabilities',
        desc: 'Seamlessly integrate analog, digital, and IP technologies.',
        bg: 'bg-cyan-50',
        color: 'text-cyan-600'
    },
    {
        icon: PiArrowsSplitDuotone,
        title: 'Scalable Architecture',
        desc: 'Grow from 10 to 1000+ users without replacing your system.',
        bg: 'bg-green-50',
        color: 'text-green-600'
    }
];

interface ProductCardProps {
    product: typeof PBX_PRODUCTS[0];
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
                    <div className={`absolute left-0 top-0 size-64 rounded-full blur-3xl ${product.category === 'NEC' ? 'bg-blue-400' : 'bg-purple-400'
                        }`}></div>
                    <div className={`absolute bottom-0 right-0 size-64 rounded-full blur-3xl ${product.category === 'NEC' ? 'bg-indigo-400' : 'bg-fuchsia-400'
                        }`}></div>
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
                    <span className={`inline-block rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider ${product.category === 'NEC'
                        ? 'bg-blue-100 text-blue-700'
                        : 'bg-purple-100 text-purple-700'
                        }`}>
                        {product.category}
                    </span>
                </div>

                {/* Product Name */}
                <h3 className="mb-4 text-2xl font-bold text-slate-900 transition-colors group-hover:text-[#0096c9] lg:text-3xl">
                    {product.name}
                </h3>

                {/* Description */}
                <p className="mb-6 text-base leading-relaxed text-slate-600">
                    {product.description}
                </p>

                {/* Features Grid */}
                <div className="mb-8 grid gap-3 sm:grid-cols-2">
                    {product.features.slice(0, 6).map((feature, idx) => (
                        <div key={idx} className="flex items-start gap-2">
                            <PiCheckCircleFill className="mt-0.5 size-5 shrink-0 text-[#0096c9]" />
                            <span className="text-sm text-slate-700">{feature}</span>
                        </div>
                    ))}
                    {product.features.length > 6 && (
                        <div className="text-sm italic text-slate-400">
                            +{product.features.length - 6} more features
                        </div>
                    )}
                </div>

                {/* Action Buttons */}
                <div className="flex flex-wrap gap-3">
                    <Button asChild className="bg-[#0096c9] hover:bg-[#0078a1]">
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

export default function PBXSystemsPage(): JSX.Element {
    const necProducts = PBX_PRODUCTS.filter(p => p.category === 'NEC');
    const grandstreamProducts = PBX_PRODUCTS.filter(p => p.category === 'Grandstream');

    return (
        <main className="min-h-screen bg-slate-50">
            {/* Hero Section */}
            <section className="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-24 text-white">
                {/* Background Image */}
                <div className="absolute inset-0">
                    <Image
                        src="/images/slider/hero_office_refined.png"
                        alt="Enterprise PBX System"
                        fill
                        className="object-cover opacity-20"
                        priority
                    />
                    {/* Gradient Overlay */}
                    <div className="absolute inset-0 bg-gradient-to-br from-slate-900/95 via-slate-800/90 to-slate-900/95"></div>
                </div>

                {/* Geometric Grid Pattern */}
                <div className="absolute inset-0 opacity-10">
                    <div
                        className="size-full"
                        style={{
                            backgroundImage: `
                                linear-gradient(rgba(59, 130, 246, 0.3) 1px, transparent 1px),
                                linear-gradient(90deg, rgba(59, 130, 246, 0.3) 1px, transparent 1px)
                            `,
                            backgroundSize: '60px 60px'
                        }}
                    ></div>
                </div>

                {/* Animated Background Blurs */}
                <div className="absolute inset-0 opacity-20">
                    <div className="absolute left-1/4 top-1/4 size-96 animate-pulse rounded-full bg-blue-500 blur-3xl"></div>
                    <div className="absolute bottom-1/4 right-1/4 size-96 animate-pulse rounded-full bg-purple-500 blur-3xl" style={{ animationDelay: '1s' }}></div>
                    <div className="absolute left-1/2 top-1/2 size-64 animate-pulse rounded-full bg-cyan-500 blur-3xl" style={{ animationDelay: '2s' }}></div>
                </div>

                {/* Diagonal Lines Accent */}
                <div className="absolute inset-0 opacity-5">
                    <div className="absolute left-0 top-0 h-full w-1 bg-gradient-to-b from-transparent via-blue-400 to-transparent"></div>
                    <div className="absolute right-0 top-0 h-full w-1 bg-gradient-to-b from-transparent via-purple-400 to-transparent"></div>
                    <div className="absolute left-1/4 top-0 h-full w-px bg-gradient-to-b from-transparent via-blue-300 to-transparent"></div>
                    <div className="absolute right-1/4 top-0 h-full w-px bg-gradient-to-b from-transparent via-purple-300 to-transparent"></div>
                </div>

                <div className="container relative mx-auto max-w-7xl px-6">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.8 }}
                        className="mx-auto max-w-4xl text-center"
                    >
                        <span className="mb-4 inline-block rounded-full bg-blue-500/20 px-4 py-1.5 text-sm font-bold uppercase tracking-wider text-blue-300 ring-1 ring-blue-400/30 backdrop-blur-sm">
                            On-Premise Solutions
                        </span>
                        <h1 className="mb-6 text-4xl font-bold leading-tight md:text-5xl lg:text-6xl">
                            Enterprise PBX Phone Systems
                        </h1>
                        <p className="mb-8 text-xl text-slate-300">
                            Total control. Complete ownership. Unmatched reliability for businesses that demand the best.
                        </p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button asChild size="lg" className="bg-[#0096c9] hover:bg-[#0078a1]">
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

            {/* Key Features Grid - Premium Design */}
            <section className="relative overflow-hidden bg-gradient-to-b from-slate-50 via-white to-slate-50 py-24">
                {/* Decorative Background Elements */}
                <div className="absolute inset-0 opacity-40">
                    <div className="absolute left-1/4 top-0 size-96 rounded-full bg-blue-200 blur-3xl"></div>
                    <div className="absolute bottom-0 right-1/4 size-96 rounded-full bg-purple-200 blur-3xl"></div>
                </div>

                <div className="container relative mx-auto max-w-7xl px-6">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                        className="mb-16 text-center"
                    >
                        <span className="mb-4 inline-block rounded-full bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-1.5 text-sm font-bold uppercase tracking-wider text-white">
                            Enterprise Advantages
                        </span>
                        <h2 className="mb-4 bg-gradient-to-r from-slate-900 via-blue-900 to-purple-900 bg-clip-text text-4xl font-bold text-transparent lg:text-5xl">
                            Why Choose On-Premise PBX?
                        </h2>
                        <p className="mx-auto max-w-2xl text-xl text-slate-600">
                            Maintain complete control over your communication infrastructure with proven enterprise technology.
                        </p>
                    </motion.div>

                    <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                        {PBX_FEATURES.map((feature, index) => (
                            <motion.div
                                key={index}
                                initial={{ opacity: 0, y: 30 }}
                                whileInView={{ opacity: 1, y: 0 }}
                                viewport={{ once: true }}
                                transition={{ delay: index * 0.1, duration: 0.6 }}
                                whileHover={{ y: -8, scale: 1.02 }}
                                className="group relative overflow-hidden rounded-3xl border border-slate-200/50 bg-white p-8 shadow-lg transition-all hover:border-transparent hover:shadow-2xl"
                            >
                                {/* Gradient Background on Hover */}
                                <div className={`absolute inset-0 bg-gradient-to-br ${index === 0 ? 'from-blue-500/10 to-indigo-500/10' :
                                    index === 1 ? 'from-purple-500/10 to-fuchsia-500/10' :
                                        index === 2 ? 'from-cyan-500/10 to-blue-500/10' :
                                            'from-green-500/10 to-emerald-500/10'
                                    } opacity-0 transition-opacity duration-500 group-hover:opacity-100`}></div>

                                {/* Animated Glow Effect */}
                                <div className={`absolute -inset-1 rounded-3xl bg-gradient-to-r ${index === 0 ? 'from-blue-600 to-indigo-600' :
                                    index === 1 ? 'from-purple-600 to-fuchsia-600' :
                                        index === 2 ? 'from-cyan-600 to-blue-600' :
                                            'from-green-600 to-emerald-600'
                                    } opacity-0 blur transition-opacity duration-500 group-hover:opacity-20`}></div>

                                {/* Content */}
                                <div className="relative">
                                    {/* Icon Container with Gradient */}
                                    <div className={`mb-6 inline-flex size-16 items-center justify-center rounded-2xl bg-gradient-to-br ${index === 0 ? 'from-blue-500 to-indigo-600' :
                                        index === 1 ? 'from-purple-500 to-fuchsia-600' :
                                            index === 2 ? 'from-cyan-500 to-blue-600' :
                                                'from-green-500 to-emerald-600'
                                        } shadow-lg transition-all duration-500 group-hover:scale-110 group-hover:shadow-xl`}>
                                        <feature.icon className="size-8 text-white" />
                                    </div>

                                    <h3 className="mb-3 text-xl font-bold text-slate-900 transition-colors group-hover:text-slate-800">
                                        {feature.title}
                                    </h3>
                                    <p className="leading-relaxed text-slate-600">
                                        {feature.desc}
                                    </p>

                                    {/* Decorative Corner Element */}
                                    <div className={`absolute -bottom-2 -right-2 size-20 rounded-full bg-gradient-to-br ${index === 0 ? 'from-blue-400/20 to-indigo-400/20' :
                                        index === 1 ? 'from-purple-400/20 to-fuchsia-400/20' :
                                            index === 2 ? 'from-cyan-400/20 to-blue-400/20' :
                                                'from-green-400/20 to-emerald-400/20'
                                        } blur-xl transition-all duration-500 group-hover:scale-150`}></div>
                                </div>
                            </motion.div>
                        ))}
                    </div>

                    {/* Bottom Accent Line */}
                    <motion.div
                        initial={{ scaleX: 0 }}
                        whileInView={{ scaleX: 1 }}
                        viewport={{ once: true }}
                        transition={{ delay: 0.5, duration: 0.8 }}
                        className="mx-auto mt-16 h-1 w-48 rounded-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600"
                    ></motion.div>
                </div>
            </section>

            {/* NEC Products Section */}
            <section className="bg-white py-20">
                <div className="container mx-auto max-w-7xl px-6">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                        className="mb-12"
                    >
                        <div className="mb-4 flex items-center gap-3">
                            <div className="h-1 w-12 rounded-full bg-blue-600"></div>
                            <span className="text-sm font-bold uppercase tracking-wider text-blue-600">Industry Leader</span>
                        </div>
                        <h2 className="mb-4 text-3xl font-bold text-slate-900 lg:text-4xl">NEC UNIVERGE Systems</h2>
                        <p className="max-w-3xl text-lg text-slate-600">
                            Trusted by businesses worldwide for over 40 years, NEC delivers enterprise-grade communication platforms
                            with unmatched reliability and innovation.
                        </p>
                    </motion.div>

                    <div className="space-y-8">
                        {necProducts.map((product, index) => (
                            <ProductCard key={product.id} product={product} index={index} />
                        ))}
                    </div>
                </div>
            </section>

            {/* Grandstream Products Section */}
            <section className="bg-slate-50 py-20">
                <div className="container mx-auto max-w-7xl px-6">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                        className="mb-12"
                    >
                        <div className="mb-4 flex items-center gap-3">
                            <div className="h-1 w-12 rounded-full bg-purple-600"></div>
                            <span className="text-sm font-bold uppercase tracking-wider text-purple-600">Cost-Effective Excellence</span>
                        </div>
                        <h2 className="mb-4 text-3xl font-bold text-slate-900 lg:text-4xl">Grandstream Solutions</h2>
                        <p className="max-w-3xl text-lg text-slate-600">
                            Feature-rich IP PBX systems and phones designed for businesses of all sizes, offering exceptional
                            value without compromising on quality or functionality.
                        </p>
                    </motion.div>

                    <div className="space-y-8">
                        {grandstreamProducts.map((product, index) => (
                            <ProductCard key={product.id} product={product} index={index} />
                        ))}
                    </div>
                </div>
            </section>

            {/* Comparison CTA */}
            <section className="bg-gradient-to-br from-slate-900 to-slate-800 py-20">
                <div className="container mx-auto max-w-5xl px-6">
                    <div className="grid gap-8 lg:grid-cols-2">
                        {/* On-Premise */}
                        <motion.div
                            initial={{ opacity: 0, x: -20 }}
                            whileInView={{ opacity: 1, x: 0 }}
                            viewport={{ once: true }}
                            className="rounded-2xl border border-white/10 bg-white/5 p-8 backdrop-blur-sm"
                        >
                            <div className="mb-4 inline-flex size-12 items-center justify-center rounded-xl bg-blue-500/20 text-blue-400">
                                <PiDatabaseDuotone size={24} />
                            </div>
                            <h3 className="mb-3 text-2xl font-bold text-white">On-Premise PBX</h3>
                            <p className="mb-6 text-slate-300">
                                Perfect for businesses requiring complete data control, hybrid capabilities, and proven reliability.
                            </p>
                            <Button asChild className="w-full bg-blue-600 hover:bg-blue-700">
                                <Link href="/contact">Explore PBX Systems</Link>
                            </Button>
                        </motion.div>

                        {/* Cloud */}
                        <motion.div
                            initial={{ opacity: 0, x: 20 }}
                            whileInView={{ opacity: 1, x: 0 }}
                            viewport={{ once: true }}
                            className="rounded-2xl border border-white/10 bg-white/5 p-8 backdrop-blur-sm"
                        >
                            <div className="mb-4 inline-flex size-12 items-center justify-center rounded-xl bg-cyan-500/20 text-cyan-400">
                                <PiCloudArrowUpDuotone size={24} />
                            </div>
                            <h3 className="mb-3 text-2xl font-bold text-white">Cloud VoIP</h3>
                            <p className="mb-6 text-slate-300">
                                Ideal for remote teams, rapid deployment, and businesses seeking flexibility with zero hardware investment.
                            </p>
                            <Button asChild variant="outline" className="w-full border-white/20 bg-white/10 text-white hover:bg-white/20">
                                <Link href="/products/voip-cloud">Explore Cloud Solutions</Link>
                            </Button>
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* Final CTA */}
            <section className="bg-white py-20">
                <div className="container mx-auto max-w-4xl px-6 text-center">
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        whileInView={{ opacity: 1, y: 0 }}
                        viewport={{ once: true }}
                    >
                        <h2 className="mb-4 text-3xl font-bold text-slate-900 lg:text-4xl">
                            Ready to Transform Your Business Communications?
                        </h2>
                        <p className="mb-8 text-lg text-slate-600">
                            Our experts will help you choose the perfect PBX solution tailored to your specific needs.
                        </p>
                        <div className="flex flex-wrap justify-center gap-4">
                            <Button asChild size="lg" className="bg-[#0096c9] hover:bg-[#0078a1]">
                                <Link href="/contact">Request Free Consultation</Link>
                            </Button>
                            <Button asChild size="lg" variant="outline">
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
