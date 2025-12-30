'use client';

import React from 'react';
import { motion } from 'framer-motion';

const logos = [
    { name: "Microsoft", url: "https://upload.wikimedia.org/wikipedia/commons/9/96/Microsoft_logo_%282012%29.svg" },
    { name: "Google", url: "https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" },
    { name: "NEC", url: "https://upload.wikimedia.org/wikipedia/commons/e/e6/NEC_logo.svg" },
    { name: "Yealink", url: "https://upload.wikimedia.org/wikipedia/commons/7/7d/Yealink_Logo.svg" },
    { name: "Poly", url: "https://upload.wikimedia.org/wikipedia/commons/1/12/Polycom_logo.svg" },
    { name: "Intermedia", url: "https://upload.wikimedia.org/wikipedia/commons/thumb/c/cd/Intermedia_logo.png/800px-Intermedia_logo.png" },
];

export function LogoMarquee() {
    return (
        <div className="relative flex w-full flex-col items-center justify-center overflow-hidden bg-slate-50 py-10">
            <div className="pointer-events-none absolute inset-y-0 left-0 z-10 w-1/3 bg-gradient-to-r from-slate-50 to-transparent"></div>
            <div className="pointer-events-none absolute inset-y-0 right-0 z-10 w-1/3 bg-gradient-to-l from-slate-50 to-transparent"></div>

            <div className="flex w-full overflow-hidden">
                <motion.div
                    initial={{ x: 0 }}
                    animate={{ x: "-50%" }}
                    transition={{
                        duration: 30,
                        ease: "linear",
                        repeat: Infinity,
                    }}
                    className="flex min-w-full shrink-0 items-center justify-around gap-16 px-8"
                >
                    {[...logos, ...logos, ...logos].map((logo, idx) => (
                        <div key={idx} className="flex h-16 w-32 items-center justify-center opacity-50 grayscale transition-all hover:opacity-100 hover:grayscale-0">
                            {/* In a real app we'd use local optimized images, but using text/svg fallback for now if no net */}
                            <img src={logo.url} alt={logo.name} className="h-8 object-contain" onError={(e) => {
                                e.currentTarget.style.display = 'none';
                                e.currentTarget.nextElementSibling?.classList.remove('hidden');
                            }} />
                            <span className="hidden text-xl font-bold text-slate-400">{logo.name}</span>
                        </div>
                    ))}
                </motion.div>
            </div>
        </div>
    );
}
