<!-- Tailwind CDN Configuration for local testing without NPM -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: {
                        50:  '#e6eff8',
                        100: '#c0d6ed',
                        200: '#96bbe0',
                        300: '#6ba0d3',
                        400: '#4d8bc9',
                        500: '#2e77bf',
                        600: '#1a5fa0',
                        700: '#0e3d73',
                        800: '#082B55',
                        900: '#051D3A',
                        DEFAULT: '#082B55',
                        light: '#0E3D73',
                        dark: '#051D3A',
                    },
                    secondary: {
                        50:  '#fef9ea',
                        100: '#fdf0c2',
                        200: '#fbe596',
                        300: '#f9d96a',
                        400: '#f7ce4e',
                        500: '#F5C44E',
                        600: '#F2B622',
                        700: '#C8941A',
                        800: '#9e7113',
                        900: '#7a560e',
                        DEFAULT: '#F2B622',
                        light: '#F5C44E',
                        dark: '#C8941A',
                    },
                    accent: '#FFD34D',
                    surface: {
                        DEFAULT: '#FFFFFF',
                        muted: '#F8FAFC',
                    },
                    text: {
                        DEFAULT: '#0F172A',
                        muted: '#475569',
                    },
                },
                fontFamily: {
                    sans: ['Manrope', 'Inter', 'sans-serif'],
                },
                boxShadow: {
                    'card': '0 1px 3px 0 rgba(8,43,85,0.08), 0 1px 2px -1px rgba(8,43,85,0.06)',
                    'card-hover': '0 8px 25px -5px rgba(8,43,85,0.15), 0 4px 10px -6px rgba(8,43,85,0.1)',
                }
            }
        }
    }
</script>
<style type="text/tailwindcss">
    @layer base {
        body { @apply font-sans text-text bg-surface; }
        h1, h2, h3, h4, h5, h6 { @apply font-bold text-primary tracking-tight; }
    }
    @layer components {
        .btn { @apply inline-flex items-center justify-center gap-2 px-6 py-3 rounded font-semibold text-sm transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2; }
        .btn-primary { @apply btn bg-primary text-white hover:bg-primary-light focus-visible:ring-primary; }
        .btn-secondary { @apply btn bg-secondary text-primary hover:bg-secondary-dark focus-visible:ring-secondary; }
        .btn-outline { @apply btn border-2 border-primary text-primary hover:bg-primary hover:text-white focus-visible:ring-primary; }
        .btn-ghost { @apply btn text-primary hover:bg-primary/10 focus-visible:ring-primary; }
        .btn-sm { @apply px-4 py-2 text-xs; }
        
        .card { @apply bg-white rounded-xl shadow-card border border-slate-100 overflow-hidden transition-shadow duration-200 hover:shadow-card-hover; }
        .card-body { @apply p-6; }
        
        .form-label { @apply block text-sm font-semibold text-text mb-1.5; }
        .form-control { @apply w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm text-text focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors duration-200; }
        .form-error { @apply text-red-600 text-xs mt-1 flex items-center gap-1; }
        
        .badge { @apply inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold; }
        .badge-primary { @apply badge bg-primary/10 text-primary; }
        .badge-secondary { @apply badge bg-secondary/15 text-secondary-dark; }
        .badge-success { @apply badge bg-emerald-100 text-emerald-700; }
        .badge-warning { @apply badge bg-amber-100 text-amber-700; }
        .badge-danger { @apply badge bg-red-100 text-red-700; }
        .badge-muted { @apply badge bg-slate-100 text-slate-500; }
        
        .data-table { @apply w-full text-sm; }
        .data-table thead th { @apply px-4 py-3 text-left text-xs font-semibold text-text-muted uppercase tracking-wider bg-surface-muted border-b border-slate-200; }
        .data-table tbody td { @apply px-4 py-3 border-b border-slate-100 text-text; }
        .data-table tbody tr:hover { @apply bg-slate-50; }
        
        .nav-item { @apply flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-150; }
        .nav-item.active { @apply bg-secondary/20 text-secondary font-semibold; }
        
        .hero-overlay { background: linear-gradient(135deg, rgba(8, 43, 85, 0.92) 0%, rgba(8, 43, 85, 0.75) 60%, rgba(14, 61, 115, 0.65) 100%); }
    }
</style>
