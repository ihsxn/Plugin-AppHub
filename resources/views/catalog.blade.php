<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Download Aplikasi | Ruang Kelas Pak Ihsan</title>
<style>
*{box-sizing:border-box}body{margin:0;color:#123e40;background:white;font:1.05rem/1.6 system-ui,sans-serif;overflow-wrap:anywhere}
header,main,footer{max-width:60rem;width:90%;margin:auto}header,footer{padding:1rem 0}
header,article{border-bottom:1px solid #c5d9d4}h1{margin:clamp(2rem,6vw,4rem) 0 1rem;line-height:1.15;font-size:clamp(2rem,5vw,3.5rem);letter-spacing:-.035em}
h2,p{margin:0}p{margin-top:.6rem}small,footer{color:#45566a;font-size:.96rem}a{color:#006659;font-weight:650;text-underline-offset:.22em;min-height:44px;display:inline-flex;align-items:center}
article{display:grid;grid-template-columns:5rem 1fr auto;align-items:center;gap:1.6rem;padding:2rem 0}
img{object-fit:contain;max-width:100%;height:auto}.button{padding:.7rem 1.1rem;border-radius:6px;background:#006659;color:white;text-decoration:none;justify-content:center}
.button:hover{background:#104442}a:focus-visible{outline:3px solid #125697;outline-offset:4px}
.actions{display:grid;gap:.35rem;text-align:center}.actions small{white-space:nowrap}
@media(max-width:42rem){article{grid-template-columns:3rem minmax(0,1fr);gap:1rem;align-items:start}.actions{grid-column:1/-1}h2{font-size:1.3rem}}
</style>
</head>
<body>
<header><a href="{{ url('/') }}">Ruang Kelas Pak Ihsan</a></header>
<main>
<h1>Download Aplikasi</h1>
@if($apps->isNotEmpty())
    <p>Untuk Windows x64. Pilih nama aplikasi untuk melihat cara pemasangan dan kode SHA-256.</p>
@endif
@forelse($apps as $app)
    <article>
        <div>@if($image = \Custom\ManajemenAplikasi\Catalog::icon($app))<img alt="" width="80" height="80" src="data:image/png;base64,{{ $image }}">@endif</div>
        <div>
            <h2><a href="{{ \Custom\ManajemenAplikasi\Catalog::url($app) }}">{{ $app->name }}</a></h2>
            <small>Versi {{ $app->version }} · {{ \Custom\ManajemenAplikasi\Catalog::date($app) }}</small>
            <p>{{ $app->description }}</p>
            <p><small>{{ $app->publisher_notice }}</small></p>
        </div>
        <div class="actions">
            @if(\Custom\ManajemenAplikasi\Packages::available($app))
                @php($format = $app->method === 'electron' ? 'EXE' : 'ZIP')
                <a class="button" href="{{ \Custom\ManajemenAplikasi\Catalog::downloadUrl($app, $app->version) }}" aria-label="Unduh {{ $format }} {{ $app->name }}">Unduh {{ $format }}</a>
                <small>{{ \Custom\ManajemenAplikasi\Catalog::size($app) }}</small>
            @else
                <span>Unduhan belum tersedia</span>
            @endif
        </div>
    </article>
@empty
    <p>{{ $apps->currentPage() === 1 ? 'Belum ada aplikasi yang diterbitkan.' : 'Tidak ada aplikasi di halaman ini.' }}</p>
@endforelse
@include('plugins/manajemen-aplikasi::pages')
</main>
<footer>© {{ now()->year }} Pak Ihsaaan</footer>
</body>
</html>
