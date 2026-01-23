<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('config_locations', function (Blueprint $table) {
            $table->string('nama_lokasi')->after('id')->nullable();
            $table->boolean('is_active')->after('nama_lokasi')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('config_locations', function (Blueprint $table) {
            //
        });
    }
};
