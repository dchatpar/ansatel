'use client';

import React from 'react';
import { PiPaperPlaneRight, PiUser, PiEnvelope, PiPhone, PiBuildings, PiTag, PiChatText, PiMapPin, PiCube } from 'react-icons/pi';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Label } from '@/components/ui/label';

export function ContactForm(): JSX.Element {
    function handleSubmit(e: React.FormEvent<HTMLFormElement>): void {
        e.preventDefault();
        // eslint-disable-next-line no-console
        console.log("Form submitted - Thanks for contacting Ansatel!");
        // In production, this would send to an API endpoint
    }

    return (
        <form onSubmit={handleSubmit} className="space-y-6 rounded-2xl bg-white p-8 shadow-xl ring-1 ring-slate-900/5">
            <h3 className="mb-6 text-2xl font-bold text-slate-800">Send us a Message</h3>

            {/* Name & Company */}
            <div className="grid gap-5 md:grid-cols-2">
                <div className="space-y-2">
                    <div className="flex items-center gap-2">
                        <PiUser className="size-4 text-slate-400" />
                        <Label htmlFor="name">Name</Label>
                    </div>
                    <Input id="name" name="name" required placeholder="Full Name *" />
                </div>

                <div className="space-y-2">
                    <div className="flex items-center gap-2">
                        <PiBuildings className="size-4 text-slate-400" />
                        <Label htmlFor="company">Company</Label>
                    </div>
                    <Input id="company" name="company" required placeholder="Company Name *" />
                </div>
            </div>

            {/* Address */}
            <div className="space-y-2">
                <div className="flex items-center gap-2">
                    <PiMapPin className="size-4 text-slate-400" />
                    <Label htmlFor="address">Address</Label>
                </div>
                <Input id="address" name="address" required placeholder="Full Address *" />
            </div>

            {/* Email & Phone */}
            <div className="grid gap-5 md:grid-cols-2">
                <div className="space-y-2">
                    <div className="flex items-center gap-2">
                        <PiEnvelope className="size-4 text-slate-400" />
                        <Label htmlFor="email">Email</Label>
                    </div>
                    <Input id="email" type="email" name="email" required placeholder="Email Address *" />
                </div>

                <div className="space-y-2">
                    <div className="flex items-center gap-2">
                        <PiPhone className="size-4 text-slate-400" />
                        <Label htmlFor="phone">Phone</Label>
                    </div>
                    <Input id="phone" type="tel" name="phone" required placeholder="Phone Number *" />
                </div>
            </div>

            {/* Model/Brand */}
            <div className="space-y-2">
                <div className="flex items-center gap-2">
                    <PiCube className="size-4 text-slate-400" />
                    <Label htmlFor="model">Model/Brand</Label>
                </div>
                <Input id="model" name="model" required placeholder="Device or Service *" />
            </div>

            {/* Description */}
            <div className="space-y-2">
                <div className="flex items-center gap-2">
                    <PiTag className="size-4 text-slate-400" />
                    <Label htmlFor="description">Subject</Label>
                </div>
                <Textarea id="description" name="description" rows={2} required placeholder="Brief description..." />
            </div>

            {/* Message */}
            <div className="space-y-2">
                <div className="flex items-center gap-2">
                    <PiChatText className="size-4 text-slate-400" />
                    <Label htmlFor="message">Message</Label>
                </div>
                <Textarea id="message" name="message" rows={4} required placeholder="How can we help you?" />
            </div>

            <Button type="submit" size="lg" className="w-full gap-2 text-base font-bold">
                Send Message <PiPaperPlaneRight className="size-5" />
            </Button>
        </form>
    );
}
