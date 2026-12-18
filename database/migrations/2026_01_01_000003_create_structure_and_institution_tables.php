<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('structures', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('group');
            $table->string('period')->nullable();
            $table->text('tugas')->nullable();
            $table->string('photo_url')->nullable();
            $table->foreignId('above')->nullable()->constrained('structures')->nullOnDelete();
            $table->foreignId('below')->nullable()->constrained('structures')->nullOnDelete();
            $table->foreignId('par')->nullable()->constrained('structures')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('institution_type');
            $table->string('institution_name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('institution_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('name');
            $table->string('title');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_members');
        Schema::dropIfExists('institutions');
        Schema::dropIfExists('structures');
    }
};
