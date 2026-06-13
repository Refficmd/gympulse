import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                sage: {
                    50: '#f6f9f6',
                    100: '#e8f0e8',
                    200: '#d0e0d0',
                    300: '#a8c4a8',
                    400: '#7a9a7a',
                    500: '#6b8f6b',
                    600: '#5a7a5a',
                    700: '#4a654a',
                    800: '#3a503a',
                    900: '#2a3b2a',
                },
                cream: {
                    50: '#fafaf7',
                    100: '#f5f5f0',
                    200: '#e8e8e0',
                },
                gold: {
                    50:  '#fdf9ed',
                    100: '#faf0cc',
                    200: '#f4de94',
                    300: '#ecc84e',
                    400: '#C4A35A',
                    500: '#b08d3e',
                    600: '#8f7030',
                    700: '#6e5425',
                    800: '#4e3b1c',
                    900: '#2e2210',
                },
            },

            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },

            fontSize: {
                'display':    ['4.5rem', { lineHeight: '1.1',  letterSpacing: '-0.02em', fontWeight: '700' }],
                'display-md': ['3.5rem', { lineHeight: '1.15', letterSpacing: '-0.02em', fontWeight: '700' }],
                'heading':    ['2.5rem', { lineHeight: '1.2',  letterSpacing: '-0.01em', fontWeight: '600' }],
                'heading-md': ['2rem',   { lineHeight: '1.25', letterSpacing: '-0.01em', fontWeight: '600' }],
                'heading-sm': ['1.5rem', { lineHeight: '1.3',  letterSpacing: '-0.01em', fontWeight: '600' }],
                'lead':       ['1.25rem', { lineHeight: '1.6', fontWeight: '400' }],
                'body':       ['1rem',   { lineHeight: '1.7' }],
                'body-sm':    ['0.875rem', { lineHeight: '1.6' }],
                'caption':    ['0.75rem', { lineHeight: '1.5', letterSpacing: '0.05em' }],
            },

            animation: {
                'fade-in':     'fadeIn 0.8s ease-out forwards',
                'fade-in-up':  'fadeInUp 0.8s ease-out forwards',
                'fade-in-down':'fadeInDown 0.8s ease-out forwards',
                'slide-up':    'slideUp 0.6s ease-out forwards',
                'scale-in':    'scaleIn 0.6s ease-out forwards',
                'counter':     'counter 2s ease-out forwards',
            },

            keyframes: {
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                fadeInUp: {
                    '0%':   { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeInDown: {
                    '0%':   { opacity: '0', transform: 'translateY(-20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%':   { transform: 'translateY(100%)' },
                    '100%': { transform: 'translateY(0)' },
                },
                scaleIn: {
                    '0%':   { transform: 'scale(0.95)', opacity: '0' },
                    '100%': { transform: 'scale(1)',    opacity: '1' },
                },
            },
        },
    },

    plugins: [forms],
};
