export interface AccessControlProduct {
    id: string;
    name: string;
    category: 'Card Readers' | 'Biometric';
    image: string;
    description: string;
    features: string[];
    pdf?: string;
}

export const ACCESS_CONTROL_PRODUCTS: AccessControlProduct[] = [
    {
        id: 'solark',
        name: 'SOLARK - Keypad & Multi-Technology Proximity Card Reader',
        category: 'Card Readers',
        image: '/images/access-control/solark.jpg',
        description: 'CDVI proximity card readers are recognized worldwide, having won several awards for their innovative design. CDVI has a full and varied range of proximity card readers to meet all of your needs. This includes mini, mullion, vandal-resistant and card reader/keypad combinations.',
        features: [
            'Touch sensitive keypad',
            'Keypad code of 4 to 8 digits',
            'Reads CDVI and most popular 26-bits Wiegand card encoding',
            'High performance read range',
            'Innovative design',
            'Illuminated card reader (Blue, green and red)',
            'Audible and visual feedback',
            'PCB sealed in epoxy',
            'Polycarbonate construction',
            'Easy to mount',
            'Available in Black (SOLARKPB) or White (SOLARKPW)',
            'Dimensions: 90 (L) x 130 (H) x 35mm (D)'
        ]
    },
    {
        id: 'nano',
        name: 'NANO - Mini Proximity Card Reader',
        category: 'Card Readers',
        image: '/images/access-control/nano.jpg',
        description: 'CDVI proximity card readers are recognized worldwide, having won several awards for their innovative design. CDVI has a full and varied range of proximity card readers to meet all of your needs. This includes mini, mullion, vandal-resistant and card reader/keypad combinations.',
        features: [
            'Reads CDVI 26-bits Wiegand card encoding',
            'High performance read range',
            'Innovative design',
            'Illuminated card reader (Blue, green and red)',
            'Audible and visual feedback',
            'PCB sealed in epoxy',
            'Polycarbonate construction',
            'Easy to mount',
            'Available in Black (NANOPB) or White (NANOPW)',
            'Compact dimensions: 43 (L) x 70 (H) x 23mm (D)'
        ]
    },
    {
        id: 'biosys',
        name: 'BIOSYS 1 - Biometric Fingerprint Reader',
        category: 'Biometric',
        image: '/images/access-control/BIOSYS.jpg',
        description: 'BIOSYS 1 is a stylish standalone biometric reader programmed with simple configuration and user cards instead of a PC and software. This fingerprint reader is made from the latest technologies, with a sleek design that suits all environments.',
        features: [
            'Standalone biometric fingerprint reader',
            'Simple configuration with user cards - no PC or software required',
            'Manages up to 500 users in standalone mode',
            'Super simple enrollment process',
            'Unique ID card matched to fingerprints',
            'Wiegand output for integration with existing systems',
            'Sleek design suitable for all environments',
            'Cost-effective security solution',
            'Latest fingerprint recognition technology'
        ],
        pdf: '/images/access-control/BIOSYS.pdf'
    }
];
