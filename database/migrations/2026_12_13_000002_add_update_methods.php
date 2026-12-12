<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('ma_applications', 'method')) {
            Schema::table('ma_applications', function (Blueprint $table) {
                $table->string('method', 16)->default('json');
                $table->string('requirements')->default('Windows 10 versi 2004 atau lebih baru, atau Windows 11.');
                $table->mediumText('icon')->nullable();
            });
        }
        if (!Schema::hasColumn('ma_releases', 'sha512')) {
            Schema::table('ma_releases', function (Blueprint $table) {
                $table->string('sha512', 88)->nullable();
            });
        }
        if (!DB::table('ma_applications')->where('slug', 'pena-markdown')->exists()) {
            DB::table('ma_applications')->insert([
                'slug' => 'pena-markdown', 'method' => 'electron', 'name' => 'Pena Markdown',
                'description' => 'Baca dan sunting dokumen Markdown. Lihat pratinjau saat mengetik dan ekspor ke Word, PDF atau HTML.',
                'requirements' => 'Windows 11 x64.',
                'instructions' => 'Simpan dokumen Anda dan tutup Pena Markdown. Jalankan installer. Jika masih memakai versi 1.2.0 atau lebih lama, pasang versi baru ini satu kali untuk beralih ke pembaruan dari ihsanh.com.',
                'publisher_notice' => 'Installer ini belum ditandatangani. Periksa sumber dan SHA-256 sebelum memasang.',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Pertahankan data dan artefak rilis saat pemasangan ulang.
    }
};
