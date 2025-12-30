'use client'

import { motion } from 'framer-motion'
import Image from 'next/image'
import { PARTNERS } from '@/lib/constants'

export function PartnerMarquee(): JSX.Element {
    return (
        <section className="bg-white py-16">
            <div className="container mx-auto max-w-7xl px-4">
                <div className="mb-10 text-center">
                    <h2 className="text-xl font-semibold tracking-wide text-slate-900">Trusted by Industry Leaders</h2>
                    <div className="mx-auto mt-2 h-1 w-12 rounded-full bg-[#0096c9]"></div>
                </div>

                <div className="mask-linear-gradient relative flex w-full flex-col items-center justify-center overflow-hidden">
                    {/* Gradient Masks for smooth fade edges */}
                    <div className="pointer-events-none absolute left-0 top-0 z-10 h-full w-24 bg-gradient-to-r from-white to-transparent"></div>
                    <div className="pointer-events-none absolute right-0 top-0 z-10 h-full w-24 bg-gradient-to-l from-white to-transparent"></div>

                    <div className="flex w-full overflow-hidden">
                        <motion.div
                            className="flex min-w-full items-center gap-24 px-8"
                            animate={{ x: "-50%" }}
                            transition={{
                                duration: 40,
                                ease: "linear",
                                repeat: Infinity,
                            }}
                        >
                            {/* Duplicate list 3 times to ensure smooth infinite loop without gaps */}
                            {[...PARTNERS, ...PARTNERS, ...PARTNERS].map((partner, index) => (
                                <div
                                    key={`${partner.name}-${index}`}
                                    className="relative flex h-32 w-[240px] shrink-0 items-center justify-center"
                                >
                                    <Image
                                        src={partner.logo}
                                        alt={partner.name}
                                        width={200}
                                        height={80}
                                        style={{ transform: `scale(${'scale' in partner ? partner.scale : 1})` }}
                                        className="max-h-20 w-auto max-w-[200px] object-contain opacity-80 mix-blend-multiply grayscale transition-all duration-300 hover:scale-110 hover:opacity-100 hover:grayscale-0"
                                    />
                                </div>
                            ))}
                        </motion.div>
                    </div>
                </div>
            </div>
        </section>
    )
}
