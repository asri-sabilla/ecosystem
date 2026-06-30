<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('bahan_baku')) {
            Schema::create('bahan_baku', function (Blueprint $table) {
                $table->increments('id_bahan');
                $table->string('nama', 100)->nullable();
                $table->integer('stok')->default(0);
                $table->decimal('harga_beli', 12, 2)->nullable();
            });
        }

        if (! Schema::hasTable('customer')) {
            Schema::create('customer', function (Blueprint $table) {
                $table->increments('id_customer');
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('no_hp', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('daily_metrics')) {
            Schema::create('daily_metrics', function (Blueprint $table) {
                $table->increments('id_metrics');
                $table->date('tanggal')->nullable();
                $table->decimal('total_sampah', 12, 2)->nullable();
                $table->decimal('total_organik', 12, 2)->nullable();
                $table->decimal('total_anorganik', 12, 2)->nullable();
                $table->decimal('total_produksi', 12, 2)->nullable();
                $table->decimal('total_penjualan', 12, 2)->nullable();
                $table->decimal('efisiensi_rata', 5, 2)->nullable();
            });
        }

        if (! Schema::hasTable('karyawan')) {
            Schema::create('karyawan', function (Blueprint $table) {
                $table->increments('id_karyawan');
                $table->string('nama', 100)->nullable();
                $table->string('jabatan', 50)->nullable();
                $table->string('no_hp', 20)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table) {
                $table->increments('id_kategori');
                $table->string('nama', 100)->nullable();
                $table->text('deskripsi')->nullable();
            });
        }

        if (! Schema::hasTable('supplier')) {
            Schema::create('supplier', function (Blueprint $table) {
                $table->increments('id_supplier');
                $table->string('nama', 100)->nullable();
                $table->text('alamat')->nullable();
                $table->string('no_hp', 20)->nullable();
                $table->string('email', 100)->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('produk')) {
            Schema::create('produk', function (Blueprint $table) {
                $table->increments('id_produk');
                $table->string('nama_produk', 100)->nullable();
                $table->unsignedInteger('id_kategori')->nullable();
                $table->decimal('harga', 12, 2)->nullable();
                $table->integer('stok')->default(0);
                $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('pembelian')) {
            Schema::create('pembelian', function (Blueprint $table) {
                $table->increments('id_pembelian');
                $table->unsignedInteger('id_supplier')->nullable();
                $table->date('tanggal')->nullable();
                $table->decimal('total', 12, 2)->nullable();
                $table->foreign('id_supplier')->references('id_supplier')->on('supplier')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('penjualan')) {
            Schema::create('penjualan', function (Blueprint $table) {
                $table->increments('id_penjualan');
                $table->unsignedInteger('id_customer')->nullable();
                $table->date('tanggal')->nullable();
                $table->decimal('total', 12, 2)->nullable();
                $table->foreign('id_customer')->references('id_customer')->on('customer')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('pengumpulan_sampah')) {
            Schema::create('pengumpulan_sampah', function (Blueprint $table) {
                $table->increments('id_pengumpulan');
                $table->unsignedInteger('id_karyawan')->nullable();
                $table->date('tanggal')->nullable();
                $table->string('sumber', 100)->nullable();
                $table->decimal('berat', 10, 2)->nullable();
                $table->string('status', 50)->nullable();
                $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('pemilahan')) {
            Schema::create('pemilahan', function (Blueprint $table) {
                $table->increments('id_pemilahan');
                $table->unsignedInteger('id_pengumpulan')->nullable();
                $table->string('jenis_sampah', 50)->nullable();
                $table->decimal('berat', 10, 2)->nullable();
                $table->foreign('id_pengumpulan')->references('id_pengumpulan')->on('pengumpulan_sampah')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('detail_pembelian')) {
            Schema::create('detail_pembelian', function (Blueprint $table) {
                $table->increments('id_detail');
                $table->unsignedInteger('id_pembelian')->nullable();
                $table->unsignedInteger('id_bahan')->nullable();
                $table->integer('qty')->nullable();
                $table->decimal('harga', 12, 2)->nullable();
                $table->decimal('subtotal', 12, 2)->nullable();
                $table->foreign('id_pembelian')->references('id_pembelian')->on('pembelian')->cascadeOnDelete();
                $table->foreign('id_bahan')->references('id_bahan')->on('bahan_baku')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('detail_penjualan')) {
            Schema::create('detail_penjualan', function (Blueprint $table) {
                $table->increments('id_detail');
                $table->unsignedInteger('id_penjualan')->nullable();
                $table->unsignedInteger('id_produk')->nullable();
                $table->integer('qty')->nullable();
                $table->decimal('harga', 12, 2)->nullable();
                $table->decimal('subtotal', 12, 2)->nullable();
                $table->foreign('id_penjualan')->references('id_penjualan')->on('penjualan')->cascadeOnDelete();
                $table->foreign('id_produk')->references('id_produk')->on('produk')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('produksi')) {
            Schema::create('produksi', function (Blueprint $table) {
                $table->increments('id_produksi');
                $table->unsignedInteger('id_pemilahan')->nullable();
                $table->unsignedInteger('id_produk')->nullable();
                $table->decimal('input', 10, 2)->nullable();
                $table->decimal('output', 10, 2)->nullable();
                $table->decimal('efisiensi', 5, 2)->nullable();
                $table->date('tanggal')->nullable();
                $table->foreign('id_pemilahan')->references('id_pemilahan')->on('pemilahan')->nullOnDelete();
                $table->foreign('id_produk')->references('id_produk')->on('produk')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('stok_produk_history')) {
            Schema::create('stok_produk_history', function (Blueprint $table) {
                $table->increments('id_history');
                $table->unsignedInteger('id_produk')->nullable();
                $table->integer('masuk')->nullable();
                $table->integer('keluar')->nullable();
                $table->integer('akhir')->nullable();
                $table->timestamp('tanggal')->useCurrent();
                $table->foreign('id_produk')->references('id_produk')->on('produk')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'stok_produk_history',
            'produksi',
            'detail_penjualan',
            'detail_pembelian',
            'pemilahan',
            'pengumpulan_sampah',
            'penjualan',
            'pembelian',
            'produk',
            'supplier',
            'kategori',
            'karyawan',
            'daily_metrics',
            'customer',
            'bahan_baku',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
