export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const ACCESSORIES_PRODUCTS: Product[] = [
    {
        id: "plantronics-cs500",
        name: "Plantronics CS500 Series Wireless Headsets",
        description: "Legendary CS family setting a new wireless standard for desk phone communication. Lightest DECT headset on the market.",
        features: [
            "Range up to 350 feet",
            "Up to 9 hours talk time",
            "One-touch call answer/end",
            "Conference up to 3 headsets",
            "Advanced wideband audio"
        ],
        image: "/images/headsets/CS500.jpg",
        pdf: "/images/accessories/CS540_Headset.pdf",
        category: "Headsets"
    },
    {
        id: "jabra-biz-2300",
        name: "Jabra Biz 2300 Series",
        description: "Professional-grade headset designed for contact centers. Durable, lightweight, and offering world-class sound quality.",
        features: [
            "Breath-resistant microphone",
            "Kevlar-reinforced cords",
            "360-degree boom arm rotation",
            "Noise-cancelling microphone",
            "All-day wearing comfort"
        ],
        image: "/images/headsets/thumb/2300.jpeg",
        pdf: "/images/accessories/jabra2300.pdf",
        category: "Headsets"
    },
    {
        id: "jabra-gn2100",
        name: "Jabra GN2100 Series",
        description: "Award-winning headsets for business professionals. Unsurpassed sound quality in an ultra-lightweight design.",
        features: [
            "Sleek, lightweight design",
            "Choice of boom arms",
            "Noise-cancelling options",
            "Works in all office environments",
            "Crystal clear conversation"
        ],
        image: "/images/headsets/gn2100.jpg",
        category: "Headsets"
    },
    {
        id: "music-on-hold",
        name: "OHP-6000 Music-On-Hold System",
        description: "MP3 Music-On-Hold audio system with on-board memory. Keep your callers engaged while they wait.",
        features: [
            "16MB On-board memory",
            "Supports MP3 and WMA",
            "USB 1.1 Interface",
            "6-line backlit display",
            "Built-in monitor speaker"
        ],
        image: "/images/accessories/73420music.jpg",
        pdf: "/images/accessories/73420music.pdf",
        category: "Audio"
    }
];
