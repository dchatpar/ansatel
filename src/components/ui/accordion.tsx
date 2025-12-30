'use client';

import React, { useState } from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { PiPlusBold, PiMinusBold } from 'react-icons/pi';
import { cn } from '@/lib/utils';

interface AccordionItemProps {
    title: string;
    content: React.ReactNode;
    isOpen: boolean;
    onClick: () => void;
}

function AccordionItem({ title, content, isOpen, onClick }: AccordionItemProps): JSX.Element {
    return (
        <div className="border-b border-slate-200">
            <button
                onClick={onClick}
                className="flex w-full items-center justify-between py-6 text-left focus:outline-none"
            >
                <span className="text-lg font-bold text-slate-800">{title}</span>
                <span className={cn("ml-4 flex h-8 w-8 items-center justify-center rounded-full transition-colors", isOpen ? "bg-slate-100 text-[#0096c9]" : "text-slate-400")}>
                    {isOpen ? <PiMinusBold /> : <PiPlusBold />}
                </span>
            </button>
            <AnimatePresence initial={false}>
                {isOpen && (
                    <motion.div
                        initial={{ height: 0, opacity: 0 }}
                        animate={{ height: "auto", opacity: 1 }}
                        exit={{ height: 0, opacity: 0 }}
                        transition={{ duration: 0.3, ease: "easeInOut" }}
                        className="overflow-hidden"
                    >
                        <div className="pb-6 leading-relaxed text-slate-600">
                            {content}
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>
        </div>
    );
}

interface AccordionProps {
    items: {
        title: string;
        content: React.ReactNode;
    }[];
    className?: string;
}

export function Accordion({ items, className }: AccordionProps): JSX.Element {
    const [openIndex, setOpenIndex] = useState<number | null>(0);

    return (
        <div className={className}>
            {items.map((item, index) => (
                <AccordionItem
                    key={index}
                    title={item.title}
                    content={item.content}
                    isOpen={openIndex === index}
                    onClick={() => setOpenIndex(openIndex === index ? null : index)}
                />
            ))}
        </div>
    );
}
