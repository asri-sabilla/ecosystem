<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoSystem Analytics &amp; AI</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>html{font-size:14px}
    body {
        font-family: 'Inter', sans-serif;
    }

    .material-symbols-outlined {
        font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24;
    }

    .prediction-line {
        stroke-dasharray: 4 4;
    }

    .chart-tooltip { position: fixed; z-index: 120; pointer-events: none; transform: translate(-50%, -120%); background: #012d1d; color: #fff; padding: 8px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; box-shadow: 0 12px 28px rgba(1,45,29,.18); opacity: 0; transition: opacity .12s ease; white-space: nowrap; }
</style>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "surface-container-lowest": "#ffffff",
                      "on-secondary-fixed-variant": "#354c3b",
                      "inverse-primary": "#a5d0b9",
                      "tertiary-fixed-dim": "#c5c7c8",
                      "secondary-fixed": "#cee9d3",
                      "on-error": "#ffffff",
                      "background": "#f9f9f9",
                      "primary-fixed-dim": "#a5d0b9",
                      "surface-container-low": "#f3f3f4",
                      "primary-fixed": "#c1ecd4",
                      "secondary": "#4c6452",
                      "outline-variant": "#c1c8c2",
                      "on-tertiary": "#ffffff",
                      "on-secondary": "#ffffff",
                      "on-primary-container": "#86af99",
                      "secondary-fixed-dim": "#b3cdb7",
                      "tertiary-fixed": "#e1e3e4",
                      "surface-container-high": "#e8e8e8",
                      "on-tertiary-fixed-variant": "#454748",
                      "on-secondary-fixed": "#092012",
                      "secondary-container": "#cce6d0",
                      "on-tertiary-fixed": "#191c1d",
                      "on-primary-fixed-variant": "#274e3d",
                      "inverse-surface": "#2f3131",
                      "surface-tint": "#3f6653",
                      "surface": "#f9f9f9",
                      "on-error-container": "#93000a",
                      "on-tertiary-container": "#a5a6a7",
                      "surface-dim": "#dadada",
                      "on-surface": "#1a1c1c",
                      "surface-container": "#eeeeee",
                      "primary-container": "#1b4332",
                      "surface-variant": "#e2e2e2",
                      "error-container": "#ffdad6",
                      "inverse-on-surface": "#f0f1f1",
                      "surface-container-highest": "#e2e2e2",
                      "surface-bright": "#f9f9f9",
                      "on-secondary-container": "#506856",
                      "tertiary": "#242628",
                      "on-primary-fixed": "#002114",
                      "primary": "#012d1d",
                      "on-primary": "#ffffff",
                      "tertiary-container": "#393c3d",
                      "outline": "#717973",
                      "on-surface-variant": "#414844",
                      "on-background": "#1a1c1c",
                      "error": "#ba1a1a"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "lg": "24px",
                      "sm": "12px",
                      "xl": "32px",
                      "container-padding": "24px",
                      "xs": "8px",
                      "gutter": "16px",
                      "base": "4px",
                      "md": "16px"
              },
              "fontFamily": {
                      "label-sm": ["Inter"],
                      "label-md": ["Inter"],
                      "headline-md": ["Inter"],
                      "display-lg": ["Inter"],
                      "body-md": ["Inter"],
                      "body-lg": ["Inter"],
                      "headline-lg": ["Inter"],
                      "headline-lg-mobile": ["Inter"]
              },
              "fontSize": {
                      "label-sm": ["12px", {"lineHeight": "1.2", "fontWeight": "600"}],
                      "label-md": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.01em", "fontWeight": "500"}],
                      "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                      "display-lg": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                      "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                      "headline-lg": ["32px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                      "headline-lg-mobile": ["28px", {"lineHeight": "1.3", "fontWeight": "600"}]
              }
            },
          },
        }
    </script>
