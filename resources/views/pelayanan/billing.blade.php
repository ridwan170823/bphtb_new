@extends('layouts.app')

@section('content')
<div class="p-6 max-w-4xl mx-auto bg-white shadow rounded space-y-8">
    <div>
        <h1 class="text-xl font-semibold">Billing, Pembayaran &amp; Pendaftaran Pertanahan</h1>
        <p class="text-sm text-gray-500">No. Pengajuan: <strong>{{ $pelayanan->no_urut_p }}</strong> &mdash; Status: {{ $pelayanan->status }}</p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 text-sm rounded p-3">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 text-sm rounded p-3">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- LANGKAH 1: Nilai Transaksi & Kode Billing --}}
    <section class="border rounded p-4">
        <h2 class="font-semibold mb-1">1. Penilaian Transaksi &amp; Kode Billing</h2>
        <p class="text-xs text-gray-500 mb-3">
            Nilai transaksi wajar &rarr; pemeriksaan maksimal 1 hari. Nilai transaksi tidak wajar &rarr; pemeriksaan lebih lanjut maksimal 3 hari.
        </p>

        @if ($billing->exists && $billing->kode_billing)
            <table class="table-auto w-full border text-sm">
                <tr><th class="border p-2 text-left w-1/3">Jenis Layanan</th><td class="border p-2">{{ $billing->jenis_layanan }}</td></tr>
                <tr><th class="border p-2 text-left">Nilai Transaksi</th><td class="border p-2">{{ $billing->nilai_transaksi }} ({{ $billing->batasHariPemeriksaan() }} hari)</td></tr>
                <tr><th class="border p-2 text-left">Kode Billing</th><td class="border p-2">{{ $billing->kode_billing }}</td></tr>
                <tr><th class="border p-2 text-left">Nominal Tagihan</th><td class="border p-2">Rp {{ number_format((float) $billing->nominal_tagihan, 0, ',', '.') }}</td></tr>
                <tr><th class="border p-2 text-left">Tanggal Terbit</th><td class="border p-2">{{ optional($billing->tgl_terbit_billing)->format('d-m-Y H:i') }}</td></tr>
            </table>
        @else
            <form method="POST" action="{{ route('pelayanan.billing.store', $pelayanan) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">Jenis Layanan</label>
                    <select name="jenis_layanan" class="border rounded px-2 py-1 text-sm w-full" required>
                        <option value="">-- Pilih --</option>
                        <option value="PENDAFTARAN_BARU">Pendaftaran Baru</option>
                        <option value="PEMELIHARAAN_DATA">Pemeliharaan Data (Peralihan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nilai Transaksi</label>
                    <select name="nilai_transaksi" class="border rounded px-2 py-1 text-sm w-full" required>
                        <option value="">-- Pilih --</option>
                        <option value="WAJAR">Wajar (maks. 1 hari)</option>
                        <option value="TIDAK_WAJAR">Tidak Wajar (maks. 3 hari)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Kode Billing</label>
                    <input type="text" name="kode_billing" class="border rounded px-2 py-1 text-sm w-full" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nominal Tagihan (Rp)</label>
                    <input type="number" step="0.01" name="nominal_tagihan" class="border rounded px-2 py-1 text-sm w-full" required>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded">Terbitkan Kode Billing</button>
            </form>
        @endif
    </section>

    {{-- LANGKAH 2: Pembayaran --}}
    <section class="border rounded p-4 {{ $billing->kode_billing ? '' : 'opacity-50 pointer-events-none' }}">
        <h2 class="font-semibold mb-1">2. Pembayaran &amp; Pelaporan Bukti Bayar</h2>

        @if ($billing->status_pembayaran !== \App\Models\PelayananBilling::STATUS_BELUM_BAYAR)
            <table class="table-auto w-full border text-sm">
                <tr><th class="border p-2 text-left w-1/3">Status Pembayaran</th><td class="border p-2">{{ $billing->status_pembayaran }}</td></tr>
                <tr><th class="border p-2 text-left">Tanggal Bayar</th><td class="border p-2">{{ optional($billing->tgl_bayar)->format('d-m-Y H:i') }}</td></tr>
                <tr><th class="border p-2 text-left">No. Bukti Bayar</th><td class="border p-2">{{ $billing->no_bukti_bayar }}</td></tr>
                <tr><th class="border p-2 text-left">Nominal Dibayar</th><td class="border p-2">Rp {{ number_format((float) $billing->nominal_dibayar, 0, ',', '.') }}</td></tr>
                @if ($billing->status_pembayaran === \App\Models\PelayananBilling::STATUS_KURANG_BAYAR)
                    <tr><th class="border p-2 text-left">Kurang Bayar</th><td class="border p-2">Rp {{ number_format((float) $billing->nominal_kurang_bayar, 0, ',', '.') }} &mdash; {{ $billing->catatan_kurang_bayar }}</td></tr>
                @endif
                @if ($billing->bukti_bayar_file)
                    <tr><th class="border p-2 text-left">File Bukti</th><td class="border p-2"><a href="{{ asset('storage/'.$billing->bukti_bayar_file) }}" target="_blank" class="text-blue-600 hover:underline">Lihat</a></td></tr>
                @endif
            </table>
        @else
            <form method="POST" action="{{ route('pelayanan.billing.pembayaran', $pelayanan) }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">Status Pembayaran</label>
                    <select name="status_pembayaran" id="status_pembayaran" class="border rounded px-2 py-1 text-sm w-full" required>
                        <option value="">-- Pilih --</option>
                        <option value="SUDAH_BAYAR">Lunas (Sesuai)</option>
                        <option value="KURANG_BAYAR">Kurang Bayar</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">No. Bukti Bayar</label>
                    <input type="text" name="no_bukti_bayar" class="border rounded px-2 py-1 text-sm w-full" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nominal Dibayar (Rp)</label>
                    <input type="number" step="0.01" name="nominal_dibayar" class="border rounded px-2 py-1 text-sm w-full" required>
                </div>
                <div id="kurangBayarFields" class="hidden space-y-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nominal Kurang Bayar (Rp)</label>
                        <input type="number" step="0.01" name="nominal_kurang_bayar" class="border rounded px-2 py-1 text-sm w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Catatan Kurang Bayar</label>
                        <textarea name="catatan_kurang_bayar" class="border rounded px-2 py-1 text-sm w-full" rows="2"></textarea>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Upload Bukti Bayar (opsional)</label>
                    <input type="file" name="bukti_bayar_file" class="text-sm w-full">
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded">Simpan Pembayaran</button>
            </form>
            <script>
                document.getElementById('status_pembayaran').addEventListener('change', function () {
                    document.getElementById('kurangBayarFields').classList.toggle('hidden', this.value !== 'KURANG_BAYAR');
                });
            </script>
        @endif
    </section>

    {{-- LANGKAH 2b: Penelitian Lanjut (hanya jika kurang bayar) --}}
    @if ($billing->perlu_penelitian_lapangan)
        <section class="border rounded p-4 border-yellow-400 bg-yellow-50">
            <h2 class="font-semibold mb-1">2b. Penelitian Lanjut / Pemeriksaan Lapangan (Kurang Bayar)</h2>
            @if ($billing->hasil_penelitian_lapangan)
                <p class="text-sm"><strong>Hasil:</strong> {{ $billing->hasil_penelitian_lapangan }}</p>
                <p class="text-xs text-gray-500">{{ optional($billing->tgl_penelitian_lapangan)->format('d-m-Y H:i') }}</p>
            @else
                <form method="POST" action="{{ route('pelayanan.billing.penelitian', $pelayanan) }}" class="space-y-3">
                    @csrf
                    <textarea name="hasil_penelitian_lapangan" class="border rounded px-2 py-1 text-sm w-full" rows="3" placeholder="Hasil penelitian lanjut / pemeriksaan lapangan..." required></textarea>
                    <button type="submit" class="px-4 py-2 bg-yellow-600 text-white text-sm rounded">Simpan Hasil Penelitian</button>
                </form>
            @endif
        </section>
    @endif

    {{-- LANGKAH 3: Pendaftaran Kantor Pertanahan & Penerbitan HAT --}}
    <section class="border rounded p-4 {{ $billing->sudahLunas() ? '' : 'opacity-50 pointer-events-none' }}">
        <h2 class="font-semibold mb-1">3. Pendaftaran Kantor Pertanahan &amp; Penerbitan HAT</h2>

        @if ($billing->selesai())
            <table class="table-auto w-full border text-sm">
                <tr><th class="border p-2 text-left w-1/3">No. Pendaftaran Pertanahan</th><td class="border p-2">{{ $billing->no_pendaftaran_pertanahan }}</td></tr>
                @if ($billing->no_akta_ppat)
                    <tr><th class="border p-2 text-left">No. Akta PPAT</th><td class="border p-2">{{ $billing->no_akta_ppat }}</td></tr>
                @endif
                <tr><th class="border p-2 text-left">No. HAT</th><td class="border p-2">{{ $billing->no_hat }}</td></tr>
                <tr><th class="border p-2 text-left">Tanggal Terbit HAT</th><td class="border p-2">{{ optional($billing->tgl_hat_terbit)->format('d-m-Y H:i') }}</td></tr>
            </table>
            <p class="text-green-700 text-sm font-semibold mt-2">✓ Alur BPHTB selesai &mdash; HAT telah diterbitkan.</p>
        @else
            <form method="POST" action="{{ route('pelayanan.billing.pendaftaran', $pelayanan) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold mb-1">No. Pendaftaran (Kantor Pertanahan)</label>
                    <input type="text" name="no_pendaftaran_pertanahan" class="border rounded px-2 py-1 text-sm w-full" required>
                </div>
                @if ($billing->jenis_layanan === \App\Models\PelayananBilling::JENIS_PEMELIHARAAN_DATA)
                    <div>
                        <label class="block text-xs font-semibold mb-1">No. Akta PPAT (Penandatanganan Akta)</label>
                        <input type="text" name="no_akta_ppat" class="border rounded px-2 py-1 text-sm w-full">
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-semibold mb-1">No. HAT</label>
                    <input type="text" name="no_hat" class="border rounded px-2 py-1 text-sm w-full" required>
                </div>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm rounded">Terbitkan HAT</button>
            </form>
        @endif
    </section>

    <div>
        <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Kembali</a>
    </div>
</div>
@endsection
