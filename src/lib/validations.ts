import { z } from 'zod'

/**
 * ANSATEL FORM VALIDATION SCHEMAS
 * 
 * Senior-Level Standard: Zod schemas act as "Data Auditors"
 * They ensure no dirty or broken data enters the system.
 * 
 * These schemas are used with React Hook Form for type-safe, validated forms.
 */

// ============================================================================
// CONTACT FORM SCHEMA (from original site)
// ============================================================================

export const contactFormSchema = z.object({
    name: z
        .string()
        .min(2, 'Name must be at least 2 characters')
        .max(100, 'Name must be less than 100 characters')
        .regex(/^[a-zA-Z\s'-]+$/, 'Name can only contain letters, spaces, hyphens, and apostrophes'),

    companyName: z
        .string()
        .min(2, 'Company name must be at least 2 characters')
        .max(200, 'Company name must be less than 200 characters'),

    address: z
        .string()
        .min(5, 'Address must be at least 5 characters')
        .max(300, 'Address must be less than 300 characters'),

    phone: z
        .string()
        .regex(/^\d{3}$/, 'First part must be 3 digits'),

    phone1: z
        .string()
        .regex(/^\d{3}$/, 'Second part must be 3 digits'),

    phone2: z
        .string()
        .regex(/^\d{4}$/, 'Third part must be 4 digits'),

    extension: z
        .string()
        .regex(/^\d{0,5}$/, 'Extension must be up to 5 digits')
        .optional()
        .or(z.literal('')),

    email: z
        .string()
        .email('Please enter a valid email address')
        .min(5, 'Email must be at least 5 characters')
        .max(100, 'Email must be less than 100 characters')
        .toLowerCase(),

    modelBrand: z
        .string()
        .min(2, 'Model/Brand must be at least 2 characters')
        .max(100, 'Model/Brand must be less than 100 characters'),

    serviceDescription: z
        .string()
        .min(10, 'Description must be at least 10 characters')
        .max(1000, 'Description must be less than 1000 characters'),

    message: z
        .string()
        .min(10, 'Message must be at least 10 characters')
        .max(2000, 'Message must be less than 2000 characters'),

    recaptchaToken: z
        .string()
        .min(1, 'Please complete the reCAPTCHA verification'),
})

export type ContactFormData = z.infer<typeof contactFormSchema>

// ============================================================================
// QUOTE REQUEST SCHEMA
// ============================================================================

export const quoteFormSchema = z.object({
    name: z
        .string()
        .min(2, 'Name must be at least 2 characters')
        .max(100, 'Name must be less than 100 characters'),

    email: z
        .string()
        .email('Please enter a valid email address')
        .toLowerCase(),

    phone: z
        .string()
        .regex(/^\d{10}$/, 'Phone must be 10 digits')
        .or(z.string().regex(/^\(\d{3}\) \d{3}-\d{4}$/, 'Phone must be in format (XXX) XXX-XXXX')),

    companyName: z
        .string()
        .min(2, 'Company name must be at least 2 characters')
        .max(200, 'Company name must be less than 200 characters')
        .optional(),

    productCategory: z.enum([
        'voip-cloud',
        'pbx-systems',
        'panasonic',
        'yealink',
        'polycom',
        'security',
        'access-control',
        'cctv',
        'networking',
        'other',
    ], {
        errorMap: () => ({ message: 'Please select a product category' }),
    }),

    quantity: z
        .number()
        .int('Quantity must be a whole number')
        .min(1, 'Quantity must be at least 1')
        .max(1000, 'Quantity must be less than 1000')
        .optional(),

    requirements: z
        .string()
        .min(20, 'Requirements must be at least 20 characters')
        .max(2000, 'Requirements must be less than 2000 characters'),

    budget: z.enum(['under-5k', '5k-10k', '10k-25k', '25k-50k', 'over-50k', 'not-sure'], {
        errorMap: () => ({ message: 'Please select a budget range' }),
    }).optional(),

    timeline: z.enum(['urgent', '1-month', '1-3-months', '3-6-months', 'flexible'], {
        errorMap: () => ({ message: 'Please select a timeline' }),
    }).optional(),

    recaptchaToken: z.string().min(1, 'Please complete the reCAPTCHA verification'),
})

export type QuoteFormData = z.infer<typeof quoteFormSchema>

// ============================================================================
// NEWSLETTER SIGNUP SCHEMA
// ============================================================================

export const newsletterSchema = z.object({
    email: z
        .string()
        .email('Please enter a valid email address')
        .toLowerCase(),

    name: z
        .string()
        .min(2, 'Name must be at least 2 characters')
        .max(100, 'Name must be less than 100 characters')
        .optional(),

    consent: z
        .boolean()
        .refine((val) => val === true, {
            message: 'You must agree to receive emails',
        }),
})

export type NewsletterData = z.infer<typeof newsletterSchema>

// ============================================================================
// SEARCH SCHEMA
// ============================================================================

export const searchSchema = z.object({
    query: z
        .string()
        .min(2, 'Search query must be at least 2 characters')
        .max(100, 'Search query must be less than 100 characters')
        .trim(),

    category: z.enum(['all', 'products', 'services', 'pages']).optional(),
})

export type SearchData = z.infer<typeof searchSchema>

// ============================================================================
// ADMIN LOGIN SCHEMA
// ============================================================================

export const loginSchema = z.object({
    email: z
        .string()
        .email('Please enter a valid email address')
        .toLowerCase(),

    password: z
        .string()
        .min(8, 'Password must be at least 8 characters')
        .max(100, 'Password must be less than 100 characters'),

    rememberMe: z.boolean().optional(),
})

export type LoginData = z.infer<typeof loginSchema>

// ============================================================================
// PRODUCT FILTER SCHEMA
// ============================================================================

export const productFilterSchema = z.object({
    category: z.string().optional(),
    brand: z.string().optional(),
    priceRange: z.object({
        min: z.number().min(0).optional(),
        max: z.number().min(0).optional(),
    }).optional(),
    features: z.array(z.string()).optional(),
    sortBy: z.enum(['name', 'price-low', 'price-high', 'newest', 'popular']).optional(),
})

export type ProductFilterData = z.infer<typeof productFilterSchema>

// ============================================================================
// HELPER FUNCTIONS
// ============================================================================

/**
 * Format phone number for display
 */
export function formatPhoneNumber(phone: string, phone1: string, phone2: string, extension?: string): string {
    const formatted = `(${phone}) ${phone1}-${phone2}`
    return extension ? `${formatted} ext. ${extension}` : formatted
}

/**
 * Validate phone number parts
 */
export function validatePhoneParts(phone: string, phone1: string, phone2: string): boolean {
    return /^\d{3}$/.test(phone) && /^\d{3}$/.test(phone1) && /^\d{4}$/.test(phone2)
}

/**
 * Sanitize user input (prevent XSS)
 */
export function sanitizeInput(input: string): string {
    return input
        .replace(/[<>]/g, '') // Remove < and >
        .trim()
}

/**
 * Validate email domain (optional extra check)
 */
export function isValidEmailDomain(email: string): boolean {
    const domain = email.split('@')[1]
    // Add any domain blacklist checks here
    return domain !== undefined && domain.length > 2
}