</head>
<body class="bg-background text-on-surface flex min-h-screen">
<!-- SideNavBar (Shared Component) -->
<aside class="docked h-screen left-0 w-64 hidden md:flex flex-col bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)] sticky top-0">
<div class="flex flex-col h-full py-6">
<!-- Brand Header -->
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center">
<span class="material-symbols-outlined text-on-primary" data-icon="recycling">recycling</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">EcoSystem</h1>
<p class="text-[10px] uppercase tracking-wider text-on-surface-variant font-bold">Industrial Waste Solutions</p>
</div>
</div>
<!-- Navigation Links -->
<nav class="flex-1 space-y-1">
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.dashboard') }}">
<span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.produk') }}">
<span class="material-symbols-outlined mr-3" data-icon="inventory_2">inventory_2</span>
<span class="font-label-md text-label-md">Products</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.order') }}">
<span class="material-symbols-outlined mr-3" data-icon="shopping_cart">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.karyawan') }}">
<span class="material-symbols-outlined mr-3">badge</span>
<span class="font-label-md text-label-md">Karyawan</span>
</a><a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.waste') }}">
<span class="material-symbols-outlined mr-3" data-icon="recycling">recycling</span>
<span class="font-label-md text-label-md">Waste Management</span>
</a>
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3" href="{{ route('admin.analytics') }}">
<span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.report') }}">
<span class="material-symbols-outlined mr-3" data-icon="description">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
</nav>
<!-- Footer Action -->
<div class="px-6 mt-auto">
<a class="text-on-surface-variant flex items-center py-3 transition-colors hover:text-error" href="{{ route('logout') }}">
<span class="material-symbols-outlined mr-3" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="flex-1 flex flex-col min-w-0">
<!-- TopNavBar (Shared Component) -->
<header class="docked full-width top-0 sticky z-40 bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center px-container-padding py-md w-full">
<div class="flex items-center flex-1 max-w-xl bg-surface-container-low rounded-full px-4 py-2 border border-outline-variant">
<span class="material-symbols-outlined text-on-surface-variant mr-2" data-icon="search">search</span>
<input class="bg-transparent border-none focus:ring-0 w-full text-body-md font-body-md" placeholder="Search analytics, trends, or waste data..." type="text"/>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center gap-2 mr-4">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
</button>
</div>
<button class="bg-secondary-container text-on-secondary-container px-4 py-2 rounded-xl font-label-md text-label-md scale-98 active:scale-95 transition-transform">
                        Admin Panel
                    </button>
<button class="bg-primary-container text-on-primary px-4 py-2 rounded-xl font-label-md text-label-md scale-98 active:scale-95 transition-transform flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]" data-icon="add">add</span>
                        Create Report
                    </button>
