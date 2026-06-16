<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoSystem Analytics &amp; AI</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .prediction-line {
            stroke-dasharray: 4 4;
        }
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
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="inventory_2">inventory_2</span>
<span class="font-label-md text-label-md">Products</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="shopping_cart">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="recycling">recycling</span>
<span class="font-label-md text-label-md">Waste Management</span>
</a>
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3" href="#">
<span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="description">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
</nav>
<!-- Footer Action -->
<div class="px-6 mt-auto">
<a class="text-on-surface-variant flex items-center py-3 transition-colors hover:text-error" href="#">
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
<div class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary-fixed">
<img alt="Admin Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUS0IjeRIfGP6QtNkma-odnWxD629KyhT0WJq6RLa1L361LTakPMW6eeukqyhgqNCB6rxTDiGAhg_8dZb8s67lrtR2p2g7GFpDic08uCTzegyCi11LIL_CWMDiZFOo3rN7dKfEXA5QpoeFgn0QflBpCuxBGH7RLEDFtJXxZ-skL4t1e8zRlVlD097F56UZ1uPFzLK03mwGXCf4mnRze1QGtk61G0pqE2TDQt9jZbqpacjTfmMqMUdaRkrhqnf5RuJjC8-yCxR39m8"/>
</div>
</div>
</div>
</header>
<!-- Canvas -->
<div class="p-lg space-y-lg overflow-y-auto">
<!-- Page Header with Global Actions -->
<div class="flex justify-between items-end">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Analytics &amp; AI Insights</h2>
<p class="text-body-md font-body-md text-on-surface-variant mt-1">Real-time performance metrics and AI-driven predictive modeling.</p>
</div>
<div class="flex gap-3">
<button class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-xl text-primary font-label-md text-label-md hover:bg-surface-container-low transition-colors">
<span class="material-symbols-outlined text-[20px]" data-icon="download">download</span>
                        Download Excel Report
                    </button>
<button class="flex items-center gap-2 px-5 py-2 bg-primary-container text-on-primary rounded-xl font-label-md text-label-md shadow-lg shadow-primary-container/20">
<span class="material-symbols-outlined text-[20px]" data-icon="auto_awesome">auto_awesome</span>
                        Generate Laporan Otomatis AI
                    </button>
