<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $absensis = Absensi::with('user')
                           ->whereDate('tanggal', $date)
                           ->paginate(10);

        $karyawans = User::karyawan()->get();

        return view('admin.dashboard', compact('absensis', 'karyawans', 'date'));
    }
}

