'use client'

import { useRef } from 'react'
import { motion, useScroll, useTransform } from 'framer-motion'
import Image from 'next/image'
import { ChevronRight } from 'lucide-react'

interface ServiceProps {
    title: string
    tagline: string
    description: string
    features: { text: string; icon: React.ElementType }[]
    image: string
    reverse: boolean
    stats: { value: string; label: string }[]
}

export function ServiceSection({ title, tagline, description, features, image, reverse, stats }: ServiceProps): JSX.Element {
    const containerRef = useRef<HTMLElement>(null)
    const { scrollYProgress } = useScroll({
        target: containerRef,
        offset: ["start end", "end start"]
    })

    // Parallax effect for image
    const y = useTransform(scrollYProgress, [0, 1], ["-10%", "10%"])
    const scale = useTransform(scrollYProgress, [0, 1], [1.1, 1.15]) // Subtle zoom



    return (
        <section
            ref={containerRef}
            className="relative w-full overflow-hidden"
        >
            <div className="flex flex-col lg:h-[800px] lg:flex-row">

                {/* Content Column */}
                <motion.div
                    initial={{ opacity: 0, x: reverse ? 50 : -50 }}
                    whileInView={{ opacity: 1, x: 0 }}
                    viewport={{ once: true }}
                    transition={{ duration: 0.8, ease: [0.22, 1, 0.36, 1] }}
                    className={`flex w-full flex-col justify-center px-8 py-20 lg:w-1/2 lg:px-24 ${reverse
                        ? 'bg-white/90 backdrop-blur-md lg:order-2'
                        : 'bg-slate-900 text-white lg:order-1'
                        }`}
                >
                    {/* Premium Badge */}
                    <div className="mb-8 inline-flex items-center gap-3">
                        <span className="h-px w-12 bg-[#0096c9]"></span>
                        <span className="text-sm font-bold uppercase tracking-wider text-[#0096c9]">Premium Solution</span>
                    </div>

                    <h2 className={`mb-4 text-4xl font-bold leading-tight lg:text-6xl ${reverse ? 'text-slate-900' : 'text-white'}`}>
                        {title}
                    </h2>

                    <p className={`mb-8 text-xl font-medium ${reverse ? 'text-slate-500' : 'text-slate-300'}`}>
                        {tagline}
                    </p>

                    <p className={`mb-12 text-lg leading-relaxed ${reverse ? 'text-slate-600' : 'text-slate-400'}`}>
                        {description}
                    </p>

                    <div className="mb-12 grid grid-cols-2 gap-x-8 gap-y-6">
                        {features.map((feature, idx) => (
                            <div key={idx} className="flex items-center gap-3">
                                <div className={`flex size-10 items-center justify-center rounded-full ${reverse ? 'bg-blue-50 text-[#0096c9]' : 'bg-white/10 text-[#0096c9]'}`}>
                                    <feature.icon className="size-5" />
                                </div>
                                <span className={`font-medium ${reverse ? 'text-slate-700' : 'text-slate-200'}`}>
                                    {feature.text}
                                </span>
                            </div>
                        ))}
                    </div>

                    <div className="flex items-center gap-6">
                        <a href="/contact" className="group flex items-center gap-2 font-bold text-[#0096c9] transition-colors hover:text-[#0078a1]">
                            <span>Discover Capability</span>
                            <ChevronRight className="size-5 transition-transform group-hover:translate-x-1" />
                        </a>
                        <div className="h-px w-full flex-1 bg-gradient-to-r from-slate-200 to-transparent opacity-50"></div>
                    </div>

                    {/* Stats Row */}
                    <div className="mt-12 flex gap-12 border-t border-slate-200/10 pt-8">
                        {stats.map((stat, idx) => (
                            <div key={idx}>
                                <div className={`text-3xl font-bold ${reverse ? 'text-slate-900' : 'text-white'}`}>
                                    {stat.value}
                                </div>
                                <div className={`text-xs font-bold uppercase tracking-wider ${reverse ? 'text-slate-500' : 'text-slate-500'}`}>
                                    {stat.label}
                                </div>
                            </div>
                        ))}
                    </div>
                </motion.div>

                {/* Image Column with Parallax */}
                <div className={`relative h-[500px] w-full overflow-hidden lg:h-full lg:w-1/2 ${reverse ? 'lg:order-1' : 'lg:order-2'}`}>
                    <motion.div
                        style={{ y, scale }}
                        className="relative h-[120%] w-full"
                    >
                        <Image
                            src={image}
                            alt={title}
                            fill
                            className="object-cover"
                            sizes="(max-width: 1024px) 100vw, 50vw"
                        />
                        {/* Gradient Overlays for blending */}
                        <div className="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent"></div>
                        <div className={`absolute inset-0 bg-gradient-to-r ${reverse ? 'from-transparent via-transparent to-white/10' : 'from-slate-900 via-transparent to-transparent'}`}></div>
                    </motion.div>
                </div>
            </div>
        </section>
    )
}
