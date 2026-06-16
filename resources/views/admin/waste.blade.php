<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>EcoSystem - Waste Management Monitoring</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "surface-container-lowest": "#ffffff",
                      "secondary-fixed-dim": "#b3cdb7",
                      "secondary-container": "#cce6d0",
                      "on-primary": "#ffffff",
                      "inverse-primary": "#a5d0b9",
                      "tertiary-container": "#393c3d",
                      "surface-container-highest": "#e2e2e2",
                      "primary-container": "#1b4332",
                      "surface-container-high": "#e8e8e8",
                      "on-secondary-fixed-variant": "#354c3b",
                      "on-error-container": "#93000a",
                      "surface-tint": "#3f6653",
                      "secondary-fixed": "#cee9d3",
                      "on-secondary-container": "#506856",
                      "on-secondary-fixed": "#092012",
                      "inverse-on-surface": "#f0f1f1",
                      "primary-fixed-dim": "#a5d0b9",
                      "surface-container-low": "#f3f3f4",
                      "on-surface": "#1a1c1c",
                      "primary": "#012d1d",
                      "on-tertiary-fixed": "#191c1d",
                      "tertiary-fixed": "#e1e3e4",
                      "on-primary-fixed": "#002114",
                      "on-background": "#1a1c1c",
                      "secondary": "#4c6452",
                      "on-surface-variant": "#414844",
                      "tertiary-fixed-dim": "#c5c7c8",
                      "outline": "#717973",
                      "surface-container": "#eeeeee",
                      "on-primary-fixed-variant": "#274e3d",
                      "inverse-surface": "#2f3131",
                      "tertiary": "#242628",
                      "surface-variant": "#e2e2e2",
                      "surface": "#f9f9f9",
                      "outline-variant": "#c1c8c2",
                      "surface-bright": "#f9f9f9",
                      "surface-dim": "#dadada",
                      "primary-fixed": "#c1ecd4",
                      "on-tertiary-container": "#a5a6a7",
                      "background": "#f9f9f9",
                      "on-tertiary": "#ffffff",
                      "error": "#ba1a1a",
                      "on-primary-container": "#86af99",
                      "on-error": "#ffffff",
                      "on-tertiary-fixed-variant": "#454748",
                      "on-secondary": "#ffffff",
                      "error-container": "#ffdad6"
              },
              "borderRadius": {
                      "DEFAULT": "0.25rem",
                      "lg": "0.5rem",
                      "xl": "0.75rem",
                      "full": "9999px"
              },
              "spacing": {
                      "xs": "8px",
                      "base": "4px",
                      "md": "16px",
                      "xl": "32px",
                      "sm": "12px",
                      "lg": "24px",
                      "gutter": "16px",
                      "container-padding": "24px"
              },
              "fontFamily": {
                      "label-sm": ["Inter"],
                      "headline-md": ["Inter"],
                      "headline-lg-mobile": ["Inter"],
                      "display-lg": ["Inter"],
                      "body-md": ["Inter"],
                      "body-lg": ["Inter"],
                      "headline-lg": ["Inter"],
                      "label-md": ["Inter"]
              },
              "fontSize": {
                      "label-sm": ["12px", {"lineHeight": "1.2", "fontWeight": "600"}],
                      "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                      "headline-lg-mobile": ["28px", {"lineHeight": "1.3", "fontWeight": "600"}],
                      "display-lg": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                      "body-md": ["16px", {"lineHeight": "1.5", "fontWeight": "400"}],
                      "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                      "headline-lg": ["32px", {"lineHeight": "1.3", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                      "label-md": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.01em", "fontWeight": "500"}]
              }
            },
          },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .shadow-eco {
            shadow: 0px 4px 20px rgba(27, 67, 50, 0.06);
        }
        .progress-gradient {
            background: linear-gradient(90deg, #d8f3dc 0%, #1b4332 100%);
        }
    </style>
</head>
<body class="bg-background font-body-md text-on-background min-h-screen flex">
<!-- SideNavBar Component -->
<aside class="docked h-screen left-0 w-64 hidden md:flex flex-col bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border-r border-outline-variant/30 sticky top-0 shrink-0">
<div class="flex flex-col h-full py-6">
<div class="px-6 mb-10 flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined">recycling</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">EcoSystem</h1>
<p class="text-[10px] uppercase tracking-widest text-on-surface-variant font-bold">Industrial Waste Solutions</p>
</div>
</div>
<nav class="flex-1 space-y-1">
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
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
<!-- Active Tab: Waste Management -->
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3 transition-colors" href="#">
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
<div class="px-6 mt-auto">
<a class="text-on-surface-variant flex items-center py-3 hover:text-error transition-colors" href="#">
<span class="material-symbols-outlined mr-3">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</div>
</aside>
<div class="flex-1 flex flex-col min-w-0">
<!-- TopNavBar Component -->
<header class="docked full-width top-0 sticky z-40 bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center px-container-padding py-md w-full">
<div class="flex items-center flex-1 max-w-xl">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant/30 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-body-md" placeholder="Search industrial batches or metrics..." type="text"/>
</div>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4 text-on-surface-variant">
<button class="p-2 hover:bg-surface-container-high rounded-full transition-colors relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
</button>
<button class="p-2 hover:bg-surface-container-high rounded-full transition-colors">
<span class="material-symbols-outlined">calendar_today</span>
</button>
</div>
<div class="h-8 w-[1px] bg-outline-variant/50"></div>
<div class="flex items-center gap-4">
<button class="px-4 py-2 border border-outline-variant text-primary font-label-md text-label-md rounded-xl hover:bg-surface-container-high transition-all">Admin Panel</button>
<button class="px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-xl shadow-lg shadow-primary/10 hover:opacity-90 transition-all">Create Report</button>
<div class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary-container">
<img class="w-full h-full object-cover" data-alt="A professional headshot of a middle-aged male operations manager with a confident and focused expression. He is wearing a clean industrial uniform in a modern, brightly lit office environment that suggests a leadership role in environmental engineering. The lighting is crisp and natural, highlighting a minimalist and tech-forward background consistent with an eco-industrial aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuApPOFtqFmB6aB8yeBVKBGKqOe7sZibpHboUbLNCDh-t-fYL4OoyZOYp0KBUvxV2qlwD3gTj3p-duHCdy1WyVNdjAQwODTSoDMf9COzsBqNMOXJNB3a9EDjdYSFot3Oj7ts05-KRsPJd_rIrzQIiuHPKHwH1tW858ec4Yy9DqsBBnHakC7sz4WI84WuCmpVbilU699zH8_-hnCabOmQ1yzY9tvWZauliISatDo-SsAcV03bRmh3bLCBWkcRKtO3dXpV8dA6ez1oezE"/>
</div>
</div>
</div>
</div>
</header>
<!-- Main Content Area -->
<main class="p-lg space-y-lg max-w-[1600px] mx-auto w-full">
<!-- Header Summary -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-md">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Monitoring Pengelolaan Sampah</h2>
<p class="text-on-surface-variant">Real-time oversight of industrial waste processing and reclamation cycles.</p>
</div>
<div class="flex gap-md">
<div class="bg-surface p-md rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/20 flex flex-col min-w-[180px]">
<span class="text-label-sm text-on-surface-variant uppercase tracking-wider">Total Weight In</span>
<span class="text-headline-md text-primary mt-1">1,248.5 <span class="text-body-md font-normal text-on-surface-variant">Tons</span></span>
</div>
<div class="bg-surface p-md rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/20 flex flex-col min-w-[180px]">
<span class="text-label-sm text-on-surface-variant uppercase tracking-wider">Output Yield</span>
<span class="text-headline-md text-primary mt-1">84.2 <span class="text-body-md font-normal text-on-surface-variant">%</span></span>
</div>
</div>
</div>
<!-- Bento Grid Metrics -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-lg">
<!-- Distribution Pie Chart -->
<div class="lg:col-span-4 bg-surface p-xl rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/20 flex flex-col">
<h3 class="font-headline-md text-primary mb-xl">Distribusi Jenis Sampah</h3>
<div class="relative flex-1 flex items-center justify-center min-h-[240px]">
<!-- Visual representation of a donut chart -->
<div class="relative w-48 h-48 rounded-full border-[24px] border-secondary-container flex items-center justify-center">
<div class="absolute inset-[-24px] rounded-full border-[24px] border-primary" style="clip-path: polygon(50% 50%, 50% 0, 100% 0, 100% 100%, 0 100%, 0 65%);"></div>
<div class="text-center">
<span class="block text-headline-md text-primary">65%</span>
<span class="text-label-sm text-on-surface-variant">Organik</span>
</div>
</div>
</div>
<div class="mt-xl space-y-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-3 h-3 rounded-full bg-primary"></div>
<span class="text-body-md text-on-surface">Organik</span>
</div>
<span class="font-bold text-primary">811.5 T</span>
</div>
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-3 h-3 rounded-full bg-secondary-container"></div>
<span class="text-body-md text-on-surface">Anorganik</span>
</div>
<span class="font-bold text-primary">437.0 T</span>
</div>
</div>
</div>
<!-- Conversion Summary -->
<div class="lg:col-span-8 bg-surface p-xl rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/20">
<div class="flex justify-between items-start mb-xl">
<h3 class="font-headline-md text-primary">Konversi Limbah Menjadi Produk</h3>
<div class="flex items-center gap-2 bg-surface-container-low px-3 py-1 rounded-full">
<span class="material-symbols-outlined text-sm text-primary">trending_up</span>
<span class="text-label-sm text-primary">Efficiency +4.2%</span>
</div>
</div>
<div class="space-y-xl">
<div>
<div class="flex justify-between mb-sm items-end">
<div>
<span class="text-label-md text-on-surface-variant font-bold">RAW INPUT</span>
<p class="text-headline-md text-on-surface mt-1">1,248.50 <span class="text-body-md text-on-surface-variant font-normal">Tons processed</span></p>
</div>
<div class="text-right">
<span class="text-label-md text-on-surface-variant font-bold">RECLAIMED YIELD</span>
<p class="text-headline-md text-primary mt-1">1,051.24 <span class="text-body-md text-on-surface-variant font-normal">Tons yield</span></p>
</div>
</div>
<div class="h-6 w-full bg-surface-container-low rounded-full overflow-hidden relative border border-outline-variant/10">
<div class="h-full w-[84%] progress-gradient rounded-full"></div>
<div class="absolute top-1/2 left-4 -translate-y-1/2 text-[10px] font-bold text-on-primary">PROCESSED (84%)</div>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-lg">
<div class="p-lg bg-surface-container-low rounded-xl border border-outline-variant/20">
<span class="material-symbols-outlined text-primary mb-2">eco</span>
<h4 class="text-label-sm font-bold text-on-surface-variant uppercase">Bio-Fuel Output</h4>
<p class="text-headline-md text-primary mt-1">452 T</p>
</div>
<div class="p-lg bg-surface-container-low rounded-xl border border-outline-variant/20">
<span class="material-symbols-outlined text-primary mb-2">layers</span>
<h4 class="text-label-sm font-bold text-on-surface-variant uppercase">Compost Yield</h4>
<p class="text-headline-md text-primary mt-1">320 T</p>
</div>
<div class="p-lg bg-surface-container-low rounded-xl border border-outline-variant/20">
<span class="material-symbols-outlined text-primary mb-2">rebase_edit</span>
<h4 class="text-label-sm font-bold text-on-surface-variant uppercase">Recycled Plastic</h4>
<p class="text-headline-md text-primary mt-1">279 T</p>
</div>
</div>
</div>
</div>
</div>
<!-- Processing Table -->
<div class="bg-surface rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/20 overflow-hidden">
<div class="p-xl border-b border-outline-variant/20 flex justify-between items-center">
<h3 class="font-headline-md text-primary">Batch Pengolahan Berjalan</h3>
<button class="flex items-center gap-2 text-primary font-label-md hover:underline transition-all">
                        View Full History <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant">
<th class="px-xl py-4 font-label-md text-label-md uppercase tracking-wider">Batch ID</th>
<th class="px-xl py-4 font-label-md text-label-md uppercase tracking-wider">Processing Line</th>
<th class="px-xl py-4 font-label-md text-label-md uppercase tracking-wider">Progress</th>
<th class="px-xl py-4 font-label-md text-label-md uppercase tracking-wider">Status</th>
<th class="px-xl py-4 font-label-md text-label-md uppercase tracking-wider">Est. Completion</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-xl py-6 font-bold text-primary">#BCH-8829-X</td>
<td class="px-xl py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded bg-secondary-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-sm">precision_manufacturing</span>
</div>
<span class="text-on-surface font-medium">Line Alpha (Organic)</span>
</div>
</td>
<td class="px-xl py-6 min-w-[200px]">
<div class="flex items-center gap-4">
<div class="flex-1 h-2 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full w-[72%] bg-primary rounded-full"></div>
</div>
<span class="text-label-md text-primary font-bold">72%</span>
</div>
</td>
<td class="px-xl py-6">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-label-sm font-bold uppercase">Processing</span>
</td>
<td class="px-xl py-6 text-on-surface-variant font-medium">14:45 (Today)</td>
</tr>
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-xl py-6 font-bold text-primary">#BCH-8830-Y</td>
<td class="px-xl py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded bg-secondary-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-sm">settings_input_component</span>
</div>
<span class="text-on-surface font-medium">Line Beta (Plastics)</span>
</div>
</td>
<td class="px-xl py-6 min-w-[200px]">
<div class="flex items-center gap-4">
<div class="flex-1 h-2 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full w-[24%] bg-primary rounded-full"></div>
</div>
<span class="text-label-md text-primary font-bold">24%</span>
</div>
</td>
<td class="px-xl py-6">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container text-label-sm font-bold uppercase">Initiating</span>
</td>
<td class="px-xl py-6 text-on-surface-variant font-medium">18:20 (Today)</td>
</tr>
<tr class="hover:bg-surface-container-lowest transition-colors">
<td class="px-xl py-6 font-bold text-primary">#BCH-8827-Z</td>
<td class="px-xl py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded bg-secondary-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-sm">biotech</span>
</div>
<span class="text-on-surface font-medium">Line Gamma (Metal)</span>
</div>
</td>
<td class="px-xl py-6 min-w-[200px]">
<div class="flex items-center gap-4">
<div class="flex-1 h-2 bg-surface-container-low rounded-full overflow-hidden">
<div class="h-full w-[98%] bg-primary rounded-full"></div>
</div>
<span class="text-label-md text-primary font-bold">98%</span>
</div>
</td>
<td class="px-xl py-6">
<span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant text-label-sm font-bold uppercase">Finalizing</span>
</td>
<td class="px-xl py-6 text-on-surface-variant font-medium">13:10 (Completed)</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Visual Asset Section -->
<div class="relative h-[400px] rounded-xl overflow-hidden shadow-[0px_12px_32px_rgba(27,67,50,0.12)]">
<img class="w-full h-full object-cover" data-alt="An expansive, ultra-modern recycling and waste management facility with high ceilings and a clean industrial aesthetic. The facility features advanced automated sorting lines and machinery, bathed in a mix of natural skylight and bright, cool-toned LED lighting. The color palette emphasizes deep forest greens and soft mint accents on the equipment, reflecting an eco-friendly technological approach. The atmosphere is orderly, productive, and sterile, representing the peak of sustainable industrial operations." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBdb7u1SFJbh-5R4kFW7rsIh74xdNjkTXyV6MP0ERCxUxBYKijVKu-9BCJrOEu7mCqB_b6bncAiYw9ald1ZXxDsrAYPow8b5UaUKR1BZf8O6pjzvX2q5gY3yumTPfjHHS7hMkDzkLNZ1su9noLj7_NUBcKr726Vg1jqinQRhJ2aYE0KSydke792k573_3XMIjavUXKyH5KQqchXkps_5TMFOJbPnECnQEaW8_PZB089cRkP586b1232Snr-EZumyEQqd9U0RpQ2lGs"/>
<div class="absolute inset-0 bg-gradient-to-r from-primary/80 to-transparent flex flex-col justify-center p-xl max-w-xl">
<span class="text-on-primary/60 text-label-sm uppercase tracking-widest font-bold mb-4">Industrial Insight</span>
<h2 class="text-display-lg text-on-primary mb-6">Our Path to Zero Waste.</h2>
<p class="text-body-lg text-on-primary/80 mb-8">Integrated telemetry monitoring ensures every kilogram of industrial waste is accounted for and optimized for reclamation.</p>
<button class="w-fit px-6 py-3 bg-on-primary text-primary font-bold rounded-xl hover:bg-secondary-container transition-all">Download Environmental Report</button>
</div>
</div>
</main>
</div>
</body></html>