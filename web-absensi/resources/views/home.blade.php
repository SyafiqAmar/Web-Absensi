@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="jumbotron text-center">
    <h1 class="display-4">Selamat Datang di Web Absensi</h1>
    <p class="lead">Kelola absensi karyawan dengan mudah.</p>
    @guest
        <a href="/login" class="btn btn-primary btn-lg">Login</a>
        <a href="/register" class="btn btn-secondary btn-lg">Register</a>
    @else
        <a href="/absensi" class="btn btn-primary btn-lg">Buat Absensi</a>
        @if(auth()->user()->role === 'admin')
            <a href="/admin/dashboard" class="btn btn-success btn-lg">Dashboard Admin</a>
        @endif
    @endguest
</div>
@endsection
