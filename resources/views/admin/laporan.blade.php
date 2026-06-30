<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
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
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c8c2; border-radius: 10px; }
    </style>
</head>
<body class="flex overflow-hidden">
<!-- SideNavBar (Authority: JSON) -->
<aside class="docked h-screen left-0 w-64 hidden md:flex flex-col bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)] z-50">
<div class="flex flex-col h-full py-6">
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center">
<span class="material-symbols-outlined text-white" data-icon="recycling">recycling</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">EcoSystem</h1>
<p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Industrial Waste Solutions</p>
</div>
</div>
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
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.analytics') }}">
<span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3 transition-colors" href="{{ route('admin.report') }}">
<span class="material-symbols-outlined mr-3" data-icon="description">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('home') }}">
<span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
</nav>
<div class="px-6 mt-auto">
<a class="text-on-surface-variant flex items-center py-3 transition-colors hover:text-error" href="{{ route('logout') }}">
<span class="material-symbols-outlined mr-3" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="flex-1 flex flex-col h-screen overflow-hidden">
<!-- TopNavBar (Authority: JSON) -->
<header class="docked full-width top-0 sticky z-40 bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center px-container-padding py-md w-full">
<div class="flex items-center flex-1 max-w-xl">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]" data-icon="search">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-lg text-body-md focus:ring-2 focus:ring-primary/20" placeholder="Search reports, data, or files..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
</button>
<div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
<button class="px-4 py-2 bg-secondary text-primary font-label-md text-label-md rounded-lg hover:bg-secondary-container transition-all active:scale-95">
                        Admin Panel
                    </button>
<button class="px-4 py-2 bg-primary-container text-white font-label-md text-label-md rounded-lg shadow-sm hover:bg-opacity-90 transition-all active:scale-95 flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]" data-icon="add">add</span>
                        Create Report
                    </button>
