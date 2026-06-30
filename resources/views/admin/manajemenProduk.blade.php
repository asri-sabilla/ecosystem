<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Manajemen Produk | EcoSystem</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>html{font-size:14px}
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
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.dashboard') }}">
<span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Dashboard</span>
</a>
<a class="text-primary font-bold bg-secondary-container/30 border-r-4 border-primary flex items-center px-6 py-3" href="{{ route('admin.produk') }}">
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
<a class="text-on-surface-variant flex items-center px-6 py-3 transition-colors hover:bg-secondary-container/20 hover:text-primary" href="{{ route('admin.report') }}">
<span class="material-symbols-outlined mr-3" data-icon="description">description</span>
<span class="font-label-md text-label-md">Reports</span>
</a>
</nav>
<div class="px-6 mt-4 pt-4 border-t border-surface-container">
<a class="text-on-surface-variant flex items-center py-2 transition-colors hover:text-error" href="{{ route('logout') }}">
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
<input id="product-search" class="w-full bg-surface-container-low border-none rounded-xl py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary-container font-body-md text-body-md" placeholder="Cari SKU atau nama produk..." type="text"/>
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
<a href="{{ route('admin.produk.export.excel') }}" class="flex items-center gap-2 px-4 py-2 bg-surface-container-highest text-on-surface border border-outline-variant rounded-xl font-label-md text-label-md hover:bg-surface-container transition-colors shadow-sm"><span class="material-symbols-outlined text-[20px]" data-icon="description">description</span>Export Excel</a>
<a href="{{ route('admin.produk.export.pdf') }}" class="flex items-center gap-2 px-4 py-2 bg-surface-container-highest text-on-surface border border-outline-variant rounded-xl font-label-md text-label-md hover:bg-surface-container transition-colors shadow-sm"><span class="material-symbols-outlined text-[20px]" data-icon="picture_as_pdf">picture_as_pdf</span>Export PDF</a>
<button type="button" id="open-product-modal" class="flex items-center gap-2 px-4 py-2 bg-primary-container text-on-primary rounded-xl font-label-md text-label-md shadow-lg shadow-primary-container/20">
<span class="material-symbols-outlined text-[20px]" data-icon="add">add</span>
                            Tambah Produk
                        </button>
