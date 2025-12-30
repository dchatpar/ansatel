'use client'

import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import { ReactQueryDevtools } from '@tanstack/react-query-devtools'
import { useState, type ReactNode } from 'react'

/**
 * TANSTACK QUERY PROVIDER
 * 
 * Senior-Level Standard: Manages all server state with automatic:
 * - Loading states
 * - Error handling
 * - Caching
 * - Refetching
 * - Optimistic updates
 * 
 * This prevents "empty" or "broken" UI states during data fetching.
 */

export function QueryProvider({ children }: { children: ReactNode }): JSX.Element {
    const [queryClient] = useState(
        () =>
            new QueryClient({
                defaultOptions: {
                    queries: {
                        // Stale time: How long data is considered fresh
                        staleTime: 60 * 1000, // 1 minute

                        // Cache time: How long inactive data stays in cache
                        gcTime: 5 * 60 * 1000, // 5 minutes (formerly cacheTime)

                        // Retry failed requests
                        retry: 3,
                        retryDelay: (attemptIndex) => Math.min(1000 * 2 ** attemptIndex, 30000),

                        // Refetch on window focus (for real-time data)
                        refetchOnWindowFocus: true,

                        // Refetch on reconnect
                        refetchOnReconnect: true,

                        // Don't refetch on mount if data is fresh
                        refetchOnMount: true,
                    },
                    mutations: {
                        // Retry mutations on failure
                        retry: 1,

                        // Global error handling
                        onError: (error) => {
                            console.error('Mutation error:', error)
                            // You can add toast notifications here
                        },
                    },
                },
            })
    )

    return (
        <QueryClientProvider client={queryClient}>
            {children}
            {/* DevTools only in development */}
            {process.env.NODE_ENV === 'development' && (
                <ReactQueryDevtools
                    initialIsOpen={false}
                    position="bottom"
                    buttonPosition="bottom-right"
                />
            )}
        </QueryClientProvider>
    )
}

/**
 * EXAMPLE USAGE IN COMPONENTS:
 * 
 * import { useQuery, useMutation } from '@tanstack/react-query'
 * 
 * // Fetching data
 * const { data, isLoading, error } = useQuery({
 *   queryKey: ['products'],
 *   queryFn: fetchProducts,
 * })
 * 
 * // Mutating data
 * const mutation = useMutation({
 *   mutationFn: submitContactForm,
 *   onSuccess: () => {
 *     toast.success('Form submitted!')
 *   },
 * })
 */
