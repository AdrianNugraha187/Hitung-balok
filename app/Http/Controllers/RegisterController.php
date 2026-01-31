<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Tambahkan baris ini

class RegisterController extends Controller
{
    public function showPageRegister()
    {
        return view("auth.register");
    }

    public function storeRegister(Request $request)
    {
        $validatedData = $request->validate([
            "name" => "string|required|min:8|max:255",
            "email" => "required|min:8|email|unique:users",
            "password" => "required|min:8|confirmed",
            "role" => "string|required|in:guru,siswa,lainnya",
            "school" => "string|required",
        ]);

        $validatedData["password"] = Hash::make($validatedData["password"]);

        User::create($validatedData);

        return redirect()
            ->route("login")
            ->with("success", "akun sudah berhasil dibuat");
    }
}
