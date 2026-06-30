<!DOCTYPE html>
<html class="light" lang="id"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Reports | EcoSystem</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>html{font-size:14px}body{font-family:Inter,sans-serif;background:#f9f9f9}.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400}.report-tab.active{background:#012d1d;color:white;box-shadow:0 8px 20px rgba(1,45,29,.14)}.report-panel{display:none}.report-panel.active{display:block}</style>
</head>
<body class="flex min-h-screen text-[#1a1c1c]">
<aside class="hidden h-screen w-64 shrink-0 flex-col bg-white shadow-[0px_4px_20px_rgba(27,67,50,0.06)] md:flex sticky top-0">
<div class="flex h-full flex-col py-6"><div class="mb-8 flex items-center gap-3 px-6"><div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#012d1d]"><span class="material-symbols-outlined text-white">recycling</span></div><div><h1 class="text-2xl font-bold text-[#012d1d]">EcoSystem</h1><p class="text-[10px] uppercase tracking-wider text-slate-500">Admin Panel</p></div></div>
<nav class="flex-1 space-y-1">
@foreach ([['admin.dashboard','dashboard','Dashboard'],['admin.produk','inventory_2','Products'],['admin.order','shopping_cart','Orders'],['admin.karyawan','badge','Karyawan'],['admin.waste','recycling','Waste Management'],['admin.analytics','analytics','Analytics'],['admin.report','description','Reports']] as $item)
<a href="{{ route($item[0]) }}" class="flex items-center px-6 py-3 {{ $item[0] === 'admin.report' ? 'border-r-4 border-[#012d1d] bg-emerald-100 font-bold text-[#012d1d]' : 'text-slate-600 hover:bg-emerald-50 hover:text-[#012d1d]' }}"><span class="material-symbols-outlined mr-3">{{ $item[1] }}</span>{{ $item[2] }}</a>
@endforeach
</nav><div class="px-6"><a class="flex items-center py-3 text-slate-500 hover:text-red-600" href="{{ route('logout') }}"><span class="material-symbols-outlined mr-3">logout</span>Logout</a></div></div>
</aside>
<main class="flex-1 min-w-0">
<header class="sticky top-0 z-40 bg-white shadow-[0px_4px_20px_rgba(27,67,50,0.06)]"><div class="mx-auto flex max-w-[1440px] items-center justify-between px-6 py-4"><div><p class="text-sm text-slate-500">Export Center</p><h2 class="text-xl font-bold text-[#012d1d]">Reports & Analytics</h2></div><a href="{{ route('admin.analytics') }}" class="rounded-xl bg-[#012d1d] px-4 py-2 text-sm font-semibold text-white">Lihat Analytics</a></div></header>
<div class="mx-auto max-w-[1440px] space-y-6 p-5">
@if(session('success'))
<div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
@endif
@if($errors->any())
<div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700"><strong>Import belum berhasil.</strong><ul class="mt-2 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<section class="grid gap-4 lg:grid-cols-[1.2fr_.8fr]">
<div class="rounded-2xl border bg-white p-5 shadow-sm"><div class="flex items-start justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-widest text-emerald-700">Create Report</p><h2 class="mt-1 text-xl font-bold text-[#012d1d]">Upload CSV / Excel Waste Management</h2><p class="mt-2 text-sm text-slate-600">File akan otomatis menambah data karyawan, pengumpulan sampah, dan pemilahan. Setelah import, angka di Dashboard, Waste, Analytics, dan Reports ikut berubah.</p></div><span class="material-symbols-outlined rounded-xl bg-emerald-100 p-3 text-[#012d1d]">upload_file</span></div><form method="POST" action="{{ route('admin.report.import') }}" enctype="multipart/form-data" class="mt-5 flex flex-col gap-3 sm:flex-row">@csrf<input type="file" name="report_file" accept=".csv,.txt,.xlsx" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm"><button class="rounded-xl bg-[#012d1d] px-5 py-2.5 text-sm font-bold text-white hover:opacity-90">Import Data</button></form></div>
<div class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-widest text-slate-500">Kolom yang dikenali</p><div class="mt-3 flex flex-wrap gap-2 text-xs">@foreach(['tanggal','petugas/karyawan','jabatan','no_hp','sumber','berat','jenis_sampah','berat_pemilahan','status'] as $column)<span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $column }}</span>@endforeach</div><p class="mt-4 text-xs leading-5 text-slate-500">Contoh: satu baris bisa berisi pengumpulan saja, atau pengumpulan + jenis sampah + berat pemilahan. Jika petugas belum ada, sistem membuat karyawan baru otomatis.</p></div>
</section>
<form action="{{ route('admin.report') }}" method="GET" class="flex flex-col gap-3 rounded-2xl border bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-widest text-slate-500">Filter tanggal laporan</p><p class="mt-1 text-sm font-semibold text-[#012d1d]">Data aktif: {{ $dateFilterLabel }}</p></div><div class="flex gap-2"><input type="date" name="date" value="{{ $selectedDate }}" class="rounded-xl border-slate-200 text-sm"><button class="rounded-xl bg-emerald-100 px-4 py-2 text-sm font-bold text-[#012d1d]">Tampilkan</button>@if($selectedDate)<a href="{{ route('admin.report') }}" class="rounded-xl border px-4 py-2 text-sm font-bold text-slate-600">Reset</a>@endif</div></form>
<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between"><div><h1 class="text-2xl font-bold text-[#012d1d]">Laporan Terintegrasi</h1><p class="mt-1 max-w-3xl text-slate-600">Empat laporan ini mengambil data yang sama dengan Dashboard, Waste, dan Analytics. Semua bisa diexport ke Excel atau PDF.</p></div><div class="flex flex-wrap gap-2 rounded-2xl border bg-white p-2 shadow-sm">@foreach($reportSections as $key => $section)<button type="button" data-report-tab="{{ $key }}" class="report-tab rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 first:active">{{ $section['title'] }}</button>@endforeach</div></div>
<div class="grid gap-4 md:grid-cols-4">
<div class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs uppercase tracking-widest text-slate-500">Omzet</p><h3 class="mt-2 text-2xl font-bold text-[#012d1d]">Rp {{ number_format($totalRevenue,0,',','.') }}</h3></div>
<div class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs uppercase tracking-widest text-slate-500">Sampah Terpilah</p><h3 class="mt-2 text-2xl font-bold text-[#012d1d]">{{ number_format($totalWasteSorted,2,',','.') }} kg</h3></div>
<div class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs uppercase tracking-widest text-slate-500">Output Produk</p><h3 class="mt-2 text-2xl font-bold text-[#012d1d]">{{ $processingOutputs->where('weight','>',0)->count() }}</h3></div>
<div class="rounded-2xl border bg-white p-5 shadow-sm"><p class="text-xs uppercase tracking-widest text-slate-500">Efisiensi Pemilahan</p><h3 class="mt-2 text-2xl font-bold text-[#012d1d]">{{ number_format($sortingEfficiency,1,',','.') }}%</h3></div>
</div>
@php($dateQuery = $selectedDate ? ['date' => $selectedDate] : [])
@foreach($reportSections as $key => $section)
<section data-report-panel="{{ $key }}" class="report-panel rounded-2xl border bg-white shadow-sm first:active">
<div class="flex flex-col gap-4 border-b p-5 lg:flex-row lg:items-center lg:justify-between"><div><h2 class="text-2xl font-bold text-[#012d1d]">{{ $section['title'] }}</h2><p class="mt-1 text-slate-600">{{ $section['description'] }}</p></div><div class="flex gap-2"><a href="{{ route('admin.report.export', array_merge([$key, 'excel'], $dateQuery)) }}" class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-semibold text-[#012d1d] hover:bg-emerald-50"><span class="material-symbols-outlined text-[18px]">download</span>Excel</a><a href="{{ route('admin.report.export', array_merge([$key, 'pdf'], $dateQuery)) }}" class="inline-flex items-center gap-2 rounded-xl bg-[#012d1d] px-4 py-2 text-sm font-semibold text-white"><span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>PDF</a></div></div>
<div class="grid gap-4 p-5 md:grid-cols-4">@foreach($section['metrics'] as $label => $value)<div class="rounded-2xl bg-slate-50 p-4"><p class="text-xs uppercase tracking-widest text-slate-500">{{ $label }}</p><p class="mt-2 text-lg font-bold text-[#012d1d]">{{ $value }}</p></div>@endforeach</div>
<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500"><tr>@foreach($section['headers'] as $header)<th class="px-5 py-4">{{ $header }}</th>@endforeach</tr></thead><tbody class="divide-y">@forelse($section['rows'] as $row)<tr class="hover:bg-slate-50">@foreach($row as $cell)<td class="px-5 py-4">{{ $cell }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($section['headers']) }}" class="px-5 py-10 text-center text-slate-500">Belum ada data untuk laporan ini.</td></tr>@endforelse</tbody></table></div>
</section>
@endforeach
</div>
</main>
<script>document.addEventListener('DOMContentLoaded',()=>{const tabs=[...document.querySelectorAll('[data-report-tab]')];const panels=[...document.querySelectorAll('[data-report-panel]')];const show=(key)=>{tabs.forEach(t=>t.classList.toggle('active',t.dataset.reportTab===key));panels.forEach(p=>p.classList.toggle('active',p.dataset.reportPanel===key));};tabs.forEach(t=>t.addEventListener('click',()=>show(t.dataset.reportTab)));show(tabs[0]?.dataset.reportTab||'sales');});</script>
</body></html>


