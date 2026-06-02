import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                // NovaVolt Brand Palette
                primary: {
                    50:  '#e6eff8',
                    100: '#c0d6ed',
                    200: '#96bbe0',
                    300: '#6ba0d3',
                    400: '#4d8bc9',
                    500: '#2e77bf',
                    600: '#1a5fa0',
                    700: '#0e3d73',  // dark
                    800: '#082B55',  // DEFAULT
                    900: '#051D3A',  // darkest
                    DEFAULT: '#082B55',
                    light: '#0E3D73',
                    dark: '#051D3A',
                },
                secondary: {
                    50:  '#fef9ea',
                    100: '#fdf0c2',
                    200: '#fbe596',
                    300: '#f9d96a',
                    400: '#f7ce4e',
                    500: '#F5C44E',  // light
                    600: '#F2B622',  // DEFAULT
                    700: '#C8941A',  // dark
                    800: '#9e7113',
                    900: '#7a560e',
                    DEFAULT: '#F2B622',
                    light: '#F5C44E',
                    dark: '#C8941A',
                },
                accent: '#FFD34D',
                surface: {
                    DEFAULT: '#FFFFFF',
                    muted: '#F8FAFC',
                },
                text: {
                    DEFAULT: '#0F172A',
                    muted: '#475569',
                },
            },
            fontFamily: {
                sans: ['Manrope', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'display-xl': ['4.5rem', { lineHeight: '1.1', letterSpacing: '-0.02em', fontWeight: '800' }],
                'display-lg': ['3.75rem', { lineHeight: '1.1', letterSpacing: '-0.02em', fontWeight: '700' }],
                'display-md': ['3rem',    { lineHeight: '1.15', letterSpacing: '-0.01em', fontWeight: '700' }],
                'display-sm': ['2.25rem', { lineHeight: '1.2', letterSpacing: '-0.01em', fontWeight: '700' }],
            },
            spacing: {
                '18':  '4.5rem',
                '22':  '5.5rem',
                '30':  '7.5rem',
                '128': '32rem',
            },
            boxShadow: {
                'card': '0 1px 3px 0 rgba(8,43,85,0.08), 0 1px 2px -1px rgba(8,43,85,0.06)',
                'card-hover': '0 8px 25px -5px rgba(8,43,85,0.15), 0 4px 10px -6px rgba(8,43,85,0.1)',
                'panel': '0 4px 24px -2px rgba(8,43,85,0.12)',
            },
            borderRadius: {
                'xl': '0.875rem',
                '2xl': '1.25rem',
            },
            transitionTimingFunction: {
                'smooth': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'slide-up': 'slideUp 0.4s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(16px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
            },
        },
    },

    plugins: [forms, typography],
};
