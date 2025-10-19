import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'brand-primary': '#4F46E5', // Substitua pelo tom principal da sua logo
                'brand-secondary': '#6366F1', // Um tom mais claro
                'brand-light': '#EEF2FF',     // Um tom bem claro para o gradiente
            },
        },
    },

    plugins: [forms],
};
