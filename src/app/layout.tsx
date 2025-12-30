import type { Metadata } from 'next'
import { Inter } from 'next/font/google'
import './globals.css'
import { Header } from '@/components/layout/Header'
import { Footer } from '@/components/layout/Footer'

const inter = Inter({ subsets: ['latin'], variable: '--font-inter' })

export const metadata: Metadata = {
    title: {
        default: 'Ansatel Communications Inc. | Business Phone Systems Vancouver',
        template: '%s | Ansatel Communications'
    },
    description: 'Ansatel is a leading company providing Panasonic Business Phone Systems, Voice Mail Systems, Unified Communication for large and small offices in Vancouver since 1983. Available 24/7 for all of your service needs.',
    keywords: ['Panasonic phone Systems', 'Business telephone system', 'Voice Mail Services', 'Unified Communication', 'VOIP Solutions', 'Vancouver', 'British Columbia'],
    authors: [{ name: 'Ansatel Communications Inc.' }],
    creator: 'Ansatel Communications Inc.',
    publisher: 'Ansatel Communications Inc.',
    formatDetection: {
        email: false,
        address: false,
        telephone: false,
    },
    metadataBase: new URL('https://ansatel.com'),
    alternates: {
        canonical: '/',
    },
    openGraph: {
        title: 'Ansatel Communications Inc. | Business Phone Systems Vancouver',
        description: 'Leading provider of business phone systems, VOIP, security solutions in Vancouver since 1983',
        url: 'https://ansatel.com',
        siteName: 'Ansatel Communications',
        locale: 'en_CA',
        type: 'website',
    },
    twitter: {
        card: 'summary_large_image',
        title: 'Ansatel Communications Inc.',
        description: 'Business Phone Systems & Security Solutions in Vancouver',
        creator: '@ansatel',
    },
    robots: {
        index: true,
        follow: true,
        googleBot: {
            index: true,
            follow: true,
            'max-video-preview': -1,
            'max-image-preview': 'large',
            'max-snippet': -1,
        },
    },
}

import BackgroundAnimation from '@/components/layout/BackgroundAnimation'

export default function RootLayout({
    children,
}: {
    children: React.ReactNode
}): JSX.Element {
    return (
        <html lang="en" suppressHydrationWarning>
            <head>
                <link rel="icon" href="/favicon.ico" />
                <meta name="theme-color" content="#2563eb" />
            </head>
            <body className={`${inter.variable} font-sans antialiased`}>
                <BackgroundAnimation />
                <div className="relative flex min-h-screen flex-col">
                    <Header />
                    <main className="flex-1">{children}</main>
                    <Footer />
                </div>
            </body>
        </html>
    )
}
