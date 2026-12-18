<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stats', function (Blueprint $table): void {
            $table->dropUnique(['year']);
            $table->unsignedTinyInteger('month')->default(1)->after('year');
            $table->unique(['year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::table('stats', function (Blueprint $table): void {
            $table->dropUnique(['year', 'month']);
            $table->dropColumn('month');
            $table->unique('year');
        });
    }
};
