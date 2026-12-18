<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finances', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->unique();
            $table->string('type');
            $table->bigInteger('start_bal');
            $table->bigInteger('income');
            $table->bigInteger('expense');
            $table->timestamps();
        });

        Schema::create('justifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finance_id')->constrained('finances')->cascadeOnDelete();
            $table->string('title');
            $table->bigInteger('amount');
            $table->unsignedTinyInteger('progress_pct')->default(0);
            $table->string('photo_url', 500)->nullable();
            $table->text('info')->nullable();
            $table->timestamps();
        });

        Schema::create('stats', function (Blueprint $table) {
            $table->id();
            $table->integer('year')->unique();
            $table->integer('total_population');
            $table->integer('total_kk');
            $table->integer('male_population');
            $table->integer('female_population');
            $table->integer('total_dusun')->default(4);
            $table->integer('total_rt')->default(16);
            $table->integer('age_0_5');
            $table->integer('age_6_12');
            $table->integer('age_13_17');
            $table->integer('age_18_58');
            $table->integer('age_59_plus');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stats');
        Schema::dropIfExists('justifications');
        Schema::dropIfExists('finances');
    }
};
