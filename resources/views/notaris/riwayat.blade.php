@extends('layouts.app')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Riwayat Pengajuan</h1>

    @isset($message)
        <div class="mb-4 p-3 bg-blue-100 text-blue-800 rounded">
            {{ $message }}
        </div>
    @endisset

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200" id="riwayatTable">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">No Urut Surat</th>
                    <th class="px-4 py-3 text-left">NOP</th>
                    <th class="px-4 py-3 text-left">Nama SPPT</th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($pengajuans as $pengajuan)
                    <tr>
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $pengajuan->no_urut_p }}</td>
                        {{-- Format NOP dari 7 kolom --}}
                        <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                            {{
                                str_pad($pengajuan->kd_propinsi ?? '', 2, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_dati2 ?? '', 2, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_kecamatan ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_kelurahan ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_blok ?? '', 3, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->no_urut ?? '', 4, '0', STR_PAD_LEFT) . '.' .
                                str_pad($pengajuan->kd_jns_op ?? '', 1, '0', STR_PAD_LEFT)
                            }}
                        </td>
                        <td class="px-4 py-3">{{ $pengajuan->nama_sppt }}</td>
                        <td class="px-4 py-3">
                            <x-status-badge :status="$pengajuan->status" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2 class="text-xl font-bold mt-10 mb-4 text-gray-800">Riwayat SSPD</h2>
    <p class="text-sm text-gray-500 mb-4">Daftar SSPD (semua tahun) untuk PPAT ini.</p>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm divide-y divide-gray-200" id="sspdHistoryTable">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-bold">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">No Urut Surat</th>
                    <th class="px-4 py-3 text-left">Tahun Pajak</th>
                    <th class="px-4 py-3 text-left">Nama SPPT</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Status Pembayaran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($sspds as $sspd)
                    <tr>
                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{ $sspd->no_urut_surat ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $sspd->thn_pajak ?? $sspd->tahun_p ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $sspd->nama_sppt ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $sspd->status ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <x-sspd-payment-badge :status="$sspd->status_pembayaran" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const bphtbDataTableLanguage = {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
        infoEmpty: 'Menampilkan 0 - 0 dari 0 data',
        infoFiltered: '(disaring dari _MAX_ total data)',
        paginate: {
            next: 'Berikutnya',
            previous: 'Sebelumnya'
        }
    };

    new DataTable('#riwayatTable', {
        language: {
            ...bphtbDataTableLanguage,
            emptyTable: 'Belum ada riwayat pengajuan.',
            zeroRecords: 'Data tidak ditemukan.'
        }
    });
    new DataTable('#sspdHistoryTable', {
        language: {
            ...bphtbDataTableLanguage,
            emptyTable: 'Belum ada data SSPD untuk PPAT ini.',
            zeroRecords: 'Data tidak ditemukan.'
        }
    });
</script>
@endsection