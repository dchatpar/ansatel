export interface PolycomProduct {
    id: string;
    name: string;
    category: 'Desk Phones' | 'Conference Phones';
    image: string;
    description: string;
    features: string[];
    pdf?: string;
}

export const POLYCOM_PRODUCTS: PolycomProduct[] = [
    {
        id: 'vvx250',
        name: 'Polycom VVX250',
        category: 'Desk Phones',
        image: '/images/univerge-nec/VVX250.jpg',
        description: 'Entry-level business phone with smart features and enterprise-grade call quality. Perfect for workspaces needing simple, reliable connectivity.',
        features: [
            'Easy set up and smart business features',
            'Enterprise-grade call quality',
            'Ideal for simple connectivity needs',
            'Cost-effective solution',
            'Reliable performance'
        ],
        pdf: '/images/univerge-nec/VVX250.pdf'
    },
    {
        id: 'vvx350',
        name: 'Polycom VVX350',
        category: 'Desk Phones',
        image: '/images/univerge-nec/VVX350.jpg',
        description: 'Mid-range business phone with color display and superior audio quality. Features Poly HD Voice and Acoustic Clarity for crystal-clear conversations.',
        features: [
            'Six line keys with a 3.5 inch color LCD display (320 x 240 pixels)',
            'Crystal clear sound with Poly HD Voice and Poly Acoustic Clarity',
            'Full duplex speakerphone with world-class echo cancellation',
            'Easy to install anywhere with optional Poly Wi-Fi USB accessory',
            'Headset options to suit any style (USB, RJ9, EHS ports)'
        ],
        pdf: '/images/univerge-nec/VVX350.pdf'
    },
    {
        id: 'vvx450',
        name: 'Polycom VVX450',
        category: 'Desk Phones',
        image: '/images/univerge-nec/VVX450.jpg',
        description: 'Professional business phone with advanced features and intuitive interface. Designed for productivity with easy setup and training.',
        features: [
            'Up-level calls to crystal-clear conversations',
            'Boost productivity with intuitive, visual features',
            'Save time and money with easy set up and training',
            'Premium audio quality',
            'Advanced call handling features'
        ],
        pdf: '/images/univerge-nec/VVX450.pdf'
    },
    {
        id: 'vvx150',
        name: 'Polycom VVX150',
        category: 'Desk Phones',
        image: '/images/univerge-nec/VVX150.jpg',
        description: 'Compact and affordable business phone with essential features. Perfect for common areas and basic communication needs.',
        features: [
            'Two line keys with a 2.5 inch backlit monochrome display',
            'Crystal clear sound with Poly HD Voice and Poly Acoustic Clarity',
            '2 port 10/100 MBS Ethernet',
            'Reversible desk stand/wall mount',
            'Energy efficient design'
        ],
        pdf: '/images/univerge-nec/VVX150.pdf'
    },
    {
        id: 'trio8500',
        name: 'Polycom Trio 8500',
        category: 'Conference Phones',
        image: '/images/univerge-nec/Trio8500.jpg',
        description: 'Premium conference phone with advanced collaboration features. Supports multiple platforms and EagleEye cameras for complete meeting room solutions.',
        features: [
            'Connectivity to multiple platforms',
            'Versatile, modular architecture',
            'Poly NoiseBlock technology',
            'Supports a range of feature-rich EagleEye cameras',
            'Superior conference audio quality',
            'Touchscreen interface for easy control'
        ],
        pdf: '/images/univerge-nec/Trio8500.pdf'
    }
];
