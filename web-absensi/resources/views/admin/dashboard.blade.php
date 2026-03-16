@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Dashboard Admin - Absensi {{ $date }}</h1>
    <input type="date" id="dateFilter" value="{{ $date }}" class="form-control" style="width: 200px;" onchange="filterDate()">
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Karyawan</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $absensi)
            <tr>
                <td>{{ $absensi->user->name }}</td>
                <td>{{ $absensi->tanggal->format('d/m/Y') }}</td>
                <td>{{ $absensi->jam_masuk }}</td>
                <td>{{ $absensi->jam_keluar ?? '-' }}</td>
                <td><span class="badge bg-{{ $absensi->status === 'hadir' ? 'success' : 'warning' }}">{{ $absensi->status }}</span></td>
                <td>{{ $absensi->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $absensis->links() }}

<script>
function filterDate() {
    const date = document.getElementById('dateFilter').value;
    window.location.href = `/admin/dashboard?date=${date}`;
}
</script>
@endsection
