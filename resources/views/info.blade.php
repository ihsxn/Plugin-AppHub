<h1>Edit informasi aplikasi</h1>
<p>Alamat tetap <strong>{{ \Custom\ManajemenAplikasi\Catalog::url($application) }}/</strong> · Windows x64</p>
<form method="post" enctype="multipart/form-data" action="{{ route('ma.updateInfo', $application->slug) }}" class="ma-panel">
    @csrf
    <input type="hidden" name="revision" value="{{ $revision }}">
    @include('plugins/manajemen-aplikasi::details')
    @if($active)
        <label class="ma-check"><input type="checkbox" name="confirmed" value="1" required> Saya memahami bahwa perubahan langsung terlihat di halaman unduhan.</label>
    @endif
    <div class="ma-actions"><button type="submit" class="ma-btn main">{{ $active ? 'Simpan perubahan publik' : 'Simpan informasi' }}</button><a href="{{ $home }}">Batal</a></div>
</form>
