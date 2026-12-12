<div class="ma-row">
    <div>
        <h1>{{ $application->name }}</h1>
        <p>{{ $active ? 'Versi aktif '.$active->version : 'Belum ada rilis aktif.' }}</p>
        @if($active)<a href="{{ \Custom\ManajemenAplikasi\Catalog::url($application) }}">Lihat halaman unduhan</a>@endif
        @if($application->method !== 'zip')
            <small>Alamat pembaruan</small><code>{{ \Custom\ManajemenAplikasi\Catalog::url($application) }}/{{ $installer ? 'latest.yml' : 'versi.json' }}</code>
        @endif
    </div>
    <div class="ma-actions">
        @if($account->hasPermission('ma.info'))
            <a class="ma-btn" href="{{ route('ma.info', $application->slug) }}">Edit informasi aplikasi</a>
        @endif
        @if($account->hasPermission('ma.draft'))
            <a class="ma-btn main" href="{{ route('ma.create', $application->slug) }}">Tambah rilis</a>
        @endif
    </div>
</div>
<div class="ma-panel">
    <h2>Riwayat rilis</h2>
    @if($history->isEmpty())
        @if($history->currentPage() > 1)
            <a href="{{ $home }}">Kembali ke awal riwayat</a>
        @elseif($account->hasPermission('ma.draft'))
            <p>Pilih Tambah rilis untuk menyiapkan {{ $format }} pertama. Pengunjung belum dapat mengunduh apa pun.</p>
        @else
            <p>Belum ada rilis. Hubungi admin yang memiliki izin mengelola draf.</p>
        @endif
    @else
        <table role="table" aria-label="Riwayat rilis {{ $application->name }}">
            <thead role="rowgroup"><tr role="row">
                @foreach(['Versi','Status','Tanggal rilis','Ukuran','Pilihan'] as $title)
                    <th scope="col" role="columnheader">{{ $title }}</th>
                @endforeach
            </tr></thead>
            <tbody role="rowgroup">
            @foreach($history as $item)
                @php
                    $state = !$item->first_published_at ? 'Draf' : ((int) $item->id === (int) $application->active_release_id ? 'Aktif' : 'Arsip');
                    $action = $state === 'Draf' ? 'Periksa draf' : ($state === 'Arsip' && $account->hasPermission('ma.publish') ? 'Tinjau pemulihan' : 'Lihat detail');
                @endphp
                <tr role="row">
                    <th role="rowheader" scope="row">{{ $item->version }}</th>
                    <td role="cell"><span class="ma-key" aria-hidden="true">Status</span><strong>{{ $state }}</strong></td>
                    <td role="cell"><span class="ma-key" aria-hidden="true">Tanggal rilis</span>{{ \Custom\ManajemenAplikasi\Catalog::date($item) }}</td>
                    <td role="cell"><span class="ma-key" aria-hidden="true">Ukuran</span>{{ \Custom\ManajemenAplikasi\Catalog::size($item) }}</td>
                    <td role="cell"><a id="ma-{{ $item->id }}" href="{{ route('ma.review', [$application->slug, $item->id]) }}">{{ $action }} {{ $item->version }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <nav class="ma-actions" aria-label="Halaman riwayat">
            @if($history->previousPageUrl())<a href="{{ $history->previousPageUrl() }}">Sebelumnya</a>@endif
            @if($history->nextPageUrl())<a href="{{ $history->nextPageUrl() }}">Berikutnya</a>@endif
        </nav>
    @endif
</div>
