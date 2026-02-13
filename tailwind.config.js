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
                'charcoal-blue': {
                    50: '#d5e4c3',
                    100: '#aac987',
                    200: '#80ac4d',
                    300: '#547133',
                    400: '#283618',
                    500: '#283618',
                    600: '#1f2a13',
                    700: '#18200e',
                    800: '#101509',
                    900: '#080b05',
                    950: '#050703',
                },
                'verdigris': {
                    50: '#e2e7d1',
                    100: '#c5d0a3',
                    200: '#a9b876',
                    300: '#88994f',
                    400: '#606c38',
                    500: '#606c38',
                    600: '#4c562c',
                    700: '#394121',
                    800: '#262b16',
                    900: '#13160b',
                    950: '#0a0c06',
                },
                'tuscan-sun': {
                    50: '#fffef9',
                    100: '#fffdf3',
                    200: '#fefced',
                    300: '#fefbe7',
                    400: '#fefae0',
                    500: '#fbeb84',
                    600: '#f8dc27',
                    700: '#baa206',
                    800: '#5d5103',
                    900: '#3a3202',
                    950: '#1d1901',
                },
                'sandy-brown': {
                    50: '#f8ecdf',
                    100: '#f1dabf',
                    200: '#ebc79f',
                    300: '#e4b57f',
                    400: '#dda15e',
                    500: '#dda15e',
                    600: '#d1842c',
                    700: '#9d6321',
                    800: '#684216',
                    900: '#34210b',
                    950: '#1a1005',
                },
                'burnt-peach': {
                    50: '#f6e1cf',
                    100: '#ecc3a0',
                    200: '#e3a570',
                    300: '#d98840',
                    400: '#bc6c25',
                    500: '#bc6c25',
                    600: '#96561e',
                    700: '#704016',
                    800: '#4b2b0f',
                    900: '#251507',
                    950: '#120a03',
                },
            },
        },
    },

    plugins: [forms],
};
