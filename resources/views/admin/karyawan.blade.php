<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manajemen Karyawan | EcoSystem</title>
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">
<style>html{font-size:14px}body{font-family:Inter,sans-serif}.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400}</style>
</head>
<body class="bg-slate-50 text-slate-900">
<div class="flex min-h-screen">
<aside class="hidden w-64 shrink-0 border-r bg-white md:flex md:flex-col">
<div class="flex items-center gap-3 px-6 py-7"><span class="material-symbols-outlined rounded-xl bg-emerald-950 p-2 text-white">recycling</span><div><h1 class="text-xl font-bold text-emerald-950">EcoSystem</h1><p class="text-[10px] uppercase tracking-widest text-slate-500">Admin Panel</p></div></div>
<nav class="space-y-1 px-3">
@foreach ([['admin.dashboard','dashboard','Dashboard'],['admin.produk','inventory_2','Products'],['admin.order','shopping_cart','Orders'],['admin.karyawan','badge','Karyawan'],['admin.waste','recycling','Waste Management'],['admin.analytics','analytics','Analytics'],['admin.report','description','Reports']] as $item)
<a href="{{ route($item[0]) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 {{ $item[0] === 'admin.karyawan' ? 'bg-emerald-100 font-semibold text-emerald-950' : 'text-slate-600 hover:bg-slate-100' }}"><span class="material-symbols-outlined">{{ $item[1] }}</span>{{ $item[2] }}</a>
@endforeach
</nav>
</aside>
<main class="min-w-0 flex-1">
<header class="border-b bg-white px-6 py-4"><div class="mx-auto flex max-w-7xl items-center justify-between"><div><p class="text-sm text-slate-500">Administrasi Operasional</p><h2 class="font-semibold text-emerald-950">Data Karyawan</h2></div><a href="{{ route('admin.waste') }}" class="rounded-xl bg-emerald-950 px-4 py-2 text-sm font-semibold text-white">Buka Waste Management</a></div></header>
<div class="mx-auto max-w-7xl space-y-6 p-6">
<div><h1 class="text-3xl font-bold text-emerald-950">Manajemen Karyawan</h1><p class="mt-1 text-slate-600">Kelola petugas yang bertanggung jawab atas pengumpulan dan pemilahan sampah.</p></div>
@if(session('success'))<div class="rounded-xl bg-emerald-100 p-4 text-emerald-900">{{ session('success') }}</div>@endif
@if($errors->any())<div class="rounded-xl bg-red-100 p-4 text-red-800">{{ $errors->first() }}</div>@endif
<section class="rounded-2xl border bg-white p-6 shadow-sm">
<h2 class="mb-4 text-lg font-semibold text-emerald-950">Tambah Karyawan</h2>
<form method="POST" action="{{ route('admin.karyawan.store') }}" class="grid gap-4 md:grid-cols-4">@csrf
<label class="text-sm font-medium">Nama<input name="nama" value="{{ old('nama') }}" maxlength="100" required class="mt-1 w-full rounded-xl border-slate-300" placeholder="Nama lengkap"></label>
<label class="text-sm font-medium">Jabatan<input name="jabatan" value="{{ old('jabatan') }}" maxlength="50" required class="mt-1 w-full rounded-xl border-slate-300" placeholder="Petugas Pengumpulan"></label>
<label class="text-sm font-medium">Nomor HP<input name="no_hp" value="{{ old('no_hp') }}" maxlength="20" required class="mt-1 w-full rounded-xl border-slate-300" placeholder="08xxxxxxxxxx"></label>
<div class="flex items-end"><button class="w-full rounded-xl bg-emerald-950 px-4 py-2.5 font-semibold text-white">Simpan Karyawan</button></div>
</form>
</section>
<section class="overflow-hidden rounded-2xl border bg-white shadow-sm">
<div class="flex items-center justify-between border-b p-6"><div><h2 class="text-lg font-semibold text-emerald-950">Daftar Karyawan</h2><p class="text-sm text-slate-500">{{ $karyawan->count() }} karyawan di database</p></div></div>
<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-6 py-4">Karyawan</th><th class="px-6 py-4">Jabatan</th><th class="px-6 py-4">Kontak</th><th class="px-6 py-4">Pengumpulan</th><th class="px-6 py-4">Total Berat</th><th class="px-6 py-4 text-right">Aksi</th></tr></thead>
<tbody class="divide-y">
@forelse($karyawan as $pegawai)
<tr class="align-top hover:bg-slate-50"><td class="px-6 py-4"><p class="font-semibold">{{ $pegawai->nama }}</p><p class="text-xs text-slate-500">ID #{{ $pegawai->id_karyawan }} · {{ optional($pegawai->created_at)->format('d M Y') ?? '-' }}</p></td><td class="px-6 py-4">{{ $pegawai->jabatan ?: '-' }}</td><td class="px-6 py-4">{{ $pegawai->no_hp ?: '-' }}</td><td class="px-6 py-4">{{ $pegawai->pengumpulan_sampah_count }} aktivitas</td><td class="px-6 py-4 font-semibold">{{ number_format((float) ($pegawai->pengumpulan_sampah_sum_berat ?? 0), 2, ',', '.') }} kg</td><td class="px-6 py-4"><div class="flex justify-end gap-2"><button type="button" onclick="document.getElementById('edit-{{ $pegawai->id_karyawan }}').classList.toggle('hidden')" class="rounded-lg border px-3 py-2 text-emerald-800">Edit</button><form method="POST" action="{{ route('admin.karyawan.destroy',$pegawai) }}" onsubmit="return confirm('Hapus karyawan ini?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 text-red-700">Hapus</button></form></div></td></tr>
<tr id="edit-{{ $pegawai->id_karyawan }}" class="hidden bg-emerald-50/60"><td colspan="6" class="px-6 py-4"><form method="POST" action="{{ route('admin.karyawan.update',$pegawai) }}" class="grid gap-3 md:grid-cols-4">@csrf @method('PUT')<input name="nama" value="{{ $pegawai->nama }}" required class="rounded-xl border-slate-300"><input name="jabatan" value="{{ $pegawai->jabatan }}" required class="rounded-xl border-slate-300"><input name="no_hp" value="{{ $pegawai->no_hp }}" required class="rounded-xl border-slate-300"><button class="rounded-xl bg-emerald-950 px-4 py-2 font-semibold text-white">Simpan Perubahan</button></form></td></tr>
@empty<tr><td colspan="6" class="px-6 py-16 text-center"><span class="material-symbols-outlined text-5xl text-slate-300">group_off</span><p class="mt-3 font-semibold">Belum ada karyawan</p><p class="text-slate-500">Tambahkan petugas pertama untuk mulai mencatat pengumpulan.</p></td></tr>@endforelse
</tbody></table></div>
</section>
</div></main></div>
</body></html>
