<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('ibu')->index()->after('password');
            $table->longText('avatar')->nullable()->after('role');
            $table->text('bio')->nullable()->after('avatar');
            $table->string('phone', 30)->nullable()->after('bio');
            $table->date('birth_date')->nullable()->after('phone');
            $table->date('delivery_date')->nullable()->after('birth_date');
            $table->unsignedSmallInteger('phase_day')->nullable()->after('delivery_date');
            $table->string('specialization')->nullable()->after('phase_day');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'avatar',
                'bio',
                'phone',
                'birth_date',
                'delivery_date',
                'phase_day',
                'specialization',
            ]);
        });
    }
};
