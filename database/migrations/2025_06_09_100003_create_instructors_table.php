<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('title')->nullable();          // Kıdemli İngilizce Eğitmeni
            $table->json('languages')->nullable();        // ["İngilizce","Almanca"]
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->json('certifications')->nullable();   // ["CELTA","TESOL"]
            $table->unsignedInteger('experience_years')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
