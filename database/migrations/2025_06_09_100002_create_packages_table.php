<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type');                      // Bireysel, Grup, Online
            $table->text('description')->nullable();
            $table->unsignedInteger('price')->default(0); // TL
            $table->string('price_period')->default('aylık');
            $table->string('duration')->nullable();       // 8 hafta
            $table->string('lessons_info')->nullable();   // Haftada 3 ders
            $table->unsignedInteger('quota')->nullable(); // kontenjan
            $table->string('level_recommendation')->nullable(); // A1 - B2
            $table->json('features')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
