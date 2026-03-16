<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $absensi = Absensi::where('user_id', $user->id)
                          ->whereDate('tanggal', $today)
                          ->first();

        return view('absensi', compact('absensi', 'today'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::parse($request->tanggal ?? now()->format('Y-m-d'));

        $absensi = Absensi::updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => $today],
            [
                'jam_masuk' => $request->jam_masuk ?? now()->format('H:i:s'),
                'jam_keluar' => $request->jam_keluar,
                'status' => $request->status ?? 'hadir',
                'notes' => $request->notes,
            ]
        );

        return redirect('/absensi')->with('success', 'Absensi berhasil disimpan.');
    }
}

