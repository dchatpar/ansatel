'use client';

import React, { useRef } from 'react';
import { motion, useScroll, useTransform } from 'framer-motion';
import Image from 'next/image';

interface PageHeroProps {
    title: string;
    subtitle: string;
    image: string;
}

const wordVariants = {
    hidden: { opacity: 0, y: 50 },
    visible: (i: number) => ({
        opacity: 1,
        y: 0,
        transition: {
            delay: i * 0.05,
            type: "spring",
            damping: 20,
            stiffness: 100
        }
    })
};

export function PageHero({ title, subtitle, image }: PageHeroProps) {
    const ref = useRef(null);
    const { scrollYProgress } = useScroll({
        target: ref,
        offset: ["start start", "end start"]
    });

    const y = useTransform(scrollYProgress, [0, 1], ["0%", "50%"]);
    const opacity = useTransform(scrollYProgress, [0, 0.8], [1, 0]);
    const scale = useTransform(scrollYProgress, [0, 1], [1, 1.1]);

    const titleWords = title.split(" ");

    return (
        <section ref={ref} className="relative flex h-[50vh] min-h-[400px] items-center justify-center overflow-hidden bg-slate-900">
            {/* Scroll-Driven Background Effect */}
            <motion.div style={{ y, scale, opacity }} className="absolute inset-0 z-0">
                <Image
                    src={image}
                    alt={title}
                    fill
                    className="object-cover opacity-60"
                    priority
                    quality={90}
                />
                <div className="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-transparent"></div>
                <div className="absolute inset-0 bg-[url('/images/noise.png')] opacity-10 mix-blend-overlay"></div>
            </motion.div>

            {/* Content with Stagger Effect */}
            <div className="container relative z-10 mx-auto px-6 text-center">
                <h1 className="mb-4 flex flex-wrap justify-center gap-x-3 text-4xl font-bold tracking-tight text-white md:text-6xl">
                    {titleWords.map((word, i) => (
                        <motion.span
                            key={i}
                            custom={i}
                            variants={wordVariants}
                            initial="hidden"
                            animate="visible"
                            className="inline-block"
                        >
                            {word}
                        </motion.span>
                    ))}
                </h1>
                <motion.p
                    initial={{ y: 20, opacity: 0 }}
                    animate={{ y: 0, opacity: 1 }}
                    transition={{ duration: 0.6, delay: 0.2 }}
                    className="mx-auto max-w-2xl text-lg text-slate-300 md:text-xl"
                >
                    {subtitle}
                </motion.p>
            </div>

            {/* Decorative Bottom Curve/Fade */}
            <div className="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-slate-50 to-transparent"></div>
        </section>
    );
}
