<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $application->name }} untuk Windows | Ruang Kelas Pak Ihsan</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;font:1.06rem/1.6 system-ui,sans-serif;color:#113f40;background:#fff;overflow-wrap:anywhere}
        header,section,footer{width:min(71rem,90%);margin:auto}
        header,footer,.identity{display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}
        header{padding:1rem 0;border-bottom:1px solid #c5d9d4;font-size:1.2rem;font-weight:700}
        a,summary{color:#006659;cursor:pointer;font-weight:650;text-underline-offset:.24em}
        a{display:inline-flex;align-items:center}
        a,summary{min-height:2.75rem}
        a:focus-visible,summary:focus-visible{outline:3px solid #125697;outline-offset:4px}
        a:hover,summary:hover{text-decoration-thickness:3px;color:#103d35}
        section{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(17rem,1fr);gap:clamp(2rem,6vw,6rem);padding:clamp(2.5rem,6vw,5rem) 0;align-items:center}
        .identity{justify-content:flex-start;flex-wrap:nowrap}
        h1,h2,p{margin:0}
        h1{font-size:clamp(2rem,4.3vw,3.45rem);line-height:1.12;letter-spacing:-.035em}
        h2{font-size:1.45rem}
        img{width:clamp(3.5rem,8vw,6.5rem);height:auto}
        p{margin-top:1rem;white-space:pre-line}
        .muted,footer{font-size:.96rem;color:#45566a}
        .identity p{margin-top:.55rem}
        .intro{font-size:clamp(1.08rem,1.6vw,1.28rem);margin-top:1.6rem}
        .download{display:flex;justify-content:center;border-radius:6px;background:#006659;color:#fff;text-decoration:none;padding:.85rem 1rem;text-align:center}
        .download:hover{background:#004e43;color:white}
        .download:active{background:#113f40}
        .guide{background:#e3f3ed}
        .guide section{grid-template-columns:1fr 1fr;align-items:start;padding-block:3rem}
        details{margin-top:1.3rem}
        summary{padding-block:.5rem;text-decoration:underline}
        code{display:block;font:1rem/1.7 ui-monospace,monospace;overflow-wrap:anywhere;user-select:all}
        footer{padding:1.6rem 0}
        @media(max-width:48rem){
            section,.guide section{grid-template-columns:1fr;gap:1.65rem;padding-block:2rem}
            .identity{gap:.75rem} .intro{margin-top:1rem}
            .guide section{padding-block:1.8rem} footer{gap:.5rem}
        }
    </style>
</head>
<body>
<header><a href="{{ url('/') }}">Ruang Kelas Pak Ihsan</a><a href="{{ route('public.ma.catalog') }}">Semua aplikasi</a></header>
<main>
    <section>
        <div>
            <div class="identity">
                @if($image = \Custom\ManajemenAplikasi\Catalog::icon($application))
                <img width="92" height="92" src="data:image/png;base64,{{ $image }}" alt="">
                @endif
                <div>
                    <h1>{{ $application->name }}</h1>
                    @if(!$offline)
                        <p>Versi {{ $release->version }} · {{ \Custom\ManajemenAplikasi\Catalog::date($release) }}</p>
                    @endif
                </div>
            </div>
            <p class="intro">{{ $application->description }}</p>
        </div>
        <div>
            @if($offline)
                <p role="alert">Unduhan sementara tidak tersedia. Coba lagi nanti.</p>
            @else
                <a class="download" href="{{ \Custom\ManajemenAplikasi\Catalog::downloadUrl($application, $release->version) }}">{{ $application->method === 'electron' ? 'Unduh installer Windows' : 'Unduh ZIP untuk Windows' }}</a>
                <p><strong>{{ \Custom\ManajemenAplikasi\Catalog::size($release) }} · Windows x64</strong></p>
                <p class="muted">{{ $application->requirements }}</p>
            @endif
        </div>
    </section>
    @if(!$offline)
        <div class="guide">
            <section>
                <div>
                    <h2>Perubahan di versi {{ $release->version }}</h2>
                    <p>{{ $release->notes === '' ? 'Tidak ada catatan tambahan.' : $release->notes }}</p>
                    <details>
                        <summary>Periksa SHA-256 paket</summary>
                        <code>{{ strtoupper($release->sha256) }}</code>
                        <p class="muted">Jika nilai SHA-256 berkas Anda berbeda, jangan buka paket. Pastikan versinya sama dan unduh ulang.</p>
                    </details>
                </div>
                <div>
                    <h2>Cara memasang</h2>
                    <p>{{ $application->instructions }}</p>
                    <p class="muted">{{ $application->publisher_notice }}</p>
                </div>
            </section>
        </div>
    @endif
</main>
<footer>@if($application->slug === 'isi-wali-kelas')<span>Aplikasi independen ini tidak berafiliasi dengan Kemendikdasmen.</span>@endif<strong>© {{ now()->year }} Pak Ihsaaan</strong></footer>
</body>
</html>
