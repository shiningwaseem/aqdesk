<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('title');

            $table->string('slug')
                ->unique();

            $table->enum('type', [
                'event',
                'webinar',
            ]);

            $table->longText('description');

            $table->string('location')
                ->nullable();

            $table->string('meeting_url')
                ->nullable();

            $table->dateTime('starts_at');

            $table->dateTime('ends_at')
                ->nullable();

            $table->unsignedInteger('capacity')
                ->nullable();

            $table->enum('status', [
                'draft',
                'published',
                'completed',
                'cancelled',
            ])->default('draft');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
