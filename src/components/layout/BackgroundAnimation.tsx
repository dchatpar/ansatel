'use client';

import { motion } from 'framer-motion';

export default function BackgroundAnimation(): JSX.Element {
    return (
        <div className="fixed inset-0 -z-10 overflow-hidden bg-slate-50/50">
            {/* Soft Ambient Glows */}
            <motion.div
                animate={{
                    scale: [1, 1.2, 1],
                    opacity: [0.3, 0.5, 0.3],
                    x: [0, 100, 0],
                    y: [0, -50, 0],
                }}
                transition={{
                    duration: 20,
                    repeat: Infinity,
                    ease: "easeInOut"
                }}
                className="absolute -left-1/4 -top-1/4 size-[800px] rounded-full bg-blue-100/40 blur-[120px]"
            />

            <motion.div
                animate={{
                    scale: [1, 1.1, 1],
                    opacity: [0.2, 0.4, 0.2],
                    x: [0, -50, 0],
                    y: [0, 100, 0],
                }}
                transition={{
                    duration: 25,
                    repeat: Infinity,
                    ease: "easeInOut",
                    delay: 5
                }}
                className="absolute -right-1/4 top-1/2 size-[600px] rounded-full bg-indigo-50/40 blur-[100px]"
            />

            <motion.div
                animate={{
                    scale: [1, 1.3, 1],
                    opacity: [0.2, 0.3, 0.2],
                }}
                transition={{
                    duration: 18,
                    repeat: Infinity,
                    ease: "easeInOut",
                    delay: 2
                }}
                className="absolute -bottom-1/4 left-1/3 size-[700px] rounded-full bg-cyan-50/30 blur-[120px]"
            />

            {/* Subtle Grid Pattern Overlay */}
            <div
                className="absolute inset-0 opacity-40"
                style={{
                    backgroundImage: `linear-gradient(rgba(0, 0, 0, 0.02) 1px, transparent 1px), 
                                      linear-gradient(90deg, rgba(0, 0, 0, 0.02) 1px, transparent 1px)`,
                    backgroundSize: '100px 100px'
                }}
            />
        </div>
    );
}
