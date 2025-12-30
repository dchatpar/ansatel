export interface Product {
    id: string;
    name: string;
    description: string;
    features: string[];
    image: string;
    pdf?: string;
    category: string;
}

export const NETWORKING_PRODUCTS: Product[] = [
    {
        id: "ubiquiti-uap-ac",
        name: "Ubiquiti Networks UAP-AC Enterprise Wi-Fi",
        description: "Scalable enterprise access point solution designed to be easily deployed and managed. High-performance Wi-Fi for your business.",
        features: [
            "802.11 a/b/g/n/ac Wi-Fi Standards",
            "Range of up to 400'",
            "UniFi Controller Software",
            "Passive Power over Ethernet",
            "200+ Concurrent Clients"
        ],
        image: "/images/networking/UbiquitiNetworks.jpg",
        category: "Wireless"
    },
    {
        id: "networking-switches",
        name: "Networking Switches",
        description: "Gigabit switches to speed up your network. Efficient, affordable rack-mounted switches from trusted brands.",
        features: [
            "Gigabit Ethernet Connectivity",
            "Rack-mountable",
            "Reliable Performance",
            "Sizes to suit any business",
            "Managed and Unmanaged Options"
        ],
        image: "/images/networking/networking_switches.jpg",
        category: "Switches"
    },
    {
        id: "routers-access-points",
        name: "Wireless Routers & Access Points",
        description: "Fast wireless connectivity for your office. Designed to deliver speed and coverage for multiple users.",
        features: [
            "High-speed Wireless N/AC",
            "Wide Coverage",
            "Easy Setup",
            "Secure Connections",
            "Multiple User Support"
        ],
        image: "/images/networking/Wireless-Routers-and-Access-Points.jpg",
        category: "Routers"
    }
];
