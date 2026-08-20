@extends('layouts.app')

@section('content')
    <x-history-table
        title="Riwayat Persetujuan Kepala BKD"
        :pengajuans="$pengajuans"
        :status-options="$statusOptions"
        filter-route="kepalabkd.riwayat"
    />
@endsection
