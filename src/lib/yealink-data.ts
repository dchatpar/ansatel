export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const YEALINK_PRODUCTS: Product[] = [
    {
        id: "t53-t53w",
        name: "Yealink T53/T53W",
        description: "Entry-level phone, well suited for common workspace. Fully adjustable graphical display with integrated USB port.",
        features: [
            "3.7\" 360x160 graphical display",
            "Adjustable screen",
            "8 line keys, 12 SIP accounts",
            "Integrated USB port for recording",
            "Built-in Bluetooth/Wi-Fi (W models)"
        ],
        image: "/images/univerge-nec/t53w1.jpeg",
        pdf: "/images/univerge-nec/YealinkT53W.pdf",
        category: "Desk Phones"
    },
    {
        id: "t54w",
        name: "Yealink T54W",
        description: "Mid-level phone, ideal for professionals and managers with moderate call load. Features a rich color display.",
        features: [
            "4.3\" 480x272 color display",
            "10 line keys, 16 SIP accounts",
            "Built-in Bluetooth 4.2",
            "Built-in Dual Band Wi-Fi",
            "Adjustable screen"
        ],
        image: "/images/univerge-nec/T54W.png",
        pdf: "/images/univerge-nec/Yealink_T54W.pdf",
        category: "Desk Phones"
    },
    {
        id: "t57w",
        name: "Yealink T57W",
        description: "Premium-level phone for executives and busy managers. Large color touch display for easy navigation.",
        features: [
            "7\" 800x480 color touch display",
            "29 touch keys",
            "16 SIP accounts",
            "Built-in Bluetooth and Wi-Fi",
            "Premium industrial design"
        ],
        image: "/images/univerge-nec/T53W.png",
        pdf: "/images/univerge-nec/Yealink_T57 Datasheet.pdf",
        category: "Executive Phones"
    },
    {
        id: "t44w",
        name: "Yealink T44W",
        description: "Professional IP phone with sleek design and superior voice quality. Ideal for businesses looking for productivity tools.",
        features: [
            "4.3\" color touchscreen",
            "16 VoIP accounts",
            "Built-in Bluetooth and Wi-Fi",
            "Optima HD Voice technology",
            "Sleek design"
        ],
        image: "/images/yealink/T44W.png",
        pdf: "/images/yealink/yealinkt44.pdf",
        category: "Desk Phones"
    },
    {
        id: "t33g",
        name: "Yealink T33G",
        description: "Entry-level IP phone for small to medium businesses. Cost-effective solution for high-quality communication.",
        features: [
            "2.3\" color LCD display",
            "4 line keys",
            "High Definition Voice",
            "Dual-port Gigabit Ethernet",
            "PoE Support"
        ],
        image: "/images/yealink/T33G.png",
        pdf: "/images/yealink/yealinkt33.pdf",
        category: "Desk Phones"
    },
    {
        id: "w56h",
        name: "Yealink W56H Handset",
        description: "Premium wireless DECT handset designed for heavy call loads with long battery life.",
        features: [
            "2.4\" color display",
            "User-friendly interface",
            "18 hours talk time",
            "240 hours standby",
            "Quick charging"
        ],
        image: "/images/univerge-nec/W56H.jpg",
        pdf: "/images/univerge-nec/W56H.pdf",
        category: "Cordless"
    },
    {
        id: "w70b",
        name: "Yealink W70B Base",
        description: "High-performance DECT IP base station for small and medium-sized businesses.",
        features: [
            "Up to 20 concurrent calls",
            "Up to 10 DECT handsets",
            "TLS and SRTP security",
            "Noise Reduction System",
            "Wall mountable"
        ],
        image: "/images/univerge-nec/W60B.jpg",
        pdf: "/images/univerge-nec/Yealink W70B.pdf",
        category: "Cordless"
    }
];
