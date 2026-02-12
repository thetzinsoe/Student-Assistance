<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('study_notes', function ($table) {
            $table->id();
            $table->text('content');
            $table->string('source')->nullable();
            $table->timestamps();
        });

        // Add the vector column (384 dimensions for Hugging Face)
        DB::statement('ALTER TABLE study_notes ADD COLUMN embedding vector(384)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_notes');
    }
};
