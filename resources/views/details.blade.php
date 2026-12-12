<label for="name">Nama aplikasi</label>
<input id="name" name="name" maxlength="120" required value="{{ old('name', $application->name ?? '') }}">
<label for="requirements">Persyaratan sistem</label>
<input id="requirements" name="requirements" maxlength="255" required value="{{ old('requirements', $application->requirements ?? 'Windows 11 x64') }}">
<label for="icon">Ikon PNG (opsional)</label>
<input id="icon" type="file" name="icon" accept="image/png" aria-describedby="icon-help">
<small id="icon-help">Maksimal 512 × 512 piksel dan 128 KiB. @if(isset($application))Kosongkan untuk mempertahankan ikon.@endif</small>
@foreach(['description'=>'Deskripsi singkat', 'instructions'=>'Cara memasang', 'publisher_notice'=>'Keterangan penerbit'] as $key=>$label)
    <label for="{{ $key }}">{{ $label }}</label>
    <textarea id="{{ $key }}" name="{{ $key }}" rows="3" maxlength="{{ $key === 'instructions' ? 2000 : 1000 }}" required>{{ old($key, $application->$key ?? '') }}</textarea>
@endforeach
