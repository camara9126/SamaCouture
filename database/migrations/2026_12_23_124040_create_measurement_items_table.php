<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('measurement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('measurement_sheet_id')->constrained()->cascadeOnDelete();
            $table->string('label');          // ex: Tour de poitrine
            $table->string('value');          // ex: 92 (string pour flexibilité: 92.5, 1m20...)
            $table->string('unit', 10)->default('cm'); // cm, inch, m...
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['measurement_sheet_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('measurement_items');
    }
};