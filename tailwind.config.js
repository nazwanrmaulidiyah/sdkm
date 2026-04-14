/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      colors: {
        brandDark: '#5f1a1a',
        brandText: '#6d2a2a'
      },
      backgroundImage: {
        'soft-gradient': 'linear-gradient(90deg,#caa8a9 0%, #f3eaea 100%)'
      }
    }
  },
  plugins: [],
}
