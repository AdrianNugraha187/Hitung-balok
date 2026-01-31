<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\HitungBalokController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\UpdateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BiodataController;


Route::get("/", [HeroController::class, "showPage"])->name("balok");

Route::get("/login", [LoginController::class, "showPageLogin"])->name("login");
Route::post("/login", [LoginController::class, "storeLogin"])->name("login.post");


Route::get("/register", [RegisterController::class, "showPageRegister"])->name(
    "register",
);
Route::post("/register", [RegisterController::class, "storeRegister"])->name(
    "register.post",
);

Route::get("/dashboard", [HomeController::class, "showPageHome"])->name("dashboard")->middleware('auth');

Route::get("/biodata", [BiodataController::class, "showPageBiodata"])->name("biodata")->middleware('auth');

Route::get("/biodata-update", [UpdateController::class, "showPageUpdate"])->name("biodata-update")->middleware('auth');
Route::patch("/biodata-update", [UpdateController::class, "update"])->name("biodata-update.patch")->middleware('auth');


Route::get("/riwayat", [RiwayatController::class, "showPageRiwayat"])->name("riwayat")->middleware('auth');
Route::delete("/riwayat/{id}", [RiwayatController::class, "deleteRiwayat"])->name("riwayat.delete")->middleware('auth');
Route::post("/riwayat", [RiwayatController::class, "logout"])->name("riwayat.post")->middleware('auth');

Route::get("/artikel", [ArtikelController::class, "showPageArtikel"])->name("artikel")->middleware('auth');


Route::get("/hitung-balok", [HitungBalokController::class, "showPageBalok"])->name("hitung-balok")->middleware('auth');
Route::post("/hitung-balok", [HitungBalokController::class, "storeBalok"])->name("hitung-balok.post")->middleware('auth');

