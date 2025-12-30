import { cva, type VariantProps } from "class-variance-authority"

/**
 * ANSATEL BRAND COMPONENT VARIANTS
 * 
 * This file enforces Ansatel's design system using CVA (Class Variance Authority).
 * It prevents developers from using incorrect colors or styles.
 * 
 * Senior-Level Standard: Define variants once, use everywhere.
 */

// ============================================================================
// BUTTON VARIANTS (Ansatel Brand)
// ============================================================================

export const buttonVariants = cva(
    // Base styles - applied to ALL buttons
    "inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 active:scale-95 disabled:pointer-events-none disabled:opacity-50",
    {
        variants: {
            variant: {
                // PRIMARY: Ansatel Blue (#2563eb) - Main CTAs
                default: "bg-primary text-primary-foreground shadow-lg hover:bg-primary/90 hover:shadow-xl",

                // SECONDARY: Ansatel Cyan (#0ea5e9) - Secondary actions
                secondary: "bg-secondary text-secondary-foreground shadow-md hover:bg-secondary/90 hover:shadow-lg",

                // ACCENT: Ansatel Red (#ef4444) - Important/Emergency actions
                accent: "bg-accent text-accent-foreground shadow-md hover:bg-accent/90 hover:shadow-lg",

                // DESTRUCTIVE: For delete/remove actions
                destructive: "bg-destructive text-destructive-foreground shadow-md hover:bg-destructive/90",

                // OUTLINE: Bordered buttons
                outline: "border-2 border-primary bg-background text-primary hover:bg-primary hover:text-primary-foreground",

                // GHOST: Minimal buttons
                ghost: "hover:bg-accent/10 hover:text-accent-foreground",

                // LINK: Text-only buttons
                link: "text-primary underline-offset-4 hover:underline",
            },
            size: {
                default: "h-10 px-4 py-2",
                sm: "h-9 rounded-md px-3",
                lg: "h-11 rounded-md px-8 text-base",
                xl: "h-14 rounded-lg px-10 text-lg",
                icon: "size-10",
            },
        },
        defaultVariants: {
            variant: "default",
            size: "default",
        },
    }
)

export type ButtonVariants = VariantProps<typeof buttonVariants>

// ============================================================================
// CARD VARIANTS (Ansatel Brand)
// ============================================================================

export const cardVariants = cva(
    "rounded-lg border bg-card text-card-foreground transition-all",
    {
        variants: {
            variant: {
                default: "shadow-sm hover:shadow-md",
                elevated: "shadow-lg hover:shadow-xl",
                glass: "border-white/20 bg-white/10 shadow-xl backdrop-blur-lg",
                outline: "border-2 border-primary/20 hover:border-primary/40",
            },
            padding: {
                none: "p-0",
                sm: "p-4",
                default: "p-6",
                lg: "p-8",
            },
        },
        defaultVariants: {
            variant: "default",
            padding: "default",
        },
    }
)

export type CardVariants = VariantProps<typeof cardVariants>

// ============================================================================
// BADGE VARIANTS (Ansatel Brand)
// ============================================================================

export const badgeVariants = cva(
    "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2",
    {
        variants: {
            variant: {
                default: "border-transparent bg-primary text-primary-foreground hover:bg-primary/80",
                secondary: "border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80",
                accent: "border-transparent bg-accent text-accent-foreground hover:bg-accent/80",
                destructive: "border-transparent bg-destructive text-destructive-foreground hover:bg-destructive/80",
                outline: "border-primary text-foreground",
                success: "border-transparent bg-green-500 text-white hover:bg-green-600",
                warning: "border-transparent bg-yellow-500 text-white hover:bg-yellow-600",
            },
        },
        defaultVariants: {
            variant: "default",
        },
    }
)

export type BadgeVariants = VariantProps<typeof badgeVariants>

// ============================================================================
// INPUT VARIANTS (Ansatel Brand)
// ============================================================================

export const inputVariants = cva(
    "flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background transition-all file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50",
    {
        variants: {
            variant: {
                default: "border-input",
                error: "border-destructive focus-visible:ring-destructive",
                success: "border-green-500 focus-visible:ring-green-500",
            },
            inputSize: {
                default: "h-10",
                sm: "h-9 text-xs",
                lg: "h-12 text-base",
            },
        },
        defaultVariants: {
            variant: "default",
            inputSize: "default",
        },
    }
)

export type InputVariants = VariantProps<typeof inputVariants>

