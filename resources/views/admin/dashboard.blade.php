<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoSystem Smart ERP - Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
<style>html{font-size:14px}
        body { font-family: 'Inter', sans-serif; background-color: #f9f9f9; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .chart-tooltip { position: fixed; z-index: 120; pointer-events: none; transform: translate(-50%, -120%); background: #012d1d; color: #fff; padding: 8px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; box-shadow: 0 12px 28px rgba(1,45,29,.18); opacity: 0; transition: opacity .12s ease; white-space: nowrap; }
    </style>
</head>
<body class="text-on-background">
<div class="flex min-h-screen overflow-hidden">
<!-- SideNavBar -->
<aside class="docked h-screen left-0 w-64 hidden md:flex flex-col bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)] py-6 z-50 sticky top-0">
<div class="px-6 mb-10 flex items-center gap-3">
<div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
<span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">eco</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">EcoSystem</h1>
<p class="text-[10px] text-on-surface-variant/70 uppercase tracking-widest font-bold">Industrial Waste Solutions</p>
</div>
</div>
<nav class="flex-1 space-y-1">
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3 transition-colors" href="{{ route('admin.dashboard') }}">
<span class="material-symbols-outlined mr-3">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.produk') }}">
<span class="material-symbols-outlined mr-3">inventory_2</span>
<span class="font-label-md text-label-md">Products</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.order') }}">
<span class="material-symbols-outlined mr-3">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.karyawan') }}">
<span class="material-symbols-outlined mr-3">badge</span>
<span class="font-label-md text-label-md">Karyawan</span>
</a><a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.waste') }}">
<span class="material-symbols-outlined mr-3">recycling</span>
<span class="font-label-md text-label-md">Waste Management</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.analytics') }}">
<span class="material-symbols-outlined mr-3">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.report') }}">
<span class="material-symbols-outlined mr-3">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
</nav>
<div class="px-6 pt-6 border-t border-surface-container">
<a class="text-on-surface-variant flex items-center py-3 transition-colors hover:text-error" href="{{ route('logout') }}">
<span class="material-symbols-outlined mr-3">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="flex-1 flex flex-col min-w-0">
<!-- TopNavBar -->
<header class="docked full-width top-0 sticky z-40 bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center px-container-padding py-md w-full">
<div class="flex items-center flex-1">
<div class="relative w-full max-w-md">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full bg-surface-container-low border-none rounded-xl pl-10 pr-4 py-2 text-body-md focus:ring-2 focus:ring-primary-fixed-dim transition-all" placeholder="Search data, reports, or assets..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors scale-98 active:scale-95">
<span class="material-symbols-outlined">notifications</span>
</button>
<form id="dashboard-date-form" action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2 rounded-xl bg-surface-container-low px-2 py-1">
<input id="dashboard-date-input" class="sr-only" type="date" name="date" value="{{ $selectedDate }}"/>
<button id="dashboard-date-button" type="button" class="p-2 text-on-surface-variant hover:text-primary transition-colors scale-98 active:scale-95" title="Pilih tanggal dashboard">
<span class="material-symbols-outlined">calendar_today</span>
</button>
<span class="hidden text-xs font-semibold text-on-surface-variant sm:inline">{{ $dateFilterLabel }}</span>
@if($selectedDate)<a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-primary hover:underline">Reset</a>@endif
</form>
<div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
<button class="hidden lg:flex items-center gap-2 bg-secondary text-on-secondary px-4 py-2 rounded-xl text-label-md font-bold scale-98 active:scale-95 transition-all hover:opacity-90">
                            Admin Panel
                        </button>
<a href="{{ route('admin.report', $selectedDate ? ['date' => $selectedDate] : []) }}" class="bg-primary-container text-white px-4 py-2 rounded-xl text-label-md font-bold scale-98 active:scale-95 transition-all hover:bg-primary shadow-lg shadow-primary/10">
                            Create Report
</a>
</div></header>
<!-- Dashboard Content -->
<div class="mx-auto w-full max-w-[1440px] p-container-padding space-y-lg overflow-y-auto">
<!-- Welcome & AI Insight Panel -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-lg">
<div class="lg:col-span-2 flex flex-col justify-center">
<h2 class="font-headline-lg text-headline-lg text-primary mb-2">Operational Overview</h2>
<p class="text-body-lg text-on-surface-variant max-w-2xl">Welcome back, Admin. Your waste-to-energy conversion systems are currently operating at 94.5% efficiency. Here's what needs your attention today.</p>
</div>
<div class="bg-secondary-fixed/50 p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-secondary-fixed relative overflow-hidden">
<div class="absolute -right-4 -top-4 opacity-10">
<span class="material-symbols-outlined text-[120px]" style="font-variation-settings: 'FILL' 1;">psychology_alt</span>
</div>
<div class="flex items-center gap-2 mb-4">
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
<h3 class="font-label-md text-label-md uppercase tracking-wider text-primary font-bold">AI Insight Panel</h3>
</div>
<ul id="admin-ai-insights" class="space-y-3">
@foreach ($aiInsights as $index => $insight)
<li class="flex items-start gap-3">
<span class="material-symbols-outlined {{ $index === 1 ? 'text-error' : 'text-primary' }} text-sm mt-1">{{ $index === 1 ? 'warning' : ($index === 2 ? 'bolt' : 'trending_up') }}</span>
<p class="text-label-md text-on-secondary-fixed-variant">{{ $insight }}</p>
</li>
@endforeach
</ul>
</div>
</div>
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-md">
<!-- Total Penjualan -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-secondary-fixed rounded-lg">
<span class="material-symbols-outlined text-primary">payments</span>
</div>
<div class="flex items-center text-primary font-bold text-label-sm">
<span class="material-symbols-outlined text-xs mr-1">trending_up</span>
                                +12.5%
                            </div>
</div>
<p class="text-on-surface-variant font-label-md mb-1">Total Penjualan</p>
<h4 id="admin-total-revenue" class="font-headline-md text-headline-md text-primary mb-4">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
<div class="h-10 w-full flex items-end gap-1">
<div class="bg-primary-fixed-dim/40 h-2/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-3/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-4/5 w-full rounded-sm"></div>
<div class="bg-primary-container h-5/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-3/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-4/5 w-full rounded-sm"></div>
</div>
</div>
<!-- Total Sampah -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-secondary-fixed rounded-lg">
<span class="material-symbols-outlined text-primary">delete_sweep</span>
</div>
<div class="flex items-center text-primary font-bold text-label-sm">
<span class="material-symbols-outlined text-xs mr-1">trending_up</span>
                                +8.2%
                            </div>
</div>
<p class="text-on-surface-variant font-label-md mb-1">Total Sampah Terpilah</p>
<h4 class="font-headline-md text-headline-md text-primary mb-4">{{ number_format($totalWasteSorted, 2, ',', '.') }} kg</h4>
<div class="h-10 w-full flex items-end gap-1">
<div class="bg-primary-fixed-dim/40 h-4/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-2/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-5/5 w-full rounded-sm"></div>
<div class="bg-primary-container h-3/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-4/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-5/5 w-full rounded-sm"></div>
</div>
</div>
<!-- Produk Terjual -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-secondary-fixed rounded-lg">
<span class="material-symbols-outlined text-primary">package_2</span>
</div>
<div class="flex items-center text-error font-bold text-label-sm">
<span class="material-symbols-outlined text-xs mr-1">trending_down</span>
                                -2.4%
                            </div>
</div>
<p class="text-on-surface-variant font-label-md mb-1">Produk Terjual</p>
<h4 id="admin-sold-units" class="font-headline-md text-headline-md text-primary mb-4">{{ number_format($soldUnits, 0, ',', '.') }} Unit</h4>
<div class="h-10 w-full flex items-end gap-1">
<div class="bg-primary-fixed-dim/40 h-3/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-4/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-2/5 w-full rounded-sm"></div>
<div class="bg-primary-container h-4/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-5/5 w-full rounded-sm"></div>
<div class="bg-primary-fixed-dim/40 h-3/5 w-full rounded-sm"></div>
</div>
</div>
<!-- Efisiensi -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-start mb-4">
<div class="p-2 bg-secondary-fixed rounded-lg">
<span class="material-symbols-outlined text-primary">precision_manufacturing</span>
</div>
<div class="flex items-center text-primary font-bold text-label-sm">
<span class="material-symbols-outlined text-xs mr-1">trending_up</span>
                                +4.1%
                            </div>
</div>
<p class="text-on-surface-variant font-label-md mb-1">Efisiensi Pemilahan</p>
<h4 id="admin-unique-customers" class="font-headline-md text-headline-md text-primary mb-4">{{ number_format($sortingEfficiency, 1, ',', '.') }}%</h4>
<div class="relative w-full h-2 bg-surface-container rounded-full overflow-hidden mb-4">
<div class="absolute inset-y-0 left-0 bg-gradient-to-r from-secondary-fixed-dim to-primary-container" style="width: {{ min(100, $sortingEfficiency) }}%"></div>
</div>
<p class="text-[10px] text-on-surface-variant font-bold text-right uppercase">Target: 90%</p>
</div>
</div>

<!-- Waste Summary Strip -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-md">
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low lg:col-span-2">
<div class="flex items-center justify-between mb-4"><h3 class="font-headline-md text-body-lg font-bold text-primary">Ringkasan Sampah</h3><a href="{{ route('admin.waste') }}" class="text-label-sm font-bold text-primary">Kelola Waste</a></div>
@php($maxDashboardWaste = max(1, (float) $wasteTypeSummary->max('weight')))
<div class="grid gap-3 md:grid-cols-3">@forelse($wasteTypeSummary as $item)@php($width = max(4, ((float) $item->weight / $maxDashboardWaste) * 100))<div class="rounded-xl bg-surface-container-low p-4"><div class="flex justify-between text-label-sm"><span>{{ $item->type }}</span><strong>{{ number_format($item->weight,2,',','.') }} kg</strong></div><div class="mt-3 h-2 rounded-full bg-white"><div class="h-full rounded-full bg-primary" style="width: {{ $width }}%"></div></div></div>@empty<div class="rounded-xl bg-surface-container-low p-4 text-on-surface-variant md:col-span-3">Belum ada pemilahan sampah.</div>@endforelse</div>
</div>
<div class="bg-primary-container text-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.08)]">
<p class="text-label-sm uppercase tracking-widest opacity-80">Output utama</p>
<h3 class="mt-2 text-headline-md font-bold">{{ $dominantWasteType ?: 'Belum ada data' }}</h3>
<p class="mt-2 text-body-md opacity-80">{{ number_format($dominantWasteWeight,2,',','.') }} kg jenis sampah dominan untuk keputusan produksi.</p>
</div>
</div>
<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
<!-- Area Chart: Tren Penjualan -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-body-lg font-bold text-primary">Tren Penjualan 7 Hari</h3>
<span class="text-label-sm text-on-surface-variant">Hover grafik untuk angka</span>
</div>
@php($maxDailyRevenue = max(1, (int) $dailySales->max('revenue')))
<div class="h-52 w-full flex items-end gap-3 px-4 border-b border-l border-outline-variant/30">
@forelse ($dailySales as $day)
@php($height = max(8, ((int) $day->revenue / $maxDailyRevenue) * 100))
<div class="flex flex-1 flex-col items-center gap-2 h-full justify-end">
<div class="chart-hover w-full rounded-t-sm bg-primary-container hover:bg-primary transition-colors" style="height: {{ $height }}%" data-tooltip="{{ \Carbon\Carbon::parse($day->date)->format('d M') }}: {{ $day->orders }} order, Rp {{ number_format($day->revenue, 0, ',', '.') }}"></div>
<span class="text-[10px] text-on-surface-variant">{{ \Carbon\Carbon::parse($day->date)->format('d M') }}</span>
</div>
@empty
<div class="flex h-full w-full items-center justify-center text-on-surface-variant">Belum ada data penjualan.</div>
@endforelse
</div>
</div><!-- Bar Chart: Kategori Produk -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-body-lg font-bold text-primary">Grafik Kategori Produk</h3>
<span class="text-label-sm text-on-surface-variant">Revenue per kategori</span>
</div>
@php($maxCategoryRevenue = max(1, (int) $categoryPerformance->max('revenue')))
<div class="h-52 flex items-end justify-around gap-4 pb-2 px-4 border-b border-outline-variant/30">
@forelse ($categoryPerformance->take(6) as $category)
@php($height = max(8, ((int) $category->revenue / $maxCategoryRevenue) * 100))
<div class="flex flex-col items-center gap-2 w-full max-w-[80px] h-full justify-end">
<div class="chart-hover w-full bg-primary rounded-t-sm hover:bg-secondary transition-colors" style="height: {{ $height }}%" data-tooltip="{{ $category->category }}: {{ number_format($category->units, 0, ',', '.') }} unit, Rp {{ number_format($category->revenue, 0, ',', '.') }}"></div>
<span class="text-[10px] text-on-surface-variant text-center">{{ $category->category }}</span>
</div>
@empty
<div class="flex h-full w-full items-center justify-center text-on-surface-variant">Belum ada data kategori.</div>
@endforelse
</div>
</div>
</table>
</div>
</div>
</div>
</main>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const routes = {
            dashboard: "{{ route('admin.dashboard') }}",
            report: "{{ route('admin.report') }}",
            metrics: "{{ route('admin.dashboard.metrics', $selectedDate ? ['date' => $selectedDate] : []) }}"
        };

        const dateInput = document.getElementById('dashboard-date-input');
        const dateButton = document.getElementById('dashboard-date-button');
        const dateForm = document.getElementById('dashboard-date-form');
        dateButton?.addEventListener('click', () => {
            if (dateInput?.showPicker) {
                dateInput.showPicker();
            } else {
                dateInput?.click();
            }
        });
        dateInput?.addEventListener('change', () => dateForm?.submit());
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
            item.addEventListener('mouseleave', () => {
                chartTooltip.style.opacity = '0';
            });
        });
        let latestOrderId = @json($latestOrderId);
        const recentOrders = document.getElementById('admin-recent-orders');
        const aiInsights = document.getElementById('admin-ai-insights');
        const escapeHtml = (value) => String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
        const renderOrderRow = (order) => `
            <tr class="hover:bg-surface-container-low transition-colors">
                <td class="px-lg py-4 font-label-md text-primary">${escapeHtml(order.invoice)}</td>
                <td class="px-lg py-4 text-body-md">${escapeHtml(order.customer)}</td>
                <td class="px-lg py-4 text-body-md text-on-surface-variant">${escapeHtml(order.products)}</td>
                <td class="px-lg py-4 text-body-md font-bold text-primary">${escapeHtml(order.total)}</td>
                <td class="px-lg py-4"><span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-fixed text-primary text-[10px] font-bold uppercase">${escapeHtml(order.status)}</span></td>
                <td class="px-lg py-4 text-body-md text-on-surface-variant">${escapeHtml(order.date)}</td>
            </tr>
        `;

        const updateDashboardMetrics = async () => {
            try {
                const response = await fetch(routes.metrics, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!response.ok) return;

                const data = await response.json();
                if (data.latestOrderId && data.latestOrderId !== latestOrderId) {
                    window.location.reload();
                    return;
                }
                latestOrderId = data.latestOrderId;
                document.getElementById('admin-total-revenue').textContent = data.totalRevenue;
                document.getElementById('admin-total-orders').textContent = `${data.totalOrders} Order`;
                document.getElementById('admin-sold-units').textContent = `${data.soldUnits} Unit`;
                document.getElementById('admin-unique-customers').textContent = data.uniqueCustomers;

                if (recentOrders) {
                    recentOrders.innerHTML = data.recentOrders.length
                        ? data.recentOrders.map(renderOrderRow).join('')
                        : '<tr><td colspan="6" class="px-lg py-8 text-center text-on-surface-variant">Belum ada pembelian dari user.</td></tr>';
                }

                if (aiInsights && Array.isArray(data.aiInsights)) {
                    aiInsights.innerHTML = data.aiInsights.map((insight, index) => `
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined ${index === 1 ? 'text-error' : 'text-primary'} text-sm mt-1">${index === 1 ? 'warning' : (index === 2 ? 'bolt' : 'trending_up')}</span>
                            <p class="text-label-md text-on-secondary-fixed-variant">${escapeHtml(insight)}</p>
                        </li>
                    `).join('');
                }
            } catch (error) {
                console.warn('Dashboard metrics belum bisa diperbarui.', error);
            }
        };

        setInterval(updateDashboardMetrics, 8000);
    });
</script>
</body></html>


