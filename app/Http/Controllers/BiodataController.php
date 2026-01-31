<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function showPageBiodata()
    {
        $user = auth()->user()->all();
        return view("home.biodata", compact("user"));
    }

}
