const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Be Vietnam Pro"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                zad: {
                    bg: '#F6F6F4',
                    surface: '#FFFFFF',
                    frame: '#EFEFED',
                    subtle: '#EDEBE7',
                    border: '#E5E3DD',
                    ink: '#111113',
                    muted: '#52525B',
                    faint: '#8A8A96',
                    teal: '#1F6F5C',
                    tealHover: '#175646',
                    tealSoft: '#ECF6F3',
                    tealBorder: '#B7DFD4',
                    accent: '#C4123F',
                    accentSoft: '#FDF2F4',
                    adminBg: '#F6F8FA',
                    adminTeal: '#0D9488',
                    adminTealDark: '#0F766E',
                    adminTealSoft: '#F0FDFA',
                    adminTealLight: '#CCFBF1',
                    adminBorder: '#E2E8F0',
                },
            },
        },
    },

    plugins: [require('@tailwindcss/forms'), require('@tailwindcss/typography')],
};
