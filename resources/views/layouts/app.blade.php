<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EcoSystem - PT Adil Makmur Sentosa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --forest-950: #061A12;
            --forest-900: #0B2F21;
            --forest-800: #123F2C;
            --forest-700: #1D5A3D;
            --acid: #C6FF00;
            --lime: #C6FF00;
            --lime-soft: #E7F3D0;
            --paper: #F8FAF2;
            --paper-2: #F0F4EA;
            --charcoal: #0B1F16;
            --muted: #657366;
            --emerald-deep: var(--forest-900);
            --emerald: var(--forest-800);
            --mint: var(--lime);
            --mint-soft: var(--lime-soft);
            --ice: var(--paper);
        }

        * {
            font-family: "Manrope", Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            background: var(--paper);
            color: var(--charcoal);
            text-rendering: geometricPrecision;
        }

        html {
            scroll-behavior: smooth;
        }

        .eco-container {
            width: min(1180px, calc(100% - 32px));
            margin-inline: auto;
        }

        .eco-dark {
            background: var(--emerald-deep);
        }

        .eco-ice {
            background: var(--ice);
        }

        .eco-card {
            background: rgba(255, 255, 255, .92);
            border: 1px solid rgba(11, 47, 33, .1);
            border-radius: 28px;
            box-shadow: 0 18px 45px rgba(6, 26, 18, .08);
            transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease, background .28s ease;
        }

        .eco-card:hover {
            --interactive-offset: -5px;
            transform: translateY(var(--interactive-offset));
            border-color: rgba(198, 255, 0, .58);
            box-shadow: 0 22px 55px rgba(6, 26, 18, .13);
        }

        .eco-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border-radius: 999px;
            padding: .85rem 1.2rem;
            font-weight: 800;
            transition: transform .22s ease, background .22s ease, color .22s ease, border-color .22s ease, box-shadow .22s ease;
        }

        .eco-btn:hover {
            transform: translateY(-2px);
        }

        .eco-btn-primary {
            background: var(--lime);
            color: var(--forest-950);
            box-shadow: 0 12px 28px rgba(198, 255, 0, .22);
        }

        .eco-btn-primary:hover {
            background: var(--forest-900);
            color: #fff;
        }

        .eco-btn-outline {
            border: 1px solid rgba(11, 47, 33, .22);
            color: var(--emerald);
            background: #fff;
        }

        .eco-btn-outline:hover {
            border-color: var(--emerald-deep);
            background: var(--lime);
            color: var(--forest-950);
        }

        .eco-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            border-radius: 999px;
            padding: .38rem .75rem;
            background: var(--mint-soft);
            color: var(--forest-900);
            font-size: .74rem;
            font-weight: 800;
        }

        .eco-input {
            width: 100%;
            border: 1px solid rgba(15,23,42,.12);
            border-radius:16px;
            background:#fff;
            outline:none;
            transition:.2s ease;
            box-sizing:border-box;
        }

        .eco-input-h1 {
            width: 100%;
            border: 1px solid rgba(11, 47, 33, .14);
            border-radius: 16px;
            background: #fff;
            padding: .9rem 1rem;
            outline: none;
            transition: .2s ease;
        }

        .eco-input:focus {
            border-color: var(--mint);
            box-shadow: 0 0 0 4px rgba(198, 255, 0, .2);
        }

        .eco-link {
            color: var(--emerald);
            font-weight: 800;
        }

        .eco-link:hover {
            color: var(--mint);
        }

        .eco-img {
            object-fit: cover;
            width: 100%;
            height: 100%;
        }

        .nav-link {
            color: #35443A;
            font-weight: 700;
            transition: color .2s ease, transform .2s ease;
        }

        .nav-link:hover {
            color: var(--forest-900);
            transform: translateY(-1px);
        }

        .site-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: .5rem 1rem;
            color: #35443A;
            font-size: .875rem;
            font-weight: 800;
            transition: color .22s ease, background .22s ease;
        }

        .site-nav-link::after {
            content: "";
            position: absolute;
            left: 1rem;
            right: 1rem;
            bottom: .22rem;
            height: 2px;
            border-radius: 999px;
            background: var(--acid);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform .22s ease;
        }

        .site-nav-link:hover,
        .site-nav-link.is-active {
            background: #E7F3D0;
            color: var(--forest-800);
        }

        .site-nav-link:hover::after,
        .site-nav-link.is-active::after {
            transform: scaleX(1);
        }

        .site-nav-link.mobile {
            display: flex;
            justify-content: flex-start;
            border-radius: 1rem;
            background: #fff;
            padding: .85rem 1rem;
            box-shadow: 0 8px 22px rgba(6, 26, 18, .05);
        }

        .site-nav-link.mobile::after {
            left: 1rem;
            right: auto;
            bottom: .45rem;
            width: 44px;
        }

        .interactive-reveal {
            --interactive-offset: 0px;
            opacity: 0;
            transform: translateY(22px);
            transition: opacity .7s ease, transform .7s ease;
        }

        .interactive-reveal.is-visible {
            opacity: 1;
            transform: translateY(var(--interactive-offset));
        }
    </style>
    @stack('styles')
