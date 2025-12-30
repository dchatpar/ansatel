# Ansatel Modernization - Technical Handoff & Overview

## 1. Project Context & Technology Stack
**Objective**: Modernize the legacy Ansatel website into a premium, high-performance, B2B-focused web application.
**Current State**: Core Homepage (`page.tsx`) and Layout (`layout.tsx`) are fully implemented with a high-end design system.

### Tech Stack
*   **Framework**: Next.js 14 (App Router, TypeScript).
*   **Styling**: Tailwind CSS (Utility-first).
*   **Animation**: `framer-motion` (Complex transitions, scroll effects, layout animations).
*   **Icons**:
    *   `lucide-react`: General UI utilities (Chevron, etc.).
    *   `react-icons/pi` (Phosphor Icons Duotone): Primary iconography for a premium/technical aesthetic.
*   **Marquee**: Custom Framer Motion implementation (Infinite loop).
*   **Images**: `next/image` with optimization.

## 2. Design System & Aesthetics
*   **Color Palette**:
    *   **Primary**: `#0096c9` (Ansatel Blue).
    *   **Backgrounds**: `slate-50` (Light Mode Base), `slate-900`/`slate-950` (Dark Mode/Footer), `white` (Cards).
    *   **Accents**: Gradients (`blue-500` to `cyan-500`) used for "Glassmorphic" elements.
*   **Typography**: `Inter` (via `next/font/google`). Clean, modern sans-serif.
*   **UI Characteristics**:
    *   **Rounded Corners**: `rounded-3xl` for major containers, `rounded-full` for buttons.
    *   **Glassmorphism**: Backdrop blur (`backdrop-blur-xl`), semi-transparent white backgrounds.
    *   **Micro-Interactions**: Hover scales, magnetic buttons, tilt effects on cards.

## 3. Core Component Architecture

### A. Global Layout (`components/layout/`)
1.  **Header (`Header.tsx`)**
    *   **Type**: Sticky, White Background.
    *   **Features**:
        *   **Top Bar**: Dark slate, quick contact info.
        *   **Main Bar**: Logo (`mix-blend-multiply`), Mega Menus.
        *   **Navigation**: Uses `MegaDropdown` for "Products" and "Services".
        *   **Mobile Menu**: Full-screen overlay with backdrop blur.
    *   **Icons**: Uses **Phosphor Duotone** (e.g., `PiCloudArrowUpDuotone`, `PiHardDrivesDuotone`) for high relevance and visual depth.
2.  **MegaDropdown (`MegaDropdown.tsx`)**
    *   **Interactions**: Hover-triggered (desktop), Click-triggered (implied mobile).
    *   **Props**: Supports `featured` content block (Left: Links, Right: Featured Card).
    *   **Styling**: Clean white design with bordered icon containers to avoid "kiddish" rainbow colors.
3.  **Footer (`Footer.tsx`)**
    *   **Theme**: Dark (`bg-slate-950`).
    *   **Structure**: 4 Columns (Brand, Solutions, Services, Contact).
    *   **Socials**: Uses Phosphor Duotone icons. Dynamic Year copyright.

### B. Homepage Components (`components/ui/` & `components/`)
1.  **Hero Slider (`HeroSlider.tsx`)**
    *   **Strategy**: **"Extended Reality" Full-Width**.
    *   **Implementation**:
        *   Uses **AI-Extended 16:9 Images** (`public/images/extended/`) to prevent standard 4:3 images from cropping awkwardly on wide screens. The background is seamless, keeping the subject centered and safe.
        *   **Overlay**: Strong Left-to-Right gradient (`from-black/95`) to ensure white text is 100% legible.
    *   **Controls**: Modern "Player" style controls at **Bottom Right** (Progress Bar + Counters + Arrows) to avoid overlapping content.
    *   **Animation**: `AnimatePresence` for crossfading slides + Zoom effect (`scale: 1.05` -> `1`).
2.  **Service Tabs (`TabsFeatures.tsx`)**
    *   **Purpose**: Replaces messy "Stacking Cards" with a unified, clean interface.
    *   **Behavior**: Clickable tabs switch the content view (Text Left, Image Right).
    *   **Animation**: Fade/Slide enter (`x: 20` -> `0`).
    *   **Content**: Displays Features list, Stats (3 blocks), and "Explore" CTA.
3.  **Bento Grid (`BentoGrid.tsx`)**
    *   **Purpose**: "Why Choose Us" section.
    *   **Layout**: CSS Grid, responsive (1col mobile -> 3col desktop).
    *   **Items**: "Established 1983", "24/7 Support" (Standard Tiles) and "Local Expertise" (Wide Tile).
4.  **Partner Marquee (`PartnerMarquee.tsx`)**
    *   **Purpose**: Social proof.
    *   **Animation**: Linear infinite scroll using `framer-motion`.
    *   **Styling**: Grayscale logos that colorize on hover.
5.  **Tilt Cards (`TiltCard.tsx`)**
    *   **Purpose**: Product Showcase.
    *   **Effect**: 3D Mouse-follow tilt effect.
    *   **Content**: "Cloud", "Premise PBX", "Security", "Cabling".

## 4. Current Page Structure (`src/app/page.tsx`)
The homepage follows a logical B2B narrative flow:
1.  **Hero**: High-impact visual hook + Value Prop.
2.  **Contact Bar**: Floating glassmorphic bar (Phone, Email, Map) - *High conversion intent*.
3.  **Bento Grid**: "Why Choose Us" (Trust & Longevity).
4.  **Partner Marquee**: "Trusted By" (Authority).
5.  **Services (Tabs)**: Deep dive into capabilities (Access Control, Alarms, etc.).
6.  **Products (Tilt Grid)**: Hardware & Solution categories.
7.  **CTA Section**: Final push ("Ready to Transform?").

## 5. Asset Management
*   **Legacy Images**: Original client images (`10.jpg`, `4.jpg`) were low-res/wrong aspect ratio.
*   **Solution**:
    *   **Extended Images**: `public/images/extended/hero_*.png`. Original content (truck/phones) preserved in center, AI generated "wide" wings added for 16:9 desktop fit.
    *   **Generated Assets**: `public/images/generated/` used for Product/Service cards (High-res, specific scenes like "Modern VoIP Desk").

## 6. Recent Modifications (Log)
1.  **Hero Redesign**: Shifted from "Split Screen" and "Behind Header" to **Full-Width Extended Image** strategy based on 2025 Design Trends.
2.  **Icon Overhaul**: Swapped basic Lucide outlines for **Phosphor Duotone** (React Icons) to elevate the brand perception from "Basic" to "Premium".
3.  **Menu Cleanup**: Removed child-like "Rainbow Pill" backgrounds in Mega Menu for a professional bordered look.
4.  **Layout Refinement**: Added `PartnerMarquee` and `Footer` to complete the page structure.

## 7. Configuration Files
*   **`tailwind.config.ts`**: Standard configuration, likely includes custom animation extensions (`animate-shimmer` etc., though mostly using Framer Motion).
*   **`constants.ts`**: Centralized source of truth for:
    *   `COMPANY_INFO` (Address, Phone, Socials).
    *   `PARTNERS` (Logos, Scales).
    *   `PRODUCTS/SERVICES` (Navigation links).

This document serves as the complete technical baseline for any further AI-assisted development.
