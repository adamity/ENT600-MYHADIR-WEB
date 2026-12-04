<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('classroom_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('academic_year');
            $table->date('joined_on');
            $table->date('left_on')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'academic_year']);
            $table->index(['classroom_id', 'academic_year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrolments');
    }
};