</div>
</div>
</div>
</header>
<!-- Canvas -->
<div class="mx-auto w-full max-w-[1440px] p-lg space-y-lg overflow-y-auto">
<!-- Page Header with Global Actions -->
<div class="flex justify-between items-end">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Analytics &amp; AI Insights</h2>
<p class="text-body-md font-body-md text-on-surface-variant mt-1">Real-time performance metrics and AI-driven predictive modeling.</p>
</div>
<div class="flex gap-3">
<a href="{{ route('admin.analytics.export.excel') }}" class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-xl text-primary font-label-md text-label-md hover:bg-surface-container-low transition-colors"><span class="material-symbols-outlined text-[20px]" data-icon="download">download</span>Download Excel Report</a>
<a href="{{ route('admin.analytics.report-ai.pdf') }}" class="flex items-center gap-2 px-5 py-2 bg-primary-container text-on-primary rounded-xl font-label-md text-label-md shadow-lg shadow-primary-container/20"><span class="material-symbols-outlined text-[20px]" data-icon="auto_awesome">auto_awesome</span>Generate Laporan Otomatis AI</a>
</div>
</div>
<!-- AI Recommendation Panel (Bento Top) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-lg">
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] relative overflow-hidden border border-outline-variant/30">
<div class="relative z-10">
<div class="flex justify-between items-start mb-6">
<div>
<span class="bg-secondary-container text-on-secondary-container text-label-sm font-label-sm px-3 py-1 rounded-full uppercase tracking-wider mb-2 inline-block">AI Predictive Forecast</span>
<h3 class="font-headline-md text-headline-md text-primary">Revenue & Order Forecast</h3>
</div>
<div class="text-right">
<div class="text-primary font-bold text-headline-md">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
<div class="text-label-sm font-label-sm text-on-surface-variant">Revenue bulan ini</div>
</div>
</div>
<!-- Main Forecast Visualization -->
@php($maxForecastRevenue = max(1, (int) $dailySales->max('revenue')))
@php($forecastRevenue = $dailySales->isNotEmpty() ? (int) round($dailySales->avg('revenue') * 1.08) : 0)
@php($forecastScale = max($maxForecastRevenue, $forecastRevenue, 1))
<div class="h-56 w-full flex items-end gap-3 px-2 pt-5 border-b border-outline-variant/40">
@forelse ($dailySales as $day)
@php($height = max(8, ((int) $day->revenue / $forecastScale) * 100))
<div class="flex flex-1 flex-col items-center gap-2 h-full justify-end min-w-0">
<div class="chart-hover w-full rounded-t-sm bg-primary-container hover:bg-primary transition-colors" style="height: {{ $height }}%" data-tooltip="{{ \Carbon\Carbon::parse($day->date)->format('d M') }}: {{ $day->orders }} order, Rp {{ number_format($day->revenue, 0, ',', '.') }}"></div>
<span class="text-[10px] text-on-surface-variant">{{ \Carbon\Carbon::parse($day->date)->format('d M') }}</span>
</div>
@empty
<div class="flex h-full w-full items-center justify-center text-on-surface-variant">Belum ada data transaksi.</div>
@endforelse
@if ($dailySales->isNotEmpty())
@php($forecastHeight = max(8, ($forecastRevenue / $forecastScale) * 100))
<div class="flex flex-1 flex-col items-center gap-2 h-full justify-end min-w-0">
<div class="chart-hover w-full rounded-t-sm bg-primary-fixed-dim border-2 border-dashed border-primary" style="height: {{ $forecastHeight }}%" data-tooltip="Prediksi AI hari berikutnya: Rp {{ number_format($forecastRevenue, 0, ',', '.') }}"></div>
<span class="text-[10px] text-primary font-bold">Prediksi</span>
</div>
@endif
</div>
<div class="flex gap-4 mt-4 text-label-sm font-label-sm"><div class="flex items-center gap-1"><span class="w-3 h-1 bg-primary rounded-full"></span><span>Data Historis</span></div><div class="flex items-center gap-1"><span class="w-3 h-1 bg-primary-fixed-dim rounded-full border-t border-dashed border-primary"></span><span>Prediksi AI</span></div></div>
</div>
<!-- Decorative AI Pattern -->
<div class="absolute right-0 top-0 w-48 h-48 opacity-5">
<span class="material-symbols-outlined text-[200px]" data-icon="memory">memory</span>
</div>
</div>
<!-- AI Decision Support (Bento Side) -->
<div class="lg:col-span-4 bg-primary-container text-on-primary rounded-xl p-xl shadow-lg flex flex-col justify-between">
<div>
<div class="w-12 h-12 bg-white/10 rounded-lg flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-on-primary" data-icon="psychology">psychology</span>
</div>
<h3 class="font-headline-md text-headline-md mb-2">Decision Support</h3>
<p class="text-body-md font-body-md opacity-80 mb-6">AI membaca order, stok, dan produk terlaris dari database.</p>
<div class="space-y-4" id="analytics-ai-insights">
@foreach ($aiInsights as $index => $insight)
<div class="bg-white/10 p-4 rounded-lg border border-white/10">
<p class="font-label-md text-label-md text-primary-fixed mb-1">Rekomendasi {{ $index + 1 }}</p>
<p class="text-body-md font-body-md">{{ $insight }}</p>
</div>
@endforeach
</div>
</div>
<button class="mt-8 w-full py-3 bg-white text-primary font-bold rounded-xl hover:bg-secondary-container transition-colors">
                        Terapkan Rekomendasi
                    </button>
