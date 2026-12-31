/** Paleta propia de MediBook: ciruela de tinta, mostaza de resaltador y jade de sello sobre papel de cuaderno. */
module.exports = {
  content: ['./views/**/*.php', './src/**/*.php', './public/assets/js/**/*.js'],
  theme: {
    extend: {
      colors: {
        ciruela: { 50: '#f8f3fb', 100: '#efe3f6', 200: '#dcc5ec', 300: '#c19ad9', 400: '#a06bc2', 500: '#7f46a5', 600: '#66348a', 700: '#512a6f', 800: '#3d2054', 900: '#2b1640', 950: '#1a0b2a' },
        mostaza: { 50: '#fffaeb', 100: '#fff0c2', 200: '#ffe18a', 300: '#fccf4d', 400: '#f4b81f', 500: '#dd9a0c', 600: '#b97609', 700: '#8f560c' },
        jade: { 50: '#ecfbf5', 100: '#cff5e5', 200: '#a3ead0', 300: '#7ee0bd', 400: '#3cc79b', 500: '#1faa81', 600: '#158968', 700: '#146c55', 800: '#115644' },
        papel: { DEFAULT: '#fbf5e8', 2: '#f4ead3', 3: '#e9dbb9' },
        tinta: '#241833',
      },
      fontFamily: {
        display: ['Fraunces', 'Georgia', 'serif'],
        sans: ['"DM Sans"', 'system-ui', 'sans-serif'],
      },
      keyframes: {
        cinta: { '0%': { transform: 'translateX(0)' }, '100%': { transform: 'translateX(-50%)' } },
        subir: { '0%': { opacity: 0, transform: 'translateY(14px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
        girar: { '100%': { transform: 'rotate(360deg)' } },
        flota: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-8px)' } },
        sello: { '0%': { transform: 'scale(2.2) rotate(-18deg)', opacity: 0 }, '70%': { transform: 'scale(.94) rotate(-6deg)', opacity: 1 }, '100%': { transform: 'scale(1) rotate(-8deg)', opacity: 1 } },
        pulso: { '0%,100%': { transform: 'scale(1)' }, '50%': { transform: 'scale(1.07)' } },
        arranca: { '0%': { transform: 'translateX(0)' }, '100%': { transform: 'translateX(7px) rotate(2deg)' } },
      },
      animation: { cinta: 'cinta 40s linear infinite', subir: 'subir .6s ease both', girar: 'girar 70s linear infinite', flota: 'flota 5s ease-in-out infinite', sello: 'sello .6s .3s cubic-bezier(.2,.8,.3,1) both', pulso: 'pulso 2.4s ease-in-out 3' },
    },
  },
  plugins: [],
};
