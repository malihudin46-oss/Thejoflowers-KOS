import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'
import typography from '@tailwindcss/typography'

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
    './resources/js/**/*.vue',
  ],

  theme: {
    extend: {
      colors: {
        // Korean Aesthetic Color Scheme
        'sky-blue': '#A7D8F0',
        'cloud-blue': '#D7ECFA',
        'sunshine-yellow': '#F7D74C',
        'pastel-green': '#B7D8A8',
        'warm-beige': '#F3E8D3',
        'coral-peach': '#F6B6A5',
        'soft-brown': '#A97C50',

        // Extended palette from base colors
        'sky-blue-dark': '#8FC4E0',
        'sky-blue-light': '#C1E6F5',
        'cloud-blue-dark': '#C6E3F8',
        'cloud-blue-light': '#E8F5FC',
        'sunshine-yellow-dark': '#F5CB30',
        'sunshine-yellow-light': '#F9E680',
        'pastel-green-dark': '#A5C896',
        'pastel-green-light': '#D0E5C5',
        'warm-beige-dark': '#EAD8C2',
        'warm-beige-light': '#F8F2E9',
        'coral-peach-dark': '#F4A08C',
        'coral-peach-light': '#F9D0C2',
        'soft-brown-dark': '#8F6B47',
        'soft-brown-light': '#C4A991',

        // Additional floral colors
        'sakura-pink': '#FED7E2',
        'lavender': '#E9D8FD',
        'mint': '#C6F6D5',
        'cream': '#FFFBEB',
      },

      fontFamily: {
        sans: ['Noto Sans', 'Inter', ...defaultTheme.fontFamily.sans],
        korean: ['Noto Sans KR', 'Inter', ...defaultTheme.fontFamily.sans],
      },

      backgroundImage: {
        'gradient-korean': 'linear-gradient(135deg, #A7D8F0 0%, #F3E8D3 50%, #F7D74C 100%)',
        'gradient-floral': 'linear-gradient(120deg, #F6B6A5 0%, #B7D8A8 50%, #D7ECFA 100%)',
      },

      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-up': 'slideUp 0.3s ease-out',
        'float': 'float 3s ease-in-out infinite',
      },

      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0px)' },
          '50%': { transform: 'translateY(-10px)' },
        },
      },
    },
  },

  plugins: [forms, typography],

  // Custom styles for Korean floral aesthetic
  safelist: [
    'bg-sky-blue',
    'bg-cloud-blue',
    'bg-sunshine-yellow',
    'bg-pastel-green',
    'bg-warm-beige',
    'bg-coral-peach',
    'bg-soft-brown',
    'text-sky-blue-dark',
    'text-soft-brown',
    'border-sky-blue',
    'border-coral-peach',
    'hover:bg-sky-blue-light',
    'hover:bg-coral-peach-light',
  ],
}