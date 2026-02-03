<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('location_title')->nullable();
            $table->text('location')->nullable();
            $table->string('phone_title')->nullable();
            $table->text('phone')->nullable();
            $table->string('email_title')->nullable();
            $table->text('email')->nullable();
            $table->string('hours_title')->nullable();
            $table->text('hours')->nullable();
            $table->text('social_links')->nullable(); // store as JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
