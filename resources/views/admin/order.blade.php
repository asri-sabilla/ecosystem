<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Order Management | EcoSystem</title>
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
            background-color: #f9f9f9;
        }
    </style>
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
</head>
<body class="bg-surface text-on-surface">
<div class="flex min-h-screen">
<!-- SideNavBar -->
<aside class="docked h-screen left-0 w-64 hidden md:flex flex-col bg-surface dark:bg-surface-dim shadow-[0px_4px_20px_rgba(27,67,50,0.06)] fixed z-50">
<div class="flex flex-col h-full py-6">
<div class="px-6 mb-10 flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center">
<span class="material-symbols-outlined text-white" data-icon="recycling">recycling</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed-dim leading-none">EcoSystem</h1>
<p class="text-[10px] text-on-surface-variant uppercase tracking-widest mt-1">Industrial Waste Solutions</p>
</div>
</div>
<nav class="flex-1 space-y-1">
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 dark:hover:bg-primary-container/10 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 dark:hover:bg-primary-container/10 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="inventory_2">inventory_2</span>
<span class="font-label-md text-label-md">Products</span>
</a>
<a class="text-primary dark:text-primary-fixed-dim font-bold bg-secondary-container/30 dark:bg-primary-container/20 border-r-4 border-primary dark:border-primary-fixed-dim flex items-center px-6 py-3 transition-colors" href="#">
<span class="material-symbols-outlined mr-3" data-icon="shopping_cart">shopping_cart</span>
<span class="font-label-md text-label-md">Orders</span>
</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 dark:hover:bg-primary-container/10 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="recycling">recycling</span>
<span class="font-label-md text-label-md">Waste Management</span>
</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 dark:hover:bg-primary-container/10 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 dark:hover:bg-primary-container/10 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="description">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 dark:hover:bg-primary-container/10 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
</nav>
<div class="pt-6 mt-6 border-t border-outline-variant/30">
<a class="text-on-surface-variant dark:text-on-tertiary-container flex items-center px-6 py-3 transition-colors hover:text-error" href="#">
<span class="material-symbols-outlined mr-3" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</div>
</aside>
<!-- Main Content Wrapper -->
<main class="flex-1 md:ml-64 flex flex-col">
<!-- TopNavBar -->
<header class="docked full-width top-0 sticky z-40 bg-surface dark:bg-surface-dim shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center px-container-padding py-md w-full">
<div class="flex items-center flex-1 max-w-xl">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-body-md" data-icon="search">search</span>
<input class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg font-body-md text-body-md focus:ring-2 focus:ring-primary-container/20 focus:border-primary outline-none transition-all" placeholder="Search invoices or customer names..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<div class="flex items-center border-r border-outline-variant/50 pr-4 gap-2">
<button class="p-2 text-on-surface-variant hover:bg-surface-container rounded-full transition-colors relative">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full border-2 border-surface"></span>
</button>
<button class="p-2 text-on-surface-variant hover:bg-surface-container rounded-full transition-colors">
<span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
</button>
</div>
<div class="flex items-center gap-3">
<button class="px-4 py-2 border border-outline text-on-surface font-label-md text-label-md rounded-lg hover:bg-surface-container transition-colors">Admin Panel</button>
<button class="px-4 py-2 bg-primary text-white font-label-md text-label-md rounded-lg hover:shadow-lg transition-all scale-98 active:scale-95">Create Report</button>
<div class="w-10 h-10 rounded-full bg-secondary-container overflow-hidden border-2 border-surface">
<img alt="Admin Avatar" class="w-full h-full object-cover" data-alt="Close-up professional portrait of a male operations manager in a minimalist eco-industrial setting. He is wearing a clean charcoal grey suit against a soft green architectural background. The lighting is bright and airy, reflecting a high-end SaaS ERP aesthetic with professional confidence and clarity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4-x9NXr5Yj-ZE7Lb7JaDOysVbHQUAFrFTG3-n8qOmImnixWNeIv8MVuXfUMTrwy6xa5b06LxrVNwgZxSmOZAYfvTNiSz50uoivqsH05MceWD-wE94hrMGT_wDdJkKMkXkvyXYb7JLOkhVXhV7rl8TvBRWtsDjhpX7nvTvMWCyT3HGZBtRVQSH5a4pRBggY5EhgtZeeTKr65_Woe9aJgsR_FZxRd6FEREv_apPOqHMz4nAB5djcDVMvWY65QyA3Pkn6nYL1YfDfGk"/>
</div>
</div>
</div>
</div>
</header>
<!-- Page Content -->
<div class="p-container-padding">
<div class="mb-lg flex justify-between items-end">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary mb-1">Order Management</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Manage and monitor all incoming customer transactions and industrial logistics.</p>
</div>
<div class="flex items-center gap-sm bg-white p-2 rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<span class="text-label-sm font-label-sm text-on-surface-variant px-2">Filter by Status:</span>
<div class="flex gap-1">
<button class="px-4 py-1.5 bg-primary text-white text-label-sm font-label-sm rounded-lg">All Orders</button>
<button class="px-4 py-1.5 hover:bg-surface-container-low text-on-surface-variant text-label-sm font-label-sm rounded-lg transition-colors">Processing</button>
<button class="px-4 py-1.5 hover:bg-surface-container-low text-on-surface-variant text-label-sm font-label-sm rounded-lg transition-colors">Shipped</button>
<button class="px-4 py-1.5 hover:bg-surface-container-low text-on-surface-variant text-label-sm font-label-sm rounded-lg transition-colors">Completed</button>
</div>
</div>
</div>
<!-- Table Container -->
<div class="bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant">
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">ID Invoice</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Nama Customer</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Produk</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Total Harga</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Status</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Metode Pembayaran</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Tanggal</th>
<th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/30">
<!-- Row 1 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary font-bold">#INV-88210</td>
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-fixed text-primary flex items-center justify-center font-bold text-[10px]">BT</div>
<span class="font-body-md text-body-md text-on-surface">Bumi Tech Solutions</span>
</div>
</td>
<td class="px-6 py-4 font-body-md text-body-md">Recycled Polymer Bulk</td>
<td class="px-6 py-4 font-label-md text-label-md">Rp 45.200.000</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container text-label-sm font-label-sm rounded-full">Completed</span>
</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">Bank Transfer</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">12 Oct 2023</td>
<td class="px-6 py-4">
<button class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined" data-icon="more_vert">more_vert</span></button>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary font-bold">#INV-88211</td>
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-container text-primary flex items-center justify-center font-bold text-[10px]">AL</div>
<span class="font-body-md text-body-md text-on-surface">Andalan Lestari PT</span>
</div>
</td>
<td class="px-6 py-4 font-body-md text-body-md">Bio-Degradable Resin</td>
<td class="px-6 py-4 font-label-md text-label-md">Rp 128.500.000</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-label-sm font-label-sm rounded-full">Processing</span>
</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">Credit Line</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">14 Oct 2023</td>
<td class="px-6 py-4">
<button class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined" data-icon="more_vert">more_vert</span></button>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary font-bold">#INV-88212</td>
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-[10px]">GI</div>
<span class="font-body-md text-body-md text-on-surface">Green Indo Corp</span>
</div>
</td>
<td class="px-6 py-4 font-body-md text-body-md">Industrial Scrap Metal</td>
<td class="px-6 py-4 font-label-md text-label-md">Rp 89.000.000</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-blue-100 text-blue-800 text-label-sm font-label-sm rounded-full">Shipped</span>
</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">Bank Transfer</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">15 Oct 2023</td>
<td class="px-6 py-4">
<button class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined" data-icon="more_vert">more_vert</span></button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary font-bold">#INV-88213</td>
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-secondary-fixed-dim text-primary flex items-center justify-center font-bold text-[10px]">SJ</div>
<span class="font-body-md text-body-md text-on-surface">Sinar Jaya Fab</span>
</div>
</td>
<td class="px-6 py-4 font-body-md text-body-md">Organic Waste Compost</td>
<td class="px-6 py-4 font-label-md text-label-md">Rp 12.450.000</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-secondary-container text-on-secondary-container text-label-sm font-label-sm rounded-full">Completed</span>
</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">E-Wallet</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">15 Oct 2023</td>
<td class="px-6 py-4">
<button class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined" data-icon="more_vert">more_vert</span></button>
</td>
</tr>
<!-- Row 5 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="px-6 py-4 font-label-md text-label-md text-primary font-bold">#INV-88214</td>
<td class="px-6 py-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-surface-container-high text-primary flex items-center justify-center font-bold text-[10px]">MD</div>
<span class="font-body-md text-body-md text-on-surface">Maju Digital Lab</span>
</div>
</td>
<td class="px-6 py-4 font-body-md text-body-md">E-Waste Processor</td>
<td class="px-6 py-4 font-label-md text-label-md">Rp 215.800.000</td>
<td class="px-6 py-4">
<span class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-label-sm font-label-sm rounded-full">Processing</span>
</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">Bank Transfer</td>
<td class="px-6 py-4 font-body-md text-body-md text-on-surface-variant">16 Oct 2023</td>
<td class="px-6 py-4">
<button class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined" data-icon="more_vert">more_vert</span></button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="px-6 py-4 flex items-center justify-between border-t border-outline-variant bg-surface-container-low/30">
<span class="text-body-md text-on-surface-variant">Showing 1 to 5 of 240 entries</span>
<div class="flex items-center gap-2">
<button class="w-10 h-10 flex items-center justify-center border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-10 h-10 flex items-center justify-center bg-primary text-white rounded-lg font-label-md text-label-md">1</button>
<button class="w-10 h-10 flex items-center justify-center border border-outline-variant rounded-lg hover:bg-surface-container transition-colors font-label-md text-label-md">2</button>
<button class="w-10 h-10 flex items-center justify-center border border-outline-variant rounded-lg hover:bg-surface-container transition-colors font-label-md text-label-md">3</button>
<span class="px-2 text-on-surface-variant">...</span>
<button class="w-10 h-10 flex items-center justify-center border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Bento Style Stats Grid -->
<div class="mt-lg grid grid-cols-1 md:grid-cols-4 gap-gutter">
<div class="bg-primary text-white p-6 rounded-xl shadow-lg relative overflow-hidden group">
<div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
<h4 class="text-white/70 font-label-md text-label-md mb-2">Total Monthly Revenue</h4>
<div class="text-headline-md font-bold">Rp 2.4B</div>
<div class="mt-4 flex items-center gap-2 text-secondary-fixed-dim">
<span class="material-symbols-outlined text-[18px]" data-icon="trending_up">trending_up</span>
<span class="text-label-sm font-label-sm">+12.5% from last month</span>
</div>
</div>
<div class="bg-white p-6 rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/30">
<h4 class="text-on-surface-variant font-label-md text-label-md mb-2">Active Orders</h4>
<div class="text-headline-md font-bold text-primary">84</div>
<div class="mt-4 w-full bg-surface-container rounded-full h-1.5">
<div class="bg-primary h-1.5 rounded-full" style="width: 65%;"></div>
</div>
<div class="mt-2 text-label-sm font-label-sm text-on-surface-variant">65% of target reached</div>
</div>
<div class="bg-white p-6 rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/30">
<h4 class="text-on-surface-variant font-label-md text-label-md mb-2">Order Fulfillment Rate</h4>
<div class="text-headline-md font-bold text-primary">98.2%</div>
<div class="mt-4 flex items-center gap-2 text-primary">
<span class="material-symbols-outlined text-[18px]" data-icon="verified">verified</span>
<span class="text-label-sm font-label-sm">High performance</span>
</div>
</div>
<div class="bg-white p-6 rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/30">
<h4 class="text-on-surface-variant font-label-md text-label-md mb-2">Pending Invoices</h4>
<div class="text-headline-md font-bold text-error">12</div>
<div class="mt-4 flex items-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]" data-icon="schedule">schedule</span>
<span class="text-label-sm font-label-sm">Requires immediate action</span>
</div>
</div>
</div>
</div>
</main>
</div>
</body></html>