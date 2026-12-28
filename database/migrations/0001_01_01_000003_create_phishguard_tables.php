<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password');
            $table->unsignedInteger('points')->default(0)->after('role');
        });

        Schema::create('scenarios', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['sms', 'email', 'website', 'call']);
            $table->string('title');
            $table->string('sender')->nullable();
            $table->string('url')->nullable();
            $table->text('content');
            $table->boolean('is_scam');
            $table->text('explanation');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->unsignedTinyInteger('total');
            $table->string('risk_level');
            $table->timestamps();
        });

        Schema::create('attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('scenario_id')->constrained()->cascadeOnDelete();
            $table->boolean('chosen_scam');
            $table->boolean('correct');
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('attempt_answers');
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('scenarios');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'points']);
        });
    }
};
