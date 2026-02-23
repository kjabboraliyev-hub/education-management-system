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
                sans: ['Inter', 'Segoe UI', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Uzbek-inspired color palette
                'uzbek': {
                    'blue': '#1565C0',      // Deeper, more vibrant blue
                    'light-blue': '#2196F3', // Brighter light blue
                    'turquoise': '#00BCD4',  // More vivid turquoise
                    'green': '#43A047',      // Richer green
                    'white': '#FFFFFF',
                    'cream': '#FAFAFA',      // Lighter, cleaner cream
                    'gray': '#616161',       // Slightly darker gray for text
                    'dark': '#212121',       // Sharper dark
                },
                'primary': {
                    50: '#E3F2FD',
                    100: '#BBDEFB',
                    200: '#90CAF9',
                    300: '#64B5F6',
                    400: '#42A5F5',
                    500: '#1E88E5',  // Main primary
                    600: '#1976D2',
                    700: '#1565C0',
                    800: '#0D47A1',
                    900: '#0A3D91',
                },
                'accent': {
                    50: '#E0F7FA',
                    100: '#B2EBF2',
                    200: '#80DEEA',
                    300: '#4DD0E1',
                    400: '#26C6DA',  // Main accent (turquoise)
                    500: '#00BCD4',
                    600: '#00ACC1',
                    700: '#0097A7',
                    800: '#00838F',
                    900: '#006064',
                },
            },
        },
    },

    plugins: [forms],
};
