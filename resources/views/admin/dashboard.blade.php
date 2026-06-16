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
<style>
        body { font-family: 'Inter', sans-serif; background-color: #f9f9f9; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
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
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3 transition-colors" href="#">
<span class="material-symbols-outlined mr-3">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3">inventory_2</span>
<span class="font-label-md text-label-md">Products</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3">recycling</span>
<span class="font-label-md text-label-md">Waste Management</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
</nav>
<div class="px-6 pt-6 border-t border-surface-container">
<a class="text-on-surface-variant flex items-center py-3 transition-colors hover:text-error" href="#">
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
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors scale-98 active:scale-95">
<span class="material-symbols-outlined">calendar_today</span>
</button>
<div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
<button class="hidden lg:flex items-center gap-2 bg-secondary text-on-secondary px-4 py-2 rounded-xl text-label-md font-bold scale-98 active:scale-95 transition-all hover:opacity-90">
                            Admin Panel
                        </button>
<button class="bg-primary-container text-white px-4 py-2 rounded-xl text-label-md font-bold scale-98 active:scale-95 transition-all hover:bg-primary shadow-lg shadow-primary/10">
                            Create Report
                        </button>
<img alt="Admin Avatar" class="w-10 h-10 rounded-full border-2 border-primary-fixed-dim ml-2 object-cover" data-alt="A professional headshot of a corporate manager in a high-tech environment. The lighting is bright and clean with a soft green background, matching a modern eco-industrial aesthetic. The subject is smiling warmly, conveying competence and efficiency." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAEJ0byRg_YYw7Z5ZMkfeVfIsFsROipD1MeWftv18_nvPE344bodAmASAgaX5ylHiwICnmkUtkxwZzGZG4eUGRJRff9B8NyEKVzwEyA1ahLL9RN8VyfSBsdPFBy7arTLcmi-F-YYS5LIN0EgOaqTtNYgKtPDmsTpKJdlfWWr3vCaoMuuToe4lh3VOWFwpsqyIdtr6pAgY_Y2TjLK61eLFnaaaEBuGmIFmXZyGeU9DtVe7O8hyV86nyWTwVxn4up_-MJkycpSQTPuQ"/>
</div>
</div>
</header>
<!-- Dashboard Content -->
<div class="p-container-padding space-y-lg overflow-y-auto">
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
<ul class="space-y-3">
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary text-sm mt-1">trending_up</span>
<p class="text-label-md text-on-secondary-fixed-variant">Penjualan produk pupuk meningkat 18% bulan ini</p>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-error text-sm mt-1">warning</span>
<p class="text-label-md text-on-secondary-fixed-variant">Stok produk cair diprediksi menipis dalam 7 hari</p>
</li>
<li class="flex items-start gap-3">
<span class="material-symbols-outlined text-primary text-sm mt-1">bolt</span>
<p class="text-label-md text-on-secondary-fixed-variant">Efisiensi pengolahan organik mengalami peningkatan</p>
</li>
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
<h4 class="font-headline-md text-headline-md text-primary mb-4">Rp 450M</h4>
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
<p class="text-on-surface-variant font-label-md mb-1">Total Sampah Masuk</p>
<h4 class="font-headline-md text-headline-md text-primary mb-4">1,240 Ton</h4>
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
<h4 class="font-headline-md text-headline-md text-primary mb-4">850 Unit</h4>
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
<p class="text-on-surface-variant font-label-md mb-1">Efisiensi Produksi</p>
<h4 class="font-headline-md text-headline-md text-primary mb-4">94.5%</h4>
<div class="relative w-full h-2 bg-surface-container rounded-full overflow-hidden mb-4">
<div class="absolute inset-y-0 left-0 bg-gradient-to-r from-secondary-fixed-dim to-primary-container" style="width: 94.5%"></div>
</div>
<p class="text-[10px] text-on-surface-variant font-bold text-right uppercase">Target: 90%</p>
</div>
</div>
<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
<!-- Area Chart Placeholder: Tren Penjualan -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-body-lg font-bold text-primary">Tren Penjualan Bulanan</h3>
<select class="bg-surface text-label-sm border-outline-variant rounded-lg py-1 px-3">
<option>Last 6 Months</option>
<option>Last Year</option>
</select>
</div>
<div class="relative h-64 w-full flex items-end justify-between px-4 overflow-hidden border-b border-l border-outline-variant/30">
<!-- SVG for area chart look -->
<svg class="absolute inset-0 w-full h-full" preserveaspectratio="none">
<path d="M0 256 L0 180 C 100 150, 200 200, 300 120 C 400 60, 500 140, 600 80 L600 256 Z" fill="url(#grad1)" fill-opacity="0.2"></path>
<path d="M0 180 C 100 150, 200 200, 300 120 C 400 60, 500 140, 600 80" fill="none" stroke="#1b4332" stroke-width="3"></path>
<defs>
<lineargradient id="grad1" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" style="stop-color:#1b4332;stop-opacity:1"></stop>
<stop offset="100%" style="stop-color:#1b4332;stop-opacity:0"></stop>
</lineargradient>
</defs>
</svg>
<div class="z-10 text-[10px] text-on-surface-variant">Jan</div>
<div class="z-10 text-[10px] text-on-surface-variant">Feb</div>
<div class="z-10 text-[10px] text-on-surface-variant">Mar</div>
<div class="z-10 text-[10px] text-on-surface-variant">Apr</div>
<div class="z-10 text-[10px] text-on-surface-variant">May</div>
<div class="z-10 text-[10px] text-on-surface-variant">Jun</div>
</div>
</div>
<!-- Bar Chart Placeholder: Pengolahan Sampah -->
<div class="bg-surface-container-lowest p-lg rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-body-lg font-bold text-primary">Grafik Pengolahan Sampah</h3>
<div class="flex gap-4">
<div class="flex items-center gap-1">
<div class="w-3 h-3 bg-primary rounded-full"></div>
<span class="text-[10px] font-bold text-on-surface-variant uppercase">Organic</span>
</div>
<div class="flex items-center gap-1">
<div class="w-3 h-3 bg-secondary-fixed-dim rounded-full"></div>
<span class="text-[10px] font-bold text-on-surface-variant uppercase">Plastic</span>
</div>
</div>
</div>
<div class="h-64 flex items-end justify-around pb-2 px-4 border-b border-outline-variant/30">
<div class="flex flex-col items-center gap-2 w-full max-w-[40px]">
<div class="w-full flex flex-col-reverse h-48 gap-1">
<div class="bg-primary h-3/4 rounded-t-sm"></div>
<div class="bg-secondary-fixed-dim h-1/4"></div>
</div>
<span class="text-[10px] text-on-surface-variant">W1</span>
</div>
<div class="flex flex-col items-center gap-2 w-full max-w-[40px]">
<div class="w-full flex flex-col-reverse h-48 gap-1">
<div class="bg-primary h-2/3 rounded-t-sm"></div>
<div class="bg-secondary-fixed-dim h-1/3"></div>
</div>
<span class="text-[10px] text-on-surface-variant">W2</span>
</div>
<div class="flex flex-col items-center gap-2 w-full max-w-[40px]">
<div class="w-full flex flex-col-reverse h-48 gap-1">
<div class="bg-primary h-4/5 rounded-t-sm"></div>
<div class="bg-secondary-fixed-dim h-1/5"></div>
</div>
<span class="text-[10px] text-on-surface-variant">W3</span>
</div>
<div class="flex flex-col items-center gap-2 w-full max-w-[40px]">
<div class="w-full flex flex-col-reverse h-48 gap-1">
<div class="bg-primary h-3/5 rounded-t-sm"></div>
<div class="bg-secondary-fixed-dim h-2/5"></div>
</div>
<span class="text-[10px] text-on-surface-variant">W4</span>
</div>
</div>
</div>
</div>
<!-- Activity Table -->
<div class="bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-surface-container-low overflow-hidden">
<div class="p-lg border-b border-surface-container flex justify-between items-center">
<h3 class="font-headline-md text-body-lg font-bold text-primary">Aktivitas Operasional Terbaru</h3>
<button class="text-primary font-bold text-label-sm hover:underline">View All</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead class="bg-surface-container-low">
<tr>
<th class="px-lg py-3 font-label-md text-on-surface-variant uppercase text-[10px] tracking-wider">ID Batch</th>
<th class="px-lg py-3 font-label-md text-on-surface-variant uppercase text-[10px] tracking-wider">Aktivitas</th>
<th class="px-lg py-3 font-label-md text-on-surface-variant uppercase text-[10px] tracking-wider">Waktu</th>
<th class="px-lg py-3 font-label-md text-on-surface-variant uppercase text-[10px] tracking-wider">Status</th>
<th class="px-lg py-3 font-label-md text-on-surface-variant uppercase text-[10px] tracking-wider">Operator</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-lg py-4 font-label-md text-primary">#BS-2041</td>
<td class="px-lg py-4 text-body-md">Pengolahan Limbah Organik Sektor B</td>
<td class="px-lg py-4 text-body-md text-on-surface-variant">10:45 AM</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-fixed text-primary text-[10px] font-bold uppercase">Processing</span>
</td>
<td class="px-lg py-4 text-body-md">Siti Aminah</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-lg py-4 font-label-md text-primary">#BS-2040</td>
<td class="px-lg py-4 text-body-md">Packaging Pupuk Cair Batch 12</td>
<td class="px-lg py-4 text-body-md text-on-surface-variant">09:15 AM</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant text-[10px] font-bold uppercase">Completed</span>
</td>
<td class="px-lg py-4 text-body-md">Budi Hartono</td>
</tr>
<tr class="hover:bg-surface-container-low transition-colors">
<td class="px-lg py-4 font-label-md text-primary">#BS-2039</td>
<td class="px-lg py-4 text-body-md">Maintenance Reaktor Biogas</td>
<td class="px-lg py-4 text-body-md text-on-surface-variant">07:30 AM</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-error text-[10px] font-bold uppercase">Scheduled</span>
</td>
<td class="px-lg py-4 text-body-md">System Auto</td>
</tr>
</tbody>
</table>
</div>
</div>
</div>
</main>
</div>
</body></html>