</div>
</div>
</header>
<!-- Canvas Body -->
<div class="flex-1 overflow-y-auto p-lg custom-scrollbar">
<div class="max-w-7xl mx-auto space-y-lg">
<!-- Page Header & Tabbed Nav -->
<div class="flex flex-col gap-6">
<div class="flex justify-between items-end">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary tracking-tight">Reports &amp; Analytics</h2>
<p class="text-on-surface-variant font-body-md text-body-md">Manage and export system-wide industrial sustainability data.</p>
</div>
<div class="flex items-center gap-2 bg-white p-1 rounded-xl shadow-sm border border-outline-variant/30">
<button class="px-4 py-2 bg-primary text-white rounded-lg text-label-md font-label-md shadow-md">Laporan Penjualan</button>
<button class="px-4 py-2 text-on-surface-variant hover:bg-surface-container-low rounded-lg text-label-md font-label-md">Laporan Pengolahan Sampah</button>
<button class="px-4 py-2 text-on-surface-variant hover:bg-surface-container-low rounded-lg text-label-md font-label-md">Laporan Produksi</button>
<button class="px-4 py-2 text-on-surface-variant hover:bg-surface-container-low rounded-lg text-label-md font-label-md">Laporan Profit</button>
</div>
</div>
<!-- Filter Panel Module -->
<div class="bg-white rounded-xl p-md shadow-[0px_4px_20px_rgba(27,67,50,0.06)] flex flex-wrap items-end gap-md border border-outline-variant/20">
<div class="flex-1 min-w-[200px]">
<label class="block text-label-sm text-on-surface-variant mb-xs ml-1">Date Range</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]" data-icon="event">event</span>
<input class="w-full pl-10 pr-4 py-2.5 bg-surface border border-outline-variant/30 rounded-lg text-body-md focus:border-primary-container focus:ring-2 focus:ring-primary-container/10 outline-none" type="text" value="Oct 01, 2023 - Oct 31, 2023"/>
</div>
</div>
<div class="w-48">
<label class="block text-label-sm text-on-surface-variant mb-xs ml-1">Category</label>
<select class="w-full px-4 py-2.5 bg-surface border border-outline-variant/30 rounded-lg text-body-md focus:border-primary-container outline-none appearance-none">
<option>All Categories</option>
<option>Recycled Steel</option>
<option>Industrial Polymer</option>
<option>Biowaste</option>
</select>
</div>
<div class="w-48">
<label class="block text-label-sm text-on-surface-variant mb-xs ml-1">Facility</label>
<select class="w-full px-4 py-2.5 bg-surface border border-outline-variant/30 rounded-lg text-body-md focus:border-primary-container outline-none">
<option>Central Processing</option>
<option>East Distribution</option>
<option>North Reclamation</option>
</select>
</div>
<div class="flex items-center gap-2">
<button class="px-6 py-2.5 bg-primary-container text-white font-label-md text-label-md rounded-lg hover:opacity-95 transition-all">Apply Filters</button>
<button class="p-2.5 text-on-surface-variant hover:bg-surface-container-low rounded-lg transition-colors">
<span class="material-symbols-outlined" data-icon="refresh">refresh</span>
</button>
</div>
</div>
</div>
<!-- Bento Style Insight Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-md">
<div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/10">
<p class="text-label-sm text-on-surface-variant uppercase tracking-widest mb-1">Total Sales</p>
<h3 class="text-headline-md font-bold text-primary">$1,284,000</h3>
<div class="mt-2 flex items-center text-secondary font-label-sm">
<span class="material-symbols-outlined text-[16px] mr-1" data-icon="trending_up">trending_up</span>
<span>+12.5% vs last month</span>
</div>
</div>
<div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/10">
<p class="text-label-sm text-on-surface-variant uppercase tracking-widest mb-1">Waste Diverted</p>
<h3 class="text-headline-md font-bold text-primary">452 Tons</h3>
<div class="mt-2 flex items-center text-secondary font-label-sm">
<span class="material-symbols-outlined text-[16px] mr-1" data-icon="eco">eco</span>
<span>Sustainable Goal: 85%</span>
</div>
</div>
<div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/10">
<p class="text-label-sm text-on-surface-variant uppercase tracking-widest mb-1">Active Orders</p>
<h3 class="text-headline-md font-bold text-primary">1,104</h3>
<div class="mt-2 flex items-center text-on-surface-variant font-label-sm">
<span class="material-symbols-outlined text-[16px] mr-1" data-icon="schedule">schedule</span>
<span>98% on-time delivery</span>
</div>
</div>
<div class="bg-white p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/10">
<p class="text-label-sm text-on-surface-variant uppercase tracking-widest mb-1">Net Margin</p>
<h3 class="text-headline-md font-bold text-primary">24.2%</h3>
<div class="mt-2 flex items-center text-secondary font-label-sm">
<span class="material-symbols-outlined text-[16px] mr-1" data-icon="check_circle">check_circle</span>
<span>Optimized growth</span>
</div>
</div>
</div>
<!-- Main Report Table Module -->
<div class="bg-white rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] overflow-hidden border border-outline-variant/10">
<div class="px-lg py-md border-b border-outline-variant/20 flex justify-between items-center bg-surface-container-lowest">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-primary" data-icon="table_chart">table_chart</span>
<h4 class="font-headline-md text-[18px] text-primary">Sales Performance Matrix</h4>
</div>
<div class="flex items-center gap-2">
<a href="{{ route('admin.analytics.export.excel') }}" class="flex items-center gap-2 px-3 py-1.5 border border-outline-variant/40 rounded-lg text-label-md text-on-surface hover:bg-surface transition-colors"><span class="material-symbols-outlined text-[18px]" data-icon="download">download</span>Export Excel</a>
<a href="{{ route('admin.analytics.report-ai.pdf') }}" class="flex items-center gap-2 px-3 py-1.5 border border-outline-variant/40 rounded-lg text-label-md text-on-surface hover:bg-surface transition-colors"><span class="material-symbols-outlined text-[18px]" data-icon="picture_as_pdf">picture_as_pdf</span>PDF</a>
<button class="flex items-center gap-2 px-3 py-1.5 border border-outline-variant/40 rounded-lg text-label-md text-on-surface hover:bg-surface transition-colors">
<span class="material-symbols-outlined text-[18px]" data-icon="csv">csv</span>
                                CSV
                            </button>
