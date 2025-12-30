'use client';

import React from 'react';
import Image from 'next/image';
import Link from 'next/link';
import { PiCheckCircleFill, PiFilePdfDuotone, PiArrowRight } from 'react-icons/pi';
import { Button } from '@/components/ui/button';

interface Product {
    title: string;
    image?: string;
    description?: string;
    features: string[];
    pdfLink?: string;
    pdfLabel?: string;
}

interface ProductListProps {
    products: Product[];
}

function ProductCard({ product, index }: { product: Product; index: number }): JSX.Element {
    const isEven = index % 2 === 0;

    return (
        <div className="group relative isolate flex flex-col gap-8 overflow-hidden rounded-[2.5rem] bg-white p-8 shadow-sm ring-1 ring-slate-200 transition-all hover:shadow-2xl hover:ring-slate-300 lg:flex-row lg:items-center lg:gap-16 lg:p-12">

            {/* Image Section */}
            <div className={`relative flex aspect-square w-full max-w-sm flex-none items-center justify-center lg:w-1/3 ${isEven ? 'lg:order-1' : 'lg:order-2'}`}>
                <div className="absolute inset-0 -z-10 rounded-full bg-gradient-to-tr from-[#0096c9]/10 to-transparent opacity-0 blur-3xl transition-opacity duration-700 group-hover:opacity-100" />
                {product.image ? (
                    <Image
                        src={product.image}
                        alt={product.title}
                        width={400}
                        height={400}
                        className="size-full object-contain p-4 transition-transform duration-500 group-hover:scale-110"
                    />
                ) : (
                    <div className="flex size-64 items-center justify-center rounded-full bg-slate-50 text-slate-300">
                        No Image
                    </div>
                )}
            </div>

            {/* Content Section */}
            <div className={`flex flex-col gap-6 lg:w-2/3 ${isEven ? 'lg:order-2' : 'lg:order-1'}`}>
                <div>
                    <h3 className="text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                        {product.title}
                    </h3>
                    <div className="mt-4 h-1 w-20 rounded-full bg-[#0096c9]" />
                </div>

                {product.description && (
                    <p className="text-lg leading-relaxed text-slate-600">
                        {product.description}
                    </p>
                )}

                <div className="grid gap-3 sm:grid-cols-2">
                    {product.features.map((feature, i) => (
                        <div key={i} className="flex items-start gap-2">
                            <PiCheckCircleFill className="mt-1 size-5 shrink-0 text-[#0096c9]" />
                            <span className="text-slate-700">{feature}</span>
                        </div>
                    ))}
                </div>

                <div className="mt-4 flex flex-wrap gap-4">
                    <Button asChild size="lg" className="rounded-full bg-[#0096c9] px-8 text-base font-semibold hover:bg-[#0078a1]">
                        <Link href="/contact">
                            Request Quote
                            <PiArrowRight className="ml-2 size-4" />
                        </Link>
                    </Button>

                    {product.pdfLink && (
                        <Button asChild variant="outline" size="lg" className="rounded-full border-slate-200 text-base font-semibold text-slate-700 hover:bg-slate-50 hover:text-[#0096c9]">
                            <a href={product.pdfLink} target="_blank" rel="noopener noreferrer">
                                <PiFilePdfDuotone className="mr-2 size-5" />
                                {product.pdfLabel || "Download Specs"}
                            </a>
                        </Button>
                    )}
                </div>
            </div>
        </div>
    );
}

export function ProductList({ products }: ProductListProps): JSX.Element {
    return (
        <section className="bg-slate-50 py-24">
            <div className="flex flex-col gap-12">
                {products.map((product, index) => (
                    <ProductCard key={index} product={product} index={index} />
                ))}
            </div>
        </section>
    );
}
