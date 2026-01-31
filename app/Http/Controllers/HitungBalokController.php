<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class HitungBalokController extends Controller
{
    public function showPageBalok()
    {
        return view(("home.balok"));
    }

    public function storeBalok(Request $request)
    {
        $validatedData = $request->validate([
            "panjang"=> "required|numeric|min:0.01",
            "lebar"=> "required|numeric|min:0.01",
            "tinggi"=> "required|numeric|min:0.01",
        ]);

        $panjang = $validatedData["panjang"];
        $lebar = $validatedData["lebar"];
        $tinggi = $validatedData["tinggi"];

        $volume = $validatedData["panjang"] * $validatedData["lebar"] * $validatedData["tinggi"];
        $luas_permukaan = 2 * ($validatedData["panjang"] * $validatedData["lebar"] + $validatedData["panjang"] * $validatedData["tinggi"] + $validatedData["lebar"] * $validatedData["tinggi"]);

        auth()->user()->baloks()->create([
            "panjang"=> $panjang,
            "lebar"=> $lebar,
            "tinggi"=>$tinggi,
            "volume"=> $volume,
            "luas_permukaan"=> $luas_permukaan,
        ]);

        return redirect()->back()->with("hasil_perhitungan", [
            "panjang"=> $panjang,
            "lebar"=> $lebar,
            "tinggi"=>$tinggi,
            "volume"=> $volume,
            "luas_permukaan"=> $luas_permukaan,
        ]);
    }
}