</div>
</section>
<!-- Secondary Charts Row -->
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
<!-- Trend Permintaan Produk (Line Chart Placeholder) -->
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center mb-4">
<h4 class="font-label-md text-label-md text-primary uppercase">Tren Permintaan Produk</h4>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer" data-icon="more_vert">more_vert</span>
</div>
<div class="h-40 w-full flex items-end gap-2 pb-2 border-b border-outline-variant/30">
@php($maxTrendRevenue = max(1, (int) $dailySales->max('revenue')))
@forelse ($dailySales as $day)
@php($height = max(8, ((int) $day->revenue / $maxTrendRevenue) * 100))
<div class="flex flex-1 flex-col items-center gap-1 h-full justify-end">
<div class="chart-hover w-full bg-secondary-container hover:bg-primary-container rounded-t-sm transition-colors" style="height: {{ $height }}%" data-tooltip="{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}: {{ $day->orders }} order, Rp {{ number_format($day->revenue, 0, ',', '.') }}"></div>
<span class="text-[9px] text-on-surface-variant">{{ \Carbon\Carbon::parse($day->date)->format('d M') }}</span>
</div>
@empty
<div class="flex h-full w-full items-center justify-center text-on-surface-variant">Belum ada data.</div>
@endforelse
</div>
</div>
<!-- Analisis Profitabilitas -->
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center mb-4"><h4 class="font-label-md text-label-md text-primary uppercase">Profitabilitas Per Kategori</h4><span class="material-symbols-outlined text-on-surface-variant" data-icon="analytics">analytics</span></div>
<div class="space-y-4">
@php($maxCategoryRevenue = max(1, (int) $categoryPerformance->max('revenue')))
@forelse ($categoryPerformance->take(4) as $category)
@php($width = max(4, ((int) $category->revenue / $maxCategoryRevenue) * 100))
<div class="space-y-1 chart-hover" data-tooltip="{{ $category->category }}: {{ number_format($category->units, 0, ',', '.') }} unit terjual">
<div class="flex justify-between text-label-sm font-label-sm"><span>{{ $category->category }}</span><span class="font-bold">Rp {{ number_format($category->revenue, 0, ',', '.') }}</span></div>
<div class="h-2 w-full bg-surface-container-low rounded-full"><div class="h-full bg-primary rounded-full" style="width: {{ $width }}%"></div></div>
</div>
@empty
<p class="text-on-surface-variant">Belum ada data kategori.</p>
@endforelse
</div>
</div>
<!-- Environmental Impact Analytics (Donut Chart Placeholder) -->
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center mb-4">
<h4 class="font-label-md text-label-md text-primary uppercase">Environmental Impact</h4>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer" data-icon="more_vert">more_vert</span>
</div>
<div class="flex items-center justify-center relative h-28">
<!-- SVG Donut -->
<svg class="w-32 h-32 transform -rotate-90">
<circle cx="64" cy="64" fill="transparent" r="50" stroke="#f1f3f5" stroke-width="12"></circle>
<circle class="transition-all duration-1000" cx="64" cy="64" fill="transparent" r="50" stroke="#1B4332" stroke-dasharray="314" stroke-dashoffset="80" stroke-width="12"></circle>
</svg>
<div class="absolute flex flex-col items-center">
<span class="text-headline-md font-bold text-primary">{{ number_format($sortingEfficiency,0,',','.') }}%</span>
<span class="text-[10px] text-on-surface-variant uppercase font-bold">Terpilah</span>
</div>
</div>
<div class="mt-4 grid grid-cols-2 gap-2">
<div class="flex items-center gap-2">
<div class="w-3 h-3 bg-primary rounded-full"></div>
<span class="text-label-sm font-label-sm">Recycled</span>
</div>
<div class="flex items-center gap-2">
<div class="w-3 h-3 bg-surface-container-low rounded-full"></div>
<span class="text-label-sm font-label-sm">Landfill</span>
</div>
</div>
</div>
</section>

