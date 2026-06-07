import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    safelist: [
        'bg-green-400','bg-amber-400','bg-red-400','bg-red-500','bg-orange-500',
        'text-green-600','text-amber-600','text-red-500','text-amber-900',
        'bg-green-50','bg-green-100','bg-red-50','bg-red-100','bg-red-100',
        'bg-blue-50','bg-purple-50',
        'text-green-700','text-red-700','text-blue-600','text-purple-600',
        'border-brand-orange','ring-brand-orange',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans:    ['Poppins', ...defaultTheme.fontFamily.sans],
                display: ['Cormorant Garamond', 'Georgia', 'serif'],
            },
            colors: {
                brand: {
                    orange:       '#E8591A',
                    'orange-lt':  '#F47B3A',
                    'orange-dk':  '#C44A10',
                    black:        '#0D0D0D',
                    'black-soft': '#1A1A1A',
                    cream:        '#FAF6F1',
                    'cream-dk':   '#F0E9DF',
                    gray:         '#6B6B6B',
                },
            },
            transitionDuration: {
                '400': '400ms',
                '600': '600ms',
            },
        },
    },
    plugins: [],
};