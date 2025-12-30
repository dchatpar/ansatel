// Company Information (from original site)
export const COMPANY_INFO = {
    name: 'Ansatel Communications Inc.',
    founded: 1983,
    phone: '(604) 872-6500',
    phoneRaw: '6048726500',
    tollFree: '1-866-872-6500',
    email: 'info@ansatel.com',
    serviceEmail: 'service@ansatel.com',
    address: {
        street: '2148 Kingsway',
        city: 'Vancouver',
        province: 'BC',
        postalCode: 'V5N 2T5',
        country: 'Canada',
        full: '2148 Kingsway, Vancouver, BC, V5N 2T5, Canada'
    },
    hours: '24/7 Service Available',
    social: {
        facebook: 'https://www.facebook.com/ansatel',
        instagram: 'https://www.instagram.com/ansatelcommunicationsinc/',
        youtube: 'http://www.youtube.com/user/ansatel',
        twitter: 'https://twitter.com/ansatel',
        linkedin: 'https://www.linkedin.com/company/ansatel-communications-inc-/',
        yelp: 'http://www.yelp.ca/biz/ansatel-communications-inc-vancouver',
    },
    blog: 'https://blog.ansatel.com',
    intermedia: 'https://grey-zebra-513006.hostingersite.com/',
}

// Analytics IDs (from original site)
export const ANALYTICS = {
    googleAnalytics: 'UA-33905436-1',
    googleAds: 'AW-11238626767',
    googleAdsConversion: 'AW-11238626767/FTVdCO2syMsYEM-r_-4p',
    recaptchaSiteKey: '6Leup4MUAAAAABtDxzEdKHtFMRnZTVMbBkdpMdKv',
}

// Navigation Links
export const NAV_LINKS = {
    main: [
        { label: 'Home', href: '/' },
        { label: 'About Us', href: '/about' },
        { label: 'Products', href: '/products' },
        { label: 'Services', href: '/services' },
        { label: 'Customer Care', href: '/customer-care' },
        { label: 'Community', href: '/community' },
        { label: 'Videos', href: '/videos' },
        { label: 'Contact Us', href: '/contact' },
    ],
    top: [
        { label: 'Home', href: '/' },
        { label: 'Blog', href: COMPANY_INFO.blog, external: true },
        { label: 'Intermedia', href: COMPANY_INFO.intermedia, external: true },
        { label: 'Contact Us', href: '/contact' },
        { label: "FAQ's", href: '/faq' },
        { label: 'Sitemap', href: '/sitemap' },
    ],
}

// Product Categories
export const PRODUCT_CATEGORIES = [
    {
        name: 'VOIP / Cloud Phone Systems',
        slug: 'voip-cloud',
        description: 'Modern cloud-based phone systems for businesses of all sizes',
        icon: 'Cloud',
    },
    {
        name: 'In-House PBX Systems',
        slug: 'pbx-systems',
        description: 'On-premise telephone systems with advanced features',
        icon: 'Building',
    },
    {
        name: 'Panasonic Products',
        slug: 'panasonic',
        description: 'Complete range of Panasonic business communication solutions',
        icon: 'Phone',
    },
    {
        name: 'Yealink',
        slug: 'yealink',
        description: 'High-quality IP phones and video conferencing',
        icon: 'Video',
    },
    {
        name: 'Polycom',
        slug: 'polycom',
        description: 'Professional conferencing and collaboration solutions',
        icon: 'Users',
    },
    {
        name: 'Security & Access Control',
        slug: 'security',
        description: 'Comprehensive security and access control systems',
        icon: 'Shield',
    },
    {
        name: 'CCTV & Surveillance',
        slug: 'cctv',
        description: 'Advanced video surveillance systems',
        icon: 'Camera',
    },
    {
        name: 'Networking',
        slug: 'networking',
        description: 'Network infrastructure and data cabling solutions',
        icon: 'Network',
    },
]

// Service Categories
export const SERVICE_CATEGORIES = [
    {
        name: 'Unified Messaging',
        slug: 'unified-messaging',
        description: 'Integrated communication solutions',
    },
    {
        name: 'Card Access Systems',
        slug: 'card-access',
        description: 'Secure building access control',
    },
    {
        name: 'Security Alarm',
        slug: 'security-alarm',
        description: 'Comprehensive alarm systems',
    },
    {
        name: 'Data Cabling / LAN Configuration',
        slug: 'data-cabling',
        description: 'Professional network cabling services',
    },
    {
        name: 'Video Surveillance System',
        slug: 'video-surveillance',
        description: 'Complete surveillance solutions',
    },
]

// Partners (from original site)
export const PARTNERS = [
    { name: 'Intermedia', logo: '/images/intermedia.jpeg', url: 'https://www.intermedia.com/', scale: 1 },
    { name: 'NEC', logo: '/images/nec_logo.jpg', url: 'https://www.nec.com/en', scale: 1.2 },
    { name: 'Panasonic', logo: '/images/panasonic_logo.jpg', url: 'https://www.panasonic.com/ca/', scale: 1.2 },
    { name: 'Shaw/Rogers', logo: '/images/shaw.png', url: 'https://www.rogers.com/', scale: 2.5 },
    { name: 'Telus', logo: '/images/telus.jpg', url: 'https://www.telus.com/en/', scale: 1.1 },
    { name: 'Ubiquiti', logo: '/images/ubiquity.png', url: 'https://www.ui.com/', scale: 1.1 },
    { name: 'Hikvision', logo: '/images/hikvision.png', url: 'https://www.hikvision.com/en/', scale: 1.3 },
    { name: 'DSC', logo: '/images/dsc.jpeg', url: 'https://www.dsc.com/', scale: 1.1 },
    { name: 'Kantech', logo: '/images/kantech.png', url: 'https://www.kantech.com/', scale: 1.1 },
    { name: 'CDVI', logo: '/images/cdvi.png', url: 'https://www.cdvi.ca/', scale: 1.1 },
]

// Features for homepage
export const FEATURES = {
    voip: [
        'Increased Productivity',
        'VOIP Cloud Service',
        'Simplified Scaling & Management',
        'Softphone and Cellphone Apps',
        'Mobile and Remote Workers',
        'Enhanced Customer Experience',
        'Portal Access for Remote Management',
    ],
    inHouse: [
        'Web-Based Unified Communication Client',
        'VoIP Enabled',
        'Unified Messaging',
        'Music on Hold',
        'Mobility / BYOD / Remote Extension',
        'Auto Attendant',
        'Audio Conferencing',
        'Video Conferencing & Collaboration',
        'And more!',
    ],
    doorAccess: [
        'Door Access Systems – Lets you control who can enter a building',
        'Built-in Web Configuration – Change settings using a simple web page',
        'Face Recognition Access – Unlock doors by identifying a person\'s face',
        'Fingerprint Reader Access – Unlock doors with a fingerprint scan',
        'Scheduled Individual Access – Allows custom entry permissions for specific people',
        'Alarm Panel Integration – Works together with alarm systems',
        'Elevator Interface – Controls which floors people can access in elevators',
    ],
    cameras: [
        'Camera Systems – Monitors your property',
        'Wide-Angle or Panoramic View – Covers more area',
        'Weatherproof & Vandal-Resistant – Built for outdoors',
        'Night Vision – Sees in the dark',
        'Event & Motion Playback – Review recorded activity',
        'Remote Viewing – Watch from anywhere',
        'Human, Vehicle & Pet Detection – More accurate alerts',
        'Strobe Light, Siren & Two-Way Audio – Deter and communicate',
    ],
}
