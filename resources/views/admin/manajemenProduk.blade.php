<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Manajemen Produk | EcoSystem</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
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
<body class="bg-background text-on-surface">
<div class="flex min-h-screen">
<!-- SideNavBar Component -->
<aside class="docked h-screen left-0 w-64 hidden md:flex flex-col bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)] py-6 z-50 sticky top-0">
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-10 h-10 bg-primary-container rounded-lg flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined" data-icon="recycling">recycling</span>
</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary">EcoSystem</h1>
<p class="text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Industrial Waste Solutions</p>
</div>
</div>
<nav class="flex-1 flex flex-col gap-1">
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3" href="#">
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
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>
<span class="font-label-md text-label-md">Analytics</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="#">
<span class="material-symbols-outlined mr-3" data-icon="description">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary mt-auto" href="#">
<span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>
<span class="font-label-md text-label-md">Settings</span>
</a>
</nav>
<div class="px-6 mt-4 pt-4 border-t border-surface-container">
<a class="text-on-surface-variant flex items-center py-2 transition-colors hover:text-error" href="#">
<span class="material-symbols-outlined mr-3" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</div>
</aside>
<!-- Main Canvas -->
<main class="flex-1 flex flex-col min-w-0">
<!-- TopNavBar Component -->
<header class="docked full-width top-0 sticky z-40 bg-surface shadow-[0px_4px_20px_rgba(27,67,50,0.06)]">
<div class="flex justify-between items-center px-container-padding py-md w-full ml-auto">
<div class="flex items-center flex-1 max-w-xl">
<div class="relative w-full">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" data-icon="search">search</span>
<input class="w-full bg-surface-container-low border-none rounded-xl py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary-container font-body-md text-body-md" placeholder="Cari SKU atau nama produk..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors scale-98 active:scale-95">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="p-2 text-on-surface-variant hover:text-primary transition-colors scale-98 active:scale-95">
<span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
</button>
<div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
<button class="bg-primary-container text-on-primary px-4 py-2 rounded-xl font-label-md text-label-md scale-98 active:scale-95 transition-all">
                            Create Report
                        </button>
<img alt="Admin Avatar" class="w-10 h-10 rounded-full border-2 border-primary/20" data-alt="A professional headshot of a middle-aged male executive in a clean, minimalist corporate setting. He is wearing a dark, sustainable fabric blazer over a white shirt. The background is a blurred high-end office with soft green indoor plants and natural, diffused lighting that complements an eco-industrial aesthetic. The overall mood is focused, authoritative, and sophisticated." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC6vvxCWLaFxkfkprbmSXGykUOWUVk1rvfIv1_wBuAqFh1pCOGgB53kPOPVLrkydwbClHgLUugb88_fTtjeaV6YQvX7e8owj8JZxz32y6uJcg2H_7SVwHMiDXv8qL8RUUniXqnTZJqUCdd825R4U46HfzEoSaZXQv5T9pEVWHxockQtG7DrTYDID61WxC-EKWYoDaGuMykDZ1smgsPI8crNPiZW3kVqfeEJeW-IM2FdsI67BrnCr2Y7P2iUgS72nnhiIEmyR37Gl9w"/>
</div>
</div>
</header>
<!-- Page Content -->
<div class="p-lg">
<!-- Header Section -->
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-xl gap-4">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary">Manajemen Produk</h2>
<p class="text-on-surface-variant font-body-md text-body-md">Pantau stok dan kelola katalog produk industri Anda.</p>
</div>
<div class="flex items-center gap-3">
<button class="flex items-center gap-2 px-4 py-2 bg-surface-container-highest text-on-surface border border-outline-variant rounded-xl font-label-md text-label-md hover:bg-surface-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[20px]" data-icon="description">description</span>
                            Export Excel
                        </button>
<button class="flex items-center gap-2 px-4 py-2 bg-surface-container-highest text-on-surface border border-outline-variant rounded-xl font-label-md text-label-md hover:bg-surface-container transition-colors shadow-sm">
<span class="material-symbols-outlined text-[20px]" data-icon="picture_as_pdf">picture_as_pdf</span>
                            Export PDF
                        </button>
<button class="flex items-center gap-2 px-4 py-2 bg-primary-container text-on-primary rounded-xl font-label-md text-label-md shadow-lg shadow-primary-container/20">
<span class="material-symbols-outlined text-[20px]" data-icon="add">add</span>
                            Tambah Produk
                        </button>
