export interface CCTVProduct {
    id: string;
    name: string;
    category: 'Specialty' | 'Turret Cameras' | 'Security Systems';
    image: string;
    description: string;
    features: string[];
    pdf?: string;
}

export const CCTV_PRODUCTS: CCTVProduct[] = [
    // Specialty Products
    {
        id: 'tandemvu-speed-dome',
        name: 'TandemVu 6+4 MP 32X ColorVu & IR Acusense Panoramic Network Speed Dome',
        category: 'Specialty',
        image: '/images/newcctv/DS-2SE7C432MWG-EB26F0.png',
        description: 'The Hikvision TandemVu is a high-performance panoramic network speed dome camera featuring TandemVu technology. It combines 6 MP + 4 MP resolution with 32X optical zoom, ColorVu for vibrant low-light imaging, and IR AcuSense for intelligent security detection.',
        features: [
            'Dual-lens system – Captures both panoramic and zoomed-in details simultaneously',
            'Ultra-clear imaging – 6 MP & 4 MP resolution with 32X optical zoom for sharp visuals',
            '24/7 vivid color – ColorVu technology ensures bright, full-color images even in low light',
            'Smart security – AcuSense AI-driven detection minimizes false alarms for accurate monitoring'
        ],
        pdf: '/images/newcctv/DS-2SE7C432MWG.pdf'
    },
    {
        id: 'ip-video-intercom',
        name: 'IP Video Intercom Kit',
        category: 'Security Systems',
        image: '/images/newcctv/DS-KIS613.png',
        description: 'The Hikvision IP Video Intercom Kit is a complete IP video intercom kit designed for residential or small business use. It includes a high-quality indoor monitor and an outdoor door station with a built-in camera for secure communication.',
        features: [
            '7" color touch screen indoor monitor for clear video and easy control',
            'Supports two-way audio for direct communication with visitors',
            'Supports video recording and remote unlocking features',
            'Includes a weatherproof outdoor door station with HD camera'
        ],
        pdf: '/images/newcctv/data2.pdf'
    },
    {
        id: 'colorvu-strobe-turret',
        name: '4 MP ColorVu Strobe Light and Audible Warning Fixed Turret Network Camera',
        category: 'Turret Cameras',
        image: '/images/newcctv/DS-2CD2347G2-LSU.png',
        description: 'The Hikvision 4 MP turret camera featuring ColorVu technology, a strobe light, and an audible warning system. It provides full-color video and an active deterrence mechanism for enhanced security.',
        features: [
            '4 MP resolution for clear and detailed video footage',
            'ColorVu technology for bright, full-color images even at night',
            'Integrated strobe light and audible warning to deter intruders',
            'Built-in microphone for capturing audio along with video'
        ],
        pdf: '/images/newcctv/DS-2CD2347G2-LSU.pdf'
    },
    {
        id: 'solar-powered-camera',
        name: 'Solar-Powered Network Camera',
        category: 'Specialty',
        image: '/images/newcctv/Solar.jpg',
        description: 'The Solar-Powered Network Camera from Hikvision offers an energy-efficient solution for remote security needs, utilizing solar power for continuous operation in off-grid locations.',
        features: [
            'Solar-powered design for sustainable, off-grid operation',
            'HD video capture for reliable surveillance',
            'Weatherproof and rugged for outdoor environments',
            'Integrated with Hikvision\'s powerful video management software'
        ],
        pdf: '/images/newcctv/Solar.pdf'
    },
    {
        id: 'parking-management',
        name: 'Parking Management System',
        category: 'Security Systems',
        image: '/images/newcctv/parking-manage.jpg',
        description: 'The Hikvision Parking Management System offers automated control and monitoring of parking lots and garages, improving efficiency and security.',
        features: [
            'Automated entry/exit control',
            'Real-time monitoring of parking spaces',
            'Integrated with camera-based vehicle identification',
            'Supports payment gateway integration for automated billing'
        ],
        pdf: '/images/newcctv/Parking-Solution.pdf'
    },
    {
        id: 'turret-1-3mp',
        name: '1.3 MP EXIR Turret Network Camera',
        category: 'Turret Cameras',
        image: '/images/turret/img-1.png',
        description: 'EXIR Turret Network Camera provides important new technology for any security application. The 2.8 mm, 4 mm, 6 mm, 8 mm, and 12 mm lens options provide 92.5° to 22° viewing angles.',
        features: [
            'Minimum Illumination: 0.01lux @ (F1.2, AGC ON), 0 lux with IR',
            '1280 x 960 Resolution @ 30 fps',
            '2.8 mm, 4 mm, 6 mm, 8 mm, and 12 mm lens options',
            'H.264+, H.264, MJPEG compression',
            'EXIR Range up to 100 ft (30 m)',
            '12 VDC and PoE (802.3af)'
        ],
        pdf: '/images/turret/turret1.pdf'
    },
    {
        id: 'turret-2mp',
        name: '2 MP Outdoor IR Network Turret Camera',
        category: 'Turret Cameras',
        image: '/images/turret/img-2.png',
        description: 'Outdoor IR Turret Camera provides high definition network output. It supports H.265+ video compression technology, which assures savings in bandwidth and storage.',
        features: [
            'Minimum Illumination: Color: 0.028 Lux @ (f/2.0, AGC on)',
            'Up to 1920 x 1080 Resolution',
            '2.8 mm and 4 mm Fixed Lens Options',
            'H.265+/H.265/H.264+/H.264',
            'Main Stream: 30 fps (1920 × 1080, 1280 × 960, 1280 × 720)',
            'EXIR 2.0 Range Up to 100 ft (30 m)',
            '12 VDC ± 25% (PoE 802.3af), maximum 7.5 W'
        ],
        pdf: '/images/turret/turret2.pdf'
    },
    {
        id: 'turret-4mp',
        name: '4 MP Outdoor IR Network Turret Camera',
        category: 'Turret Cameras',
        image: '/images/turret/img-3.png',
        description: 'Outdoor IR Turret Camera provides high definition network output. It supports H.265+ video compression technology, which assures savings in bandwidth and storage.',
        features: [
            'Minimum Illumination: Color: 0.018 lux @ (f/2.0, AGC on), 0 lux with IR',
            'Up to 2688 x 1520 Resolution',
            '2.8 mm and 4 mm Fixed Lens Options',
            'H.265+/H.265/H.264+/H.264',
            'Main Stream: 30 fps (2688 × 1520, 2560 × 1440, 2304 × 1296, 1920 × 1080)',
            'EXIR 2.0 Range Up to 100 ft (30 m)',
            '12 VDC ± 25% (PoE 802.3af), maximum 7.5 W'
        ],
        pdf: '/images/turret/turret3.pdf'
    },
    {
        id: 'turret-8mp',
        name: '8 MP Outdoor IR Network Turret Camera',
        category: 'Turret Cameras',
        image: '/images/turret/img-5.png',
        description: 'The Hikvision Outdoor IR Turret Camera provides high definition network output. It supports H.265+ video compression technology, which assures savings in bandwidth and storage.',
        features: [
            'Minimum Illumination: Color: 0.028 lux @ (f/2.0, AGC on), 0 lux with IR',
            'Up to 3840 x 2160 Resolution @ 15 fps',
            '2.8 mm Fixed Lens Option',
            'H.265+/H.265/H.264+/H.264',
            'Main Stream: 15 fps (3840 × 2160), 20fps (3072 × 1728), 30 fps (2560 × 1440, 1920 × 1080, 1280 × 720)',
            'EXIR 2.0 Range Up to 100 ft (30 m)',
            '12 VDC ± 25% (PoE 802.3af), maximum 7.5 W'
        ],
        pdf: '/images/turret/turret5.pdf'
    },
    {
        id: 'panovu-180',
        name: '180° Stitched 8 MP PanoVu Camera',
        category: 'Specialty',
        image: '/images/turret/img1.jpg',
        description: 'The Hikvision PanoVu Panoramic Outdoor Dome Camera features four lenses to stitch together a 180° horizontal field of view (2.8 mm: 90° vertical) in Panorama view. Modes include Panorama1, Panorama + ePTZ, Divided Panorama, and Original for flexible viewing.',
        features: [
            '180° Splicing Image To Present All Scenes Covered by the Camera',
            'Built-In Heater, Ultra-Low Temperature Start up to -40° F (-40° C)',
            'Smart Human Density Counting and Public Behavior Analysis To Increase Public Area Safety',
            'H.265+, H.264+',
            'Water/Dust (IP67) and Vandal (IK10) Resistant',
            'IR Range: Four IR LEDs, up to 66 ft (20 m)',
            '12 VDC, 1.6 A, maximum 24 W'
        ],
        pdf: '/images/turret/spec1.pdf'
    },
    {
        id: 'panovu-32mp',
        name: '32 MP Multi-Sensor PanoVu Series Panoramic Outdoor Dome Camera',
        category: 'Specialty',
        image: '/images/turret/img2.jpg',
        description: 'The Hikvision PanoVu Series of Panoramic Outdoor Dome Cameras feature four lenses to stitch together a 180° horizontal field of view (95° vertical) in Panorama view. Modes include Panorama + ePTZ and Divided Panorama for flexible viewing.',
        features: [
            'Minimum Illumination: Color: 0.012 lux @ (ƒ/1.4, AGC on) B/W: 0.0012 lux @ (ƒ/1.4, AGC on), 0 lux with IR',
            'Maximum Resolution: (4 x 2032) H × 3616 V @ 30 fps (Divided Panorama), 3840 × 2160 Stitched Panorama Image + 10 ePTZ 1920 × 1080 Images (Panorama + ePTZ)',
            'Horizontal FOV 180°, Vertical FOV 95°',
            'Focal Length 2.8 mm, four lenses',
            'H.265, H.264',
            'Four IR LEDs, 66 ft (20 m) IR Range',
            '12 VDC (802.3at, class 4), 17 W'
        ],
        pdf: '/images/turret/spec2.pdf'
    }
];
