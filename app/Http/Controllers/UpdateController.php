<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UpdateController extends Controller
{
    public function showPageUpdate()
    {
        return view("home.update");
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $validatedData = $request->validate([
            "name"=> "string|required|max:255",
            "school"=> "string|required|max:255",
            "email"=> "string|required|max:255|unique:users,email," . $user->id,
        ]);
        $user->update($validatedData);

        return redirect()->route("biodata")->with("Biodata berhasil di update");
    }
}
