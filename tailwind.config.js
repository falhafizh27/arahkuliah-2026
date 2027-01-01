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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ak: {
                    dark: '#1B4327',
                    darker: '#13311C',
                    sage: '#6E8E68',
                    soft: '#EBF0E9',
                    bg: '#F4F4F0',
                    border: '#DCE0D9',
                },
            },
        },
    },

    plugins: [forms],
};
