<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_standards', function (Blueprint $table) {
            $table->longText('text_value')->nullable()->after('target_value');
            $table->json('rules')->nullable()->after('text_value');
        });

        // Jenis standar kini juga mendukung teks dan aturan bersyarat.
        DB::statement("ALTER TABLE audit_standards MODIFY standard_type VARCHAR(30) NOT NULL DEFAULT 'range'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE audit_standards MODIFY standard_type ENUM('range','fixed') NOT NULL DEFAULT 'range'");
        Schema::table('audit_standards', function (Blueprint $table) {
            $table->dropColumn(['text_value', 'rules']);
        });
    }
};
