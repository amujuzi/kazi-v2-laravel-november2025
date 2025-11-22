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
        Schema::create('lockouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_trans_id')->constrained('shift_transactions');
            $table->string('room');
            $table->string('requester_name');
            $table->string('requester_netid');
            $table->foreignId('responding_officer_id')->constrained('users');
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockouts');
    }
};
