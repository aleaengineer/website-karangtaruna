import defaultTheme from 'tailwindcss/defaultTheme';
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                primary: { DEFAULT: '#9D0208', 50: '#FFF0F0', 100: '#FFD6D6', 200: '#FFADAD', 300: '#FF8585', 400: '#FF5C5C', 500: '#9D0208', 600: '#7A0206', 700: '#570104', 800: '#340102', 900: '#110001' },
                dark: { DEFAULT: '#0D0D0D', card: '#1A1A1A', lighter: '#2A2A2A' },
                accent: { DEFAULT: '#FFB703', 50: '#FFFDF0', 100: '#FFF9D6', 200: '#FFF3AD', 300: '#FFED85', 400: '#FFE75C', 500: '#FFB703', 600: '#CC9202', 700: '#996E02', 800: '#664901', 900: '#332500' },
            },
            fontFamily: {
                sans: ['DM Sans', ...defaultTheme.fontFamily.sans],
                display: ['Clash Display', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [],
};
