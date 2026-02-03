<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title');       // Project title
            $table->text('description');   // Short description
            $table->text('details')->nullable(); // Optional detailed info
            $table->string('icon')->nullable();  // Icon class or image path
            $table->string('image')->nullable(); // Optional project image
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
