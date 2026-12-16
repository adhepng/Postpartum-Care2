<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 220);
            $table->string('category', 30)->default('Mental');
            $table->string('cat_label', 80);
            $table->string('author', 150);
            $table->string('read_time', 40)->default('3 mnt baca');
            $table->text('snippet');
            $table->longText('content')->nullable();
            $table->boolean('is_validated')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
