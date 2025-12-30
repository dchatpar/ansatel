'use client';

import React from 'react';
import { motion } from 'framer-motion';
import { IconType } from 'react-icons';

interface Step {
    title: string;
    description: string;
    icon: IconType;
}

interface ProcessStepsProps {
    steps: Step[];
}

export function ProcessSteps({ steps }: ProcessStepsProps) {
    return (
        <div className="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div className="grid gap-8 md:grid-cols-4">
                {steps.map((step, index) => (
                    <div key={index} className="relative flex flex-col items-center text-center">
                        {/* Connecting Line (Desktop) */}
                        {index < steps.length - 1 && (
                            <div className="absolute left-1/2 top-8 hidden h-0.5 w-full bg-slate-200 md:block">
                                <div className="size-full origin-left scale-x-0 animate-[shimmer_2s_infinite] bg-gradient-to-r from-transparent via-blue-400 to-transparent" />
                            </div>
                        )}

                        {/* Icon Bubble */}
                        <motion.div
                            initial={{ scale: 0, opacity: 0 }}
                            whileInView={{ scale: 1, opacity: 1 }}
                            transition={{ duration: 0.5, delay: index * 0.2 }}
                            viewport={{ once: true }}
                            className="relative z-10 mb-6 flex size-16 items-center justify-center rounded-2xl bg-white text-[#0096c9] shadow-lg ring-1 ring-slate-100 transition-all hover:scale-110 hover:bg-[#0096c9] hover:text-white hover:shadow-blue-500/25"
                        >
                            <step.icon className="size-8" />
                        </motion.div>

                        {/* Content */}
                        <motion.div
                            initial={{ y: 20, opacity: 0 }}
                            whileInView={{ y: 0, opacity: 1 }}
                            transition={{ duration: 0.5, delay: index * 0.2 + 0.2 }}
                            viewport={{ once: true }}
                        >
                            <h3 className="mb-2 text-xl font-bold text-slate-900">{step.title}</h3>
                            <p className="text-sm leading-relaxed text-slate-500">{step.description}</p>
                        </motion.div>
                    </div>
                ))}
            </div>
        </div>
    );
}
