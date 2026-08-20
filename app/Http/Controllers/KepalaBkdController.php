<?php

namespace App\Http\Controllers;

use App\Models\Pelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\PelayananRejected;
use App\Events\PelayananApproved;
use App\Events\PelayananStatusUpdated;
use App\Http\Controllers\Concerns\HandlesPelayananDashboard;

class KepalaBkdController extends Controller
{
    use HandlesPelayananDashboard;

    public function index(Request $request)
    {
        $activeStatuses = [
            Pelayanan::STATUS_SETUJU_KABIT,
            Pelayanan::STATUS_VERIFIKASI_KEPALA_BKD,
        ];

        $summary = $this->getPelayananSummary([
            'baru' => [Pelayanan::STATUS_SETUJU_KABIT],
            'proses' => [Pelayanan::STATUS_VERIFIKASI_KEPALA_BKD],
            'disetujui' => [Pelayanan::STATUS_SETUJU_KEPALA_BKD],
            'ditolak' => [Pelayanan::STATUS_DITOLAK_KEPALA_BKD],
        ]);
        $latestPengajuans = $this->getPelayananPreview($activeStatuses);

        return view('kepalabkd.dashboard', [
            'summary' => $summary,
            'latestPengajuans' => $latestPengajuans,
            'statusLabels' => $this->statusLabels(),
        ]);
    }

    public function persetujuan(Request $request)
    {
        $pengajuans = $this->paginatePelayanan($request, [
            Pelayanan::STATUS_SETUJU_KABIT,
            Pelayanan::STATUS_VERIFIKASI_KEPALA_BKD,
        ]);

        return view('kepalabkd.persetujuan', compact('pengajuans'));
    }

    public function riwayat(Request $request)
    {
        $statusOptions = [
            Pelayanan::STATUS_SETUJU_KEPALA_BKD => 'Disetujui Kepala BKD',
            Pelayanan::STATUS_DITOLAK_KEPALA_BKD => 'Ditolak Kepala BKD',
        ];

        $query = Pelayanan::query()
            ->whereIn('status', array_keys($statusOptions));

        if ($request->filled('status') && array_key_exists($request->status, $statusOptions)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('no_urut_p', 'like', "%{$request->search}%");
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $pengajuans = $query
            ->orderByDesc('tgl_selesai')
            ->orderByDesc('no_urut_p')
            ->get();

        return view('kepalabkd.riwayat', [
            'pengajuans' => $pengajuans,
            'statusOptions' => $statusOptions,
        ]);
    }

    public function startVerification(Pelayanan $pelayanan)
    {
        if ($pelayanan->status === Pelayanan::STATUS_SETUJU_KABIT) {
            $pelayanan->update(['status' => Pelayanan::STATUS_VERIFIKASI_KEPALA_BKD]);
            $pelayanan->statusLogs()->create([
                'status' => Pelayanan::STATUS_VERIFIKASI_KEPALA_BKD,
                'user_id' => Auth::id(),
                'created_at' => now(),
            ]);
            event(new PelayananStatusUpdated($pelayanan));
        }

        return back();
    }

    public function show(Pelayanan $pelayanan)
    {
        $pelayanan->load(['persyaratan', 'statusLogs', 'comments.user']);

        return view('pelayanan.show', compact('pelayanan'));
    }

    public function approve(Pelayanan $pelayanan)
    {
        // Persetujuan Kepala BKD adalah persetujuan akhir alur BPHTB.
        $pelayanan->update([
            'status' => Pelayanan::STATUS_SETUJU_KEPALA_BKD,
            'catatan_penolakan' => null,
        ]);

        $pelayanan->statusLogs()->create([
            'status' => Pelayanan::STATUS_SETUJU_KEPALA_BKD,
            'user_id' => Auth::id(),
            'created_at' => now(),
        ]);
        event(new PelayananStatusUpdated($pelayanan));
        event(new PelayananApproved($pelayanan));

        return back();
    }

    public function reject(Request $request, Pelayanan $pelayanan)
    {
        $request->validate(['catatan' => 'required|string']);
        $pelayanan->update([
            'status' => Pelayanan::STATUS_DITOLAK_KEPALA_BKD,
            'catatan_penolakan' => $request->catatan,
        ]);

        $pelayanan->statusLogs()->create([
            'status' => Pelayanan::STATUS_DITOLAK_KEPALA_BKD,
            'user_id' => Auth::id(),
            'catatan' => $request->catatan,
            'created_at' => now(),
        ]);
        event(new PelayananStatusUpdated($pelayanan));
        event(new PelayananRejected($pelayanan));

        return back();
    }
}
