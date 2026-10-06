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
                sans: ['Inter', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
                heading: ['Playfair Display', 'Cinzel', 'Georgia', 'serif'],
                display: ['Cinzel', 'serif'],
            },
            colors: {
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
                    DEFAULT: '#D4AF37',
                    50:  '#fdf9e7',
                    100: '#faf0c0',
                    200: '#f5e07c',
                    300: '#edce47',
                    400: '#D4AF37',
                    500: '#b8962e',
                    600: '#9a7a22',
                    700: '#7b5e19',
                    800: '#5e4612',
                    900: '#42300d',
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
                'fade-in': 'fadeIn 0.6s ease-out forwards',
                'slide-up': 'slideUp 0.5s ease-out forwards',
                'slide-down': 'slideDown 0.35s ease-out forwards',
                'float': 'float 3s ease-in-out infinite',
                'shimmer': 'shimmer 2s linear infinite',
                'pulse-gold': 'pulseGold 2s ease-in-out infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideDown: {
                    '0%': { opacity: '0', transform: 'translateY(-10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-8px)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
                pulseGold: {
                    '0%, 100%': { boxShadow: '0 0 0 0 rgba(212,175,55,0.4)' },
                    '50%': { boxShadow: '0 0 0 12px rgba(212,175,55,0)' },
                },
            },
            boxShadow: {
                'gold': '0 4px 20px rgba(212, 175, 55, 0.3)',
                'gold-lg': '0 8px 40px rgba(212, 175, 55, 0.4)',
                'emerald': '0 4px 20px rgba(6, 78, 59, 0.25)',
                'card': '0 2px 16px rgba(0,0,0,0.08), 0 1px 4px rgba(0,0,0,0.04)',
                'card-hover': '0 8px 40px rgba(0,0,0,0.14), 0 2px 8px rgba(0,0,0,0.06)',
            },
            backgroundImage: {
                'hero-pattern': "url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23D4AF37' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\")",
                'gradient-gold': 'linear-gradient(135deg, #D4AF37 0%, #f0d060 50%, #D4AF37 100%)',
                'gradient-emerald': 'linear-gradient(135deg, #064E3B 0%, #047857 50%, #064E3B 100%)',
            },
        },
    },

    plugins: [forms],
};
