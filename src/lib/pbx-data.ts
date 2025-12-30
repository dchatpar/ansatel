export interface PBXProduct {
    id: string;
    name: string;
    category: 'NEC' | 'Grandstream';
    image: string;
    description: string;
    features: string[];
    pdf?: string;
}

export const PBX_PRODUCTS: PBXProduct[] = [
    {
        id: 'nec-sl2100',
        name: 'NEC SL2100',
        category: 'NEC',
        image: '/images/NEC_SL2100-system-apac_v2.jpg',
        description: 'The NEC SL2100 is a powerful and flexible communication platform designed for small to medium-sized businesses. It combines traditional telephony with modern IP technology.',
        features: [
            'Web-Based Unified Communication Client',
            'VoIP Enabled',
            'Unified Messaging',
            'Music on Hold',
            'Mobility / BYOD / Remote Extension',
            'Auto Attendant',
            'Audio Conferencing',
            'Video Conferencing & Collaboration'
        ],
        pdf: '/images/NEC_NS_SL2100_8page-APAC.pdf'
    },
    {
        id: 'nec-sv9100',
        name: 'NEC SV9100',
        category: 'NEC',
        image: '/images/nec-new/SV9100 PBX phone system.PNG',
        description: 'The SV9100 is NEC\'s flagship communication platform, offering advanced features for growing businesses that demand reliability and scalability.',
        features: [
            'Video Conferencing, Document & Screen Sharing',
            '4 Free Video Conferencing Channels',
            'Deskphone Control',
            'Browser Phone',
            'Latest Upgradeable',
            'Easily Configured',
            'Supports VoIP, Traditional TDM or SIP Technology'
        ],
        pdf: '/images/nec-new/NEC SV9100 Brochure.pdf'
    },
    {
        id: 'nec-dt900s-32lcgs',
        name: 'NEC DT900S 32LCGS',
        category: 'NEC',
        image: '/images/univerge-nec/DT900S_32LCGS.jpg',
        description: 'Premium executive desktop terminal with 32-button LCD display, offering superior functionality and ease of use for demanding business environments.',
        features: [
            'Multicolor lamp',
            'Directories',
            'HD audio quality',
            'Adjustable stand',
            'High-quality handset',
            'Intuitive & interactive navigation',
            'Hotdesking',
            'Security',
            'Power over Ethernet (PoE)',
            'Flexibility with add-on modules'
        ],
        pdf: '/images/univerge-nec/NEC-DT900.pdf'
    },
    {
        id: 'nec-dt900s-6dgs',
        name: 'NEC DT900S 6DGS',
        category: 'NEC',
        image: '/images/univerge-nec/DT900S_6DGS.jpg',
        description: 'Mid-range desktop terminal with 6-button display, perfect for general office use with professional-grade features.',
        features: [
            'Multicolor lamp',
            'Directories',
            'HD audio quality',
            'Adjustable stand',
            'High-quality handset',
            'Intuitive & interactive navigation',
            'Hotdesking',
            'Security',
            'Power over Ethernet (PoE)',
            'Flexibility with add-on modules'
        ],
        pdf: '/images/univerge-nec/NEC-DT900.pdf'
    },
    {
        id: 'nec-dt900s-32tcgs',
        name: 'NEC DT900S 32TCGS',
        category: 'NEC',
        image: '/images/univerge-nec/DT900S_32TCGS.jpg',
        description: 'Advanced touchscreen desktop terminal with 32-button capability, combining modern touch interface with traditional button functionality.',
        features: [
            'Multicolor lamp',
            'Directories',
            'HD audio quality',
            'Adjustable stand',
            'High-quality handset',
            'Intuitive & interactive navigation',
            'Hotdesking',
            'Security',
            'Power over Ethernet (PoE)',
            'Flexibility with add-on modules'
        ],
        pdf: '/images/univerge-nec/NEC-DT900.pdf'
    },
    {
        id: 'nec-dck-60-1',
        name: 'NEC DCK-60-1 Console',
        category: 'NEC',
        image: '/images/univerge-nec/DCK-60-1.jpg',
        description: 'Professional attendant console designed for receptionists and operators, providing efficient call handling and management.',
        features: [
            'Multicolor lamp',
            'Directories',
            'HD audio quality',
            'Adjustable stand',
            'High-quality handset',
            'Intuitive & interactive navigation',
            'Hotdesking',
            'Security',
            'Power over Ethernet (PoE)',
            'Flexibility with add-on modules'
        ],
        pdf: '/images/univerge-nec/NEC-DT900.pdf'
    },
    {
        id: 'grandstream-gxp2170',
        name: 'Grandstream GXP2170',
        category: 'Grandstream',
        image: '/images/grandstream/gxp2170.webp',
        description: 'High-end IP phone with color display, perfect for busy executives and professionals who need advanced call management features.',
        features: [
            'High-definition color display',
            '12 lines with 6 SIP accounts',
            'Gigabit Ethernet support',
            'Built-in Bluetooth support',
            'HD audio for superior sound quality',
            'Intuitive user interface',
            'PoE (Power over Ethernet) support'
        ],
        pdf: '/images/grandstream/GXP2170.pdf'
    },
    {
        id: 'grandstream-gxp2130',
        name: 'Grandstream GXP2130',
        category: 'Grandstream',
        image: '/images/grandstream/gxp2130.webp',
        description: 'Mid-range IP phone offering excellent value with professional features for everyday business communication.',
        features: [
            'Backlit LCD display',
            '3-line keys with 3 SIP accounts',
            'HD audio quality with wideband codec support',
            'Built-in PoE support',
            'Full-duplex speakerphone',
            'Advanced security encryption for SIP signaling and media'
        ],
        pdf: '/images/grandstream/GXP2130.pdf'
    },
    {
        id: 'grandstream-ucm6300a',
        name: 'Grandstream UCM6300A',
        category: 'Grandstream',
        image: '/images/grandstream/UCM6300.webp',
        description: 'Enterprise-grade IP PBX system supporting up to 2000 users, ideal for medium to large businesses requiring robust unified communications.',
        features: [
            'Built-in audio conferencing',
            'Supports up to 2000 users and 200 concurrent calls',
            'Expandable with additional gateway modules',
            'High availability with failover support',
            'Unified communications platform',
            'Advanced security features'
        ],
        pdf: '/images/grandstream/UCM6300.pdf'
    },
    {
        id: 'grandstream-ucm6302a',
        name: 'Grandstream UCM6302A',
        category: 'Grandstream',
        image: '/images/grandstream/UCM6302.webp',
        description: 'Advanced IP PBX with comprehensive unified communications features, supporting voice, video, and data integration.',
        features: [
            'Advanced IP PBX with VoIP, video, and unified communications',
            'Supports up to 2000 users and 200 concurrent calls',
            'Supports video conferencing and SIP trunks',
            'Advanced call routing and auto attendant',
            'Multiple call queues and ring groups',
            'Built-in security with encrypted communications'
        ],
        pdf: '/images/grandstream/UCM6300.pdf'
    }
];
