<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

use App\Models\Customer;
use App\Models\Karyawan;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pemilahan;
use App\Models\Penjualan;
use App\Models\PengumpulanSampah;
use App\Models\Product;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Throwable;

class AdminController extends Controller
{
    private ?bool $databaseReachable = null;

    public function dashboard(Request $request)
    {
        $selectedDate = $this->normalizeDateFilter($request->query('date'));

        return view('admin.dashboard', $this->adminData($selectedDate) + $this->dateFilterPayload($selectedDate) + [
            'totalProduk' => $this->safeCount(Produk::class),
            'totalCustomer' => $this->safeCount(Customer::class),
            'totalPenjualan' => $this->safeCount(Penjualan::class),
        ]);
    }
    public function produk()
    {
        return view('admin.manajemenProduk', [
            'products' => $this->isDatabaseReachable()
                ? Product::latest()->get()
                : collect(),
        ]);
    }

    public function storeProduk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:0'],
            'image_url' => ['required', 'url', 'max:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:80'],
        ]);

        Product::create($data);

        return redirect()->route('admin.produk')->with('success', 'Produk berhasil ditambahkan ke database.');
    }

    public function waste(Request $request)
    {
        $selectedDate = $this->normalizeDateFilter($request->query('date'));
        $pengumpulan = PengumpulanSampah::with(['karyawan', 'pemilahan'])
            ->when($selectedDate, fn ($query) => $query->whereDate('tanggal', $selectedDate))
            ->orderByDesc('tanggal')->orderByDesc('id_pengumpulan')->get();
        $pemilahan = Pemilahan::with(['pengumpulan.karyawan'])
            ->when($selectedDate, fn ($query) => $query->whereHas('pengumpulan', fn ($pengumpulanQuery) => $pengumpulanQuery->whereDate('tanggal', $selectedDate)))
            ->orderByDesc('id_pemilahan')->get();

        return view('admin.waste', [
            'pengumpulan' => $pengumpulan,
            'pemilahan' => $pemilahan,
            'karyawan' => Karyawan::orderBy('nama')->get(),
            'totalTerkumpul' => (float) $pengumpulan->sum('berat'),
            'totalTerpilah' => (float) $pemilahan->sum('berat'),
            'jenisSampah' => $pemilahan->groupBy('jenis_sampah')->map(fn ($items, $jenis) => (object) [
                'jenis' => $jenis ?: 'Belum ditentukan',
                'berat' => (float) $items->sum('berat'),
            ])->sortByDesc('berat')->values(),
        ] + $this->wasteAnalyticsData($selectedDate) + $this->dateFilterPayload($selectedDate));
    }
    public function karyawan()
    {
        return view('admin.karyawan', [
            'karyawan' => Karyawan::withCount('pengumpulanSampah')
                ->withSum('pengumpulanSampah', 'berat')->orderBy('nama')->get(),
        ]);
    }

    public function storeKaryawan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);
        Karyawan::create($data);

        return redirect()->route('admin.karyawan')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    public function updateKaryawan(Request $request, Karyawan $karyawan): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'max:20'],
        ]);
        $karyawan->update($data);

        return redirect()->route('admin.karyawan')->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroyKaryawan(Karyawan $karyawan): RedirectResponse
    {
        if ($karyawan->pengumpulanSampah()->exists()) {
            return redirect()->route('admin.karyawan')->withErrors([
                'karyawan' => 'Karyawan tidak dapat dihapus karena sudah memiliki riwayat pengumpulan.',
            ]);
        }
        $karyawan->delete();

        return redirect()->route('admin.karyawan')->with('success', 'Data karyawan berhasil dihapus.');
    }

    public function storePengumpulan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_karyawan' => ['required', 'integer', 'exists:karyawan,id_karyawan'],
            'tanggal' => ['required', 'date'],
            'sumber' => ['required', 'string', 'max:100'],
            'berat' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'status' => ['required', 'string', 'max:50'],
        ]);
        PengumpulanSampah::create($data);

        return redirect()->route('admin.waste')->with('success', 'Pengumpulan sampah berhasil dicatat.');
    }

    public function updatePengumpulan(Request $request, PengumpulanSampah $pengumpulan): RedirectResponse
    {
        $data = $request->validate([
            'id_karyawan' => ['required', 'integer', 'exists:karyawan,id_karyawan'],
            'tanggal' => ['required', 'date'],
            'sumber' => ['required', 'string', 'max:100'],
            'berat' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'status' => ['required', 'string', 'max:50'],
        ]);
        $terpilah = (float) $pengumpulan->pemilahan()->sum('berat');
        if ((float) $data['berat'] < $terpilah) {
            return redirect()->route('admin.waste')->withErrors([
                'pengumpulan' => 'Berat pengumpulan tidak boleh lebih kecil dari berat yang sudah dipilah.',
            ]);
        }
        $pengumpulan->update($data);

        return redirect()->route('admin.waste')->with('success', 'Data pengumpulan berhasil diperbarui.');
    }

    public function destroyPengumpulan(PengumpulanSampah $pengumpulan): RedirectResponse
    {
        $pengumpulan->pemilahan()->delete();
        $pengumpulan->delete();

        return redirect()->route('admin.waste')->with('success', 'Data pengumpulan beserta pemilahannya berhasil dihapus.');
    }

    public function storePemilahan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_pengumpulan' => ['required', 'integer', 'exists:pengumpulan_sampah,id_pengumpulan'],
            'jenis_sampah' => ['required', 'string', 'max:50'],
            'berat' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
        ]);
        $pengumpulan = PengumpulanSampah::withSum('pemilahan', 'berat')->findOrFail($data['id_pengumpulan']);
        $sisaBerat = (float) $pengumpulan->berat - (float) ($pengumpulan->pemilahan_sum_berat ?? 0);
        if ((float) $data['berat'] > $sisaBerat) {
            return redirect()->route('admin.waste')->withErrors([
                'pemilahan' => 'Berat pemilahan melebihi sisa berat pengumpulan ('.number_format(max(0, $sisaBerat), 2, ',', '.').' kg).',
            ])->withInput();
        }
        Pemilahan::create($data);
        $selesai = abs((float) $data['berat'] - $sisaBerat) < 0.001;
        $pengumpulan->update(['status' => $selesai ? 'Selesai Dipilah' : 'Dalam Pemilahan']);

        return redirect()->route('admin.waste')->with('success', 'Hasil pemilahan berhasil dicatat.');
    }

    public function destroyPemilahan(Pemilahan $pemilahan): RedirectResponse
    {
        $pengumpulan = $pemilahan->pengumpulan;
        $pemilahan->delete();
        if ($pengumpulan) {
            $masihTerpilah = (float) $pengumpulan->pemilahan()->sum('berat');
            $pengumpulan->update(['status' => $masihTerpilah > 0 ? 'Dalam Pemilahan' : 'Dikumpulkan']);
        }

        return redirect()->route('admin.waste')->with('success', 'Data pemilahan berhasil dihapus.');
    }

    public function order()
    {
        return view('admin.order', $this->adminData());
    }

    public function showOrder(Order $order)
    {
        return view('invoice', ['order' => $order->load('items'), 'autoPayment' => false]);
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Pembayaran Berhasil,Processing,Shipped,Completed'],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()->route('admin.order')->with('success', 'Status order berhasil diperbarui.');
    }

    public function laporan()
    {
        return view('admin.laporan');
    }

    public function analytic()
    {
        return view('admin.analytic', $this->adminData());
    }

    public function exportProdukExcel(): Response
    {
        $products = $this->isDatabaseReachable() ? Product::latest()->get() : collect();
        $rows = $products->map(fn (Product $product) => [$product->id, $product->name, $product->category, (int) $product->stock, (int) $product->price, $product->badge ?: '-', $product->description, optional($product->created_at)->format('Y-m-d H:i')])->all();

        return $this->spreadsheetResponse('produk-ecosystem-'.now()->format('Y-m-d-His').'.xls', 'Produk EcoSystem', ['ID', 'Nama Produk', 'Kategori', 'Stok', 'Harga', 'Badge', 'Deskripsi', 'Dibuat'], $rows);
    }

    public function exportProdukPdf(): Response
    {
        $products = $this->isDatabaseReachable() ? Product::latest()->get() : collect();
        $lines = ['RINGKASAN KATALOG PRODUK', 'Dibuat: '.now()->format('d M Y H:i'), 'Total produk: '.number_format($products->count(), 0, ',', '.'), ''];
        foreach ($products as $product) {
            $lines[] = sprintf('#%d | %s | %s | stok %d | %s', $product->id, $product->name, $product->category, $product->stock, $this->formatRupiah((int) $product->price));
        }
        if ($products->isEmpty()) {
            $lines[] = 'Belum ada produk di database.';
        }

        return $this->pdfResponse('produk-ecosystem-'.now()->format('Y-m-d-His').'.pdf', 'EcoSystem - Katalog Produk', $lines);
    }

    public function exportAnalyticsExcel(): Response
    {
        $data = $this->adminData();
        $rows = [
            ['RINGKASAN OPERASIONAL', '', '', ''],
            ['Total omzet', $data['totalRevenue'], '', ''],
            ['Omzet bulan ini', $data['monthlyRevenue'], '', ''],
            ['Total order', $data['totalOrders'], '', ''],
            ['Order menunggu', $data['pendingOrders'], '', ''],
            ['Produk terjual', $data['soldUnits'], '', ''],
            ['Customer unik', $data['uniqueCustomers'], '', ''],
            ['Produk stok rendah', $data['lowStockProducts'], '', ''],
            ['Tren revenue', $data['salesTrendPercent'] === null ? 'Belum cukup data' : $data['salesTrendPercent'].'%', '', ''],
            ['', '', '', ''], ['REKOMENDASI AI', '', '', ''],
        ];
        foreach ($data['aiInsights'] as $index => $insight) {
            $rows[] = ['Rekomendasi '.($index + 1), $insight, '', ''];
        }
        $rows[] = ['', '', '', ''];
        $rows[] = ['KINERJA KATEGORI', '', '', ''];
        $rows[] = ['Kategori', 'Unit Terjual', 'Revenue', 'Kontribusi'];
        $categoryTotal = max(1, (int) $data['categoryPerformance']->sum('revenue'));
        foreach ($data['categoryPerformance'] as $category) {
            $rows[] = [$category->category, (int) $category->units, (int) $category->revenue, round(((int) $category->revenue / $categoryTotal) * 100, 1).'%'];
        }
        $rows[] = ['', '', '', ''];
        $rows[] = ['PENJUALAN 7 HARI', '', '', ''];
        $rows[] = ['Tanggal', 'Order', 'Revenue', ''];
        foreach ($data['dailySales'] as $day) {
            $rows[] = [$day->date, (int) $day->orders, (int) $day->revenue, ''];
        }

        return $this->spreadsheetResponse('analytics-ecosystem-'.now()->format('Y-m-d-His').'.xls', 'Analytics EcoSystem', ['Metrik', 'Nilai', 'Nilai Tambahan', 'Catatan'], $rows);
    }

    public function generateAiReportPdf(): Response
    {
        $data = $this->adminData();
        $lines = [
            'LAPORAN OTOMATIS AI - OPERASIONAL ECOSYSTEM',
            'Dibuat otomatis dari database pada '.now()->format('d M Y H:i'), '', 'RINGKASAN EKSEKUTIF',
            'Total omzet: '.$this->formatRupiah($data['totalRevenue']),
            'Omzet bulan ini: '.$this->formatRupiah($data['monthlyRevenue']),
            'Total order: '.number_format($data['totalOrders'], 0, ',', '.'),
            'Order menunggu pembayaran: '.number_format($data['pendingOrders'], 0, ',', '.'),
            'Produk terjual: '.number_format($data['soldUnits'], 0, ',', '.').' unit',
            'Customer unik: '.number_format($data['uniqueCustomers'], 0, ',', '.'),
            'Produk stok rendah: '.number_format($data['lowStockProducts'], 0, ',', '.'),
            'Tren revenue: '.($data['salesTrendPercent'] === null ? 'Belum cukup data' : $data['salesTrendPercent'].'%'), '', 'REKOMENDASI AI DINAMIS',
        ];
        foreach ($data['aiInsights'] as $index => $insight) {
            $lines[] = ($index + 1).'. '.$insight;
        }
        $lines[] = '';
        $lines[] = 'KINERJA KATEGORI';
        foreach ($data['categoryPerformance'] as $category) {
            $lines[] = sprintf('%s: %s unit, revenue %s', $category->category, number_format((int) $category->units, 0, ',', '.'), $this->formatRupiah((int) $category->revenue));
        }
        if ($data['categoryPerformance']->isEmpty()) {
            $lines[] = 'Belum ada transaksi per kategori.';
        }
        $lines[] = '';
        $lines[] = 'TREN PENJUALAN 7 HARI';
        foreach ($data['dailySales'] as $day) {
            $lines[] = sprintf('%s: %d order, %s', $day->date, $day->orders, $this->formatRupiah((int) $day->revenue));
        }
        if ($data['dailySales']->isEmpty()) {
            $lines[] = 'Belum ada data penjualan tujuh hari terakhir.';
        }
        $lines[] = '';
        $lines[] = 'ORDER TERBARU';
        foreach ($data['recentOrders']->take(10) as $order) {
            $lines[] = sprintf('%s | %s | %s | %s', $order->invoice_number, $order->recipient_name, $this->formatRupiah((int) $order->total), $order->status);
        }

        return $this->pdfResponse('laporan-ai-ecosystem-'.now()->format('Y-m-d-His').'.pdf', 'EcoSystem - Laporan Otomatis AI', $lines);
    }

    public function report(Request $request)
    {
        $selectedDate = $this->normalizeDateFilter($request->query('date'));
        $data = $this->adminData($selectedDate);

        return view('admin.report', $data + $this->dateFilterPayload($selectedDate) + ['reportSections' => $this->buildReportSections($data)]);
    }

    public function exportReport(Request $request, string $type, string $format): Response
    {
        $sections = $this->buildReportSections($this->adminData($this->normalizeDateFilter($request->query('date'))));
        abort_unless(isset($sections[$type]) && in_array($format, ['excel', 'pdf'], true), 404);

        $section = $sections[$type];
        $filename = 'laporan-'.$type.'-ecosystem-'.now()->format('Y-m-d-His');
        if ($format === 'excel') {
            $rows = [[strtoupper($section['title']), $section['description'], '', '']];
            foreach ($section['metrics'] as $label => $value) {
                $rows[] = [$label, $value, '', ''];
            }
            $rows[] = ['', '', '', ''];
            $rows[] = $section['headers'];
            foreach ($section['rows'] as $row) {
                $rows[] = $row;
            }

            return $this->spreadsheetResponse($filename.'.xls', mb_substr($section['title'], 0, 31), ['Metrik', 'Nilai', 'Detail', 'Catatan'], $rows);
        }

        $lines = [strtoupper($section['title']), $section['description'], 'Dibuat: '.now()->format('d M Y H:i'), ''];
        foreach ($section['metrics'] as $label => $value) {
            $lines[] = $label.': '.$value;
        }
        $lines[] = '';
        $lines[] = implode(' | ', $section['headers']);
        foreach ($section['rows'] as $row) {
            $lines[] = implode(' | ', array_map(fn ($value) => (string) $value, $row));
        }
        if (empty($section['rows'])) {
            $lines[] = 'Belum ada data.';
        }

        return $this->pdfResponse($filename.'.pdf', 'EcoSystem - '.$section['title'], $lines);
    }

    public function importReport(Request $request): RedirectResponse
    {
        $request->validate([
            'report_file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
        ]);

        try {
            $rows = $this->readImportRows($request->file('report_file'));
            if (count($rows) === 0) {
                return back()->withErrors(['report_file' => 'File belum berisi data yang bisa dibaca.']);
            }

            $result = DB::transaction(fn () => $this->storeImportedWasteRows($rows));
        } catch (Throwable $exception) {
            return back()->withErrors(['report_file' => 'Import gagal. Pastikan format kolom sudah benar dan file tidak rusak.']);
        }

        $query = $result['last_date'] ? ['date' => $result['last_date']] : [];

        return redirect()->route('admin.report', $query)->with(
            'success',
            'Import berhasil: '.$result['collections'].' data pengumpulan dan '.$result['sortings'].' data pemilahan masuk ke dashboard.'
        );
    }
    public function metrics(Request $request): JsonResponse
    {
        $data = $this->adminData($this->normalizeDateFilter($request->query('date')));

        return response()->json([
            'totalRevenue' => $this->formatRupiah($data['totalRevenue']),
            'monthlyRevenue' => $this->formatRupiah($data['monthlyRevenue']),
            'totalOrders' => number_format($data['totalOrders'], 0, ',', '.'),
            'pendingOrders' => number_format($data['pendingOrders'], 0, ',', '.'),
            'soldUnits' => number_format($data['soldUnits'], 0, ',', '.'),
            'uniqueCustomers' => number_format($data['uniqueCustomers'], 0, ',', '.'),
            'aiInsights' => $data['aiInsights'],
            'latestOrderId' => $data['latestOrderId'],
            'recentOrders' => $data['recentOrders']->map(fn (Order $order) => [
                'invoice' => $order->invoice_number,
                'customer' => $order->recipient_name,
                'products' => $this->orderProducts($order),
                'total' => $this->formatRupiah((int) $order->total),
                'status' => $order->status,
                'payment' => trim($order->payment_method.' '.($order->payment_channel ? "({$order->payment_channel})" : '')),
                'date' => optional($order->created_at)->format('d M Y H:i'),
            ])->values(),
        ]);
    }

    private function safeCount(string $model): int
    {
        if (! $this->isDatabaseReachable()) {
            return 0;
        }

        try {
            return $model::count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function isDatabaseReachable(): bool
    {
        if ($this->databaseReachable !== null) {
            return $this->databaseReachable;
        }

        $host = config('database.connections.mysql.host', '127.0.0.1');
        $port = (int) config('database.connections.mysql.port', 3306);
        $connection = @fsockopen($host, $port, $errorCode, $errorMessage, 0.2);

        if ($connection) {
            fclose($connection);
        }

        return $this->databaseReachable = (bool) $connection;
    }

    private function adminData(?string $selectedDate = null): array
    {
        if (! $this->isDatabaseReachable()) {
            return $this->emptyAdminData();
        }

        try {
            $orderScope = fn ($query) => $selectedDate ? $query->whereDate('created_at', $selectedDate) : $query;
            $itemScope = fn ($query) => $selectedDate ? $query->whereHas('order', fn ($order) => $order->whereDate('created_at', $selectedDate)) : $query;

            $recentOrders = $orderScope(Order::with(['items', 'user']))->latest()->limit(8)->get();
            $categoryPerformance = $itemScope(OrderItem::query())
                ->selectRaw('COALESCE(variant, "Lainnya") as category, SUM(quantity) as units, SUM(subtotal) as revenue')
                ->groupBy('variant')
                ->orderByDesc('revenue')
                ->get();
            $topProduct = $itemScope(OrderItem::query())
                ->selectRaw('product_name, SUM(quantity) as units, SUM(subtotal) as revenue')
                ->groupBy('product_name')
                ->orderByDesc('units')
                ->first();
            $dailySales = $orderScope(Order::query())
                ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total) as revenue')
                ->groupBy('date')
                ->orderByDesc('date')
                ->limit(7)
                ->get()
                ->sortBy('date')
                ->values();
            $previousRevenue = (int) optional($dailySales->slice(-2, 1)->first())->revenue;
            $latestRevenue = (int) optional($dailySales->last())->revenue;
            $salesTrendPercent = $dailySales->count() >= 2 && $previousRevenue > 0
                ? round((($latestRevenue - $previousRevenue) / $previousRevenue) * 100, 1)
                : null;

            $data = [
                'totalRevenue' => (int) $orderScope(Order::query())->sum('total'),
                'monthlyRevenue' => (int) ($selectedDate
                    ? $orderScope(Order::query())->sum('total')
                    : Order::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total')), 
                'totalOrders' => $orderScope(Order::query())->count(),
                'pendingOrders' => $orderScope(Order::query())->where('status', 'like', '%Menunggu%')->count(),
                'soldUnits' => (int) $itemScope(OrderItem::query())->sum('quantity'),
                'uniqueCustomers' => $orderScope(Order::query())->distinct('user_id')->count('user_id'),
                'lowStockProducts' => Product::where('stock', '<=', 5)->count(),
                'recentOrders' => $recentOrders,
                'categoryPerformance' => $categoryPerformance,
                'topProduct' => $topProduct,
                'dailySales' => $dailySales,
                'salesTrendPercent' => $salesTrendPercent,
                'latestOrderId' => optional($recentOrders->first())->id,
                'selectedDate' => $selectedDate,
            ];

            $data = $data + $this->wasteAnalyticsData($selectedDate);

            return $data + ['aiInsights' => $this->buildAiInsights($data)];
        } catch (Throwable) {
            return $this->emptyAdminData();
        }
    }

    private function emptyAdminData(): array
    {
        return [
            'totalRevenue' => 0,
            'monthlyRevenue' => 0,
            'totalOrders' => 0,
            'pendingOrders' => 0,
            'soldUnits' => 0,
            'uniqueCustomers' => 0,
            'lowStockProducts' => 0,
            'recentOrders' => collect(),
            'categoryPerformance' => collect(),
            'topProduct' => null,
            'dailySales' => collect(),
            'salesTrendPercent' => null,
            'aiInsights' => [
                'Belum ada data transaksi. Tambahkan produk dan lakukan checkout user untuk mengaktifkan rekomendasi AI.',
                'Pantau stok produk setelah transaksi pertama masuk.',
                'Gunakan halaman Products untuk menambah katalog produk jual.',
            ],
            'latestOrderId' => null,
        ] + $this->emptyWasteData();
    }

    private function buildAiInsights(array $data): array
    {
        $insights = [];

        if ($data['lowStockProducts'] > 0) {
            $insights[] = "{$data['lowStockProducts']} produk stok rendah. Prioritaskan restock agar checkout user tidak gagal.";
        }

        if ($data['pendingOrders'] > 0) {
            $insights[] = "{$data['pendingOrders']} invoice menunggu pembayaran. Follow up customer untuk mempercepat omzet masuk.";
        }

        if ($data['salesTrendPercent'] !== null) {
            $trend = $data['salesTrendPercent'];
            if ($trend > 5) {
                $insights[] = "Revenue periode terbaru naik {$trend}%. Pertahankan produk dan kategori yang mendorong pertumbuhan ini.";
            } elseif ($trend < -5) {
                $insights[] = 'Revenue periode terbaru turun '.abs($trend).'%. Evaluasi produk, promosi, dan order yang belum dibayar.';
            } else {
                $insights[] = "Revenue relatif stabil ({$trend}%). Uji promosi kategori terlaris untuk mendorong pertumbuhan berikutnya.";
            }
        }
        if ($data['topProduct']) {
            $insights[] = "{$data['topProduct']->product_name} paling banyak dibeli. Jadikan produk ini fokus promosi dan stok.";
        }

        if ($data['monthlyRevenue'] > 0) {
            $insights[] = 'Omzet bulan ini '.$this->formatRupiah((int) $data['monthlyRevenue']).'. Pertahankan kategori dengan revenue tertinggi.';
        }

        if (($data['totalWasteCollected'] ?? 0) > 0) {
            $insights[] = 'Pemilahan sampah sudah mencapai '.number_format((float) ($data['sortingEfficiency'] ?? 0), 1, ',', '.').'%. Pantau sisa belum dipilah agar bahan baku produk turunan tetap stabil.';
        }

        if (($data['dominantWasteType'] ?? null) && ($data['dominantWasteWeight'] ?? 0) > 0) {
            $insights[] = 'Jenis sampah dominan: '.$data['dominantWasteType'].' ('.number_format((float) $data['dominantWasteWeight'], 2, ',', '.').' kg). Sesuaikan produksi turunan dari komposisi ini.';
        }

        return array_slice($insights ?: [
            'Data belum cukup untuk rekomendasi detail. AI akan aktif setelah order user masuk.',
            'Tambahkan produk dengan stok dan gambar lengkap agar marketplace siap dipakai.',
            'Arahkan user melakukan checkout untuk membangun tren analytics.',
        ], 0, 3);
    }


    private function wasteAnalyticsData(?string $selectedDate = null): array
    {
        if (! $this->isDatabaseReachable()) {
            return $this->emptyWasteData();
        }

        try {
            $pengumpulan = PengumpulanSampah::with(['karyawan', 'pemilahan'])
                ->when($selectedDate, fn ($query) => $query->whereDate('tanggal', $selectedDate))
                ->orderByDesc('tanggal')
                ->get();
            $pemilahan = Pemilahan::with('pengumpulan')
                ->when($selectedDate, fn ($query) => $query->whereHas('pengumpulan', fn ($pengumpulanQuery) => $pengumpulanQuery->whereDate('tanggal', $selectedDate)))
                ->get();
            $totalWasteCollected = (float) $pengumpulan->sum('berat');
            $totalWasteSorted = (float) $pemilahan->sum('berat');
            $wasteTypeSummary = $pemilahan
                ->groupBy(fn (Pemilahan $item) => $this->classifyWasteType((string) $item->jenis_sampah))
                ->map(fn ($items, $type) => (object) ['type' => $type, 'weight' => (float) $items->sum('berat')])
                ->sortByDesc('weight')
                ->values();

            $organicTotal = (float) optional($wasteTypeSummary->firstWhere('type', 'Organik'))->weight;
            $inorganicTotal = (float) optional($wasteTypeSummary->firstWhere('type', 'Anorganik'))->weight;
            $otherTotal = max(0, $totalWasteSorted - $organicTotal - $inorganicTotal);
            $dominant = $wasteTypeSummary->first();

            return [
                'totalWasteCollected' => $totalWasteCollected,
                'totalWasteSorted' => $totalWasteSorted,
                'unsortedWaste' => max(0, $totalWasteCollected - $totalWasteSorted),
                'sortingEfficiency' => $totalWasteCollected > 0 ? round(($totalWasteSorted / $totalWasteCollected) * 100, 1) : 0,
                'wasteTypeSummary' => $wasteTypeSummary,
                'processingOutputs' => collect([
                    (object) ['label' => 'Produk Organik Padat', 'source' => 'Organik', 'weight' => round($organicTotal * 0.6, 2), 'note' => '?60% dari sampah organik'],
                    (object) ['label' => 'Produk Organik Cair', 'source' => 'Organik', 'weight' => round($organicTotal * 0.4, 2), 'note' => '?40% dari sampah organik'],
                    (object) ['label' => 'Kerajinan Anorganik', 'source' => 'Anorganik', 'weight' => round($inorganicTotal, 2), 'note' => 'Dari sampah anorganik terpilah'],
                    (object) ['label' => 'Lainnya/Residu', 'source' => 'Lainnya', 'weight' => round($otherTotal, 2), 'note' => 'Perlu klasifikasi lanjutan'],
                ]),
                'wasteBySource' => $pengumpulan
                    ->groupBy('sumber')
                    ->map(fn ($items, $source) => (object) ['source' => $source ?: 'Tidak diketahui', 'weight' => (float) $items->sum('berat')])
                    ->sortByDesc('weight')
                    ->values(),
                'dailyWasteCollection' => $pengumpulan
                    ->groupBy(fn (PengumpulanSampah $item) => optional($item->tanggal)->format('Y-m-d') ?: '-')
                    ->map(fn ($items, $date) => (object) ['date' => $date, 'weight' => (float) $items->sum('berat')])
                    ->sortBy('date')
                    ->values(),
                'dominantWasteType' => $dominant->type ?? null,
                'dominantWasteWeight' => (float) ($dominant->weight ?? 0),
            ];
        } catch (Throwable) {
            return $this->emptyWasteData();
        }
    }

    private function emptyWasteData(): array
    {
        return [
            'totalWasteCollected' => 0,
            'totalWasteSorted' => 0,
            'unsortedWaste' => 0,
            'sortingEfficiency' => 0,
            'wasteTypeSummary' => collect(),
            'processingOutputs' => collect(),
            'wasteBySource' => collect(),
            'dailyWasteCollection' => collect(),
            'dominantWasteType' => null,
            'dominantWasteWeight' => 0,
        ];
    }

    private function classifyWasteType(string $type): string
    {
        $value = mb_strtolower($type);
        if (str_contains($value, 'anorganik') || str_contains($value, 'plastik') || str_contains($value, 'logam') || str_contains($value, 'kaca') || str_contains($value, 'kaleng') || str_contains($value, 'kertas') || str_contains($value, 'botol')) {
            return 'Anorganik';
        }
        if (str_contains($value, 'organik') || str_contains($value, 'daun') || str_contains($value, 'makanan') || str_contains($value, 'kompos')) {
            return 'Organik';
        }

        return 'Lainnya';
    }

    private function orderProducts(Order $order): string
    {
        return $order->items
            ->map(fn (OrderItem $item) => "{$item->product_name} x {$item->quantity}")
            ->implode(', ');
    }


    private function buildReportSections(array $data): array
    {
        $salesRows = $data['recentOrders']->map(fn (Order $order) => [
            $order->invoice_number,
            $order->recipient_name,
            $this->orderProducts($order),
            $this->formatRupiah((int) $order->total),
            $order->status,
            optional($order->created_at)->format('d M Y H:i'),
        ])->values()->all();

        $wasteRows = $data['wasteTypeSummary']->map(fn ($item) => [
            $item->type,
            number_format((float) $item->weight, 2, ',', '.').' kg',
            $data['totalWasteSorted'] > 0 ? number_format(((float) $item->weight / (float) $data['totalWasteSorted']) * 100, 1, ',', '.').'%' : '0%',
            $item->type === 'Organik' ? 'Produk padat & cair' : ($item->type === 'Anorganik' ? 'Kerajinan' : 'Klasifikasi lanjutan'),
        ])->values()->all();

        $productionRows = $data['processingOutputs']->map(fn ($item) => [
            $item->label,
            $item->source,
            number_format((float) $item->weight, 2, ',', '.').' kg',
            $item->note,
        ])->values()->all();

        $estimatedCost = (int) round($data['totalRevenue'] * 0.4);
        $estimatedProfit = max(0, (int) $data['totalRevenue'] - $estimatedCost);
        $profitRows = $data['categoryPerformance']->map(fn ($category) => [
            $category->category,
            number_format((int) $category->units, 0, ',', '.').' unit',
            $this->formatRupiah((int) $category->revenue),
            $this->formatRupiah((int) round(((int) $category->revenue) * 0.6)),
        ])->values()->all();

        return [
            'sales' => [
                'title' => 'Laporan Penjualan',
                'description' => 'Ringkasan transaksi, omzet, dan order terbaru dari checkout user.',
                'metrics' => [
                    'Total omzet' => $this->formatRupiah((int) $data['totalRevenue']),
                    'Omzet bulan ini' => $this->formatRupiah((int) $data['monthlyRevenue']),
                    'Total order' => number_format((int) $data['totalOrders'], 0, ',', '.'),
                    'Produk terjual' => number_format((int) $data['soldUnits'], 0, ',', '.').' unit',
                ],
                'headers' => ['Invoice', 'Customer', 'Produk', 'Total', 'Status', 'Tanggal'],
                'rows' => $salesRows,
            ],
            'waste' => [
                'title' => 'Laporan Pengolahan Sampah',
                'description' => 'Total pengumpulan, pemilahan, dan komposisi organik/anorganik.',
                'metrics' => [
                    'Total terkumpul' => number_format((float) $data['totalWasteCollected'], 2, ',', '.').' kg',
                    'Total terpilah' => number_format((float) $data['totalWasteSorted'], 2, ',', '.').' kg',
                    'Belum dipilah' => number_format((float) $data['unsortedWaste'], 2, ',', '.').' kg',
                    'Efisiensi pemilahan' => number_format((float) $data['sortingEfficiency'], 1, ',', '.').'%',
                ],
                'headers' => ['Jenis', 'Berat', 'Kontribusi', 'Output'],
                'rows' => $wasteRows,
            ],
            'production' => [
                'title' => 'Laporan Produksi',
                'description' => 'Estimasi output dari hasil pemilahan: organik padat/cair dan kerajinan anorganik.',
                'metrics' => [
                    'Produk turunan' => number_format($data['processingOutputs']->where('weight', '>', 0)->count(), 0, ',', '.'),
                    'Total bahan terolah' => number_format((float) $data['processingOutputs']->sum('weight'), 2, ',', '.').' kg',
                    'Sumber dominan' => $data['dominantWasteType'] ?: '-',
                    'Berat dominan' => number_format((float) $data['dominantWasteWeight'], 2, ',', '.').' kg',
                ],
                'headers' => ['Output', 'Sumber', 'Estimasi Berat', 'Catatan'],
                'rows' => $productionRows,
            ],
            'profit' => [
                'title' => 'Laporan Profit',
                'description' => 'Estimasi profit dari revenue penjualan dengan asumsi biaya operasional 40%.',
                'metrics' => [
                    'Total omzet' => $this->formatRupiah((int) $data['totalRevenue']),
                    'Estimasi biaya' => $this->formatRupiah($estimatedCost),
                    'Estimasi profit' => $this->formatRupiah($estimatedProfit),
                    'Margin estimasi' => $data['totalRevenue'] > 0 ? number_format(($estimatedProfit / (int) $data['totalRevenue']) * 100, 1, ',', '.').'%' : '0%',
                ],
                'headers' => ['Kategori', 'Unit', 'Revenue', 'Estimasi Profit'],
                'rows' => $profitRows,
            ],
        ];
    }

    private function normalizeDateFilter(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    private function dateFilterPayload(?string $selectedDate): array
    {
        return [
            'selectedDate' => $selectedDate,
            'dateFilterLabel' => $selectedDate
                ? Carbon::parse($selectedDate)->translatedFormat('d M Y')
                : 'Semua tanggal',
        ];
    }

    private function readImportRows($file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match ($extension) {
            'csv', 'txt' => $this->readCsvImportRows($file->getRealPath()),
            'xlsx' => $this->readXlsxImportRows($file->getRealPath()),
            default => [],
        };
    }

    private function readCsvImportRows(string $path): array
    {
        $sample = (string) file_get_contents($path, false, null, 0, 2048);
        $delimiter = substr_count($sample, ';') > substr_count($sample, ',') ? ';' : ',';
        $handle = fopen($path, 'r');
        if (! $handle) {
            return [];
        }

        $headers = array_map(fn ($header) => $this->normalizeImportHeader((string) $header), fgetcsv($handle, 0, $delimiter) ?: []);
        $rows = [];
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count(array_filter($data, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $index => $header) {
                if ($header !== '') {
                    $row[$header] = $data[$index] ?? null;
                }
            }
            $rows[] = $row;
        }
        fclose($handle);

        return $rows;
    }

    private function readXlsxImportRows(string $path): array
    {
        if (! class_exists(\ZipArchive::class)) {
            return [];
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false && preg_match_all('/<si[^>]*>(.*?)<\/si>/s', $sharedXml, $items)) {
            foreach ($items[1] as $item) {
                preg_match_all('/<t[^>]*>(.*?)<\/t>/s', $item, $texts);
                $sharedStrings[] = html_entity_decode(implode('', $texts[1] ?? []), ENT_QUOTES | ENT_XML1, 'UTF-8');
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            return [];
        }

        $xml = simplexml_load_string($sheetXml);
        if (! $xml || ! isset($xml->sheetData->row)) {
            return [];
        }

        $table = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $row = [];
            foreach ($rowNode->c as $cell) {
                $index = $this->columnIndexFromCell((string) $cell['r']);
                $type = (string) $cell['t'];
                $value = $type === 's'
                    ? ($sharedStrings[(int) $cell->v] ?? '')
                    : ($type === 'inlineStr' ? (string) $cell->is->t : (string) $cell->v);
                $row[$index] = $value;
            }
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) > 0) {
                $table[] = $row;
            }
        }

        if ($table === []) {
            return [];
        }

        $headerRow = array_shift($table);
        $headers = [];
        foreach ($headerRow as $index => $header) {
            $headers[$index] = $this->normalizeImportHeader((string) $header);
        }

        $rows = [];
        foreach ($table as $data) {
            $row = [];
            foreach ($headers as $index => $header) {
                if ($header !== '') {
                    $row[$header] = $data[$index] ?? null;
                }
            }
            $rows[] = $row;
        }

        return $rows;
    }

    private function storeImportedWasteRows(array $rows): array
    {
        $collections = 0;
        $sortings = 0;
        $lastDate = null;

        foreach ($rows as $row) {
            $date = $this->parseImportDate($this->pickImportValue($row, ['tanggal', 'tgl', 'date']));
            $source = trim((string) $this->pickImportValue($row, ['sumber', 'lokasi', 'source'], 'Import Report'));
            $collectedWeight = $this->parseImportNumber($this->pickImportValue($row, ['berat_pengumpulan', 'berat_terkumpul', 'total_berat', 'berat']));
            $sortedWeight = $this->parseImportNumber($this->pickImportValue($row, ['berat_pemilahan', 'berat_pilah', 'berat_sortir', 'berat_terpilah']));
            $wasteType = trim((string) $this->pickImportValue($row, ['jenis_sampah', 'jenis', 'kategori_sampah', 'type']));

            if (! $date || $source === '' || ($collectedWeight <= 0 && $sortedWeight <= 0)) {
                continue;
            }

            if ($collectedWeight <= 0) {
                $collectedWeight = $sortedWeight;
            }

            $employeeName = trim((string) $this->pickImportValue($row, ['nama_karyawan', 'karyawan', 'petugas', 'nama_petugas'], 'Petugas Import'));
            $employee = Karyawan::firstOrCreate(
                ['nama' => $employeeName ?: 'Petugas Import'],
                [
                    'jabatan' => trim((string) $this->pickImportValue($row, ['jabatan', 'role'], 'Petugas Pengumpulan')) ?: 'Petugas Pengumpulan',
                    'no_hp' => trim((string) $this->pickImportValue($row, ['no_hp', 'hp', 'telepon', 'phone'], '080000000000')) ?: '080000000000',
                ]
            );

            $collection = PengumpulanSampah::firstOrCreate(
                [
                    'id_karyawan' => $employee->id_karyawan,
                    'tanggal' => $date,
                    'sumber' => $source,
                ],
                [
                    'berat' => $collectedWeight,
                    'status' => trim((string) $this->pickImportValue($row, ['status'], 'Dikumpulkan')) ?: 'Dikumpulkan',
                ]
            );
            $collection->update(['berat' => max((float) $collection->berat, $collectedWeight)]);
            $collections++;
            $lastDate = $date;

            if ($sortedWeight > 0 && $wasteType !== '') {
                $alreadyExists = Pemilahan::where('id_pengumpulan', $collection->id_pengumpulan)
                    ->where('jenis_sampah', $wasteType)
                    ->where('berat', $sortedWeight)
                    ->exists();

                $remainingWeight = max(0, (float) $collection->berat - (float) $collection->pemilahan()->sum('berat'));
                if (! $alreadyExists && $remainingWeight > 0) {
                    Pemilahan::create([
                        'id_pengumpulan' => $collection->id_pengumpulan,
                        'jenis_sampah' => $wasteType,
                        'berat' => min($sortedWeight, $remainingWeight),
                    ]);
                    $sortings++;
                }
            }

            $totalSorted = (float) $collection->pemilahan()->sum('berat');
            $collection->update([
                'status' => $totalSorted <= 0
                    ? 'Dikumpulkan'
                    : ($totalSorted + 0.001 >= (float) $collection->berat ? 'Selesai Dipilah' : 'Dalam Pemilahan'),
            ]);
        }

        return ['collections' => $collections, 'sortings' => $sortings, 'last_date' => $lastDate];
    }

    private function pickImportValue(array $row, array $keys, mixed $default = null): mixed
    {
        foreach ($keys as $key) {
            $normalized = $this->normalizeImportHeader($key);
            if (array_key_exists($normalized, $row) && trim((string) $row[$normalized]) !== '') {
                return $row[$normalized];
            }
        }

        return $default;
    }

    private function normalizeImportHeader(string $header): string
    {
        $header = preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header;
        $header = mb_strtolower(trim($header));
        $header = preg_replace('/[^a-z0-9]+/i', '_', $header) ?? $header;

        return trim($header, '_');
    }

    private function parseImportDate(mixed $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if (is_numeric($value) && (float) $value > 30000) {
            return Carbon::create(1899, 12, 30)->addDays((int) $value)->format('Y-m-d');
        }

        try {
            return Carbon::parse(str_replace('/', '-', $value))->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    private function parseImportNumber(mixed $value): float
    {
        $value = trim((string) $value);
        if ($value === '') {
            return 0;
        }

        $value = preg_replace('/[^0-9,.-]/', '', $value) ?? $value;
        if (str_contains($value, ',') && ! str_contains($value, '.')) {
            $value = str_replace(',', '.', $value);
        } else {
            $value = str_replace(',', '', $value);
        }

        return max(0, (float) $value);
    }

    private function columnIndexFromCell(string $reference): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($reference)) ?: 'A';
        $index = 0;
        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return $index - 1;
    }
    private function spreadsheetResponse(string $filename, string $sheetName, array $headers, array $rows): Response
    {
        $escape = fn ($value) => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $cell = function ($value, string $style = '') use ($escape): string {
            $type = is_int($value) || is_float($value) ? 'Number' : 'String';
            $styleAttribute = $style ? ' ss:StyleID="'.$style.'"' : '';

            return '<Cell'.$styleAttribute.'><Data ss:Type="'.$type.'">'.$escape($value).'</Data></Cell>';
        };
        $headerXml = implode('', array_map(fn ($header) => $cell($header, 'Header'), $headers));
        $rowsXml = '';
        foreach ($rows as $row) {
            $isSection = isset($row[0]) && is_string($row[0]) && $row[0] !== '' && strtoupper($row[0]) === $row[0];
            $rowsXml .= '<Row>';
            foreach ($row as $value) {
                $rowsXml .= $cell($value, $isSection ? 'Section' : '');
            }
            $rowsXml .= '</Row>';
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?><?mso-application progid="Excel.Sheet"?>'
            .'<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            .'<Styles><Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11"/></Style>'
            .'<Style ss:ID="Header"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#1B4332" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#A5D0B9"/></Borders></Style>'
            .'<Style ss:ID="Section"><Font ss:Bold="1" ss:Color="#1B4332"/><Interior ss:Color="#CEE9D3" ss:Pattern="Solid"/></Style></Styles>'
            .'<Worksheet ss:Name="'.$escape(mb_substr($sheetName, 0, 31)).'"><Table><Column ss:Width="150"/><Column ss:Width="220"/><Column ss:Width="120"/><Column ss:Width="130"/>'
            .'<Row ss:Height="24">'.$headerXml.'</Row>'.$rowsXml
            .'</Table><WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel"><FreezePanes/><FrozenNoSplit/><SplitHorizontal>1</SplitHorizontal><TopRowBottomPane>1</TopRowBottomPane><ProtectObjects>False</ProtectObjects><ProtectScenarios>False</ProtectScenarios></WorksheetOptions></Worksheet></Workbook>';

        return response($xml, 200, ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="'.$filename.'"', 'Cache-Control' => 'no-store, no-cache']);
    }

    private function pdfResponse(string $filename, string $title, array $lines): Response
    {
        $wrappedLines = [];
        foreach ($lines as $line) {
            $parts = $line === '' ? [''] : explode("\n", wordwrap($line, 88, "\n", true));
            array_push($wrappedLines, ...$parts);
        }
        $pages = array_chunk($wrappedLines, 45) ?: [['Belum ada data.']];
        $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>', 2 => '', 3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>', 4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>'];
        $pageObjectIds = [];
        $nextObjectId = 5;
        foreach ($pages as $pageIndex => $pageLines) {
            $pageId = $nextObjectId++;
            $contentId = $nextObjectId++;
            $pageObjectIds[] = $pageId;
            $commands = ['BT', '/F2 15 Tf', '50 795 Td', '('.$this->escapePdfText($title).') Tj', '0 -24 Td', '/F1 10 Tf', '14 TL'];
            foreach ($pageLines as $line) {
                $commands[] = '('.$this->escapePdfText($line).') Tj';
                $commands[] = 'T*';
            }
            $commands[] = 'ET';
            $commands[] = 'BT /F1 8 Tf 50 28 Td (Halaman '.($pageIndex + 1).' dari '.count($pages).') Tj ET';
            $stream = implode("\n", $commands);
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents '.$contentId.' 0 R >>';
            $objects[$contentId] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream";
        }
        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', array_map(fn ($id) => $id.' 0 R', $pageObjectIds)).'] /Count '.count($pageObjectIds).' >>';
        ksort($objects);
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$object."\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($id = 1; $id <= count($objects); $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF";

        return response($pdf, 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="'.$filename.'"', 'Cache-Control' => 'no-store, no-cache']);
    }

    private function escapePdfText(string $text): string
    {
        $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text) ?: $text;

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', '', ' '], $encoded);
    }

    private function formatRupiah(int $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}






