@extends('layouts.app')

@section('title', 'Absensi Hari Ini')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Absensi {{ $today->format('d F Y') }}</h3>
            </div>
            <div class="card-body">
                @if($absensi)
                    <div class="alert alert-info">
                        <strong>Status:</strong> {{ ucfirst($absensi->status) }}<br>
                        Masuk: {{ $absensi->jam_masuk }}<br>
                        Keluar: {{ $absensi->jam_keluar ?? 'Belum' }}
                    </div>
                    @if(!$absensi->jam_keluar)
                        <form method="POST" action="/absensi">
                            @csrf
                            <input type="hidden" name="jam_keluar" value="{{ now()->format('H:i:s') }}">
                            <input type="hidden" name="status" value="hadir">
                            <button type="submit" class="btn btn-success">Clock Out</button>
                        </form>
                    @endif
                @else
                    <form method="POST" action="/absensi">
                        @csrf
                        <div class="mb-3">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" value="{{ $today->format('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="hadir">Hadir</option>
                                <option value="alpha">Alpha</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Absensi</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
