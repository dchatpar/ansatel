export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const NURSE_CALL_PRODUCTS: Product[] = [
    {
        id: "dcc-ex",
        name: "Direct Care Connect DCC EX",
        description: "An alarm management application that not only escalates and records alarm response time for each caregiver, but also the frequency and associated urgency of each alarm.",
        features: [
            "Immediate two-way communication",
            "Resident location tracking",
            "Powerful reporting",
            "Wide compatibility with alarm devices",
            "Escalation tracking"
        ],
        image: "/images/nurse-call-system/2.jpg",
        pdf: "/images/nurse-call-system/MW_NCS_BROCHURE_FINAL_V1.pdf",
        category: "Alarm Management"
    },
    {
        id: "kx-dtu100",
        name: "KX-DTU100 Digital Terminal",
        description: "Digital Communication Terminal that provides rapid but smooth communication in an assisted living facility. Designed for reliability and ease of use.",
        features: [
            "2-Way Communication",
            "Superior Voice Quality",
            "One Touch Button operation",
            "Battery-less design",
            "Easy wall mounting"
        ],
        image: "/images/nurse-call-system/1.jpg",
        pdf: "/images/nurse-call-system/MW_NCS_BROCHURE_FINAL_V1.pdf",
        category: "Communication Terminal"
    }
];
