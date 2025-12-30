export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const PANASONIC_PRODUCTS: Product[] = [
    {
        id: "kx-ns700",
        name: "KX-NS700 Unified Communications Platform",
        description: "The KX-NS700 is a smart hybrid PBX system designed for small and medium-sized businesses. It offers rich IP functionality, wireless connectivity, and mobile integration.",
        features: [
            "Smart Hybrid System",
            "Call Centre Capability",
            "IP Networking",
            "Expandable from 6 to 288 extensions",
            "Built-in Unified Messaging"
        ],
        image: "/images/panasonic/KXNS700.jpg",
        pdf: "/images/panasonic/KXNS700.pdf",
        category: "Systems"
    },
    {
        id: "kx-ns1000",
        name: "KX-NS1000 Network Communications Server",
        description: "Based on IP networking technologies, the NS1000 combines advanced telephony features with a scalable framework. Ideal for both single sites and distributed global offices.",
        features: [
            "Support for up to 1,000 users",
            "Integrated Unified Messaging",
            "Computer Telephony Interface (CRM)",
            "Built-in Fax Server",
            "Low Power Consumption (Eco Mode)"
        ],
        image: "/images/panasonic/KX_NS1000.jpg",
        pdf: "/images/panasonic/NS1000.pdf",
        category: "Systems"
    },
    {
        id: "kx-nsx2000",
        name: "KX-NSX1000 / KX-NSX2000 Server",
        description: "The next-generation business communication server that supports dynamic workstyles. Ideal for companies requiring high scalability (up to 2,000 users).",
        features: [
            "Scalable up to 2,000 users",
            "Multi-site connection (up to 32 sites)",
            "Centralized Management",
            "Redundancy Support",
            "Seamless Mobile Integration"
        ],
        image: "/images/panasonic/KX-NSX2000.jpg",
        pdf: "/images/panasonic/KX-NSX-1000-and-2000-Brochure.pdf",
        category: "Systems"
    },
    {
        id: "kx-dt546b",
        name: "KX-DT546B Digital Proprietary Telephone",
        description: "Premium digital desk phone with a sleek design and excellent HD audio quality. Features a large 6-line display and intuitive navigation.",
        features: [
            "6-Line Backlit Graphical Display",
            "24 Flexible CO Keys",
            "Full Duplex Speakerphone",
            "Electronic Hook Switch (EHS)",
            "Sleek Black Design"
        ],
        image: "/images/panasonic/KX_DT546B.jpg",
        pdf: "/images/panasonic/DT546_May2014.pdf",
        category: "Phones"
    },
    {
        id: "kx-dt543b",
        name: "KX-DT543B Digital Proprietary Telephone",
        description: "Standard digital phone offering a balance of features and value. Includes a 3-line display and 24 programmable keys.",
        features: [
            "3-Line Backlit Display",
            "24 Flexible CO Keys",
            "HD Audio Quality",
            "Integrated Headset Port",
            "Wall Mountable"
        ],
        image: "/images/panasonic/KX_DT543B.jpg",
        pdf: "/images/panasonic/DT543_May2014.pdf",
        category: "Phones"
    },
    {
        id: "kx-dt521b",
        name: "KX-DT521B Digital Proprietary Telephone",
        description: "Entry-level digital phone perfect for general office use. Compact design with essential features.",
        features: [
            "1-Line Backlit Display",
            "8 Flexible CO Keys",
            "Full Duplex Speakerphone",
            "Digital XDP Support",
            "Ergonomic Design"
        ],
        image: "/images/panasonic/KX_DT521B.jpg",
        pdf: "/images/panasonic/DT521_May2014.pdf",
        category: "Phones"
    }
];
