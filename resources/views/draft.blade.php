<h1>{{ $editing ? 'Edit draf' : 'Tambah rilis' }} {{ $application->name }}</h1>
<p>Hanya admin berizin yang dapat melihat draf. {{ $active ? 'Versi aktif '.$active->version.' tetap tersedia.' : 'Belum ada rilis aktif.' }}</p>
<form class="ma-panel ma-grid" id="ma-draft" method="post" enctype="multipart/form-data" action="{{ $editing ? route('ma.update', [$application->slug, $release->id]) : route('ma.store', $application->slug) }}">
    @csrf
    <input type="hidden" name="revision" value="{{ $revision }}">
    <div>
        <div class="ma-fields">
            <div>
                <label for="version">Nomor versi</label>
                <input type="text" id="version" name="version" value="{{ old('version', $release?->version) }}" maxlength="32" placeholder="2.0.1" required aria-describedby="version-help version-error">
                <small id="version-help">Tiga angka, misalnya 2.0.1</small>
                <p id="version-error" class="ma-error"></p>
            </div>
            <div>
                <label for="release_date">Tanggal rilis</label>
                <input type="date" id="release_date" name="release_date" value="{{ old('release_date', $release?->release_date ?? now('Asia/Jakarta')->toDateString()) }}" required aria-describedby="release_date-error">
                <p id="release_date-error" class="ma-error"></p>
            </div>
        </div>
        <label for="notes">Catatan perubahan (opsional)</label>
        <textarea id="notes" name="notes" rows="4" aria-describedby="ma-length notes-error">{{ old('notes', $release?->notes) }}</textarea>
        <small id="ma-length">Maksimal 400 karakter</small>
        <p id="notes-error" class="ma-error"></p>
        <label for="package">{{ $editing ? 'Ganti '.$format.' (opsional)' : $format.' untuk Windows x64' }}</label>
        <input type="file" id="package" name="package" accept="{{ $installer ? '.exe' : '.zip' }}" @required(!$editing) aria-describedby="package-help package-error">
        <small id="package-help">Maksimal 120 MiB. @if($editing)Kosongkan untuk mempertahankan berkas {{ \Custom\ManajemenAplikasi\Catalog::size($release) }}.@endif</small>
        <p id="package-error" class="ma-error"></p>
        <div class="ma-actions"><button class="ma-btn main" type="submit">Simpan draf</button><a href="{{ $home }}">Kembali ke riwayat</a></div>
        <progress aria-label="Progres unggahan" hidden max="100"></progress>
        <p role="status" id="ma-feedback"></p>
    </div>
    <aside>
        @if($image = \Custom\ManajemenAplikasi\Catalog::icon($application))
        <img width="64" height="64" src="data:image/png;base64,{{ $image }}" alt="">
        @endif
        <h2>Sebelum mengunggah</h2>
        @if($installer)
            <p>Pilih installer NSIS dari hasil build Electron. Namanya harus berakhir dengan nomor versi, misalnya <strong>-1.3.0.exe</strong>. Plugin membuat latest.yml dari installer.</p>
        @else
            <p>Letakkan <strong>{{ $application->slug === 'isi-wali-kelas' ? 'Isi Wali Kelas.exe' : 'satu EXE' }}</strong> di tingkat teratas ZIP. Sertakan hanya aplikasi dan berkas teks petunjuk atau lisensi.</p>
        @endif
        <p>Periksa agar tidak ada rapor, data siswa, kunci privat atau kode sumber di dalam paket.</p>
        <p>Setelah menyimpan draf, periksa paket sebelum menerbitkannya.</p>
    </aside>
</form>
@include('plugins/manajemen-aplikasi::upload')
