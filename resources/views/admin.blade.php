@extends(\Botble\Base\Facades\BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
@include('plugins/manajemen-aplikasi::styles')
@php
    $account = auth()->user();
    $release = $release ?? null;
    $active = $active ?? null;
    $home = isset($application) ? route('ma.index', $application->slug) : route('ma.apps');
    $installer = ($application->method ?? '') === 'electron';
    $format = $installer ? 'EXE' : 'ZIP';
    $editing = $release && !$release->first_published_at;
    $current = $release && (int) $application->active_release_id === (int) $release->id;
@endphp
<div class="ma" lang="id">
    @if($screen !== 'apps')<a href="{{ route('ma.apps') }}">Semua aplikasi</a>@endif
    @if(isset($application) && $screen !== 'index')
        <span aria-hidden="true"> / </span>
        <a href="{{ $home }}{{ $release ? '#ma-'.$release->id : '' }}">Riwayat rilis</a>
    @endif
    @if(session('ma_status'))
        <p role="status" class="ma-message">{{ session('ma_status') }}</p>
    @endif
    @if($errors->any())
        <div class="ma-error" role="alert">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    @if($active && !\Custom\ManajemenAplikasi\Packages::available($active))
        <p role="alert" class="ma-error">Berkas aktif tidak tersedia. Periksa penyimpanan atau aktifkan kembali arsip yang masih utuh.</p>
    @endif
    @include('plugins/manajemen-aplikasi::'.$screen)
</div>
@endsection
