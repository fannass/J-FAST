import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    // Use class-based dark mode, but we will not add the `.dark` class anywhere.
    // This prevents automatic switching based on OS preferences while keeping
    // dark: variants inert (they only apply when `.dark` exists).
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './Modules/**/Resources/views/**/*.blade.php',
        "./node_modules/flowbite/**/*.js"
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'jfast': {
                    'primary': '#2B6D59',
                    'secondary': '#3E8E72',
                    'accent': '#A0D9B1',
                    // switched to a neutral light gray to avoid green tint clashes
                    'background-light': '#F3F4F6',
                    'text-dark': '#1A3D2E',
                },
                // Replace blue colors with green at the source
                'blue': {
                    // keep blue scale but make the 50 (very light) neutral to avoid greeny background
                    '50': '#F3F4F6',
                    '100': '#A0D9B1',
                    '200': '#3E8E72',
                    '300': '#3E8E72',
                    '400': '#3E8E72',
                    '500': '#2B6D59',
                    '600': '#2B6D59',
                    '700': '#2B6D59',
                    '800': '#2B6D59',
                    '900': '#1A3D2E',
                },
                // Replace indigo with green at the source
                'indigo': {
                    // neutral light for indigo 50 as well
                    '50': '#F3F4F6',
                    '100': '#A0D9B1',
                    '200': '#3E8E72',
                    '300': '#3E8E72',
                    '400': '#3E8E72',
                    '500': '#2B6D59',
                    '600': '#2B6D59',
                    '700': '#2B6D59',
                    '800': '#2B6D59',
                    '900': '#1A3D2E',
                },
            },
            keyframes: {
                'smooth-bounce': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-20px)' },
                }
            },
            animation: {
                'smooth-bounce': 'smooth-bounce 2s ease-in-out infinite',
            }
        },
    },

    plugins: [forms, require('flowbite/plugin')],

    
};