// ============================================================================
// HEADING VARIANTS (Ansatel Brand Typography)
// ============================================================================

export const headingVariants = cva(
    "font-sans font-bold tracking-tight",
    {
        variants: {
            level: {
                h1: "text-4xl md:text-5xl lg:text-6xl",
                h2: "text-3xl md:text-4xl lg:text-5xl",
                h3: "text-2xl md:text-3xl lg:text-4xl",
                h4: "text-xl md:text-2xl lg:text-3xl",
                h5: "text-lg md:text-xl lg:text-2xl",
                h6: "text-base md:text-lg lg:text-xl",
            },
            color: {
                default: "text-foreground",
                primary: "text-primary",
                secondary: "text-secondary",
                accent: "text-accent",
                gradient: "bg-gradient-to-r from-primary via-secondary to-accent bg-clip-text text-transparent",
            },
        },
        defaultVariants: {
            level: "h2",
            color: "default",
        },
    }
)

export type HeadingVariants = VariantProps<typeof headingVariants>

// ============================================================================
// SECTION VARIANTS (Ansatel Brand Layouts)
// ============================================================================

export const sectionVariants = cva(
    "w-full",
    {
        variants: {
            spacing: {
                none: "py-0",
                sm: "py-8 md:py-12",
                default: "py-12 md:py-16 lg:py-20",
                lg: "py-16 md:py-24 lg:py-32",
            },
            background: {
                default: "bg-background",
                muted: "bg-muted",
                primary: "bg-primary text-primary-foreground",
                secondary: "bg-secondary text-secondary-foreground",
                accent: "bg-accent text-accent-foreground",
                gradient: "bg-gradient-to-br from-primary/10 via-secondary/10 to-accent/10",
            },
        },
        defaultVariants: {
            spacing: "default",
            background: "default",
        },
    }
)

export type SectionVariants = VariantProps<typeof sectionVariants>

// ============================================================================
// CONTAINER VARIANTS (Ansatel Brand Containers)
// ============================================================================

export const containerVariants = cva(
    "mx-auto w-full px-4 sm:px-6 lg:px-8",
    {
        variants: {
            maxWidth: {
                sm: "max-w-screen-sm",
                md: "max-w-screen-md",
                lg: "max-w-screen-lg",
                xl: "max-w-screen-xl",
                "2xl": "max-w-screen-2xl",
                legacy: "max-w-[1000px]", // Match old site
                full: "max-w-full",
            },
        },
        defaultVariants: {
            maxWidth: "xl",
        },
    }
)

export type ContainerVariants = VariantProps<typeof containerVariants>

// ============================================================================
// ANIMATION VARIANTS (Framer Motion Presets)
// ============================================================================

export const fadeInVariants = {
    hidden: { opacity: 0 },
    visible: {
        opacity: 1,
        transition: { duration: 0.5, ease: "easeOut" }
    },
}

export const slideUpVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: {
        opacity: 1,
        y: 0,
        transition: { duration: 0.5, ease: "easeOut" }
    },
}

export const slideInFromLeftVariants = {
    hidden: { opacity: 0, x: -50 },
    visible: {
        opacity: 1,
        x: 0,
        transition: { duration: 0.5, ease: "easeOut" }
    },
}

export const slideInFromRightVariants = {
    hidden: { opacity: 0, x: 50 },
    visible: {
        opacity: 1,
        x: 0,
        transition: { duration: 0.5, ease: "easeOut" }
    },
}

export const scaleInVariants = {
    hidden: { opacity: 0, scale: 0.95 },
    visible: {
        opacity: 1,
        scale: 1,
        transition: { duration: 0.3, ease: "easeOut" }
    },
}

export const staggerContainerVariants = {
    hidden: { opacity: 0 },
    visible: {
        opacity: 1,
        transition: {
            staggerChildren: 0.1,
        },
    },
}

// ============================================================================
// EXPORT ALL VARIANTS
// ============================================================================

export const variants = {
    button: buttonVariants,
    card: cardVariants,
    badge: badgeVariants,
    input: inputVariants,
    heading: headingVariants,
    section: sectionVariants,
    container: containerVariants,
}

export const animations = {
    fadeIn: fadeInVariants,
    slideUp: slideUpVariants,
    slideInFromLeft: slideInFromLeftVariants,
    slideInFromRight: slideInFromRightVariants,
    scaleIn: scaleInVariants,
    staggerContainer: staggerContainerVariants,
}
