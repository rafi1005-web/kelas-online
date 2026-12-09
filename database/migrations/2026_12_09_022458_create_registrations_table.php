<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->unique(['course_id', 'email']); // 1 email hanya sekali per kelas
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