</div>
</div>
<!-- Toolbar & Filter -->
<div class="bg-surface-container-lowest p-md rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] mb-lg flex flex-wrap items-center gap-4 border border-outline-variant/30">
<div class="flex items-center gap-2 bg-surface p-1 rounded-lg border border-outline-variant/50">
<button class="px-4 py-1.5 rounded-md font-label-md text-label-md bg-secondary-container/50 text-primary-container font-bold">Semua</button>
<button class="px-4 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors">Padat</button>
<button class="px-4 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors">Cair</button>
<button class="px-4 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors">Kerajinan</button>
</div>
<div class="ml-auto flex items-center gap-3">
<div class="text-on-surface-variant font-label-sm text-label-sm">Show:</div>
<select class="bg-surface border-outline-variant rounded-lg text-label-sm font-label-sm py-1 px-3 focus:ring-primary">
<option>10 rows</option>
<option>25 rows</option>
<option>50 rows</option>
</select>
</div>
</div>
<!-- Products Table -->
<div class="bg-surface-container-lowest rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] border border-outline-variant/20 overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant/30">
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">Foto</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">Nama Produk</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">SKU</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">Kategori</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">Stok</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">Harga</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant">Status</th>
<th class="px-lg py-4 font-label-md text-label-md text-on-surface-variant text-center">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
<!-- Row 1 -->
<tr class="hover:bg-secondary-container/5 transition-colors">
<td class="px-lg py-4">
<img class="w-12 h-12 rounded-lg object-cover border border-outline-variant/30" data-alt="Close-up of recycled high-density polyethylene pellets used in industrial manufacturing. The pellets are clean, uniform, and displayed in a professional, brightly lit studio setting with a clean white background. The lighting highlights the texture and quality of the raw material, reflecting an eco-friendly and industrial efficiency theme." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGEUl4dDkwdwgfqFmSobzu80ZpCxflsYH5Q0Kkpyf_Ug7QngPvxXpSUi46-8sKyDsBsi5x89ledwiaIJKH3N9hXWfsdw4hMpsw4AAB7AO4m06E6cO-4r6N0B7i8sO2TXdzRH0ynOb_GmYi0PGSbDBsaq3XaHzvbUnsaStdnq6ChBOiWjRQzmEfXVNvP1LcmIleqtl-UxXMhXCO0SiuXo4KILTnyp2xdRc7zUp8KHAkYtY04xffn1cpFJvebGe-5ygIO4dvyX-XXgg"/>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md text-primary">Pelet Plastik Recycled A1</div>
<div class="text-[11px] text-on-surface-variant">Eco-Polymer Grade</div>
</td>
<td class="px-lg py-4 font-body-md text-body-md text-on-surface">EP-9920-PL</td>
<td class="px-lg py-4">
<span class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-[11px] font-bold uppercase tracking-wider">Padat</span>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md">1.240 Kg</div>
<div class="w-24 h-1.5 bg-surface-container rounded-full mt-2 overflow-hidden">
<div class="h-full bg-primary-container w-[80%] rounded-full"></div>
</div>
</td>
<td class="px-lg py-4 font-label-md text-label-md text-on-surface">Rp 12.500/kg</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed-variant">
<span class="w-1.5 h-1.5 rounded-full bg-on-secondary-fixed-variant mr-1.5"></span>
                                            Sustainable
                                        </span>
</td>
<td class="px-lg py-4">
<div class="flex justify-center gap-2">
<button class="p-2 text-on-surface-variant hover:text-primary-container transition-colors"><span class="material-symbols-outlined" data-icon="edit">edit</span></button>
<button class="p-2 text-on-surface-variant hover:text-error transition-colors"><span class="material-symbols-outlined" data-icon="delete">delete</span></button>
</div>
</td>
</tr>
<!-- Row 2 - Low Stock -->
<tr class="hover:bg-secondary-container/5 transition-colors">
<td class="px-lg py-4">
<img class="w-12 h-12 rounded-lg object-cover border border-outline-variant/30" data-alt="Refined recycled industrial oil in a clear glass sample container. The liquid is a golden-amber color, transparent and free of impurities. It is photographed on a minimalist laboratory bench with soft, professional lighting that emphasizes the clarity and quality of the sustainable chemical product. The scene conveys reliability and high-end industrial processing." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBURDWEPllazFOv_FPFihK_sKVPBhgA18_2FCkiWZ0DjYctEU-cx9-wLoiIEIAEvyPzEu0tiqGLq1ehKNptVYZlKvpcE7wZlILnO5zrwuYzU-rOYAs4onu17PHCCz_M8DFrNaxJmOL7bwexRK0BIZzFZ4o1k4imMO5Y6r-GwBQ_RshosSUUac_qIYEupuqRZiAG-a9f7Kgx12Sskc8SzyoNcnguMXA92sEPGSQ-6598z4aJw6qa_8r1JyoWhBSmTdZZgfvwXA6Dt8g"/>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md text-primary">Bio-Solvent Industrial</div>
<div class="text-[11px] text-on-surface-variant">Chemical Solutions</div>
</td>
<td class="px-lg py-4 font-body-md text-body-md text-on-surface">BS-4412-LQ</td>
<td class="px-lg py-4">
<span class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-[11px] font-bold uppercase tracking-wider">Cair</span>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md text-error">45 Liter</div>
<div class="w-24 h-1.5 bg-error-container rounded-full mt-2 overflow-hidden">
<div class="h-full bg-error w-[15%] rounded-full"></div>
</div>
<div class="text-[10px] text-error mt-1 font-bold">LOW STOCK</div>
</td>
<td class="px-lg py-4 font-label-md text-label-md text-on-surface">Rp 85.000/L</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-surface-container-high text-on-surface-variant">
<span class="w-1.5 h-1.5 rounded-full bg-on-surface-variant mr-1.5"></span>
                                            Reviewing
                                        </span>
