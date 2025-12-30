export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const CONFERENCE_PRODUCTS: Product[] = [
    {
        id: "polycom-trio-8800",
        name: "Polycom Trio 8800",
        description: "The smart hub for your group collaboration. Polycom Trio 8800 offers the best-ever audio experience for large conference rooms.",
        features: [
            "20-foot microphone pickup",
            "360° microphone coverage",
            "Polycom NoiseBlock technology",
            "5-inch color touchscreen",
            "Wi-Fi and Bluetooth connectivity"
        ],
        image: "/images/conference/PolycomTrio8800.jpg",
        category: "Conference Phones"
    },
    {
        id: "polycom-trio-8500",
        name: "Polycom Trio 8500",
        description: "Ideal for mid-sized conference rooms. Delivers legendary audio quality and an intuitive interface.",
        features: [
            "14-foot microphone pickup",
            "360° microphone coverage",
            "Polycom NoiseBlock technology",
            "Designed for medium-sized rooms",
            "Microsoft Teams certified options"
        ],
        image: "/images/conference/PolycomTrio8500.jpg",
        category: "Conference Phones"
    }
];
