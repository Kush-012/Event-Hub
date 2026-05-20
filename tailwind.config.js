/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './storage/framework/views/*.php',
    ],
    theme: {
        extend: {
            colors: {
                // Event palette: aqua from the supplied color plate.
                violet: {
                    50:  '#effcfb',
                    100: '#d7f7f5',
                    200: '#b4eeeb',
                    300: '#86d8d4',
                    400: '#5ec7c2',
                    500: '#34aaa5',
                    600: '#278a86',
                    700: '#236e6b',
                    800: '#225957',
                    900: '#204a48',
                    950: '#0f2d2b',
                },
                // Event palette: coral from the supplied color plate.
                fuchsia: {
                    50:  '#fff3ed',
                    100: '#ffe4d6',
                    200: '#ffc7ae',
                    300: '#ffa27d',
                    400: '#fb8b67',
                    500: '#f36b43',
                    600: '#df4d28',
                    700: '#ba3b20',
                    800: '#95331f',
                    900: '#792e1f',
                    950: '#42150b',
                },
                coral: {
                    50:  '#fff3ed',
                    100: '#ffe4d6',
                    200: '#ffc7ae',
                    300: '#ffa27d',
                    400: '#fb8b67',
                    500: '#f36b43',
                    600: '#df4d28',
                    700: '#ba3b20',
                    800: '#95331f',
                    900: '#792e1f',
                    950: '#42150b',
                },
                event: {
                    cream: '#fcf4df',
                    aqua: '#86d8d4',
                    coral: '#fb8b67',
                    yellow: '#fee59b',
                },
            },
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
            },
            keyframes: {
                shimmer: {
                    '0%':   { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition:  '200% 0' },
                },
                fadeIn: {
                    from: { opacity: '0' },
                    to:   { opacity: '1' },
                },
                slideUp: {
                    from: { opacity: '0', transform: 'translateY(16px)' },
                    to:   { opacity: '1', transform: 'translateY(0)' },
                },
                scaleIn: {
                    from: { opacity: '0', transform: 'scale(0.95)' },
                    to:   { opacity: '1', transform: 'scale(1)' },
                },
            },
            animation: {
                shimmer:    'shimmer 1.6s linear infinite',
                'fade-in':  'fadeIn 0.4s ease-out forwards',
                'slide-up': 'slideUp 0.45s ease-out forwards',
                'scale-in': 'scaleIn 0.25s ease-out forwards',
            },
            boxShadow: {
                'card':        '0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.03)',
                'card-hover':  '0 12px 32px rgba(0,0,0,0.08), 0 2px 6px rgba(0,0,0,0.04)',
                'toast':       '0 8px 30px rgba(0,0,0,0.06)',
                'modal':       '0 24px 64px rgba(0,0,0,0.12)',
                'glow-violet': '0 0 0 3px rgba(134,216,212,0.35)',
                'glow-fuchsia':'0 0 0 3px rgba(251,139,103,0.30)',
            },
        },
    },
    plugins: [],
};
