'use client';

import React, { useRef } from "react";
import { useScroll, useTransform, motion } from "framer-motion";
import { cn } from "@/lib/utils";

export const StickyScroll = ({
    content,
    contentClassName,
}: {
    content: {
        title: string;
        description: string;
        content?: React.ReactNode;
    }[];
    contentClassName?: string;
}): JSX.Element => {
    const [activeCard, setActiveCard] = React.useState(0);
    const ref = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({
        // target: ref,
        container: ref,
        offset: ["start start", "end end"],
    });
    const cardLength = content.length;

    useTransform(
        scrollYProgress,
        [0, 1 / cardLength, 1],
        [0, 1, 1],
    );

    return (
        <motion.div
            className="no-scrollbar relative flex h-[30rem] justify-center space-x-10 overflow-y-auto rounded-md p-10"
            ref={ref}
            onScroll={(e: React.UIEvent<HTMLDivElement>) => {
                const target = e.currentTarget;
                const scrollTop = target.scrollTop;
                const scrollHeight = target.scrollHeight;
                const clientHeight = target.clientHeight;
                const scrollPercentage = scrollTop / (scrollHeight - clientHeight);

                // Calculate active card based on scroll percentage
                const active = Math.round(scrollPercentage * (cardLength - 1));
                if (active !== activeCard) {
                    setActiveCard(active);
                }
            }}
        >
            <div className="div relative flex items-start px-4">
                <div className="max-w-2xl">
                    {content.map((item, index) => (
                        <div key={item.title + index} className="my-20">
                            <motion.h2
                                initial={{
                                    opacity: 0,
                                }}
                                animate={{
                                    opacity: activeCard === index ? 1 : 0.3,
                                }}
                                className="text-2xl font-bold text-slate-100"
                            >
                                {item.title}
                            </motion.h2>
                            <motion.p
                                initial={{
                                    opacity: 0,
                                }}
                                animate={{
                                    opacity: activeCard === index ? 1 : 0.3,
                                }}
                                className="mt-10 max-w-sm text-lg text-slate-300"
                            >
                                {item.description}
                            </motion.p>
                        </div>
                    ))}
                    <div className="h-40" />
                </div>
            </div>
            <div
                style={{ background: "linear-gradient(to bottom right, var(--cyan-500), var(--emerald-500))" }}
                className={cn(
                    "hidden lg:block h-60 w-80 rounded-md sticky top-10 overflow-hidden",
                    contentClassName
                )}
            >
                {content[activeCard].content ?? null}
            </div>
        </motion.div>
    );
};