</div>
</div>
<!-- AI Recommendation Panel (Bento Top) -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-lg">
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl p-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] relative overflow-hidden border border-outline-variant/30">
<div class="relative z-10">
<div class="flex justify-between items-start mb-6">
<div>
<span class="bg-secondary-container text-on-secondary-container text-label-sm font-label-sm px-3 py-1 rounded-full uppercase tracking-wider mb-2 inline-block">AI Predictive Forecast</span>
<h3 class="font-headline-md text-headline-md text-primary">Volume Sampah Industri 2024</h3>
</div>
<div class="text-right">
<div class="text-primary font-bold text-headline-md">+12.4%</div>
<div class="text-label-sm font-label-sm text-on-surface-variant">Projected Efficiency</div>
</div>
</div>
<!-- Main Forecast Visualization (SVG) -->
<div class="h-64 w-full relative">
<svg class="w-full h-full" preserveaspectratio="none" viewbox="0 0 800 200">
<!-- Background Grid -->
<line stroke="#f1f3f5" stroke-width="1" x1="0" x2="800" y1="0" y2="0"></line>
<line stroke="#f1f3f5" stroke-width="1" x1="0" x2="800" y1="50" y2="50"></line>
<line stroke="#f1f3f5" stroke-width="1" x1="0" x2="800" y1="100" y2="100"></line>
<line stroke="#f1f3f5" stroke-width="1" x1="0" x2="800" y1="150" y2="150"></line>
<!-- Historical Data (Solid) -->
<path d="M0 150 Q 100 130, 200 140 T 400 90" fill="none" stroke="#1B4332" stroke-width="3"></path>
<!-- Prediction Data (Dashed) -->
<path class="prediction-line" d="M400 90 Q 500 70, 600 85 T 800 40" fill="none" stroke="#a5d0b9" stroke-width="3"></path>
<!-- Glow under curve -->
<path d="M0 150 Q 100 130, 200 140 T 400 90 L 400 200 L 0 200 Z" fill="url(#gradient-green)" opacity="0.1"></path>
<defs>
<lineargradient id="gradient-green" x1="0" x2="0" y1="0" y2="1">
<stop offset="0%" stop-color="#1B4332"></stop>
<stop offset="100%" stop-color="transparent"></stop>
</lineargradient>
</defs>
</svg>
<!-- Legend -->
<div class="flex gap-4 mt-4 text-label-sm font-label-sm">
<div class="flex items-center gap-1">
<span class="w-3 h-1 bg-primary rounded-full"></span>
<span>Data Historis</span>
</div>
<div class="flex items-center gap-1">
<span class="w-3 h-1 bg-primary-fixed-dim rounded-full border-t border-dashed border-primary"></span>
<span>Prediksi AI (Forecast)</span>
</div>
</div>
</div>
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
<p class="text-body-md font-body-md opacity-80 mb-6">AI merekomendasikan penyesuaian produksi berdasarkan tren limbah 30 hari terakhir.</p>
<div class="space-y-4">
<div class="bg-white/10 p-4 rounded-lg border border-white/10">
<p class="font-label-md text-label-md text-primary-fixed mb-1">Optimal Waste Reduction</p>
<p class="text-body-md font-body-md">Alihkan 15% residu plastik ke unit pengolahan biomassa.</p>
</div>
<div class="bg-white/10 p-4 rounded-lg border border-white/10">
<p class="font-label-md text-label-md text-primary-fixed mb-1">Energy Efficiency</p>
<p class="text-body-md font-body-md">Jadwalkan pembersihan filter udara pada Shift 2 besok.</p>
</div>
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
<div class="h-48 w-full flex items-end gap-2 pb-2">
<!-- Simulated Line/Bar hybrid Trend -->
<div class="flex-1 bg-secondary-container h-[40%] rounded-t-sm"></div>
<div class="flex-1 bg-secondary-container h-[55%] rounded-t-sm"></div>
<div class="flex-1 bg-secondary-container h-[45%] rounded-t-sm"></div>
<div class="flex-1 bg-primary-container h-[80%] rounded-t-sm"></div>
<div class="flex-1 bg-secondary-container h-[65%] rounded-t-sm"></div>
<div class="flex-1 bg-secondary-container h-[70%] rounded-t-sm"></div>
<div class="flex-1 bg-primary-container h-[95%] rounded-t-sm"></div>
</div>
<div class="flex justify-between text-[10px] text-on-surface-variant font-bold mt-2">
<span>JAN</span><span>FEB</span><span>MAR</span><span>APR</span><span>MAY</span><span>JUN</span><span>JUL</span>
</div>
</div>
<!-- Analisis Profitabilitas (Bar Chart Placeholder) -->
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center mb-4">
<h4 class="font-label-md text-label-md text-primary uppercase">Profitabilitas Per Kategori</h4>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer" data-icon="more_vert">more_vert</span>
</div>
<div class="space-y-4">
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span>Recycled Plastic</span>
<span class="font-bold">$42.4k</span>
</div>
<div class="h-2 w-full bg-surface-container-low rounded-full">
<div class="h-full w-[85%] bg-primary rounded-full"></div>
</div>
</div>
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span>Metal Waste</span>
<span class="font-bold">$31.2k</span>
</div>
<div class="h-2 w-full bg-surface-container-low rounded-full">
<div class="h-full w-[60%] bg-primary rounded-full"></div>
</div>
</div>
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span>Chemical Residu</span>
<span class="font-bold">$12.8k</span>
</div>
<div class="h-2 w-full bg-surface-container-low rounded-full">
<div class="h-full w-[25%] bg-primary rounded-full"></div>
</div>
</div>
</div>
</div>
<!-- Environmental Impact Analytics (Donut Chart Placeholder) -->
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center mb-4">
<h4 class="font-label-md text-label-md text-primary uppercase">Environmental Impact</h4>
<span class="material-symbols-outlined text-on-surface-variant cursor-pointer" data-icon="more_vert">more_vert</span>
</div>
<div class="flex items-center justify-center relative h-32">
<!-- SVG Donut -->
<svg class="w-32 h-32 transform -rotate-90">
<circle cx="64" cy="64" fill="transparent" r="50" stroke="#f1f3f5" stroke-width="12"></circle>
<circle class="transition-all duration-1000" cx="64" cy="64" fill="transparent" r="50" stroke="#1B4332" stroke-dasharray="314" stroke-dashoffset="80" stroke-width="12"></circle>
</svg>
<div class="absolute flex flex-col items-center">
<span class="text-headline-md font-bold text-primary">74%</span>
<span class="text-[10px] text-on-surface-variant uppercase font-bold">Safe</span>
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
<!-- Detailed Metrics & Data Grid -->
<section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-[0px_4px_20px_rgba(27,67,50,0.06)] overflow-hidden">
<div class="px-xl py-lg border-b border-outline-variant flex justify-between items-center">
<h3 class="font-headline-md text-headline-md text-primary">Regional Performance Metrics</h3>
<div class="flex gap-2">
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-lg text-label-sm font-label-sm">Real-time Data</span>
</div>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant uppercase text-[11px] font-bold tracking-widest">
<th class="px-xl py-4">Facility Name</th>
<th class="px-xl py-4">Efficiency Rate</th>
<th class="px-xl py-4">Waste Output</th>
<th class="px-xl py-4">Energy Usage</th>
<th class="px-xl py-4">AI Confidence</th>
<th class="px-xl py-4">Status</th>
</tr>
</thead>
<tbody class="text-body-md font-body-md divide-y divide-outline-variant/30">
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-xl py-4 font-bold text-primary">Main Plant A - Jakarta</td>
<td class="px-xl py-4 text-primary">94.2%</td>
<td class="px-xl py-4">2.4 Tons/Day</td>
<td class="px-xl py-4">12,400 kWh</td>
<td class="px-xl py-4">
<div class="flex items-center gap-2">
<div class="w-16 h-1.5 bg-surface-container-low rounded-full">
<div class="h-full w-[98%] bg-primary rounded-full"></div>
</div>
<span class="text-xs">98%</span>
</div>
</td>
<td class="px-xl py-4">
<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm font-label-sm uppercase">Optimal</span>
</td>
</tr>
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-xl py-4 font-bold text-primary">Regional Hub B - Surabaya</td>
<td class="px-xl py-4 text-primary">82.1%</td>
<td class="px-xl py-4">1.1 Tons/Day</td>
<td class="px-xl py-4">8,200 kWh</td>
<td class="px-xl py-4">
<div class="flex items-center gap-2">
<div class="w-16 h-1.5 bg-surface-container-low rounded-full">
<div class="h-full w-[85%] bg-primary rounded-full"></div>
</div>
<span class="text-xs">85%</span>
</div>
</td>
<td class="px-xl py-4">
<span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm font-label-sm uppercase">Steady</span>
</td>
</tr>
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-xl py-4 font-bold text-primary">West Processing - Bandung</td>
<td class="px-xl py-4 text-error font-bold">64.5%</td>
<td class="px-xl py-4">4.8 Tons/Day</td>
<td class="px-xl py-4">18,900 kWh</td>
<td class="px-xl py-4">
<div class="flex items-center gap-2">
<div class="w-16 h-1.5 bg-surface-container-low rounded-full">
<div class="h-full w-[40%] bg-error rounded-full"></div>
</div>
<span class="text-xs">40%</span>
</div>
</td>
<td class="px-xl py-4">
<span class="bg-error-container text-on-error-container px-3 py-1 rounded-full text-label-sm font-label-sm uppercase">Attention</span>
</td>
</tr>
</tbody>
</table>
</div>
</section>
</div>
</main>
</body></html>