<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('pertanyaans', function (Blueprint $table) {
        $table->foreignId('alternatif_id')->nullable()->after('id')->constrained('alternatifs')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('pertanyaans', function (Blueprint $table) {
        $table->dropForeign(['alternatif_id']);
        $table->dropColumn('alternatif_id');
    });
}
};
