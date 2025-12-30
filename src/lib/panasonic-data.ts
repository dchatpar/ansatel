export interface PanasonicProduct {
    id: string;
    name: string;
    category: 'PBX Systems' | 'Digital Phones' | 'IP Phones' | 'Wireless Phones';
    image: string;
    description: string;
    features: string[];
    pdf?: string;
    videoLinks?: { title: string; url: string }[];
}

export const PANASONIC_PRODUCTS: PanasonicProduct[] = [
    // PBX Systems
    {
        id: 'kx-ns700',
        name: 'KX-NS700',
        category: 'PBX Systems',
        image: '/images/panasonic/KXNS700.jpg',
        description: 'The KX-NS700 is sufficient capacity for legacy and IP ports, and Expansion Cabinets can be used to expand the system when you want. The KX-NS700 can support the needs of supervisors in call centres, such as queue announcements, live status monitoring, activity reports, automatic conversation recording and Network Attached Storage (NAS).',
        features: [
            'Hybrid PBX Unified Communications platform, with rich IP functionality, wireless connectivity, mobile integration and Communication Assistant (CA)',
            'Smart Hybrid system',
            'Call Centre capability',
            'IP Networking',
            '6 to 288 extensions'
        ],
        pdf: '/images/panasonic/KXNS700.pdf',
        videoLinks: [
            { title: 'Disaster Recovery', url: 'https://www.youtube.com/watch?v=7o49ft1Sq0w' },
            { title: 'Mobile Integration', url: 'https://www.youtube.com/watch?v=nm0C5iZpNG8' },
            { title: 'Call Center', url: 'https://www.youtube.com/watch?v=L7BdUX_0RsM' },
            { title: 'Why Choose NS-Series?', url: 'https://www.youtube.com/watch?v=iPRhw5YQy5Y' }
        ]
    },
    {
        id: 'kx-ns1000',
        name: 'KX-NS1000',
        category: 'PBX Systems',
        image: '/images/panasonic/KX_NS1000.jpg',
        description: 'Based on IP networking technologies, the NS1000 combines advanced telephony features with a scalable framework of applications that have been carefully chosen and optimized for a variety of business types, whether based on a single site or distributed globally.',
        features: [
            'Modular solution',
            'Integrated applications',
            'Wireless DECT systems for mobility',
            'Desktop integration and application support',
            'Scalability with direct support for up to 1,000 users',
            'Computer telephony interface (CRM tools)',
            'Unified messaging',
            'Communication Assistant software',
            'Built in fax server',
            'Email integration',
            'Simple call centre',
            'Low power consumption',
            'Eco mode'
        ],
        pdf: '/images/panasonic/NS1000.pdf',
        videoLinks: [
            { title: 'Product Demo', url: 'https://www.youtube.com/watch?v=nnYNyu_DTUA' },
            { title: 'Disaster Recovery', url: 'https://www.youtube.com/watch?v=7o49ft1Sq0w' },
            { title: 'Mobile Integration', url: 'https://www.youtube.com/watch?v=nm0C5iZpNG8' }
        ]
    },
    {
        id: 'kx-nsx2000',
        name: 'KX-NSX1000 and KX-NSX2000',
        category: 'PBX Systems',
        image: '/images/panasonic/KX-NSX2000.jpg',
        description: 'The KX-NSX is ideal for any company with scalability. Supports up to 2,000 users and provides connectability for up to 32 sites with the KX-NS series for seamless communication.',
        features: [
            'Supports up to 2,000 users',
            'Connectability for up to 32 sites',
            'Sharing of up to 128 tenants',
            'Unified messaging',
            'Office directory'
        ],
        pdf: '/images/panasonic/KX-NSX-1000-and-2000-Brochure.pdf'
    },
    {
        id: 'kx-ncp500',
        name: 'KX-NCP500/1000 IP PBX',
        category: 'PBX Systems',
        image: '/images/panasonic/NCP500_1000.jpg',
        description: 'KX-NCPs (Network Communication Platform) IP PBX control units have up to 68 extensions and 60 COs. Simple to deploy, administer and maintain - the Panasonic KX-NCPs unify communications solution.',
        features: [
            'Up to 40 digital/128 IP extensions and 64 portable stations',
            'Analog, digital and IP network connections',
            '120 minute integrated voicemail (ESVM) for up to 125 messages (64 OGM)',
            'Server less solution for Panasonic CTI software (Communication Assistant)',
            'Built-in 5 user licence (Communication Assistant)'
        ],
        pdf: '/images/panasonic/NCP500_1000.pdf'
    },
    {
        id: 'kx-tda30',
        name: 'KX-TDA30',
        category: 'PBX Systems',
        image: '/images/panasonic/TDA30.jpg',
        description: 'The KX-TDA30 is a hybrid IP PBX system to fulfill our customer\'s requirements today and into the future. It can be configured to meet their present needs and expand as applications grow or change.',
        features: [
            'Up to 52 extensions (analogue, digital)',
            'Intelligent call handling',
            'Cordless telephone (DECT)',
            'Computer telephony integration (CTI)',
            'Suitable for small/medium size businesses'
        ],
        pdf: '/images/panasonic/TDA30.pdf'
    },

    // Digital Phones
    {
        id: 'kx-dt543b',
        name: 'KX-DT543B',
        category: 'Digital Phones',
        image: '/images/panasonic/KX_DT543B.jpg',
        description: 'The sleek, ultra-modern designed KX-DT543 Digital Proprietary Telephone takes you to a new dimension in audio experience through excellent HD quality audio on every phone.',
        features: [
            '3-Line, 24-Character Graphical Display with Backlight',
            '24 Flexible Outside Line (CO) Keys',
            'Speakerphone with HD Audio',
            'Headset Jacks',
            'Extra Device Port (XDP) / Digital XDP'
        ],
        pdf: '/images/panasonic/DT543_May2014.pdf'
    },
    {
        id: 'kx-dt546b',
        name: 'KX-DT546B',
        category: 'Digital Phones',
        image: '/images/panasonic/KX_DT546B.jpg',
        description: 'The sleek, ultra-modern designed KX-DT546 Digital Proprietary Telephone takes you to a new dimension in audio experience through excellent HD quality audio on every phone.',
        features: [
            '6-Line, 24-Character Graphical Display with Backlight',
            '24 Flexible Outside Line (CO) Keys',
            'Speakerphone with HD Audio',
            'Headset Jacks',
            'Extra Device Port (XDP) / Digital XDP'
        ],
        pdf: '/images/panasonic/DT546_May2014.pdf'
    },
    {
        id: 'kx-dt521b',
        name: 'KX-DT521B',
        category: 'Digital Phones',
        image: '/images/panasonic/KX_DT521B.jpg',
        description: 'The sleek, ultra-modern designed KX-DT521 Digital Proprietary Telephone takes you to a new dimension in audio experience through excellent HD quality audio on every phone.',
        features: [
            '1-Line, 16-Character Graphical Display with Backlight',
            '8 Flexible Outside Line (CO) Keys',
            'Speakerphone with HD Audio',
            'Headset Jacks',
            'Digital XDP (Digital Extra Device Port)'
        ],
        pdf: '/images/panasonic/DT521_May2014.pdf'
    },
    {
        id: 'kx-dt343',
        name: 'KX-DT343',
        category: 'Digital Phones',
        image: '/images/panasonic/DT343.jpg',
        description: 'The ergonomically designed KX-DT343B telephones offer a host of state-of-the-art functions to meet the needs of the demanding customer.',
        features: [
            '3 line backlit display',
            '24 programmable buttons',
            'Full duplex speakerphone',
            'Extra device port (XDP) / Digital DXDP',
            'Tilt angle (7-steps)',
            'Support for DSS modules: 12 button (KX-NT303B) or 60 button (KX-DT390B)',
            'Built-in USB module (optional)',
            'Headset jack',
            'Navigator pad with [ENTER] key'
        ],
        pdf: '/images/panasonic/DT343.pdf'
    },
    {
        id: 'kx-dt346',
        name: 'KX-DT346',
        category: 'Digital Phones',
        image: '/images/panasonic/DT346.jpg',
        description: 'The ergonomically designed KX-DT346B telephones offer a host of state-of-the-art functions to meet the needs of the demanding customer.',
        features: [
            '6 line backlit display',
            '24 programmable buttons',
            'Full duplex speakerphone',
            'Extra device port (XDP) / Digital DXDP',
            'Tilt angle (7-steps)',
            'Support for DSS modules: 12 button (KX-NT303B) or 60 button (KX-DT390B)',
            'Built-in USB module (optional)',
            'Headset jack',
            'Navigator pad with [ENTER] key'
        ],
        pdf: '/images/panasonic/DT346.pdf'
    },
    {
        id: 'kx-t7633',
        name: 'KX-T7633',
        category: 'Digital Phones',
        image: '/images/panasonic/T7633.jpg',
        description: 'Digital Proprietary phone with advanced features.',
        features: [
            '3-Line Back-lit Display',
            '24 Programmable CO Keys with Dual-Colour LED',
            '12 Feature Keys',
            'Tilt-Angle Adjustment',
            '4-LCD Soft Keys',
            'Direction Station Selection (DSS) Keys with Busy Lamp Field (BLF)',
            'eXtra Device Port (XDP) and Digital eXtra Device Port (DXDP)',
            'Optional KX-T7601 USB Module Connectable',
            'Optional KX-T7603 12 Button Add-on Module Connectable',
            'Navigation Pad',
            'Full Duplex Speaker Phone',
            'Volume Control',
            '2.5 mm Headset Jack',
            'Wall Mount'
        ],
        pdf: '/images/panasonic/T7633.pdf'
    },

    // IP Phones
    {
        id: 'kx-nt553b',
        name: 'KX-NT553B',
        category: 'IP Phones',
        image: '/images/panasonic/NT553.jpg',
        description: 'The sleek, ultra-modern designed KX-NT553 IP Proprietary Telephone takes you to a new dimension in audio experience through excellent HD quality audio on every phone.',
        features: [
            '3-Line, 24-Character Graphical Display with Backlight',
            '24 Self-Labelling Backlit Flexible Outside Line (CO) Keys',
            'Speakerphone with HD Audio',
            'Headset Jacks',
            'Optional CO Key Module',
            'Dual Gbit Ethernet Ports'
        ],
        pdf: '/images/panasonic/NT553_Dec2013.pdf'
    },
    {
        id: 'kx-nt556b',
        name: 'KX-NT556B',
        category: 'IP Phones',
        image: '/images/panasonic/NT556.jpg',
        description: 'The sleek, ultra-modern designed KX-NT556 IP Proprietary Telephone takes you to a new dimension in audio experience through excellent HD quality audio on every phone.',
        features: [
            '6-Line, 24-Character Graphical Display with Backlight',
            '36 Self-Labelling Backlit Flexible Outside Line (CO) Keys',
            'Speakerphone with HD Audio',
            'Headset Jacks',
            'Optional CO Key Module',
            'Dual Gbit Ethernet Ports'
        ],
        pdf: '/images/panasonic/NT556_Dec2013.pdf'
    },
    {
        id: 'kx-nt543-546',
        name: 'KX-NT543/546',
        category: 'IP Phones',
        image: '/images/panasonic/KX_NT543.jpg',
        description: 'The Panasonic KX-NT500 series are IP desktop phones designed for business users who require feature-rich telephony devices to compliment their constantly changing business needs.',
        features: [
            'General office use',
            '3-Line LCD display (KX-NT543)',
            '6-Line LCD display (KX-NT546)',
            'Full duplex speakerphone with wideband audio and HD voice',
            'Electronic hook switch (EHS)',
            'Gigabit Ethernet ports (x2)',
            'PoE (Power over Ethernet)',
            'Extended handset cords',
            'Lower standby power consumption'
        ],
        pdf: '/images/panasonic/NT543.pdf'
    },
    {
        id: 'kx-nt551b',
        name: 'KX-NT551B',
        category: 'IP Phones',
        image: '/images/panasonic/NT551.jpg',
        description: 'The sleek, ultra-modern designed KX-NT551 IP Proprietary Telephone takes you to a new dimension in audio experience through excellent HD quality audio on every phone.',
        features: [
            '1-Line, 16-Character Graphical Display with Backlight',
            '8 Flexible Outside Line (CO) Keys',
            'Speakerphone with HD Audio',
            'Headset Jacks',
            'Dual Gbit Ethernet Ports'
        ],
        pdf: '/images/panasonic/NT551_Dec2013.pdf'
    },
    {
        id: 'kx-nt630',
        name: 'KX-NT630',
        category: 'IP Phones',
        image: '/images/panasonic/KX_NT630.jpg',
        description: 'The Panasonic KX-NT630 is an advanced IP Proprietary Telephone designed for business users who require a feature-rich telephony device to compliment their constantly changing business needs.',
        features: [
            'General office / Executive users',
            '6-Line Monochrome LCD with Backlight',
            '6x 4 pages Flexible Function Key',
            'Self-Labeling for Flexible Function Key',
            'Built-in Bluetooth',
            'PoE (Power over Ethernet)',
            'EHS supported',
            'Lower standby power consumption'
        ],
        pdf: '/images/panasonic/KX-NT680_630.pdf'
    },
    {
        id: 'kx-nt680',
        name: 'KX-NT680',
        category: 'IP Phones',
        image: '/images/panasonic/KX_NT680.jpg',
        description: 'The Panasonic KX-NT680 is an advanced IP Proprietary Telephone designed for business users who require a feature-rich telephony device to compliment their constantly changing business needs.',
        features: [
            'General office / Executive users',
            '480 x 272 pixel Colour TFT LCD',
            '12 x 4 pages Flexible Function Key (KX-NT680)',
            'Self-Labeling for Flexible Function Key',
            'Built-in Bluetooth',
            'PoE (Power over Ethernet)',
            'EHS supported',
            'Lower standby power consumption'
        ],
        pdf: '/images/panasonic/KX-NT680_630.pdf'
    },
    {
        id: 'kx-nt560',
        name: 'KX-NT560',
        category: 'IP Phones',
        image: '/images/panasonic/KX_NT560.jpg',
        description: 'The Panasonic KX-NT560 is an advanced IP desktop phone designed for business users who require a feature-rich telephony device to compliment their constantly changing business needs.',
        features: [
            'General office / Executive users',
            '4.4" Monochrome LCD',
            'Paper free labeling',
            'Full duplex speakerphone with wideband audio and HD voice',
            'Built-in Bluetooth',
            'Electronic hook switch (EHS)',
            'Gigabit Ethernet ports (x2)',
            'PoE (Power over Ethernet)',
            'Extended handset cords',
            'Lower standby power consumption'
        ],
        pdf: '/images/panasonic/NT560.pdf'
    },

    // Wireless Phones
    {
        id: 'kx-tca185',
        name: 'KX-TCA185',
        category: 'Wireless Phones',
        image: '/images/panasonic/KX-TCA185.jpg',
        description: 'Wireless Proprietary Telephone with essential features.',
        features: [
            '1.8 inch Colour LCD',
            'Noise Reduction',
            '3 Soft Keys',
            'Vibration'
        ],
        pdf: '/images/panasonic/TCA185.pdf'
    },
    {
        id: 'kx-tca285',
        name: 'KX-TCA285',
        category: 'Wireless Phones',
        image: '/images/panasonic/KX-TCA285.jpg',
        description: 'Wireless Proprietary Telephone with Bluetooth.',
        features: [
            '1.8 inch Colour LCD',
            'Noise Reduction',
            '3 Soft Keys',
            'Vibration',
            'Built-in Bluetooth'
        ],
        pdf: '/images/panasonic/TCA285.pdf'
    },
    {
        id: 'kx-tca385',
        name: 'KX-TCA385',
        category: 'Wireless Phones',
        image: '/images/panasonic/KX-TCA385.jpg',
        description: 'Rugged Wireless Proprietary Telephone with IP65 protection.',
        features: [
            '1.8 inch Colour LCD',
            'IP65 Compliant Dust Protection and Splash Resistance',
            'Noise Reduction',
            '3 Soft Keys',
            'Vibration',
            'Built-in Bluetooth'
        ],
        pdf: '/images/panasonic/TCA385.pdf'
    }
];
