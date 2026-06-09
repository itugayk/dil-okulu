<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('language');                 // İngilizce, Almanca, Fransızca
            $table->string('category');                 // Genel, İş, Sınav Hazırlığı
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();         // emoji / heroicon
            $table->string('level_range')->nullable();  // A1 - C1
            $table->string('exam_type')->nullable();    // IELTS / TOEFL / YDS
            $table->json('highlights')->nullable();     // bullet list
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
