'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { motion } from 'framer-motion';
import { TiltCard } from '@/components/ui/TiltCard';

export default function VideosPage(): JSX.Element {
    const videos = [
        {
            title: "Univerge Blue Connect",
            videoId: "nsQzwqIUW4M",
        },
        {
            title: "NEC Yealink T54W",
            videoId: "etf5VbwWOao",
        }
    ];

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Video Library"
                subtitle="Tutorials, demos, and product highlights."
                image="/images/slider/hero_tech_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
                        {videos.map((video, index) => (
                            <TiltCard key={index}>
                                <motion.div
                                    initial={{ opacity: 0, y: 20 }}
                                    whileInView={{ opacity: 1, y: 0 }}
                                    viewport={{ once: true }}
                                    transition={{ delay: index * 0.1 }}
                                    className="group relative h-full overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100"
                                >
                                    <div className="relative aspect-video w-full bg-slate-900">
                                        <iframe
                                            width="100%"
                                            height="100%"
                                            src={`https://www.youtube.com/embed/${video.videoId}`}
                                            title={video.title}
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowFullScreen
                                            className="pointer-events-auto absolute inset-0 size-full"
                                        />
                                        {/* Overlay to allow tilt interaction if iframe blocks pointer events? No, iframe needs pointer events. Tilt works on wrapper. */}
                                    </div>
                                    <div className="p-6">
                                        <h3 className="text-xl font-bold text-slate-800">{video.title}</h3>
                                        <p className="mt-2 text-sm text-slate-500">Video demonstration.</p>
                                    </div>
                                </motion.div>
                            </TiltCard>
                        ))}
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