</td>
<td class="px-lg py-4">
<div class="flex justify-center gap-2">
<button class="p-2 text-on-surface-variant hover:text-primary-container transition-colors"><span class="material-symbols-outlined" data-icon="edit">edit</span></button>
<button class="p-2 text-on-surface-variant hover:text-error transition-colors"><span class="material-symbols-outlined" data-icon="delete">delete</span></button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-secondary-container/5 transition-colors">
<td class="px-lg py-4">
<img class="w-12 h-12 rounded-lg object-cover border border-outline-variant/30" data-alt="Elegantly crafted decorative panels made from compressed recycled textile waste. The panels show a unique marbled texture of various muted earth tones. The shot is an architectural interior detail, showcasing the application of sustainable materials in modern design. The atmosphere is warm, serene, and highlights the beauty of upcycled craft." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCDJ4Z-ecwOH83wnxRdYERSp7fWIceUuIpTDDhgEB75Lj9ZfyUH4MsYbSL2xmA4U2_zhjL6Sl_QGOADt8SDPtGtfDqwaZxXwthDlbX6bwvkhEOyw0WvTlRXi7Cx-0a8uIhlXGJ0hC1sTTg-ewsm90EwYj9_MpXPvyzAIzU12T7vhkrWJ9f0FMQfaup_BNH4hFsPkHB5x2SKrciqEIVs0wR1h_-KmbJg-FgbQtkz6Ow5anUdYwqdAT_yCr_AfQW1gc_q1NJX-Ce1nPs"/>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md text-primary">Eco-Craft Fiber Board</div>
<div class="text-[11px] text-on-surface-variant">Interior Finishing</div>
</td>
<td class="px-lg py-4 font-body-md text-body-md text-on-surface">EC-0051-CR</td>
<td class="px-lg py-4">
<span class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-[11px] font-bold uppercase tracking-wider">Kerajinan</span>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md">312 Units</div>
<div class="w-24 h-1.5 bg-surface-container rounded-full mt-2 overflow-hidden">
<div class="h-full bg-primary-container w-[45%] rounded-full"></div>
</div>
</td>
<td class="px-lg py-4 font-label-md text-label-md text-on-surface">Rp 210.000/Unit</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed-variant">
<span class="w-1.5 h-1.5 rounded-full bg-on-secondary-fixed-variant mr-1.5"></span>
                                            Sustainable
                                        </span>
</td>
<td class="px-lg py-4">
<div class="flex justify-center gap-2">
<button class="p-2 text-on-surface-variant hover:text-primary-container transition-colors"><span class="material-symbols-outlined" data-icon="edit">edit</span></button>
<button class="p-2 text-on-surface-variant hover:text-error transition-colors"><span class="material-symbols-outlined" data-icon="delete">delete</span></button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="px-lg py-4 bg-surface flex items-center justify-between border-t border-outline-variant/20">
<div class="text-on-surface-variant font-label-md text-label-md">
                            Menampilkan <span class="font-bold text-primary">1 - 3</span> dari 124 produk
                        </div>
<div class="flex items-center gap-1">
<button class="p-2 rounded-lg hover:bg-surface-container transition-colors disabled:opacity-30" disabled="">
<span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-primary-container text-on-primary font-bold text-label-md">1</button>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container text-on-surface-variant font-bold text-label-md transition-colors">2</button>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container text-on-surface-variant font-bold text-label-md transition-colors">3</button>
<span class="px-2 text-on-surface-variant">...</span>
<button class="w-8 h-8 rounded-lg hover:bg-surface-container text-on-surface-variant font-bold text-label-md transition-colors">42</button>
<button class="p-2 rounded-lg hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
</div>
</main>
</div>
</body></html>