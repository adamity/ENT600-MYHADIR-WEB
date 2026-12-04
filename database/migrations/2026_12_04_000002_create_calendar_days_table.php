<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_days', function (Blueprint $table) {
            $table->date('date')->primary();
            $table->boolean('is_school_day');
            $table->string('label')->nullable();
            $table->string('source')->default('auto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_days');
    }
};
