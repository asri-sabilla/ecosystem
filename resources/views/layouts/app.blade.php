<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title')</title>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/admin.css') }}">

@yield('head')
</head>

<body class="bg-background text-on-surface flex min-h-screen">

    @include('admin.partials.sidebar')

    <main class="flex-1 flex flex-col min-w-0">

        @include('admin.partials.navbar')

        @yield('content')

    </main>

</body>
</html>