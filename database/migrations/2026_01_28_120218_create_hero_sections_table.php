<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('logo_main');
            $table->string('logo_sub');
            $table->string('subtitle');
            $table->text('description');
            $table->string('button_one_text');
            $table->string('button_one_link');
            $table->string('button_two_text');
            $table->string('button_two_link');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};
