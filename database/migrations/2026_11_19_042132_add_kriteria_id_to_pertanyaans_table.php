<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pertanyaans', function (Blueprint $table) {
        $table->foreignId('kriteria_id')->nullable()->after('id')->constrained('kriterias')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('pertanyaans', function (Blueprint $table) {
        $table->dropForeign(['kriteria_id']);
        $table->dropColumn('kriteria_id');
    });
}
};
