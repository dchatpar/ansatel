'use client'

import React from 'react'
import Image from 'next/image'
import { motion } from 'framer-motion'
import { PARTNERS } from '@/lib/constants'

export function PartnerMarquee() {
    return (
        <div className="w-full border-y border-slate-100 bg-white py-16">
            <div className="container mx-auto px-6">
                <p className="mb-10 text-center text-sm font-bold uppercase tracking-widest text-slate-400">
                    Trusted Technology Partners
                </p>

                <div className="mask-linear-fade relative flex w-full overflow-hidden">
                    {/* Gradient Masks */}
                    <div className="absolute left-0 top-0 z-10 h-full w-24 bg-gradient-to-r from-white to-transparent"></div>
                    <div className="absolute right-0 top-0 z-10 h-full w-24 bg-gradient-to-l from-white to-transparent"></div>

                    <motion.div
                        className="flex min-w-full gap-16 pr-16"
                        animate={{ x: "-100%" }}
                        transition={{
                            duration: 30,
                            repeat: Infinity,
                            ease: "linear",
                            repeatType: "loop"
                        }}
                    >
                        {/* Duplicate the array 3 times to ensure smooth infinite scroll */}
                        {[...PARTNERS, ...PARTNERS, ...PARTNERS].map((partner, idx) => (
                            <div
                                key={idx}
                                className="relative flex h-20 w-32 shrink-0 items-center justify-center grayscale transition-all duration-300 hover:grayscale-0"
                            >
                                <Image
                                    src={partner.logo}
                                    alt={partner.name}
                                    fill
                                    className="object-contain"
                                    sizes="128px"
                                    style={{ transform: `scale(${partner.scale || 1})` }}
                                />
                            </div>
                        ))}
                    </motion.div>

                    {/* Second copy for infinite loop continuity (Actually handled by 3x duplication above usually, but safer to use Flex logic if needed) 
                        With pure Framer translation of 100%, we need enough content.
                        If list shrinks, we might need more copies. 
                        3x PARTNERS is usually enough for desktop width.
                    */}
                </div>
            </div>
        </div>
    )
}
