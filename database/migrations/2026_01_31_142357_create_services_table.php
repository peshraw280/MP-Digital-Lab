<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');         // Service title
            $table->string('slug')->unique(); // Unique slug for tab
            $table->string('icon');          // FontAwesome icon class
            $table->text('description');     // Service description
            $table->json('list_items');      // Bullet points as JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
