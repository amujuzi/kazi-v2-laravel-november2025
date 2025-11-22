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
        Schema::create('student_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_trans_id')->constrained('shift_transactions');
            $table->string('host_name');
            $table->string('host_netid');
            $table->string('guest_name');
            $table->string('guest_id_type'); // Emirates ID, Passport, etc.
            $table->string('guest_id_number');
            $table->timestamp('sign_in_time');
            $table->timestamp('sign_out_time')->nullable();
            $table->string('status')->default('signed_in'); // signed_in, signed_out
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_guests');
    }
};
