'use client';

import React from 'react';

import Image from 'next/image';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiUsersThreeDuotone } from 'react-icons/pi';

export default function CommunityPage(): JSX.Element {
    const initiatives = [
        {
            title: "UBC Centennial Scholars",
            content: "Ansatel participated in raising a $400,000 fund in partnership with the university’s development office. The fund is called the UBC Centennial Scholars Major Entrance Awards for Aboriginal Students.",
            image: null // No specific image listed in top text
        },
        {
            title: "Punjabi community launches aboriginal student fund",
            content: "Indo-Canadian business owners in Surrey and Vancouver hope to increase First Nations enrolment at the University of British Columbia (UBC) through a new grant. According to a 2015 UBC report, First Nations students make up 2.4% of domestic enrolment.",
            source: "https://biv.com/article/2016/09/punjabi-community-launches-aboriginal-student-fund",
            image: "/images/community/punjabi-community-launches-asf.jpg"
        },
        {
            title: "Vancouver Police Pipe Band's Cultural Tour of India",
            content: "Supporting the cultural tour with Police chief Adam Palmer and deputy chief Steve Rai.",
            image: "/images/community/5.jpg" // Using one of the images
        },
        {
            title: "Cops for Cancer",
            content: "In 1991, Sarup Mann of Ansatel along with his fellow board members founded the Canada India Education Society (CIES). CIES supports education, community development, health care and job creation in Canada and India. Over the years, CIES has collaborated to raise funds for organizations like Cops for Cancer.",
            image: "/images/community/community1.jpg"
        },
        {
            title: "SFU Student Mobility Program",
            content: "In 2013, Ansatel was a proud contributor to the 6th Annual SFU Diwali Gala. The event raises funds to support student mobility awards, which allow SFU students an opportunity to gain valuable experience by working and volunteering in cities and villages overseas.",
            image: null
        },
        {
            title: "BC Children's Hospital 2013 Night of Miracles",
            content: "The BC Children's Hospital Foundation's A Night of Miracles gala is an initiative of the South Asian community in Vancouver. In 2013, the event raised more than $369,000 to support the construction of a new BC Children's Hospital.",
            image: "/images/community/community5.jpg"
        },
        {
            title: "Carleton University Canada-India Centre",
            content: "Carleton University established the Centre of Excellence in a strong commitment to education, the environment, health and science in our communities. As a founding board member, Sarup Mann of Ansatel has been actively involved in the project.",
            image: "/images/community/community7.jpg"
        },
        {
            title: "Serving the Community School",
            content: "We are proud supporters of local education initiatives.",
            image: "/images/Community-School.jpg"
        }
    ];

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Community Involvement"
                subtitle="Giving back to the city and people that have supported us since 1983."
                image="/images/slider/hero_van_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6">
                    <div className="mb-16 text-center">
                        <div className="mb-6 inline-flex size-16 items-center justify-center rounded-full bg-blue-100 text-[#0096c9]">
                            <PiUsersThreeDuotone className="size-8" />
                        </div>
                        <h2 className="text-3xl font-bold text-slate-900">Our Commitment</h2>
                        <p className="mx-auto mt-4 max-w-2xl text-lg text-slate-600">
                            As a small local business, we believe in the importance of giving back to the community. At the heart of Vancouver is its people.
                        </p>
                    </div>

                    <div className="flex flex-col gap-16">
                        {initiatives.map((item, index) => (
                            <div key={index} className="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 transition-all hover:shadow-md">
                                {item.image && (
                                    <div className="relative h-64 w-full bg-slate-100 sm:h-80">
                                        <Image
                                            src={item.image}
                                            alt={item.title}
                                            fill
                                            className="object-cover"
                                        />
                                    </div>
                                )}
                                <div className="p-8">
                                    <h3 className="mb-4 text-2xl font-bold text-slate-900">{item.title}</h3>
                                    <p className="leading-relaxed text-slate-600">
                                        {item.content}
                                    </p>
                                    {item.source && (
                                        <div className="mt-4">
                                            <a href={item.source} target="_blank" rel="noopener noreferrer" className="text-sm font-bold text-[#0096c9] hover:underline">
                                                Read Full Article
                                            </a>
                                        </div>
                                    )}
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
