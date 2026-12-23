<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menu_column_settings') || ! Schema::hasColumn('menu_column_settings', 'updated_by')) {
            return;
        }

        // RTM users use UUID primary keys, so updated_by must not be an integer.
        DB::statement('ALTER TABLE `menu_column_settings` MODIFY `updated_by` VARCHAR(36) NULL');
    }

    public function down(): void
    {
        if (! Schema::hasTable('menu_column_settings') || ! Schema::hasColumn('menu_column_settings', 'updated_by')) {
            return;
        }

        // Keep UUID values safe on rollback rather than coercing them to integers.
        // The column intentionally remains VARCHAR(36).
    }
};
