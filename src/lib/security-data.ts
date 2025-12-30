export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const SECURITY_PRODUCTS: Product[] = [
    {
        id: "hikvision-face-terminal",
        name: "Hikvision Value Series Face Access Terminal",
        description: "High-performance face recognition terminal with advanced AI algorithms. Supports face and card authentication.",
        features: [
            "Advanced AI Face Recognition",
            "1,000 Face & 100,000 Card Capacity",
            "2MP Camera with WDR",
            "IP65 Outdoor Rated",
            "Compact Design"
        ],
        image: "/images/security-alarm-systems/DS-K1T342DWX.png",
        category: "Biometrics"
    },
    {
        id: "dsc-hs2016",
        name: "DSC PowerSeries Neo HS2016",
        description: "A feature-rich hybrid alarm control panel that scales with your business.",
        features: [
            "6 On-board zones (Expandable to 16)",
            "2 PGM Outputs",
            "8 Supervised Keypads",
            "2 Partitions",
            "500-Event Buffer"
        ],
        image: "/images/security-alarm-systems/HS2016.jpg",
        category: "Control Panels"
    },
    {
        id: "dsc-hs2032",
        name: "DSC PowerSeries Neo HS2032",
        description: "Mid-range alarm panel suitable for medium-sized commercial installations.",
        features: [
            "8 On-board zones (Expandable to 32)",
            "4 Partitions",
            "72 User Codes",
            "Template Programming",
            "Expandable to 32 Wireless Zones"
        ],
        image: "/images/security-alarm-systems/HS2032.jpg",
        category: "Control Panels"
    },
    {
        id: "dsc-hs2128",
        name: "DSC PowerSeries Neo HS2128",
        description: "High-capacity control panel for large enterprise security needs.",
        features: [
            "8 On-board zones (Expandable to 128)",
            "8 Partitions",
            "1000 User Codes",
            "1000-Event Buffer",
            "Connect up to 16 Keypads"
        ],
        image: "/images/security-alarm-systems/HS2128.jpg",
        category: "Control Panels"
    },
    {
        id: "dsc-pc1832",
        name: "DSC PowerSeries PC1832 Legacy Panel",
        description: "Proven reliable legacy panel for standard security applications.",
        features: [
            "8 On-board zones (Expandable to 32)",
            "4 Partitions",
            "CP-01 Compliant",
            "72 User Codes",
            "Supports Wire-free Keypads"
        ],
        image: "/images/security-alarm-systems/PC1832.jpg",
        category: "Legacy Panels"
    },
    {
        id: "envisalink",
        name: "EnvisaLink EVL-4EZR IP Module",
        description: "Upgrade your DSC or Honeywell system with IP capabilities. Adds remote control and monitoring via internet.",
        features: [
            "Remote Arm/Disarm via Web",
            "Real-time Zone Status",
            "128-bit Encryption",
            "Email/SMS Alerts",
            "No Monthly Fees"
        ],
        image: "/images/security-alarm-systems/EVL-4EZR.jpg",
        category: "Modules"
    }
];
