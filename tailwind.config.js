import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** Token warna diambil langsung dari file desain SVG (PRD bagian 6). */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/**/*.php',
        './config/spmb.php',
    ],
    theme: {
        extend: {
            colors: {
                primary: { DEFAULT: '#1D4ED8', 50: '#F5F8FF', 100: '#EAF1FF', 200: '#DBE6FF', 300: '#B9CDFB', 600: '#1E50D8', 700: '#1D4ED8', 800: '#1A3FB0' },
                accent: { DEFAULT: '#FFC107', 50: '#FFF8E1', 100: '#FFF1C2', 600: '#E0A800', 700: '#B8860B' },
                navy: { DEFAULT: '#0B1B3A', 700: '#12264D', 600: '#1C335F' },
                success: { DEFAULT: '#16A34A', dark: '#1F8A4C', 50: '#E9F9EF', 100: '#D3F3DF' },
                warning: { DEFAULT: '#F97316', 50: '#FFF4EA', 100: '#FFE6D2', 700: '#C2410C' },
                danger: { DEFAULT: '#DC2626', 50: '#FDEEEE', 100: '#FBDADA', 700: '#B91C1C' },
                ink: { DEFAULT: '#374151', soft: '#5B6478', muted: '#6B7280' },
                surface: { DEFAULT: '#F6F6F6', soft: '#F5F8FF', blue: '#EAF1FF' },
                line: { DEFAULT: '#E5EAF5', gray: '#E5E7EB' },
                cream: '#FFF8E1',
            },
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            maxWidth: {
                container: '1168px',
                wide: '1250px',
            },
            borderRadius: {
                card: '18px',
            },
            boxShadow: {
                card: '0 1px 2px rgba(11,27,58,.04), 0 8px 24px -12px rgba(11,27,58,.12)',
                soft: '0 10px 30px -12px rgba(11,27,58,.25)',
                btn: '0 6px 14px -6px rgba(255,193,7,.7)',
            },
        },
    },
    plugins: [forms({ strategy: 'class' })],
};
