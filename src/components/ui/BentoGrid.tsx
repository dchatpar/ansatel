'use client';

import React from 'react';
import { BentoGridItem, BentoGridItemProps } from './BentoGridItem';

interface BentoGridProps {
    items: BentoGridItemProps[];
    className?: string;
}

export function BentoGrid({ items, className = '' }: BentoGridProps) {
    return (
        <div className={`grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 ${className}`}>
            {items.map((item, idx) => (
                <BentoGridItem
                    key={idx}
                    title={item.title}
                    description={item.description}
                    href={item.href}
                    icon={item.icon}
                    className={item.className}
                    bgImage={item.bgImage}
                />
            ))}
        </div>
    );
}
