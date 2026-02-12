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
        // If this runs without error, your RAG server is ready!
        DB::statement('CREATE TABLE test_items (id serial PRIMARY KEY, embedding vector(384));');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
