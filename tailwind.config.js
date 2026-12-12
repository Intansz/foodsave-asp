import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    content: [
        './resources/views/**/*.blade.php',
        './storage/framework/views/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    DEFAULT: '#1F6B2B',   // pasti
                    dark: '#175321',      // perkiraan, untuk hover
                    soft: '#E8F5E9',      // perkiraan
                },
                canvas: '#F2F8F2',        // pasti
                sand: '#E8DCC4',   // pasti: latar lencana "Sisa N"
                danger: { DEFAULT: '#D61F1F', soft: '#FBE2E3' },  // perkiraan
                info:   { DEFAULT: '#3B5BDB', soft: '#D3E1FE' },  // perkiraan
                warn:   { DEFAULT: '#C2410C', soft: '#FDE8D0' },  // perkiraan
                ink:    { DEFAULT: '#1F2937', soft: '#6B7280' },  // perkiraan
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],  // pasti
            },
            borderRadius: {
                btn: '15px',    // pasti
                card: '16px',   // perkiraan
            },
            boxShadow: {
                card: '0 2px 10px rgba(0,0,0,.06)',  // perkiraan
            },
            maxWidth: { page: '1440px' },  // pasti
        },
    },
    plugins: [forms],
};