<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('ma_applications')) {
            Schema::create('ma_applications', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 80)->unique();
                $table->string('name', 120);
                $table->text('description');
                $table->text('instructions');
                $table->text('publisher_notice');
                $table->unsignedBigInteger('active_release_id')->nullable();
                $table->unsignedBigInteger('revision')->default(0);
                $table->timestamps();
                if (DB::getDriverName() === 'sqlite') {
                    $table->foreign('active_release_id')->references('id')->on('ma_releases');
                }
            });
        }

        if (!Schema::hasTable('ma_releases')) {
            Schema::create('ma_releases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('application_id')->constrained('ma_applications');
                $table->string('version', 32);
                $table->unique(['application_id', 'version']);
                $table->date('release_date');
                $table->text('notes');
                $table->string('storage_key', 64)->unique();
                $table->unsignedBigInteger('size_bytes');
                $table->char('sha256', 64);
                $table->timestamp('first_published_at')->nullable();
                $table->timestamps();
            });
        }

        if (DB::getDriverName() !== 'sqlite' && !Schema::hasForeignKey('ma_applications', ['active_release_id'])) {
            Schema::table('ma_applications', function (Blueprint $table) {
                $table->foreign('active_release_id')->references('id')->on('ma_releases');
            });
        }

        if (!DB::table('ma_applications')->where('slug', 'isi-wali-kelas')->exists()) {
            DB::table('ma_applications')->insert([
                'slug' => 'isi-wali-kelas',
                'name' => 'Isi Wali Kelas',
                'description' => "Isi nama wali kelas di PDF e-Rapor SD untuk satu kelas sekaligus.\nSemua dokumen tetap di komputer Anda.",
                'instructions' => 'Ekstrak ZIP, baca Petunjuk.txt, lalu buka Isi Wali Kelas.exe. Pilih PDF e-Rapor SD yang belum memuat nama wali kelas.',
                'publisher_notice' => 'Periksa sumber dan SHA-256 sebelum membuka berkas. Versi 2.0.2 belum ditandatangani.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Removal must not erase existing downloads or their history.
    }
};
