<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("baloks", function (Blueprint $table) {
            $table->id();
            $table->double("panjang");
            $table->double("lebar");
            $table->double("tinggi");
            $table->double("luas_permukaan");
            $table->double("volume");
            $table
                ->foreignId("user_id")
                ->nullable()
                ->constrainer()
                ->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("baloks");
    }
};
