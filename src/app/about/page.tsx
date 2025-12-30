'use client'
import React from 'react'
import Image from 'next/image'
import { motion } from 'framer-motion'
import { PageHero } from '@/components/ui/PageHero'
import { Quote } from 'lucide-react'
import { COMPANY_INFO } from '@/lib/constants'

// Testimonials data extracted from testimonials.php
const TESTIMONIALS = [
    {
        text: "Everything worked like a charm, no dead drops, and you and your boys worked like crazy to get the impossible done on time! You and your crew are the best! I wish I knew about your company years ago! Would have saved me soo much trouble!",
        author: "Kevin Elsdon",
        role: "Canpages"
    },
    {
        text: "We are writing today to express our appreciation of the excellent service we received in our recent need for onsite service. From the first moment, making the arrangements with Indy to the timely arrival of Hector, we noted how professional and efficient the process was. We wanted you to be aware of our gratitude for the high quality and professional service we received.",
        author: "Kathleen Doyle",
        role: "Office Manager at KOBE Japanese Steak House"
    },
    {
        text: "I had no complaints at all - your service has always been excellent and prompt and everybody I have dealt with has been very knowledgeable and professional.",
        author: "Kevin Hannet",
        role: "Connect Communities"
    },
    {
        text: "My dealership group have been clients of yours for years and the extraordinary actions your company took recently deserve a special word of thanks. This welcome response to our unfortunate event served to remind us that you, as our chosen communications partner, obviously view our relationship from an advantageous point-of-view for us. It has served as another reaffirmation of that decision we made so long ago to become your client. Thank you very much to your company for your exemplary service for so many years.",
        author: "Aziz A. Ahamed",
        role: "President of Destination Auto Group"
    },
    {
        text: "Impressive web site, typical of the style and commitment of your organization. I realized while viewing your site that we (McRae Electric) have been dealing with Ansatel since 1983, when we installed our first phone system (Vantage). You have been providing our needs with your timely service and provided upgrades as our company has grown. We have been fortunate to also collaborate in providing our respective company's services to supply, install and commission phone systems for other organizations (BC Ferries). I'm confident that Ansatel will continue to be involved in the needs and growth of McRae Electric.",
        author: "Mike Gabriele",
        role: "McRae Electric"
    },
    {
        text: "Thank you so much for all your help and we have been extremely pleased with all the service we have received from Ansatel! Now I know why we forwarded all our telephone systems over to your guys while I was working at Sound Plus, you give the best service in the city as far as I am concerned. Thanks again.",
        author: "Jairus Korpa",
        role: "Korpa Residence"
    }
]

export default function AboutPage(): JSX.Element {
    return (
        <div className="bg-slate-50">
            <PageHero
                title="About Ansatel"
                subtitle="Connecting Vancouver businesses with excellence since 1983."
                image="/images/slider/hero_van_refined.png"
            />

            {/* History & Mission Section - From company_profile.php */}
            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-16 lg:grid-cols-2 lg:items-center">
                        <motion.div
                            initial={{ opacity: 0, x: -50 }}
                            whileInView={{ opacity: 1, x: 0 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8 }}
                        >
                            <span className="mb-4 inline-block rounded-full bg-blue-100 px-4 py-1.5 text-sm font-bold text-[#0096c9]">
                                Our Story
                            </span>
                            <h2 className="mb-6 text-4xl font-bold text-slate-900 lg:text-5xl">
                                40+ Years of Communications Excellence
                            </h2>
                            <div className="space-y-6 text-lg text-slate-600">
                                <p>
                                    Ansatel Communications first opened its doors in <span className="font-bold text-slate-800">1983</span>.
                                    Ever since, our dedicated staff of communications and technology experts have lived and breathed communications excellence.
                                </p>
                                <p>
                                    We believe in treating each client individually. First, we visit your location and assess your needs to determine what is required to solve your telecommunications problems today.
                                </p>
                                <p>
                                    Next, we develop a personalized telecommunications strategy to set you up for smooth growth transitions into the future. Once we've finished our installation, we make ourselves available to you 24/7 for all of your service needs.
                                </p>
                                <div className="border-l-4 border-[#0096c9] bg-white p-6 shadow-sm">
                                    <p className="font-medium italic text-slate-800">
                                        "Our goal is always to provide each client with a customized solution that suits both their business goals and their technology budgets to provide the best and ongoing service that exceeds expectations."
                                    </p>
                                </div>
                            </div>
                        </motion.div>

                        <motion.div
                            initial={{ opacity: 0, scale: 0.95 }}
                            whileInView={{ opacity: 1, scale: 1 }}
                            viewport={{ once: true }}
                            transition={{ duration: 0.8 }}
                            className="relative aspect-square overflow-hidden rounded-3xl shadow-2xl lg:aspect-auto lg:h-[600px]"
                        >
                            <Image
                                src="/images/slider/hero_office_refined.png"
                                alt="Ansatel Office Environment"
                                fill
                                className="object-cover"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent"></div>
                        </motion.div>
                    </div>
                </div>
            </section>

            {/* Testimonials Section - From testimonials.php */}
            <section className="bg-slate-900 py-24 text-white">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="mb-16 text-center">
                        <span className="mb-4 inline-block rounded-full bg-white/10 px-4 py-1.5 text-sm font-bold text-[#0096c9] backdrop-blur-sm">
                            Client Success
                        </span>
                        <h2 className="text-4xl font-bold lg:text-5xl">What Our Clients Say</h2>
                    </div>

                    <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                        {TESTIMONIALS.map((testimonial, index) => (
                            <motion.div
                                key={index}
                                initial={{ opacity: 0, y: 30 }}
                                whileInView={{ opacity: 1, y: 0 }}
                                viewport={{ once: true }}
                                transition={{ duration: 0.5, delay: index * 0.1 }}
                                className="relative flex flex-col justify-between rounded-3xl bg-white/5 p-8 backdrop-blur-md transition-colors hover:bg-white/10"
                            >
                                <Quote className="mb-6 size-10 text-[#0096c9]/40" />
                                <p className="mb-6 flex-1 font-medium leading-relaxed text-slate-300">
                                    "{testimonial.text}"
                                </p>
                                <div>
                                    <div className="font-bold text-white">{testimonial.author}</div>
                                    <div className="text-sm text-[#0096c9]">{testimonial.role}</div>
                                </div>
                            </motion.div>
                        ))}
                    </div>
                </div>
            </section>

            {/* CTA Section */}
            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6 text-center">
                    <h2 className="mb-6 text-4xl font-bold text-slate-900">Ready to Upgrade Your Communications?</h2>
                    <p className="mb-10 text-xl text-slate-600">
                        Join the hundreds of Vancouver businesses that trust Ansatel for their voice, data, and security needs.
                    </p>
                    <div className="flex flex-wrap justify-center gap-6">
                        <a
                            href="/contact"
                            className="inline-flex items-center justify-center rounded-full bg-[#0096c9] px-8 py-4 text-lg font-bold text-white shadow-xl shadow-blue-500/20 transition-all hover:scale-105 hover:bg-[#0078a1]"
                        >
                            Contact Our Experts
                        </a>
                        <a
                            href={`tel:${COMPANY_INFO.phoneRaw}`}
                            className="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-8 py-4 text-lg font-bold text-slate-900 shadow-sm transition-all hover:border-[#0096c9]/50 hover:bg-slate-50"
                        >
                            Call {COMPANY_INFO.phone}
                        </a>
                    </div>
                </div>
            </section>
        </div>
    )
}
