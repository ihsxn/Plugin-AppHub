<h1>Tambah aplikasi Windows</h1>
<form method="post" enctype="multipart/form-data" action="{{ route('ma.addApp') }}" class="ma-panel">
    @csrf
    <label for="slug">Alamat aplikasi</label>
    <input id="slug" name="slug" maxlength="60" value="{{ old('slug') }}" required pattern="[a-z0-9]+(\-[a-z0-9]+)*" placeholder="catatan-guru" aria-describedby="slug-help">
    <small id="slug-help">Contoh ihsanh.com/aplikasi/catatan-guru. Alamat dan metode tetap setelah disimpan.</small>
    <label for="method">Metode distribusi</label>
    <select id="method" name="method" required>
        @foreach(\Custom\ManajemenAplikasi\Catalog::METHODS as $key => $label)
            <option value="{{ $key }}" @selected(old('method') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    @include('plugins/manajemen-aplikasi::details')
    <div class="ma-actions"><button type="submit" class="ma-btn main">Simpan aplikasi</button><a href="{{ route('ma.apps') }}">Batal</a></div>
</form>
