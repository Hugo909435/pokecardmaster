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
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->enum('state', ['start', 'end'])->default('start');
            $table->dateTime('created_at');
            $table->dateTime('completed_at')->nullable();
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('responder_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('offered_card_id')->nullable()->constrained('cards')->onDelete('cascade');
            $table->foreignId('requested_card_id')->constrained('cards')->onDelete('cascade');

            $table->dateTime('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
