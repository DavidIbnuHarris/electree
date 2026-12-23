<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_kuesioners', function (Blueprint $table) {
            $table->string('nama')->nullable()->after('user_id');
            $table->string('nim', 30)->nullable()->after('nama');
            $table->string('semester', 10)->nullable()->after('nim');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_kuesioners', function (Blueprint $table) {
            $table->dropColumn(['nama', 'nim', 'semester']);
        });
    }
};