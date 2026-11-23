@props(['status'])
@php
    $color = match ($status) {
        'Menunggu Verifikasi' => 'secondary',
        'Diproses' => 'primary',
        'Dicuci' => 'info',
        'Disetrika' => 'warning',
        'Selesai' => 'success',
        default => 'danger',   // Ditolak, Dibatalkan
    };
@endphp
<span class="badge text-bg-{{ $color }}">{{ $status }}</span>
