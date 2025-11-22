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
        Schema::create('building_visitors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shift_trans_id')->constrained('shift_transactions');
            $table->string('visitor_name');
            $table->string('visitor_id_info');
            $table->string('company')->nullable();
            $table->string('visit_reason');
            $table->timestamp('sign_in_time');
            $table->timestamp('sign_out_time')->nullable();
            $table->string('status')->default('signed_in'); // signed_in, signed_out
            $table->string('contact_number')->nullable();
            $table->string('work_permit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('building_visitors');
    }
};
