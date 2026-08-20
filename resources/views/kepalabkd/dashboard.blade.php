@extends('layouts.app')

@section('content')
    <x-role-dashboard
        title="Dashboard Kepala Badan Keuangan Daerah"
        description="Ringkasan berkas BPHTB yang menunggu persetujuan akhir sebelum diterbitkan bukti persetujuan (SK/HAT)."
        :summary="$summary"
        :latest-pengajuans="$latestPengajuans"
        :status-labels="$statusLabels"
        :verification-route="route('kepalabkd.persetujuan')"
        detail-route-name="kepalabkd.show"
        cta-label="Kelola Persetujuan Akhir"
        empty-message="Belum ada pengajuan yang menunggu persetujuan akhir Kepala BKD."
    />
@endsection
