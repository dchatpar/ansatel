'use client';

import React from 'react';
import { PageHero } from '@/components/ui/PageHero';
import { CTAStrip } from '@/components/ui/CTAStrip';

export default function PrivacyPage(): JSX.Element {
    return (
        <main className="bg-slate-50">
            <PageHero
                title="Privacy Policy"
                subtitle="Your privacy is important to us. Review our data practices below."
                image="/images/slider/hero_office_refined.png"
            />

            <section className="py-24">
                <div className="container mx-auto max-w-4xl px-6">
                    <div className="prose prose-slate prose-headings:text-slate-900 prose-a:text-[#0096c9] max-w-none rounded-2xl bg-white p-10 shadow-sm ring-1 ring-slate-100">
                        <p>
                            This Privacy Policy applies to the website and other websites associated with such URL (collectively the "Website") operated by Ansatel. By using the Website, you consent to the practices described herein. We may update this Privacy Policy from time to time to reflect company and customer feedback.
                        </p>

                        <h3>Collection of your Personal Information</h3>
                        <p>
                            Ansatel may collect through some portions of the Website personal identifiable information, such as your name, address, telephone number, and email address ("Personal Information"). We may also collect anonymous demographic and usage pattern information which is not unique to you, such as your geographic area, age, gender, preferences, interests, favorites, log-in frequency, purchase history, and usage history.
                        </p>
                        <p>
                            When you access or use the Website and any features contained therein, we also automatically collect technical information about your computer hardware and software. This information can include your IP address, browser type, domain names, access times, and referring web site addresses, etc.
                        </p>

                        <h3>Use of your Personal Information</h3>
                        <p>We use your Personal Information to:</p>
                        <ul>
                            <li>Operate the Website and provide the services we offer</li>
                            <li>Deliver the services you request</li>
                            <li>Provide technical support</li>
                            <li>Verify transactions</li>
                            <li>Investigate alleged fraud or misconduct</li>
                            <li>Send you newsletters (if opted-in)</li>
                            <li>Inform you about other products, services, events, and promotions</li>
                        </ul>

                        <h3>Security of your Personal Information</h3>
                        <p>
                            We use commercially reasonable efforts to secure your Personal Information from unauthorized access, use, or disclosure. We secure the Personal Information you provide on computer servers in a controlled, secure environment, protected from unauthorized access, use, or disclosure. We also use industry-standard encryption, such as the Secure Socket Layer (SSL) protocol, to protect certain kinds of information transmitted through the Website.
                        </p>

                        <h3>Contact Information</h3>
                        <p>
                            Please contact us at email address: <a href="mailto:info@ansatel.com">info@ansatel.com</a> If you have any questions or comments regarding this Privacy Policy.
                        </p>
                    </div>
                </div>
            </section>

            <CTAStrip />
        </main>
    );
}
