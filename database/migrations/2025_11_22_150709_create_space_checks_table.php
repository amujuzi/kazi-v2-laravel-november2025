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
        Schema::create('space_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_trans_id')->constrained('shift_transactions');
            $table->string('space_name');
            $table->string('status'); // secure, unlocked, issue_found
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('space_checks');
    }
};
