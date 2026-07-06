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
                primary: {
                    DEFAULT: '#00AA5B',
                    50: '#e6f7ef',
                    100: '#ccefdc',
                    200: '#99dfb8',
                    300: '#66cf95',
                    400: '#33bf71',
                    500: '#00aa5b',
                    600: '#008849',
                    700: '#006637',
                    800: '#004424',
                    900: '#002212',
                }
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
