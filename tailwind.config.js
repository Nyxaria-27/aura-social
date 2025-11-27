import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                aura: {
                    primary: '#4A90E2',      // Bright Cerulean
                    secondary: '#87D3F6',    // Light Sky Blue
                    success: '#7ED321',      // Bright Green
                    danger: '#D0021B',       // Vivid Red
                    dark: '#121212',         // Deep Charcoal (Dark Mode)
                    text: {
                        primary: '#1A1A1A',  // Near Black
                        secondary: '#757575', // Medium Gray
                    },
                },
            },
        },
    },

    plugins: [forms],
};
