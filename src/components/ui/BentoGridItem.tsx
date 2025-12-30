'use client';

import React, { useState } from 'react';
import Link from 'next/link';
import { motion, useMotionTemplate, useMotionValue } from 'framer-motion';
import { LucideIcon } from 'lucide-react';
import { IconType } from 'react-icons';

export interface BentoGridItemProps {
    title: string;
    description: string;
    href?: string;
    icon?: LucideIcon | IconType;
    className?: string;
    bgImage?: string; // Optional background image/pattern for wide tiles
}

export function BentoGridItem({
    title,
    description,
    href,
    icon: Icon,
    className,
    bgImage
}: BentoGridItemProps): JSX.Element {
    const mouseX = useMotionValue(0);
    const mouseY = useMotionValue(0);
    const [, setIsHovered] = useState(false);

    function handleMouseMove(event: React.MouseEvent<HTMLElement>): void {
        const { left, top } = event.currentTarget.getBoundingClientRect();
        mouseX.set(event.clientX - left);
        mouseY.set(event.clientY - top);
    }

    const ContentWrapper = (href ? Link : 'div') as React.ElementType;
    const wrapperProps = href ? { href } : {};

    return (
        <ContentWrapper
            {...wrapperProps}
            className={`group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 transition-all hover:shadow-2xl hover:shadow-blue-500/10 ${className}`}
            onMouseMove={handleMouseMove}
            onMouseEnter={() => setIsHovered(true)}
            onMouseLeave={() => setIsHovered(false)}
        >
            {/* Spotlight Effect Layer */}
            <motion.div
                className="pointer-events-none absolute -inset-px rounded-3xl opacity-0 transition duration-300 group-hover:opacity-100"
                style={{
                    background: useMotionTemplate`
                        radial-gradient(
                            650px circle at ${mouseX}px ${mouseY}px,
                            rgba(14, 165, 233, 0.15),
                            transparent 80%
                        )
                    `,
                }}
            />

            {/* Custom Background (Mesh/Pattern) for Feature Tiles */}
            {bgImage && (
                <div
                    className="absolute inset-0 opacity-10 transition-opacity duration-500 group-hover:opacity-20"
                    style={{ backgroundImage: `url(${bgImage})`, backgroundSize: 'cover' }}
                />
            )}

            {/* Content Container */}
            <div className="relative z-10 flex flex-col gap-4">
                {Icon && (
                    <div className="flex size-12 items-center justify-center rounded-2xl border border-slate-100 bg-slate-50 text-[#0096c9] shadow-sm transition-colors group-hover:border-[#0096c9] group-hover:bg-[#0096c9] group-hover:text-white">
                        <Icon className="size-6" />
                    </div>
                )}

                <div>
                    <h3 className="mb-2 text-xl font-bold text-slate-900 transition-colors group-hover:text-[#0096c9]">
                        {title}
                    </h3>
                    <p className="text-sm font-medium leading-relaxed text-slate-500 group-hover:text-slate-600">
                        {description}
                    </p>
                </div>
            </div>

            {/* Subtle Grain Overlay for Texture (Premium requirement) */}
            <div className="pointer-events-none absolute inset-0 bg-[url('/images/noise.png')] opacity-[0.03] mix-blend-overlay"></div>
        </ContentWrapper>
    );
}