</div>
</div>
@if(session('success'))
<div class="mb-lg rounded-xl bg-secondary-container/60 p-md text-primary font-label-md">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="mb-lg rounded-xl bg-error-container p-md text-error font-label-md">{{ $errors->first() }}</div>
@endif
<div id="product-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/40 px-4 py-8 backdrop-blur-sm">
<div class="w-full max-w-5xl rounded-xl bg-surface-container-lowest shadow-2xl border border-outline-variant/30 max-h-[92vh] overflow-y-auto">
<form id="add-product-form" method="POST" action="{{ route('admin.produk.store') }}" class="p-lg grid gap-md">
@csrf
<div class="flex items-start justify-between gap-4 border-b border-outline-variant/20 pb-md">
<div>
<h3 class="font-headline-md text-headline-md text-primary">Tambah Produk</h3>
<p class="text-on-surface-variant text-body-md">Produk baru langsung masuk database dan tampil di marketplace user.</p>
</div>
<button type="button" id="close-product-modal" class="p-2 rounded-lg hover:bg-surface-container-high text-on-surface-variant"><span class="material-symbols-outlined">close</span></button>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-md">
<input name="name" value="{{ old('name') }}" class="bg-surface border-outline-variant rounded-lg" placeholder="Nama produk" required>
<select name="category" class="bg-surface border-outline-variant rounded-lg" required>
<option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih kategori</option>
<option value="Pupuk Padat" {{ old('category') === 'Pupuk Padat' ? 'selected' : '' }}>Padat</option>
<option value="Pupuk Cair" {{ old('category') === 'Pupuk Cair' ? 'selected' : '' }}>Cair</option>
<option value="Kerajinan" {{ old('category') === 'Kerajinan' ? 'selected' : '' }}>Kerajinan</option>
</select>
<input name="price" value="{{ old('price') }}" type="number" min="0" class="bg-surface border-outline-variant rounded-lg" placeholder="Harga" required>
<input name="stock" value="{{ old('stock') }}" type="number" min="0" class="bg-surface border-outline-variant rounded-lg" placeholder="Stok" required>
<input name="badge" value="{{ old('badge') }}" class="bg-surface border-outline-variant rounded-lg" placeholder="Badge opsional">
<input name="image_url" value="{{ old('image_url') }}" type="url" class="bg-surface border-outline-variant rounded-lg xl:col-span-3" placeholder="URL gambar produk" required>
<textarea name="description" class="bg-surface border-outline-variant rounded-lg md:col-span-2 xl:col-span-4" rows="4" placeholder="Deskripsi produk" required>{{ old('description') }}</textarea>
</div>
<div class="flex justify-end gap-sm pt-sm">
<button type="button" id="cancel-product-modal" class="px-4 py-2 rounded-xl border border-outline-variant text-on-surface hover:bg-surface-container-high">Batal</button>
<button class="flex items-center gap-2 px-4 py-2 bg-primary-container text-on-primary rounded-xl font-label-md text-label-md shadow-lg shadow-primary-container/20"><span class="material-symbols-outlined text-[20px]">save</span>Simpan Produk</button>
</div>
</form>
</div>
</div>`r`n<!-- Toolbar & Filter -->
<div class="bg-surface-container-lowest p-md rounded-xl shadow-[0px_4px_20px_rgba(27,67,50,0.06)] mb-lg flex flex-wrap items-center gap-4 border border-outline-variant/30">
<div class="flex items-center gap-2 bg-surface p-1 rounded-lg border border-outline-variant/50">
<button type="button" data-category-filter="semua" class="category-filter px-4 py-1.5 rounded-md font-label-md text-label-md bg-secondary-container/50 text-primary-container font-bold">Semua</button>
<button type="button" data-category-filter="padat" class="category-filter px-4 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors">Padat</button>
<button type="button" data-category-filter="cair" class="category-filter px-4 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors">Cair</button>
<button type="button" data-category-filter="kerajinan" class="category-filter px-4 py-1.5 rounded-md font-label-md text-label-md text-on-surface-variant hover:bg-surface-container transition-colors">Kerajinan</button>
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
@forelse ($products as $product)
<tr class="product-row hover:bg-secondary-container/5 transition-colors" data-category="{{ strtolower($product->category) }}" data-search="{{ strtolower($product->name . ' PRD-' . str_pad($product->id, 4, '0', STR_PAD_LEFT)) }}">
<td class="px-lg py-4">
<img class="w-12 h-12 rounded-lg object-cover border border-outline-variant/30" src="{{ $product->image_url }}" alt="{{ $product->name }}">
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md text-primary">{{ $product->name }}</div>
<div class="text-[11px] text-on-surface-variant">{{ \Illuminate\Support\Str::limit($product->description, 54) }}</div>
</td>
<td class="px-lg py-4 font-body-md text-body-md text-on-surface">PRD-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</td>
<td class="px-lg py-4">
<span class="px-3 py-1 bg-surface-container text-on-surface-variant rounded-full text-[11px] font-bold uppercase tracking-wider">{{ $product->category }}</span>
</td>
<td class="px-lg py-4">
<div class="font-label-md text-label-md {{ $product->stock <= 5 ? 'text-error' : '' }}">{{ number_format($product->stock, 0, ',', '.') }} Unit</div>
<div class="w-24 h-1.5 bg-surface-container rounded-full mt-2 overflow-hidden">
<div class="h-full {{ $product->stock <= 5 ? 'bg-error' : 'bg-primary-container' }} rounded-full" style="width: {{ min(100, max(5, $product->stock)) }}%"></div>
</div>
@if($product->stock <= 5)
<div class="text-[10px] text-error mt-1 font-bold">LOW STOCK</div>
@endif
</td>
<td class="px-lg py-4 font-label-md text-label-md text-on-surface">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
<td class="px-lg py-4">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm {{ $product->stock > 0 ? 'bg-secondary-fixed text-on-secondary-fixed-variant' : 'bg-error-container text-error' }}">
<span class="w-1.5 h-1.5 rounded-full {{ $product->stock > 0 ? 'bg-on-secondary-fixed-variant' : 'bg-error' }} mr-1.5"></span>
{{ $product->stock > 0 ? ($product->badge ?: 'Available') : 'Out of Stock' }}
</span>
</td>
<td class="px-lg py-4">
<div class="flex justify-center gap-2">
<a href="{{ route('shop.index', ['search' => $product->name]) }}" class="p-2 text-on-surface-variant hover:text-primary-container transition-colors"><span class="material-symbols-outlined" data-icon="visibility">visibility</span></a>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="8" class="px-lg py-10 text-center text-on-surface-variant">Belum ada produk di database. Tambahkan produk baru dari form di atas.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="px-lg py-4 bg-surface flex items-center justify-between border-t border-outline-variant/20">
<div class="text-on-surface-variant font-label-md text-label-md">
                            Menampilkan <span class="font-bold text-primary">{{ number_format($products->count(), 0, ',', '.') }}</span> produk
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

        const productModal = document.getElementById('product-modal');
        const openProductModal = () => {
            productModal?.classList.remove('hidden');
            productModal?.classList.add('flex');
        };
        const closeProductModal = () => {
            productModal?.classList.add('hidden');
            productModal?.classList.remove('flex');
        };

        document.getElementById('open-product-modal')?.addEventListener('click', openProductModal);
        document.getElementById('close-product-modal')?.addEventListener('click', closeProductModal);
        document.getElementById('cancel-product-modal')?.addEventListener('click', closeProductModal);
        productModal?.addEventListener('click', (event) => {
            if (event.target === productModal) closeProductModal();
        });

        @if($errors->any())
        openProductModal();
        @endif

        const productRows = Array.from(document.querySelectorAll('.product-row'));
        const productSearch = document.getElementById('product-search');
        let activeCategory = 'semua';
        const applyProductFilters = () => {
            const keyword = (productSearch?.value || '').trim().toLowerCase();
            productRows.forEach((row) => {
                const rowCategory = row.dataset.category || '';
                const rowSearch = row.dataset.search || '';
                const categoryMatch = activeCategory === 'semua' || rowCategory.includes(activeCategory);
                const searchMatch = !keyword || rowSearch.includes(keyword);
                row.classList.toggle('hidden', !(categoryMatch && searchMatch));
            });
        };

        document.querySelectorAll('.category-filter').forEach((button) => {
            button.addEventListener('click', () => {
                activeCategory = button.dataset.categoryFilter || 'semua';
                document.querySelectorAll('.category-filter').forEach((item) => {
                    item.classList.remove('bg-secondary-container/50', 'text-primary-container', 'font-bold');
                    item.classList.add('text-on-surface-variant');
                });
                button.classList.add('bg-secondary-container/50', 'text-primary-container', 'font-bold');
                button.classList.remove('text-on-surface-variant');
                applyProductFilters();
            });
        });
        productSearch?.addEventListener('input', applyProductFilters);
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
