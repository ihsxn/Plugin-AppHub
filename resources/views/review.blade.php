@php
    $status = $current ? 'Versi aktif' : ($editing ? 'Periksa draf' : 'Periksa arsip');
    $ready = \Custom\ManajemenAplikasi\Packages::available($release);
@endphp
<h1>{{ $status }} {{ $release->version }}</h1>
<p>{{ $application->name }} · Windows x64 · {{ \Custom\ManajemenAplikasi\Catalog::date($release) }}</p>
<div class="ma-panel">
    <dl>
        <dt>Nama unduhan</dt><dd>{{ \Custom\ManajemenAplikasi\ReleaseRules::filename($application, $release->version) }}</dd>
        <dt>Ukuran</dt><dd>{{ \Custom\ManajemenAplikasi\Catalog::size($release) }}</dd>
        <dt>SHA-256</dt><dd><code>{{ strtoupper($release->sha256) }}</code></dd>
        <dt>Catatan</dt><dd class="ma-note">{{ $release->notes === '' ? 'Tidak ada catatan.' : $release->notes }}</dd>
    </dl>
    @if(!$ready)
        <p class="ma-error" role="alert">Berkas tidak tersedia atau isinya berubah. Periksa kembali paket asli.</p>
    @else
        <p>Cocokkan SHA-256 dengan berkas asli di komputer Anda sebelum membagikannya.</p>
    @endif
</div>
@if($current)
    <a href="{{ \Custom\ManajemenAplikasi\Catalog::url($application) }}">Buka halaman unduhan</a>
@else
    @if($editing && $account->hasPermission('ma.draft'))
        <a href="{{ route('ma.edit', [$application->slug, $release->id]) }}">Edit draf</a>
    @endif
    @if($ready && $account->hasPermission('ma.publish'))
        @php($verb = $editing ? 'Terbitkan' : 'Aktifkan kembali')
        <form method="post" action="{{ route('ma.publish', [$application->slug, $release->id]) }}">
            @csrf
            <input type="hidden" name="revision" value="{{ $revision }}">
            <h2>{{ $verb }} versi {{ $release->version }} untuk umum?</h2>
            <p>@if($active)Versi {{ $active->version }} akan masuk arsip. @endif Pengunjung akan mengunduh versi {{ $release->version }}. Aplikasi di komputer pengguna tidak berubah otomatis.</p>
            <div class="ma-actions">
                <button type="submit" class="ma-btn main">{{ $verb }} {{ $release->version }}</button>
                <a class="ma-btn" href="{{ $home }}#ma-{{ $release->id }}">Batalkan perubahan</a>
            </div>
        </form>
    @endif
@endif
