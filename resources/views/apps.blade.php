<div class="ma-row">
    <div><h1>Manajemen Aplikasi</h1><a href="{{ route('public.ma.catalog') }}">Lihat katalog publik</a></div>
    @if($account->hasPermission('ma.manage'))<a class="ma-btn main" href="{{ route('ma.newApp') }}">Tambah aplikasi</a>@endif
</div>
<details>
    <summary>Tambahkan Download Aplikasi ke menu situs</summary>
    <p>Di Tampilan → Menu, pilih menu utama. Tambahkan tautan kustom bernama <strong>Download Aplikasi</strong> dengan alamat berikut, lalu simpan.</p>
    <code>{{ route('public.ma.catalog') }}</code>
    <p>Cukup sekali. Setiap aplikasi yang diterbitkan akan muncul di katalog.</p>
</details>
<div class="ma-panel">
    @foreach($apps as $item)
        <div class="ma-row ma-app">
            <div class="ma-row">
                @if($image = \Custom\ManajemenAplikasi\Catalog::icon($item))
                    <img alt="" width="52" height="52" src="data:image/png;base64,{{ $image }}">
                @endif
                <div>
                    <h2><a href="{{ route('ma.index', $item->slug) }}">{{ $item->name }}</a></h2>
                    <small>{{ $item->version ? 'Versi aktif '.$item->version : 'Belum terbit' }} · {{ \Custom\ManajemenAplikasi\Catalog::METHODS[$item->method] }}</small>
                </div>
            </div>
            <div class="ma-actions">
                <a href="{{ route('ma.index', $item->slug) }}" aria-label="Riwayat {{ $item->name }}">Riwayat</a>
                @if($account->hasPermission('ma.draft'))
                    <a class="ma-btn" href="{{ route('ma.create', $item->slug) }}" aria-label="Tambah rilis {{ $item->name }}">Tambah rilis</a>
                @endif
            </div>
        </div>
    @endforeach
</div>
@include('plugins/manajemen-aplikasi::pages')