<button class="flex items-center gap-2 px-3 py-1.5 bg-primary-container/5 border border-primary-container/20 rounded-lg text-label-md text-primary hover:bg-primary-container/10 transition-colors">
<span class="material-symbols-outlined text-[18px]" data-icon="print">print</span>
                                Print
                            </button>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface text-on-surface-variant border-b border-outline-variant/20">
<th class="px-lg py-4 font-label-sm uppercase tracking-wider">Transaction ID</th>
<th class="px-lg py-4 font-label-sm uppercase tracking-wider">Client Name</th>
<th class="px-lg py-4 font-label-sm uppercase tracking-wider">Waste Type</th>
<th class="px-lg py-4 font-label-sm uppercase tracking-wider">Weight (kg)</th>
<th class="px-lg py-4 font-label-sm uppercase tracking-wider">Status</th>
<th class="px-lg py-4 font-label-sm uppercase tracking-wider text-right">Revenue</th>
<th class="px-lg py-4 font-label-sm uppercase tracking-wider">Date</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<tr class="hover:bg-surface/50 transition-colors">
<td class="px-lg py-4 font-label-md text-primary font-bold">#TX-88219</td>
<td class="px-lg py-4 font-body-md text-on-surface">Global Foundry Corp</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-1 bg-secondary-container text-on-secondary-fixed-variant rounded-md text-[11px] font-bold uppercase tracking-wider">Recyclable Poly</span>
</td>
<td class="px-lg py-4 font-body-md text-on-surface">12,450.00</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-0.5 bg-[#D8F3DC] text-[#1B4332] rounded-full text-[12px] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary mr-2"></span>Completed
                                        </span>
</td>
<td class="px-lg py-4 font-label-md text-on-surface text-right">$45,210.00</td>
<td class="px-lg py-4 font-body-md text-on-surface-variant text-[13px]">Oct 28, 2023</td>
</tr>
<tr class="hover:bg-surface/50 transition-colors">
<td class="px-lg py-4 font-label-md text-primary font-bold">#TX-88220</td>
<td class="px-lg py-4 font-body-md text-on-surface">Stark Industries</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-1 bg-surface-container text-on-surface-variant rounded-md text-[11px] font-bold uppercase tracking-wider">Alloy Scrap</span>
</td>
<td class="px-lg py-4 font-body-md text-on-surface">8,120.00</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-0.5 bg-secondary-container/50 text-secondary rounded-full text-[12px] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary mr-2"></span>In Transit
                                        </span>
</td>
<td class="px-lg py-4 font-label-md text-on-surface text-right">$22,800.50</td>
<td class="px-lg py-4 font-body-md text-on-surface-variant text-[13px]">Oct 27, 2023</td>
</tr>
<tr class="hover:bg-surface/50 transition-colors">
<td class="px-lg py-4 font-label-md text-primary font-bold">#TX-88221</td>
<td class="px-lg py-4 font-body-md text-on-surface">Wayne Enterprises</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-1 bg-secondary-container text-on-secondary-fixed-variant rounded-md text-[11px] font-bold uppercase tracking-wider">Bio Hazard</span>
</td>
<td class="px-lg py-4 font-body-md text-on-surface">450.00</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-0.5 bg-[#D8F3DC] text-[#1B4332] rounded-full text-[12px] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-secondary mr-2"></span>Completed
                                        </span>
</td>
<td class="px-lg py-4 font-label-md text-on-surface text-right">$12,400.00</td>
<td class="px-lg py-4 font-body-md text-on-surface-variant text-[13px]">Oct 27, 2023</td>
</tr>
<tr class="hover:bg-surface/50 transition-colors">
<td class="px-lg py-4 font-label-md text-primary font-bold">#TX-88222</td>
<td class="px-lg py-4 font-body-md text-on-surface">Cyberdyne Systems</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-1 bg-surface-container text-on-surface-variant rounded-md text-[11px] font-bold uppercase tracking-wider">Electronic Waste</span>
</td>
<td class="px-lg py-4 font-body-md text-on-surface">3,200.00</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-0.5 bg-error-container text-error rounded-full text-[12px] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-error mr-2"></span>Flagged
                                        </span>
</td>
<td class="px-lg py-4 font-label-md text-on-surface text-right">$68,900.00</td>
<td class="px-lg py-4 font-body-md text-on-surface-variant text-[13px]">Oct 26, 2023</td>
</tr>
<tr class="hover:bg-surface/50 transition-colors">
<td class="px-lg py-4 font-label-md text-primary font-bold">#TX-88223</td>
<td class="px-lg py-4 font-body-md text-on-surface">Oscorp Ind.</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-1 bg-secondary-container text-on-secondary-fixed-variant rounded-md text-[11px] font-bold uppercase tracking-wider">Chemical Base</span>
</td>
<td class="px-lg py-4 font-body-md text-on-surface">1,890.00</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2 py-0.5 bg-surface-container-low text-on-surface-variant rounded-full text-[12px] font-semibold">
<span class="w-1.5 h-1.5 rounded-full bg-on-surface-variant mr-2"></span>Pending
                                        </span>
</td>
<td class="px-lg py-4 font-label-md text-on-surface text-right">$15,420.00</td>
<td class="px-lg py-4 font-body-md text-on-surface-variant text-[13px]">Oct 25, 2023</td>
</tr>
</tbody>
</table>
</div>
<div class="px-lg py-4 bg-surface-container-low flex justify-between items-center">
<p class="text-label-md text-on-surface-variant">Showing 1-5 of 1,248 transactions</p>
<div class="flex items-center gap-2">
<button class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant/40 hover:bg-white text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-8 h-8 flex items-center justify-center rounded bg-primary text-white text-label-md">1</button>
<button class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant/40 hover:bg-white text-on-surface-variant text-label-md">2</button>
<button class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant/40 hover:bg-white text-on-surface-variant text-label-md">3</button>
<button class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant/40 hover:bg-white text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Footer Summary / Action Bar -->
<div class="bg-primary-container text-white rounded-xl p-lg flex flex-col md:flex-row justify-between items-center gap-6 shadow-xl relative overflow-hidden">
<div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
<div class="relative z-10">
<h4 class="text-headline-md font-bold mb-1">Environmental Impact Report 2023</h4>
<p class="text-on-primary-container text-body-md">This month your facility has reduced CO2 emissions by 24% compared to the baseline. Review the full sustainability audit below.</p>
</div>
<div class="relative z-10 flex gap-3">
<button class="px-6 py-2.5 bg-white text-primary font-label-md text-label-md rounded-lg hover:bg-secondary-fixed transition-colors flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]" data-icon="share">share</span>
                            Share Report
                        </button>
<button class="px-6 py-2.5 bg-primary border border-primary-fixed/20 text-white font-label-md text-label-md rounded-lg hover:bg-black/20 transition-colors flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]" data-icon="verified_user">verified_user</span>
                            Audit Log
                        </button>
</div>
</div>
<!-- Background Abstract Visualization (Visual Anchor) -->
<div class="h-64 rounded-xl overflow-hidden relative border border-outline-variant/20">
<img class="w-full h-full object-cover" data-alt="A clean, high-tech industrial data visualization dashboard with blurred greens and white UI elements. The scene conveys a sense of massive scale and environmental responsibility, featuring soft lighting and a crisp, minimalist eco-industrial aesthetic. Depth of field is used to highlight structured data components against a professional corporate background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAulA0vfWssCcH1wpa9jCEvF74bW4KGXQATSONKbS6-Oirr3D9anZbqE-eM3QJaTOuT44niujO7pf2LkShUp-DSAiw0b0efMpCyltVC6rg3Xwo2Lq_VgDN9aseqR8ufotXUFzVXY2AbSntYUsPRvJ8NRoZl-xcPQjSnTX73SXLK1RM7HeFhGOC1ZHko0vZzjA8xB4txAf4bwDnisUXDMNXHAM9ahqVeXtBc0qC3rlWYUd1o7u_sNyYaCvRhP1CT9-bxKBjLhAflzzo"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-lg">
<div>
<span class="px-3 py-1 bg-secondary text-primary rounded-full text-[12px] font-bold mb-2 inline-block">Q4 PROJECTION</span>
<h3 class="text-white text-headline-lg font-bold">Projected 32% Increase in Recycled Output</h3>
</div>
</div>
</div>
</div>
</div>
</main>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const routes = {
            dashboard: "{{ route('admin.dashboard') }}",
            report: "{{ route('admin.report') }}"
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
</body></html>
