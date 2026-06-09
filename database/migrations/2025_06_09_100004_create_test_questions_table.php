<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_questions', function (Blueprint $table) {
            $table->id();
            $table->string('language')->default('İngilizce'); // hangi dil testi
            $table->text('question');
            $table->json('options');             // ["...","...","...","..."]
            $table->unsignedTinyInteger('correct_index'); // 0-based
            $table->string('level')->default('A1');       // soru hangi seviyeyi ölçer
            $table->unsignedInteger('points')->default(1);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_questions');
    }
};
