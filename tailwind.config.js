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
    ink: '#141B2E',
    surface: '#F5F6F8',
    primary: '#3D5AFE',
    amber: '#E8A33D',
    slate: '#6B7280',
    stage: {
        new: '#94A3B8',
        proposal: '#3D5AFE',
        negotiation: '#E8A33D',
        won: '#22C55E',
        lost: '#EF4444',
    },
    brand: {
        navy: '#0F172A',
        teal: '#0EA5E9',
    },
},
fontFamily: {
    display: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans],
    body: ['Inter', ...defaultTheme.fontFamily.sans],
    mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
    brand: ['Montserrat', ...defaultTheme.fontFamily.sans],
},
        },
    },

    plugins: [forms],
};
