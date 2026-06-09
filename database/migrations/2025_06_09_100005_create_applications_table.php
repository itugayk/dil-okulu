<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('language')->nullable();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('preferred_mode')->nullable();   // Online / Yüz yüze
            $table->string('level')->nullable();             // seviye testi sonucu
            $table->unsignedInteger('test_score')->nullable();
            $table->text('message')->nullable();
            $table->string('source')->default('registration'); // registration / level_test
            $table->string('status')->default('yeni');       // yeni, arandı, kayıt, iptal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
