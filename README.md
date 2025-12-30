# Ansatel Communications - Modern Website

> **Modern, high-performance rebuild of Ansatel Communications Inc. website using Next.js 14, TypeScript, and Tailwind CSS**

## 🎯 Project Overview

This is a complete modernization of the Ansatel Communications website while **preserving 100% of the original content**, images, and functionality. Built with cutting-edge technologies and best practices for performance, accessibility, and user experience.

### Original Site Analysis
- **Technology:** Legacy PHP (5.x/7.x), jQuery 1.8.3, Bootstrap 3
- **Content:** 81+ pages, 1751+ images, comprehensive product catalog
- **Business:** Telecommunications company since 1983 in Vancouver, BC

### New Site Stack
- **Framework:** Next.js 14 (App Router)
- **Language:** TypeScript (strict mode)
- **Styling:** Tailwind CSS + Shadcn/ui
- **Animations:** Framer Motion
- **Forms:** React Hook Form + Zod
- **Performance:** 90+ Lighthouse score target

## 📁 Project Structure

```
ansatel-modern/
├── public/                    # Static assets (images, videos, fonts)
│   ├── images/               # All original images migrated
│   │   ├── products/
│   │   ├── banners/
│   │   ├── partners/
│   │   └── icons/
│   └── videos/
├── src/
│   ├── app/                  # Next.js App Router pages
│   │   ├── (marketing)/     # Marketing pages group
│   │   ├── admin/           # Admin panel
│   │   ├── api/             # API routes
│   │   ├── layout.tsx       # Root layout
│   │   └── globals.css      # Global styles
│   ├── components/
│   │   ├── ui/              # Shadcn/ui components
│   │   ├── layout/          # Header, Footer, Nav
│   │   ├── sections/        # Page sections
│   │   └── forms/           # Form components
│   ├── lib/                 # Utilities and helpers
│   │   ├── utils.ts
│   │   ├── constants.ts     # All original site data
│   │   └── validations.ts
│   ├── data/                # Product/service data
│   └── types/               # TypeScript types
├── tailwind.config.ts
├── next.config.js
├── tsconfig.json
└── package.json
```

## 🚀 Getting Started

### Prerequisites
- Node.js 18+ 
- npm, yarn, or pnpm

### Installation

```bash
# Navigate to project directory
cd ansatel-modern

# Install dependencies
npm install
# or
pnpm install

# Run development server
npm run dev
# or
pnpm dev
```

Open [http://localhost:3000](http://localhost:3000) in your browser.

## 📋 Content Migration Status

### ✅ Completed
- [x] Project structure created
- [x] Configuration files (Next.js, TypeScript, Tailwind)
- [x] Global styles and design system
- [x] Company information and constants
- [x] SEO metadata structure
- [x] Utility functions

### 🚧 In Progress
- [ ] Header component with navigation
- [ ] Footer component with partners
- [ ] Homepage sections
- [ ] Product pages
- [ ] Contact form

### 📦 Content Preserved
All content from the original site is being migrated:

- **Company Info:** Name, address, phone, email, hours
- **Navigation:** All menu items and links
- **Products:** Complete catalog (Panasonic, NEC, Yealink, Polycom, etc.)
- **Services:** All service descriptions
- **Partners:** 10 partner logos and links
- **Images:** All 1751+ images will be optimized and migrated
- **SEO:** Meta tags, descriptions, keywords
- **Analytics:** Google Analytics, Google Ads tracking
- **Social Media:** All social media links
- **Contact:** Forms, phone numbers, email addresses

## 🎨 Design System

### Colors (Ansatel Brand)
```css
Primary Blue:   #2563eb  /* Modern interpretation of #30558e */
Secondary Blue: #0ea5e9  /* Modern interpretation of #0096c9 */
Accent Red:     #ef4444  /* Modern interpretation of #fc090b */
Dark:           #0f172a  /* Slate 900 */
Light:          #f8fafc  /* Slate 50 */
```

### Typography
- **Headings:** Inter (Google Font)
- **Body:** Inter
- **Mono:** JetBrains Mono

### Components
Using Shadcn/ui for consistent, accessible components:
- Buttons, Cards, Dialogs
- Forms, Inputs, Selects
- Navigation, Tabs, Accordions
- Toasts, Tooltips, Dropdowns

## 🔧 Key Features

### New Features
- ✨ Modern, responsive design
- ⚡ Lightning-fast page loads
- 📱 Mobile-first approach
- ♿ WCAG 2.1 AA accessibility
- 🔍 Advanced search functionality
- 🎯 Product comparison tool
- 💬 Live chat integration
- 📊 Analytics dashboard
- 🔐 Secure admin panel

### Enhanced Features
- Multi-step contact forms
- Interactive product galleries
- Video library with player
- Customer testimonials slider
- Partner showcase
- Blog integration
- Newsletter signup
- Quote calculator

## 📊 Performance Targets

- **Lighthouse Score:** 90+ (all categories)
- **First Contentful Paint:** < 1.5s
- **Largest Contentful Paint:** < 2.5s
- **Time to Interactive:** < 3.5s
- **Cumulative Layout Shift:** < 0.1

## 🔒 Security

- HTTPS only
- Input sanitization
- CSRF protection
- Rate limiting
- Secure headers
- Environment variables
- Content Security Policy

## 📱 Browser Support

- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🧪 Testing

```bash
# Type checking
npm run type-check

# Linting
npm run lint

# Build test
npm run build
```

## 🚀 Deployment

### Vercel (Recommended)
```bash
# Install Vercel CLI
npm i -g vercel

# Deploy
vercel
```

### Custom Server
```bash
# Build for production
npm run build

# Start production server
npm start
```

## 📝 Environment Variables

Create a `.env.local` file:

```env
# Site URL
NEXT_PUBLIC_SITE_URL=https://ansatel.com

# Email Service
SMTP_HOST=smtp.example.com
SMTP_PORT=587
SMTP_USER=your-email@example.com
SMTP_PASSWORD=your-password
SMTP_FROM=info@ansatel.com

# Google Services
NEXT_PUBLIC_GA_ID=UA-33905436-1
NEXT_PUBLIC_GOOGLE_ADS_ID=AW-11238626767
NEXT_PUBLIC_RECAPTCHA_SITE_KEY=6Leup4MUAAAAABtDxzEdKHtFMRnZTVMbBkdpMdKv
RECAPTCHA_SECRET_KEY=your-secret-key

# Database (future)
DATABASE_URL=postgresql://user:password@localhost:5432/ansatel
```

## 📖 Documentation

- [Implementation Plan](./IMPLEMENTATION_PLAN.md)
- [Original Site Analysis](../PROJECT_ANALYSIS.md)
- [Component Documentation](./docs/components.md) (coming soon)
- [API Documentation](./docs/api.md) (coming soon)

## 🤝 Contributing

This is a private project for Ansatel Communications Inc.

## 📄 License

Proprietary - © 2025 Ansatel Communications Inc.

## 📞 Contact

**Ansatel Communications Inc.**
- **Address:** 2148 Kingsway, Vancouver, BC, V5N 2T5, Canada
- **Phone:** (604) 872-6500
- **Email:** info@ansatel.com
- **Website:** https://ansatel.com

---

**Built with ❤️ using Next.js 14, TypeScript, and Tailwind CSS**

**Status:** 🚧 In Development | **Version:** 2.0.0 | **Last Updated:** December 28, 2025
