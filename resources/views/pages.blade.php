<nav aria-label="Halaman aplikasi">
    @if($apps->previousPageUrl())<a href="{{ $apps->previousPageUrl() }}">Sebelumnya</a>@endif
    @if($apps->nextPageUrl())<a href="{{ $apps->nextPageUrl() }}">Berikutnya</a>@endif
</nav>
