/** @type {import('tailwindcss').Config} */
module.exports = {
	darkMode: ["class"],
	content: [
		'./src/pages/**/*.{ts,tsx}',
		'./src/components/**/*.{ts,tsx}',
		'./src/app/**/*.{ts,tsx}',
		'./src/**/*.{ts,tsx}',
	],
	theme: {
		container: {
			center: true,
			padding: '2rem',
			screens: {
				'2xl': '1400px'
			}
		},
		extend: {
			colors: {
				border: 'hsl(var(--border))',
				input: 'hsl(var(--input))',
				ring: 'hsl(var(--ring))',
				background: 'hsl(var(--background))',
				foreground: 'hsl(var(--foreground))',
				// Ansatel Brand Colors from original website
				primary: {
					'50': '#e6f7fc',
					'100': '#b3e5f5',
					'200': '#80d4ee',
					'300': '#4dc2e7',
					'400': '#1ab1e0',
					'500': '#0096c9', // Original Ansatel Blue
					'600': '#0078a1',
					'700': '#005a79',
					'800': '#003c51',
					'900': '#001e29',
					'950': '#000f14',
					DEFAULT: '#0096c9',
					foreground: '#ffffff'
				},
				secondary: {
					'50': '#e8f2f8',
					'100': '#c2dae9',
					'200': '#9cc3da',
					'300': '#76abcb',
					'400': '#5094bc',
					'500': '#30558e', // Original Ansatel Dark Blue
					'600': '#264472',
					'700': '#1d3356',
					'800': '#13223a',
					'900': '#0a111e',
					'950': '#05080f',
					DEFAULT: '#30558e',
					foreground: '#ffffff'
				},
				accent: {
					'50': '#fef6ed',
					'100': '#fce8cc',
					'200': '#fad9ab',
					'300': '#f8cb8a',
					'400': '#f6bc69',
					'500': '#bf8228', // Original Ansatel Gold/Orange
					'600': '#996820',
					'700': '#734e18',
					'800': '#4d3410',
					'900': '#261a08',
					'950': '#130d04',
					DEFAULT: '#bf8228',
					foreground: '#ffffff'
				},
				ansatel: {
					red: '#fc090b', // Original Ansatel Red
					yellow: '#FFFF00', // Original Ansatel Yellow
					blue: '#0096c9',
					gold: '#bf8228',
					darkblue: '#30558e'
				},
				destructive: {
					DEFAULT: 'hsl(var(--destructive))',
					foreground: 'hsl(var(--destructive-foreground))'
				},
				muted: {
					DEFAULT: 'hsl(var(--muted))',
					foreground: 'hsl(var(--muted-foreground))'
				},
				popover: {
					DEFAULT: 'hsl(var(--popover))',
					foreground: 'hsl(var(--popover-foreground))'
				},
				card: {
					DEFAULT: 'hsl(var(--card))',
					foreground: 'hsl(var(--card-foreground))'
				},
				chart: {
					'1': 'hsl(var(--chart-1))',
					'2': 'hsl(var(--chart-2))',
					'3': 'hsl(var(--chart-3))',
					'4': 'hsl(var(--chart-4))',
					'5': 'hsl(var(--chart-5))'
				}
			},
			borderRadius: {
				lg: 'var(--radius)',
				md: 'calc(var(--radius) - 2px)',
				sm: 'calc(var(--radius) - 4px)'
			},
			keyframes: {
				'accordion-down': {
					from: {
						height: '0'
					},
					to: {
						height: 'var(--radix-accordion-content-height)'
					}
				},
				'accordion-up': {
					from: {
						height: 'var(--radix-accordion-content-height)'
					},
					to: {
						height: '0'
					}
				},
				'fade-in': {
					from: {
						opacity: '0'
					},
					to: {
						opacity: '1'
					}
				},
				'slide-in-from-bottom': {
					from: {
						transform: 'translateY(20px)',
						opacity: '0'
					},
					to: {
						transform: 'translateY(0)',
						opacity: '1'
					}
				},
				'slide-in-from-top': {
					from: {
						transform: 'translateY(-20px)',
						opacity: '0'
					},
					to: {
						transform: 'translateY(0)',
						opacity: '1'
					}
				}
			},
			animation: {
				'accordion-down': 'accordion-down 0.2s ease-out',
				'accordion-up': 'accordion-up 0.2s ease-out',
				'fade-in': 'fade-in 0.5s ease-out',
				'slide-in-bottom': 'slide-in-from-bottom 0.5s ease-out',
				'slide-in-top': 'slide-in-from-top 0.5s ease-out'
			},
			fontFamily: {
				sans: [
					'Inter',
					'system-ui',
					'sans-serif'
				],
				mono: [
					'JetBrains Mono',
					'monospace'
				]
			},
			backgroundSize: {
				'size-200': '200% 200%',
			},
			backgroundPosition: {
				'pos-0': '0% 0%',
				'pos-100': '100% 100%',
			}
		}
	},
	plugins: [require("tailwindcss-animate")],
}
