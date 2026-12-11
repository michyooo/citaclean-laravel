@props(['status'])

@php
    $warna = match ($status) {
        'Menunggu Verifikasi' => 'warning',
        'Valid' => 'info',
        'Ditolak' => 'danger',
        'Diproses' => 'primary',
        'Selesai' => 'success',
        default => 'secondary',
    };
@endphp

<span class="badge text-bg-{{ $warna }}">
    {{ $status }}
</span>