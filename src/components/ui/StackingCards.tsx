'use client';

import { useRef } from 'react';
import { motion, useScroll, useTransform, MotionValue } from 'framer-motion';
import Image from 'next/image';
import Link from 'next/link';
import { ArrowRight, Check } from 'lucide-react';

interface ServiceItem {
    id: string;
    title: string;
    subtitle: string;
    description: string;
    features: string[];
    image: string;
    stats: { value: string; label: string }[];
    href: string;
}

interface StackingCardsProps {
    items: ServiceItem[];
}

export function StackingCards({ items }: StackingCardsProps): JSX.Element {
    const containerRef = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({
        target: containerRef,
        offset: ['start start', 'end end'],
    });

    return (
        <div ref={containerRef} className="relative mt-20">
            {items.map((item, index) => {
                // Calculate target scale: earlier cards scale down more
                const targetScale = 1 - ((items.length - 1 - index) * 0.05);
                return (
                    <Card
                        key={index}
                        i={index}
                        {...item}
                        progress={scrollYProgress}
                        range={[index * (1 / items.length), 1]}
                        targetScale={targetScale}
                        total={items.length}
                    />
                );
            })}
        </div>
    );
}

interface CardProps extends ServiceItem {
    i: number;
    progress: MotionValue<number>;
    range: [number, number];
    targetScale: number;
    total: number;
}

const Card = ({ i, title, subtitle, description, features, image, stats, href, progress, range, targetScale, total }: CardProps): JSX.Element => {
    const container = useRef(null);

    // Transform logic: Scale down as the user scrolls past this card
    // We map the global progress to a local scale range
    const scale = useTransform(progress, range, [1, targetScale]);

    // Fade opacity slightly as it goes back
    const opacity = useTransform(progress, range, [1, i === total - 1 ? 1 : 0.8]);

    return (
        <div ref={container} className="sticky top-0 flex h-screen items-center justify-center p-4">
            <motion.div
                style={{ scale, opacity, top: `calc(5vh + ${i * 20}px)` }}
                className="relative flex h-[600px] w-full max-w-6xl origin-top flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-2xl lg:flex-row"
            >
                {/* Left Content */}
                <div className="flex w-full flex-col justify-between p-10 lg:w-1/2 lg:p-12">
                    <div>
                        <div className="mb-4 inline-block rounded-full bg-[#0096c9]/10 px-4 py-1 text-sm font-semibold text-[#0096c9]">
                            {subtitle}
                        </div>
                        <h2 className="mb-6 text-3xl font-bold text-slate-900 lg:text-4xl">{title}</h2>
                        <p className="mb-8 text-lg leading-relaxed text-slate-600">{description}</p>

                        <ul className="mb-8 grid gap-3 sm:grid-cols-2">
                            {features.map((feature, idx) => (
                                <li key={idx} className="flex items-center gap-2 text-slate-700">
                                    <div className="flex size-6 shrink-0 items-center justify-center rounded-full bg-[#0096c9] text-white">
                                        <Check className="size-3" />
                                    </div>
                                    <span className="text-sm font-medium">{feature}</span>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div className="mb-8 flex gap-4">
                        {stats.map((stat, idx) => (
                            <div key={idx} className="min-w-[100px] rounded-xl border border-slate-100 bg-slate-50 p-4">
                                <div className="text-xl font-bold text-[#0096c9]">{stat.value}</div>
                                <div className="text-xs font-semibold uppercase text-slate-500">{stat.label}</div>
                            </div>
                        ))}
                    </div>

                    <div className="flex items-center justify-between border-t border-slate-100 pt-8">
                        <Link href={href} className="group inline-flex items-center gap-2 text-lg font-bold text-[#0096c9]">
                            <span>Explore Service</span>
                            <ArrowRight className="size-5 transition-transform group-hover:translate-x-1" />
                        </Link>
                    </div>
                </div>

                {/* Right Image */}
                <div className="relative h-64 w-full lg:h-auto lg:w-1/2">
                    <Image
                        src={image}
                        alt={title}
                        fill
                        className="object-cover"
                    />
                    <div className="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent lg:bg-gradient-to-l"></div>


                </div>
            </motion.div>
        </div>
    );
};
