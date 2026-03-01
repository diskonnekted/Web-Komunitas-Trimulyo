import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Generate color config using CSS variables
const colorNames = ['charcoal-blue', 'verdigris', 'tuscan-sun', 'sandy-brown', 'burnt-peach'];
const shades = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];

const dynamicColors = {};

colorNames.forEach(name => {
    dynamicColors[name] = {};
    shades.forEach(shade => {
        dynamicColors[name][shade] = `var(--color-${name}-${shade})`;
    });
});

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
            colors: dynamicColors,
        },
    },

    plugins: [forms],
};
