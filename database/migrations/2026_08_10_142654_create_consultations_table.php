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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();

            $table->string('reference')
                ->unique();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('subject');

            $table->longText('details');

            $table->dateTime('preferred_at')
                ->nullable();

            $table->dateTime('scheduled_at')
                ->nullable();

            $table->longText('proposal_text')
                ->nullable();

            $table->enum('proposal_status', [
                'none',
                'pending',
                'accepted',
                'rejected',
            ])->default('none');

            $table->enum('status', [
                'requested',
                'proposal_sent',
                'scheduled',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('requested');

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
