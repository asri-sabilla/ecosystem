<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EcoSystem - PT Adil Makmur Sentosa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --emerald-deep: #14532D;
            --emerald: #166534;
            --mint: #22C55E;
            --mint-soft: #DCFCE7;
            --ice: #F8FAFC;
            --charcoal: #0F172A;
            --muted: #64748B;
        }

        * {
            font-family: "Plus Jakarta Sans", Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            background: #fff;
            color: var(--charcoal);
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
            background: #fff;
            border: 1px solid rgba(15, 23, 42, .08);
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .08);
        }

        .eco-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border-radius: 999px;
            padding: .85rem 1.2rem;
            font-weight: 800;
            transition: .2s ease;
        }

        .eco-btn-primary {
            background: var(--emerald);
            color: #fff;
            box-shadow: 0 12px 28px rgba(22, 101, 52, .22);
        }

        .eco-btn-primary:hover {
            transform: translateY(-2px);
            background: var(--emerald-deep);
        }

        .eco-btn-outline {
            border: 1px solid rgba(20, 83, 45, .22);
            color: var(--emerald);
            background: #fff;
        }

        .eco-btn-outline:hover {
            transform: translateY(-2px);
            border-color: var(--emerald-deep);
            background: var(--mint-soft);
        }

        .eco-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            border-radius: 999px;
            padding: .38rem .75rem;
            background: var(--mint-soft);
            color: var(--emerald);
            font-size: .74rem;
            font-weight: 800;
        }

        .eco-input {
            width: 100%;
            border: 1px solid rgba(15, 23, 42, .12);
            border-radius: 16px;
            background: #fff;
            padding: .9rem 1rem;
            outline: none;
            transition: .2s ease;
        }

        .eco-input:focus {
            border-color: var(--mint);
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .14);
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
            color: #334155;
            font-weight: 700;
            transition: .2s ease;
        }

        .nav-link:hover {
            color: var(--emerald);
        }
    </style>
    @stack('styles')
</head>

<body>

    @yield('content')

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>
