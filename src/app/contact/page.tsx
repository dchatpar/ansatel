'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { ContactForm } from '@/components/ui/ContactForm';
import { COMPANY_INFO } from '@/lib/constants';
import { PiMapPinDuotone, PiPhoneDuotone, PiEnvelopeDuotone, PiClockDuotone } from 'react-icons/pi';

export default function ContactPage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Contact Us"
                subtitle="We're here to help with your communications needs 24/7."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-7xl px-6">
                    <div className="grid gap-16 lg:grid-cols-2">
                        {/* Info Column */}
                        <div className="flex flex-col gap-10">
                            <div>
                                <h2 className="mb-6 text-3xl font-bold text-slate-900">Get in Touch</h2>
                                <p className="text-lg leading-relaxed text-slate-600">
                                    Whether you need a new system quote, technical support, or have a general inquiry, our team is ready to assist.
                                </p>
                            </div>

                            <div className="grid gap-8 sm:grid-cols-2">
                                <div className="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition-shadow hover:shadow-md">
                                    <div className="flex size-12 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                        <PiMapPinDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="mb-1 font-bold text-slate-900">Visit Us</h3>
                                        <p className="text-slate-600">{COMPANY_INFO.address.street}</p>
                                        <p className="text-slate-600">{COMPANY_INFO.address.city}, {COMPANY_INFO.address.province}</p>
                                        <p className="text-slate-600">{COMPANY_INFO.address.postalCode}</p>
                                    </div>
                                </div>

                                <div className="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition-shadow hover:shadow-md">
                                    <div className="flex size-12 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                        <PiPhoneDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="mb-1 font-bold text-slate-900">Call Us</h3>
                                        <p className="mb-1 font-medium text-slate-600 transition-colors group-hover:text-[#0096c9]"><a href={`tel:${COMPANY_INFO.phoneRaw}`}>{COMPANY_INFO.phone}</a></p>
                                        <p className="text-sm text-slate-500">Toll Free: {COMPANY_INFO.tollFree}</p>
                                        <p className="text-sm text-slate-500">24/7 Support Available</p>
                                    </div>
                                </div>

                                <div className="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition-shadow hover:shadow-md">
                                    <div className="flex size-12 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                        <PiEnvelopeDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="mb-1 font-bold text-slate-900">Email Us</h3>
                                        <p className="text-slate-600"><a href={`mailto:${COMPANY_INFO.email}`} className="hover:text-[#0096c9]">{COMPANY_INFO.email}</a></p>
                                        <p className="text-slate-600"><a href={`mailto:${COMPANY_INFO.serviceEmail}`} className="hover:text-[#0096c9]">{COMPANY_INFO.serviceEmail}</a></p>
                                    </div>
                                </div>

                                <div className="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-100 transition-shadow hover:shadow-md">
                                    <div className="flex size-12 items-center justify-center rounded-xl bg-blue-50 text-[#0096c9]">
                                        <PiClockDuotone className="size-6" />
                                    </div>
                                    <div>
                                        <h3 className="mb-1 font-bold text-slate-900">Office Hours</h3>
                                        <p className="text-slate-600">Mon - Fri: 8:30 AM - 5:00 PM</p>
                                        <p className="text-slate-600">Sat - Sun: Closed</p>
                                        <p className="mt-1 text-xs text-slate-400">*24/7 Emergency Service for Clients</p>
                                    </div>
                                </div>
                            </div>

                            {/* Embedded Map */}
                            <div className="overflow-hidden rounded-2xl shadow-lg ring-1 ring-slate-900/5">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5209.433620491507!2d-123.06294659999999!3d49.24385809999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x548676a5e8a3c59f%3A0xcc389a78bb120c3c!2s2148%20Kingsway%2C%20Vancouver%2C%20BC%20V5N%202T5!5e0!3m2!1sen!2sca!4v1721777541937"
                                    width="100%"
                                    height="300"
                                    style={{ border: 0 }}
                                    allowFullScreen
                                    loading="lazy"
                                    referrerPolicy="no-referrer-when-downgrade"
                                ></iframe>
                            </div>
                        </div>

                        {/* Form Column */}
                        <div className="h-fit lg:sticky lg:top-32">
                            <ContactForm />
                        </div>
                    </div>
                </div>
            </section>
        </main>
    );
}
