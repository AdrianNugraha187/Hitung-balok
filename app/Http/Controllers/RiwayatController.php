<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function showPageRiwayat()
    {
        $riwayats = auth()->user()->baloks()->latest()->get();
        return view("home.riwayat", compact("riwayats"));
    }

    public function deleteRiwayat($id)
    {
        $balok = auth()->user()->baloks()->findOrFail($id);
        $balok->delete();

        return redirect()->back()->with("data riwayat berhasil dihapus");
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
