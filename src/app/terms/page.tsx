'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';

export default function TermsPage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Terms & Conditions"
                subtitle="Legal information and usage agreements."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6">
                    <div className="rounded-2xl bg-white p-12 shadow-sm ring-1 ring-slate-100">
                        <h2 className="mb-6 text-2xl font-bold text-slate-900">Terms of Service</h2>
                        <div className="prose prose-slate max-w-none text-slate-600">
                            <p>
                                Welcome to Ansatel Communications. These Terms and Conditions outline the rules and regulations for the use of our website and services.
                            </p>
                            <p className="mt-4 italic text-slate-500">
                                This section is currently being updated to reflect the latest legal guidelines and service agreements. Please check back soon for the full text.
                            </p>
                            <p className="mt-4">
                                If you have urgent questions regarding our terms of service, please contact us directly at <a href="mailto:info@ansatel.com" className="text-[#0096c9] hover:underline">info@ansatel.com</a> or call <strong>604-872-6500</strong>.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    );
}
