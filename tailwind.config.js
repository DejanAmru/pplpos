
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const tealPalette = {
    50: '#effcfb',
    100: '#d5f5f1',
    200: '#afe9e2',
    300: '#79d6cb',
    400: '#3cbcaf',
    500: '#159b90',
    600: '#0f8178',
    700: '#116861',
    800: '#14534f',
    900: '#144643',
    950: '#0b302f',
};

const coolGrayPalette = {
    50: '#f7fafa',
    100: '#eef4f4',
    200: '#e1ebea',
    300: '#cbdad8',
    400: '#91a5a3',
    500: '#667d7b',
    600: '#4b6260',
    700: '#344a49',
    800: '#213636',
    900: '#142b2b',
    950: '#0c1f20',
};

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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: tealPalette,
                indigo: tealPalette,
                blue: tealPalette,
                purple: tealPalette,
                gray: coolGrayPalette,
            },
        },
    },

    plugins: [forms],
};
