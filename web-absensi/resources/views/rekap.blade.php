@extends('layouts.app')

@section('title', 'Rekap Absensi Saya')

@section('content')
<h1>Rekap Absensi Bulan Ini</h1>
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php
                $absensis = Auth::user()->absensis()->whereMonth('tanggal', now())->get();
            @endphp
            @foreach($absensis as $absensi)
            <tr>
                <td>{{ $absensi->tanggal->format('d/m') }}</td>
                <td>{{ $absensi->jam_masuk }}</td>
                <td>{{ $absensi->jam_keluar ?? '-' }}</td>
                <td>{{ ucfirst($absensi->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
