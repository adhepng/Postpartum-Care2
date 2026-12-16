<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('relaxation_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->unsignedSmallInteger('duration')->default(3);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relaxation_sessions');
    }
};
