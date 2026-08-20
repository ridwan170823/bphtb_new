@props(['status'])

@php
    // Mapping kode status_pembayaran pada tabel bphtb.sspd:
    // 0 = Belum Lunas, 1 = Lunas
    $isLunas = (string) $status === '1';
    $label = is_null($status) ? '-' : ($isLunas ? 'Lunas' : 'Belum Lunas');
@endphp

<span class="px-2 py-1 text-xs font-semibold rounded-full
         @if(is_null($status)) bg-gray-100 text-gray-500
         @elseif($isLunas) bg-green-100 text-green-700
         @else bg-yellow-100 text-yellow-700 @endif">
    {{ $label }}
</span>
