import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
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
                    50: '#f5f3ff',
                    100: '#edd8ff',
                    200: '#d9b6ff',
                    300: '#c18cff',
                    400: '#a457ff',
                    500: '#8a33fd', // InfixEdu Deep Violet
                    600: '#7014eb',
                    700: '#5a0cbd',
                    800: '#4b0c99',
                    900: '#3b0b7a',
                },
                indigo: {
                    50: '#f5f3ff',
                    100: '#edd8ff',
                    200: '#d9b6ff',
                    300: '#c18cff',
                    400: '#a457ff',
                    500: '#8a33fd',
                    600: '#7014eb',
                    700: '#5a0cbd',
                    800: '#4b0c99',
                    900: '#3b0b7a',
                },
                accent: {
                    50: '#fff1f2',
                    100: '#ffe4e6',
                    200: '#fecdd3',
                    300: '#fda4af',
                    400: '#fb7185',
                    500: '#fe4a55', // Coral/Orange-red accent
                    600: '#e11d48',
                    700: '#be123c',
                    800: '#9f1239',
                    900: '#881337',
                }
            }
        },
    },

    plugins: [forms, typography],
};
