'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';
import { PiQuestion, PiCaretDown } from 'react-icons/pi';

export default function FAQPage(): JSX.Element {
    const faqs = [
        {
            question: "My message light is always on, even when I have checked all my messages, how do I turn it off?",
            answer: "To manually turn off the light, dial Intercom *700 plus the extension number."
        },
        {
            question: "My message light does not turn on?",
            answer: "Dial Intercom 165, enter password. Press 5 to setup message waiting notification. Press 1 to change the message waiting lamp status, make sure it is enabled."
        },
        {
            question: "The alarm light on my system is on, what does this mean?",
            answer: "The alarm light can go on in an event of a power failure or reboot of the phone system and is not something to be concerned about."
        },
        {
            question: "How do I check my messages from outside the office?",
            answer: "To listen to your messages or change your greeting from outside the office: 1. Dial the office phone number, wait for voicemail to answer. 2. Ask whoever answered the phone to transfer you to your voice mail. You will hear your own greeting. DURING your greeting, press [#][6][*] plus your extension or mailbox number."
        },
        {
            question: "How do I forward my extension to my cell phone?",
            answer: "Intercom *71029 [cell number]."
        },
        {
            question: "If I have questions or need work done on the phone system, who do I contact?",
            answer: "Please send an email to service@ansatel.com and someone will get back to you immediately."
        }
    ];

    return (
        <main className="bg-slate-50">
            <PageHero
                title="Frequently Asked Questions"
                subtitle="Common questions and support for your business phone systems."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6">
                    <div className="space-y-4">
                        {faqs.map((faq, index) => (
                            <details key={index} className="group rounded-2xl bg-white shadow-sm ring-1 ring-slate-100 open:shadow-md open:ring-blue-100">
                                <summary className="flex cursor-pointer items-center justify-between p-6 font-bold text-slate-900 marker:content-none hover:text-[#0096c9]">
                                    <div className="flex items-center gap-4">
                                        <div className="flex size-8 items-center justify-center rounded-full bg-blue-50 text-[#0096c9]">
                                            <PiQuestion className="size-5" />
                                        </div>
                                        {faq.question}
                                    </div>
                                    <PiCaretDown className="size-5 text-slate-400 transition-transform group-open:rotate-180" />
                                </summary>
                                <div className="ml-14 border-t border-slate-100 px-6 pb-6 pt-4 leading-relaxed text-slate-600">
                                    {faq.answer}
                                </div>
                            </details>
                        ))}
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
