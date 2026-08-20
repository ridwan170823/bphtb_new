@extends('layouts.app')

@section('content')
    <x-pelayanan-table
        :pengajuans="$pengajuans"
        route-prefix="kepalabkd"
        filter-route="kepalabkd.persetujuan"
    />
@endsection
