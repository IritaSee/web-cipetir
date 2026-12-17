<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->json('requirements');
            $table->json('procedure');
            $table->string('processing_time');
            $table->string('fee');
            $table->string('form_file_url')->nullable();
            $table->timestamps();
        });

        Schema::create('potentials', function (Blueprint $table) {
            $table->id();
            $table->string('sector');
            $table->string('title');
            $table->string('price_label')->nullable();
            $table->text('description');
            $table->string('owner_or_manager');
            $table->string('contact_phone');
            $table->string('location_address');
            $table->string('thumbnail_url', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->string('category');
            $table->string('subject');
            $table->text('message');
            $table->string('attachment_url')->nullable();
            $table->string('status')->default('Menunggu Verifikasi');
            $table->text('admin_response')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('potentials');
        Schema::dropIfExists('services');
    }
};
