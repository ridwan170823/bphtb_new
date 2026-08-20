<?php

namespace App\Http\Controllers;

use App\Models\Pelayanan;
use App\Models\PelayananBilling;
use Illuminate\Http\Request;

class SlaReportController extends Controller
{
    public function index(Request $request)
    {
        $billings = PelayananBilling::query()
            ->whereHas('pelayanan', function ($query) {
                $query->whereIn('status', [
                    Pelayanan::STATUS_SETUJU_KEPALA_BKD,
                    Pelayanan::STATUS_HAT_TERBIT,
                ]);
            })
            ->with(['pelayanan.statusLogs'])
            ->get()
            ->map(function (PelayananBilling $billing) {
                $billing->setAttribute('_sla_status', $billing->slaStatus());
                $billing->setAttribute('_batas_waktu', $billing->batasWaktuPemeriksaan());
                $billing->setAttribute('_mulai', $billing->tglMulaiPemeriksaan());

                return $billing;
            });

        if ($request->filled('sla_status')) {
            $billings = $billings->where('_sla_status', $request->sla_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $billings = $billings->filter(fn ($b) => str_contains($b->pelayanan_id, $search));
        }

        $summary = [
            'MENUNGGU_PENILAIAN' => 0,
            'DALAM_BATAS' => 0,
            'LEWAT_BATAS' => 0,
            'SELESAI_TEPAT_WAKTU' => 0,
            'SELESAI_TERLAMBAT' => 0,
        ];
        foreach ($billings as $billing) {
            $summary[$billing->_sla_status] = ($summary[$billing->_sla_status] ?? 0) + 1;
        }

        $billings = $billings->sortBy(function ($b) {
            // Prioritaskan yang lewat batas / dalam batas di atas
            return match ($b->_sla_status) {
                'LEWAT_BATAS' => 0,
                'DALAM_BATAS' => 1,
                'MENUNGGU_PENILAIAN' => 2,
                'SELESAI_TERLAMBAT' => 3,
                'SELESAI_TEPAT_WAKTU' => 4,
                default => 5,
            };
        })->values();

        return view('reports.sla', [
            'billings' => $billings,
            'summary' => $summary,
            'statusLabels' => PelayananBilling::slaStatusLabels(),
        ]);
    }
}
