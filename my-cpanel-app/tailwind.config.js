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
                sans: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
                body: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
                serif: ['Cormorant Garamond', 'Playfair Display', 'Georgia', 'serif'],
                heading: ['Cormorant Garamond', 'Playfair Display', 'Georgia', 'serif'],
                display: ['Cormorant Garamond', 'Playfair Display', 'Georgia', 'serif'],
            },
            colors: {
                alabaster: '#FAF9F6',
                ivory: '#FCFCFA',
                'stone-warm': '#F3F1ED',
                obsidian: {
                    DEFAULT: '#141414',
                    deep: '#111111',
                    soft: '#242422',
                },
                'ink-muted': '#6E6D6B',
                champagne: {
                    DEFAULT: '#B89B5E',
                    light: '#D4BE8D',
                    dark: '#9A7B4F',
                    pale: '#F4EFE4',
                },
                emerald: {
                    ...defaultTheme.colors?.emerald,
                    950: '#022c22',
                    900: '#064E3B',
                    800: '#065f46',
                    700: '#047857',
                    600: '#059669',
                    500: '#10b981',
                },
                gold: {
                    DEFAULT: '#B89B5E',
                    50:  '#faf7f0',
                    100: '#f4efe4',
                    200: '#e6d8bc',
                    300: '#d4be8d',
                    400: '#B89B5E',
                    500: '#9A7B4F',
                    600: '#82653E',
                    700: '#684F30',
                    800: '#4F3C24',
                    900: '#382A19',
                },
                maroon: {
                    DEFAULT: '#800020',
                    50:  '#fff0f2',
                    100: '#ffe0e5',
                    200: '#ffc2cb',
                    300: '#ff8fa0',
                    400: '#ff5070',
                    500: '#f91040',
                    600: '#e70033',
                    700: '#c2002a',
                    800: '#800020',
                    900: '#5a0017',
                    950: '#38000e',
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards',
                'slide-up': 'slideUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards',
                'slide-down': 'slideDown 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards',
                'ticker': 'editorialTicker 38s linear infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(24px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideDown: {
                    '0%': { opacity: '0', transform: 'translateY(-8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                editorialTicker: {
                    '0%': { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
            },
            boxShadow: {
                'editorial': '0 1px 2px rgba(20, 20, 20, 0.04)',
                'editorial-hover': '0 18px 40px -16px rgba(20, 20, 20, 0.12)',
                'card': '0 1px 3px rgba(20, 20, 20, 0.04)',
                'card-hover': '0 20px 44px -18px rgba(20, 20, 20, 0.12)',
            },
        },
    },

    plugins: [forms],
};
