const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                // Unified Palette
                "primary": "#3b82f6", // Default primary (Blue 500)
                "primary-dark": "#2563eb", // Blue 600
                "primary-hover": "#1D4ED8", // Blue 700
                "primary-light": "#EFF6FF", // Blue 50
                "primary-border": "#BFDBFE", // Blue 200

                "secondary": "#eff6ff",
                "accent": "#60a5fa",
                "surface": "#ffffff",
                "surface-white": "#FFFFFF",

                "background-light": "#f8fafc",
                "background-dark": "#101622",

                "text-main": "#0f172a",
                "text-secondary": "#64748B",
                "text-muted": "#64748b",

                "border-light": "#E2E8F0",
                "border-color": "#e2e8f0"
            },
            fontFamily: {
                "display": ["Inter", "sans-serif"],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                "DEFAULT": "0.375rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('@tailwindcss/line-clamp'),
        require('@tailwindcss/aspect-ratio'),
    ],
};
