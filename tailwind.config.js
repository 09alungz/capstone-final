/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#009966',
                    hover: '#007a52',
                    light: '#e6f5f0',
                },
            },
        },
    },
    plugins: [],
}