</head>

<body>

    @yield('content')

    <script>
        lucide.createIcons();

        const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
        const mobileMenu = document.querySelector('[data-mobile-menu]');

        mobileToggle?.addEventListener('click', () => {
            mobileMenu?.classList.toggle('hidden');
        });

        const setActiveNav = (key) => {
            if (!key) return;
            document.querySelectorAll('[data-nav-key]').forEach((link) => {
                link.classList.toggle('is-active', link.dataset.navKey === key);
            });
        };

        const activeKeyFromLocation = () => {
            const path = window.location.pathname;
            if (path.startsWith('/shop')) return 'marketplace';
            if (path.startsWith('/products') || path.startsWith('/pupuk-') || path.startsWith('/kerajinan')) return 'produk';
            if (window.location.hash === '#kontak') return 'kontak';
            if (window.location.hash === '#layanan') return 'layanan';
            return '';
        };

        setActiveNav(activeKeyFromLocation());

        document.querySelectorAll('[data-nav-key]').forEach((link) => {
            link.addEventListener('click', () => setActiveNav(link.dataset.navKey));
        });

        const revealTargets = document.querySelectorAll('section, .eco-card, .product-card, .service-card, .stat-card, .gallery-card, .partner-logo-item');
        revealTargets.forEach((target, index) => {
            target.classList.add('interactive-reveal');
            target.style.transitionDelay = `${Math.min(index % 5, 4) * 55}ms`;
        });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: .12
            });

            revealTargets.forEach((target) => observer.observe(target));
        } else {
            revealTargets.forEach((target) => target.classList.add('is-visible'));
        }

        if (window.location.pathname === '/') {
            const navSectionObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        setActiveNav(entry.target.id);
                    }
                });
            }, {
                rootMargin: '-35% 0px -55% 0px',
                threshold: .01
            });

            document.querySelectorAll('#layanan, #kontak').forEach((section) => navSectionObserver.observe(section));
        }

        const counters = document.querySelectorAll('[data-count]');
        const animateCounter = (counter) => {
            const target = Number(counter.dataset.count || 0);
            const suffix = counter.textContent.replace(/[0-9]/g, '');
            let current = 0;
            const step = Math.max(1, Math.round(target / 34));
            const tick = () => {
                current = Math.min(target, current + step);
                counter.textContent = `${current}${suffix}`;
                if (current < target) {
                    requestAnimationFrame(tick);
                }
            };
            tick();
        };

        if ('IntersectionObserver' in window) {
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: .65
            });

            counters.forEach((counter) => counterObserver.observe(counter));
        } else {
            counters.forEach(animateCounter);
        }
    </script>
    @stack('scripts')
</body>

</html>