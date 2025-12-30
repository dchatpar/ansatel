export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const VOIP_PRODUCTS: Product[] = [
    {
        id: "blue-connect",
        name: "Intermedia Blue Connect",
        description: "A fully integrated VOIP cloud service that simplifies scaling and management. Empower your team with softphone and cellphone apps for seamless communication from anywhere.",
        features: [
            "VOIP Cloud Service",
            "Simplified Scaling & Management",
            "Softphone and Cellphone Apps",
            "Mobile and Remote Workers Support",
            "Portal Access for Remote Management"
        ],
        image: "/images/nec-new/connected.jpg",
        pdf: "/images/nec-new/NEC_Univerge_Blue.pdf",
        category: "Cloud Phone System"
    },
    {
        id: "contact-center",
        name: "Contact Center Solutions",
        description: "Enhance your customer experience with a reliable contact center solution designed for productivity and business continuity.",
        features: [
            "Increased Productivity",
            "Lower Costs",
            "High Reliability",
            "Business Continuity",
            "Enhanced Customer Experience"
        ],
        image: "/images/nec-new/contact-center.jpg",
        pdf: "/images/nec-new/contact-center-document.pdf",
        category: "Contact Center"
    },
    {
        id: "blue-engage",
        name: "Blue Engage Packages",
        description: "Comprehensive engagement packages tailored for modern business needs, ensuring high reliability and simplified management.",
        features: [
            "Scalable Packages",
            "Integrated Analytics",
            "Multi-channel support",
            "Business Continuity",
            "Cost-effective"
        ],
        image: "/images/nec-new/engage.jpg",
        pdf: "/images/nec-new/BLUE ENGAGE CC Packages.pdf",
        category: "Cloud Packages"
    },
    {
        id: "blue-connect-bridge",
        name: "Intermedia Blue Connect Bridge",
        description: "Bridge your existing on-premise systems with the power of the cloud. Extend the life of your hardware while adding modern features.",
        features: [
            "Hybrid Cloud Integration",
            "Leverage Existing Hardware",
            "Add Mobile & Desktop Apps",
            "Seamless Migration Path",
            "Unified Communications"
        ],
        image: "/images/nec-new/necdt900.jpeg",
        pdf: "/images/nec-new/UNIVERGE BLUE CONNECT BRIDGE Packages.pdf",
        category: "Cloud Bridge"
    }
];
