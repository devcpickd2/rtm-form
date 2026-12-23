<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('menu_column_settings')) return;
        Schema::create('menu_column_settings', function (Blueprint $table) {
            $table->id();
            $table->string('module', 80);
            $table->string('column_key', 190);
            $table->string('column_label', 190);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->unique(['module', 'column_key']);
        });
    }
    public function down(): void { Schema::dropIfExists('menu_column_settings'); }
};
