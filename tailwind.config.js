import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                accent: {
                    DEFAULT: '#E8C547',
                    light:   '#F0D060',
                    dark:    '#C9A800',
                },
                cream: {
                    50:  '#FAFAF7',
                    100: '#F7F6F0',
                    200: '#EEEDE7',
                    300: '#E8E8E0',
                },
                carbon: {
                    900: '#1A1A1A',
                    800: '#252520',
                    700: '#2C2C28',
                },
            },
            borderRadius: {
                '2xl': '16px',
                '3xl': '20px',
                '4xl': '24px',
            },
            boxShadow: {
                'card': '0 2px 16px rgba(0,0,0,0.06)',
                'card-hover': '0 8px 32px rgba(0,0,0,0.12)',
                'accent': '0 4px 24px rgba(232,197,71,0.3)',
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.5s ease both',
                'fade-in':    'fadeIn 0.4s ease both',
                'count-up':   'countUp 0.6s cubic-bezier(0.34,1.56,0.64,1) both',
            },
            keyframes: {
                fadeInUp: {
                    'from': { opacity: '0', transform: 'translateY(20px)' },
                    'to':   { opacity: '1', transform: 'translateY(0)' },
                },
                fadeIn: {
                    'from': { opacity: '0' },
                    'to':   { opacity: '1' },
                },
                countUp: {
                    'from': { opacity: '0', transform: 'scale(0.85)' },
                    'to':   { opacity: '1', transform: 'scale(1)' },
                },
            },
        },
    },

    plugins: [forms],
};
