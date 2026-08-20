<?php

namespace App\Http\Controllers;

use App\Models\Pelayanan;
use App\Models\PelayananBilling;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PelayananBillingController extends Controller
{
    /**
     * Tampilkan halaman pengelolaan billing/pembayaran/HAT untuk satu pengajuan.
     * Hanya bisa diakses setelah persetujuan akhir Kepala BKD.
     */
    public function show(Pelayanan $pelayanan)
    {
        abort_unless(
            $pelayanan->status === Pelayanan::STATUS_SETUJU_KEPALA_BKD
                || $pelayanan->status === Pelayanan::STATUS_HAT_TERBIT,
            403,
            'Berkas belum melewati persetujuan akhir Kepala BKD.'
        );

        $billing = $pelayanan->billing ?? new PelayananBilling(['pelayanan_id' => $pelayanan->no_urut_p]);

        return view('pelayanan.billing', compact('pelayanan', 'billing'));
    }

    /**
     * Langkah 1: tetapkan kewajaran nilai transaksi & terbitkan kode billing.
     */
    public function storeBilling(Request $request, Pelayanan $pelayanan)
    {
        $data = $request->validate([
            'nilai_transaksi' => 'required|in:WAJAR,TIDAK_WAJAR',
            'jenis_layanan' => 'required|in:PENDAFTARAN_BARU,PEMELIHARAAN_DATA',
            'kode_billing' => 'required|string|max:100',
            'nominal_tagihan' => 'required|numeric|min:0',
        ]);

        $billing = PelayananBilling::updateOrCreate(
            ['pelayanan_id' => $pelayanan->no_urut_p],
            [
                ...$data,
                'tgl_terbit_billing' => now(),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]
        );

        return back()->with('success', 'Kode billing berhasil diterbitkan.');
    }

    /**
     * Langkah 2: catat pembayaran. Jika kurang bayar, tandai perlu penelitian lanjut/lapangan.
     */
    public function storePembayaran(Request $request, Pelayanan $pelayanan)
    {
        $billing = $pelayanan->billing;
        abort_unless($billing && $billing->kode_billing, 422, 'Kode billing belum diterbitkan.');

        $data = $request->validate([
            'status_pembayaran' => 'required|in:SUDAH_BAYAR,KURANG_BAYAR',
            'no_bukti_bayar' => 'required|string|max:100',
            'nominal_dibayar' => 'required|numeric|min:0',
            'nominal_kurang_bayar' => 'nullable|numeric|min:0',
            'catatan_kurang_bayar' => 'nullable|string',
            'bukti_bayar_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('bukti_bayar_file')) {
            $data['bukti_bayar_file'] = $request->file('bukti_bayar_file')->store('bukti_bayar', 'public');
        }

        $data['tgl_bayar'] = now();
        $data['perlu_penelitian_lapangan'] = $data['status_pembayaran'] === PelayananBilling::STATUS_KURANG_BAYAR;
        $data['updated_by'] = Auth::id();

        $billing->update($data);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Catat hasil penelitian lanjut / pemeriksaan lapangan untuk kasus kurang bayar.
     */
    public function storePenelitianLapangan(Request $request, Pelayanan $pelayanan)
    {
        $billing = $pelayanan->billing;
        abort_unless($billing, 404);

        $data = $request->validate([
            'hasil_penelitian_lapangan' => 'required|string',
        ]);

        $billing->update([
            'tgl_penelitian_lapangan' => now(),
            'hasil_penelitian_lapangan' => $data['hasil_penelitian_lapangan'],
            'updated_by' => Auth::id(),
        ]);

        return back()->with('success', 'Hasil penelitian lanjut berhasil dicatat.');
    }

    /**
     * Langkah 3: pendaftaran ke Kantor Pertanahan (SK Pemberian HAT / Akta PPAT)
     * dan penerbitan HAT sebagai penutup alur.
     */
    public function storePendaftaranPertanahan(Request $request, Pelayanan $pelayanan)
    {
        $billing = $pelayanan->billing;
        abort_unless($billing && $billing->sudahLunas(), 422, 'Pembayaran belum lunas.');

        $data = $request->validate([
            'no_pendaftaran_pertanahan' => 'required|string|max:100',
            'no_akta_ppat' => 'nullable|string|max:100',
            'no_hat' => 'required|string|max:100',
        ]);

        $billing->update([
            ...$data,
            'tgl_pendaftaran_pertanahan' => now(),
            'tgl_penandatanganan_akta' => $data['no_akta_ppat'] ? now() : null,
            'tgl_hat_terbit' => now(),
            'updated_by' => Auth::id(),
        ]);

        $pelayanan->update(['status' => Pelayanan::STATUS_HAT_TERBIT]);
        $pelayanan->statusLogs()->create([
            'status' => Pelayanan::STATUS_HAT_TERBIT,
            'user_id' => Auth::id(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'HAT berhasil diterbitkan. Alur BPHTB selesai.');
    }
}
