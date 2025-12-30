'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiQuotesFill, PiUserCircleDuotone } from 'react-icons/pi';

export default function TestimonialsPage(): JSX.Element {
    const testimonials = [
        {
            quote: "Everything worked like a charm, no dead drops, and you and your boys worked like crazy to get the impossible done on time! You and your crew are the best! I wish I knew about your company years ago! Would have saved me soo much trouble!",
            author: "Kevin Elsdon",
            company: "Canpages"
        },
        {
            quote: "We are writing today to express our appreciation of the excellent service we received in our recent need for onsite service. From the first moment, making the arrangements with Indy to the timely arrival of Hector, we noted how professional and efficient the process was. We wanted you to be aware of our gratitude for the high quality and professional service we received.",
            author: "Kathleen Doyle",
            title: "Office Manager",
            company: "KOBE Japanese Steak House"
        },
        {
            quote: "I had no complaints at all - your service has always been excellent and prompt and everybody I have dealt with has been very knowledgeable and professional.",
            author: "Kevin Hannet",
            company: "Connect Communities"
        },
        {
            quote: "My dealership group have been clients of yours for years and the extraordinary actions your company took recently deserve a special word of thanks. This welcome response to our unfortunate event served to remind us that you, as our chosen communications partner, obviously view our relationship from an advantageous point-of-view for us. It has served as another reaffirmation of that decision we made so long ago to become your client. Thank you very much to your company for your exemplary service for so many years.",
            author: "Aziz A. Ahamed",
            title: "President",
            company: "Destination Auto Group"
        },
        {
            quote: "Impressive web site, typical of the style and commitment of your organization. I realized while viewing your site that we (McRae Electric) have been dealing with Ansatel since 1983, when we installed our first phone system (Vantage). You have been providing our needs with your timely service and provided upgrades as our company has grown. We have been fortunate to also collaborate in providing our respective company's services to supply, install and commission phone systems for other organizations (BC Ferries). I'm confident that Ansatel will continue to be involved in the needs and growth of McRae Electric.",
            author: "Mike Gabriele",
            company: "McRae Electric"
        },
        {
            quote: "Thank you so much for all your help and we have been extremely pleased with all the service we have received from Ansatel! Now I know why we forwarded all our telephone systems over to your guys while I was working at Sound Plus, you give the best service in the city as far as I am concerned. Thanks again.",
            author: "Jairus Korpa",
            company: "Korpa Residence"
        }
    ];

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Client Testimonials"
                subtitle="Don't just take our word for it. Hear from our long-term partners."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                        {testimonials.map((item, index) => (
                            <div
                                key={index}
                                className="flex flex-col rounded-2xl bg-white p-8 shadow-sm ring-1 ring-slate-100 transition-all hover:-translate-y-1 hover:shadow-xl"
                            >
                                <div className="mb-6 text-[#0096c9]/20">
                                    <PiQuotesFill className="size-10" />
                                </div>
                                <p className="mb-8 grow text-lg italic leading-relaxed text-slate-600">
                                    "{item.quote}"
                                </p>
                                <div className="mt-auto flex items-center gap-4 border-t border-slate-100 pt-6">
                                    <div className="flex rounded-full bg-slate-100 p-2 text-slate-400">
                                        <PiUserCircleDuotone className="size-8" />
                                    </div>
                                    <div>
                                        <h4 className="font-bold text-slate-900">{item.author}</h4>
                                        <p className="text-sm font-medium text-[#0096c9]">
                                            {item.title ? `${item.title}, ` : ''}{item.company}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