<!-- Waste Analytics Row -->
<section class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
<div class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center mb-4"><div><h4 class="font-label-md text-label-md text-primary uppercase">Insight Sampah Dihasilkan</h4><p class="text-label-sm text-on-surface-variant">Bukan hanya penjualan, analytics juga membaca pengumpulan dan pemilahan sampah.</p></div><span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-lg text-label-sm font-label-sm">{{ number_format($sortingEfficiency,1,',','.') }}% terpilah</span></div>
@php($maxWasteAnalytics = max(1, (float) $wasteTypeSummary->max('weight')))
<div class="h-44 w-full flex items-end gap-4 border-b border-outline-variant/30 px-3 pb-2">
@forelse($wasteTypeSummary as $item)
@php($height = max(8, ((float) $item->weight / $maxWasteAnalytics) * 100))
<div class="flex flex-1 flex-col items-center gap-2 h-full justify-end min-w-0"><div class="chart-hover w-full max-w-[90px] rounded-t-lg {{ $item->type === 'Organik' ? 'bg-primary' : ($item->type === 'Anorganik' ? 'bg-secondary-fixed-dim' : 'bg-surface-container-highest') }}" style="height: {{ $height }}%" data-tooltip="{{ $item->type }}: {{ number_format($item->weight,2,',','.') }} kg"></div><span class="text-[10px] text-on-surface-variant text-center">{{ $item->type }}</span></div>
@empty
<div class="flex h-full w-full items-center justify-center text-on-surface-variant">Belum ada data pemilahan sampah.</div>
@endforelse
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<h4 class="font-label-md text-label-md text-primary uppercase mb-4">Produk dari Sampah</h4>
<div class="space-y-3">@forelse($processingOutputs as $output)<div class="chart-hover" data-tooltip="{{ $output->note }}"><div class="flex justify-between text-label-sm font-label-sm"><span>{{ $output->label }}</span><span>{{ number_format($output->weight,2,',','.') }} kg</span></div><div class="mt-1 h-2 rounded-full bg-surface-container-low"><div class="h-full rounded-full bg-primary" style="width: {{ $totalWasteSorted > 0 ? min(100,($output->weight/$totalWasteSorted)*100) : 0 }}%"></div></div></div>@empty<p class="text-on-surface-variant">Belum ada produk turunan.</p>@endforelse</div>
</div>
</section>
<!-- Detailed Metrics & Data Grid -->
<section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)] overflow-hidden">
<div class="px-xl py-lg border-b border-outline-variant flex justify-between items-center">
<h3 class="font-headline-md text-headline-md text-primary">Category Performance Metrics</h3>
<div class="flex gap-2">
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-lg text-label-sm font-label-sm">Real-time Data</span>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant uppercase text-[11px] font-bold tracking-widest">
<th class="px-xl py-4">Kategori</th>
<th class="px-xl py-4">Unit Terjual</th>
<th class="px-xl py-4">Revenue</th>
<th class="px-xl py-4">Kontribusi</th>
<th class="px-xl py-4">AI Confidence</th>
<th class="px-xl py-4">Status</th>
</tr>
</thead>
<tbody class="text-body-md font-body-md divide-y divide-outline-variant/30">
@php($totalCategoryRevenue = max(1, (int) $categoryPerformance->sum('revenue')))
@forelse ($categoryPerformance as $category)
@php($confidence = min(99, max(40, (int) round(((int) $category->revenue / $totalCategoryRevenue) * 100))))
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-xl py-4 font-bold text-primary">{{ $category->category }}</td>
<td class="px-xl py-4 text-primary">{{ number_format($category->units, 0, ',', '.') }} unit</td>
<td class="px-xl py-4">Rp {{ number_format($category->revenue, 0, ',', '.') }}</td>
<td class="px-xl py-4">{{ number_format(((int) $category->revenue / $totalCategoryRevenue) * 100, 1, ',', '.') }}%</td>
<td class="px-xl py-4">
<div class="flex items-center gap-2">
<div class="w-16 h-1.5 bg-surface-container-low rounded-full">
<div class="h-full bg-primary rounded-full" style="width: {{ $confidence }}%"></div>
</div>
<span class="text-xs">{{ $confidence }}%</span>
</div>
</td>
<td class="px-xl py-4">
<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm font-label-sm uppercase">{{ $confidence >= 70 ? 'Optimal' : 'Review' }}</span>
</td>
</tr>
@empty
<tr>
<td colspan="6" class="px-xl py-8 text-center text-on-surface-variant">Belum ada transaksi untuk dianalisis.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</section>
</div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const routes = {
            dashboard: "{{ route('admin.dashboard') }}",
            report: "{{ route('admin.report') }}",
            metrics: "{{ route('admin.dashboard.metrics') }}"
        };

        const normalize = (value) => value.replace(/\s+/g, ' ').trim().toLowerCase();
        const setActiveButton = (button) => {
            const group = button.parentElement;
            if (!group) return;

            group.querySelectorAll('button').forEach((item) => {
                item.classList.remove('bg-primary', 'text-white', 'shadow-md');
                item.classList.add('text-on-surface-variant');
            });

            button.classList.add('bg-primary', 'text-white', 'shadow-md');
            button.classList.remove('text-on-surface-variant');
        };

        const chartTooltip = document.createElement('div');
        chartTooltip.className = 'chart-tooltip';
        document.body.appendChild(chartTooltip);
        document.querySelectorAll('.chart-hover').forEach((item) => {
            item.addEventListener('mousemove', (event) => {
                chartTooltip.textContent = item.dataset.tooltip || '';
                chartTooltip.style.left = `${event.clientX}px`;
                chartTooltip.style.top = `${event.clientY}px`;
                chartTooltip.style.opacity = '1';
            });
            item.addEventListener('mouseleave', () => chartTooltip.style.opacity = '0');
        });

        let latestOrderId = @json($latestOrderId);
        const refreshAnalyticsOnNewOrder = async () => {
            try {
                const response = await fetch(routes.metrics, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) return;
                const data = await response.json();
                if (data.latestOrderId && data.latestOrderId !== latestOrderId) {
                    window.location.reload();
                    return;
                }
                latestOrderId = data.latestOrderId;
            } catch (error) {
                console.warn('Analytics realtime belum dapat diperbarui.', error);
            }
        };
        setInterval(refreshAnalyticsOnNewOrder, 10000);
        document.querySelectorAll('button').forEach((button) => {
            button.addEventListener('click', () => {
                const label = normalize(button.textContent);

                if (label.includes('admin panel')) {
                    window.location.href = routes.dashboard;
                    return;
                }

                if (label.includes('create report') || label.includes('generate laporan')) {
                    window.location.href = routes.report;
                    return;
                }

                if (label.includes('refresh')) {
                    window.location.reload();
                    return;
                }

                if (label.includes('print')) {
                    window.print();
                    return;
                }

                if (label.includes('export') || label.includes('download') || label.includes('pdf') || label.includes('csv') || label.includes('share') || label.includes('audit')) {
                    alert('Fitur laporan siap diproses dari halaman Reports.');
                    return;
                }

                if (button.closest('.flex') && !button.disabled) {
                    setActiveButton(button);
                }
            });
        });
    });
</script>
</body>
</html>
