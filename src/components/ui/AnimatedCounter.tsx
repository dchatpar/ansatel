'use client'

import { useEffect, useRef, useState } from 'react'
import { motion, useInView, useMotionValue, useSpring } from 'framer-motion'

interface AnimatedCounterProps {
    value: number
    duration?: number
    suffix?: string
    prefix?: string
}

export function AnimatedCounter({ value, duration = 2, suffix = '', prefix = '' }: AnimatedCounterProps): JSX.Element {
    const ref = useRef<HTMLSpanElement>(null)
    const motionValue = useMotionValue(0)
    const springValue = useSpring(motionValue, { duration: duration * 1000 })
    const isInView = useInView(ref, { once: true, margin: '-100px' })
    const [displayValue, setDisplayValue] = useState(0)

    useEffect(() => {
        if (isInView) {
            motionValue.set(value)
        }
    }, [motionValue, isInView, value])

    useEffect(() => {
        springValue.on('change', (latest) => {
            setDisplayValue(Math.floor(latest))
        })
    }, [springValue])

    return (
        <span ref={ref}>
            {prefix}
            {displayValue.toLocaleString()}
            {suffix}
        </span>
    )
}

interface StatCardProps {
    icon: React.ReactNode
    value: number
    suffix?: string
    prefix?: string
    label: string
    description: string
    gradient: string
}

export function StatCard({ icon, value, suffix, prefix, label, description, gradient }: StatCardProps): JSX.Element {
    return (
        <motion.div
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ duration: 0.6 }}
            whileHover={{ y: -8, scale: 1.02 }}
            className="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-8 shadow-lg transition-all hover:border-primary/50 hover:shadow-2xl"
        >
            {/* Gradient Background */}
            <div className={`absolute inset-0 bg-gradient-to-br ${gradient} opacity-0 transition-opacity group-hover:opacity-10`}></div>

            {/* Icon */}
            <div className="relative mb-6 flex items-center justify-center">
                <div className={`rounded-2xl bg-gradient-to-br ${gradient} p-4 shadow-lg transition-all group-hover:scale-110 group-hover:shadow-xl`}>
                    <div className="text-white">
                        {icon}
                    </div>
                </div>
            </div>

            {/* Number */}
            <div className="relative mb-2 text-center">
                <div className={`bg-gradient-to-r ${gradient} bg-clip-text text-5xl font-bold text-transparent md:text-6xl`}>
                    <AnimatedCounter value={value} suffix={suffix} prefix={prefix} />
                </div>
            </div>

            {/* Label */}
            <h3 className="relative mb-2 text-center text-xl font-bold text-slate-900">
                {label}
            </h3>

            {/* Description */}
            <p className="relative text-center text-sm text-slate-600">
                {description}
            </p>

            {/* Decorative Element */}
            <div className={`absolute -bottom-2 -right-2 size-24 rounded-full bg-gradient-to-br ${gradient} opacity-10 blur-2xl transition-all group-hover:opacity-20`}></div>
        </motion.div>
    )
}
