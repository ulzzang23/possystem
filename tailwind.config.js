import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                },
                ink: {
                    900: '#0b0f19',
                    800: '#111827',
                    700: '#1f2937',
                },
                accent: {
                    blue: '#3b82f6',
                    purple: '#8b5cf6',
                    pink: '#ec4899',
                },
                surface: {
                    light: '#ffffff',
                    dark: '#0b1220',
                    glassLight: 'rgba(255,255,255,0.6)',
                    glassDark: 'rgba(30,41,59,0.4)'
                }
            },
            borderRadius: {
                'xl': '0.875rem',
                '2xl': '1.25rem'
            },
            boxShadow: {
                soft: '0 10px 25px -10px rgba(0,0,0,0.25)',
                elevated: '0 20px 40px -20px rgba(0,0,0,0.35)'
            },
            backdropBlur: {
                md: '12px',
            },
        },
    },

    plugins: [forms],
};

