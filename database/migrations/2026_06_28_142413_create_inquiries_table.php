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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('child_name');
            $table->date('child_dob');
            $table->string('parent_name');
            $table->string('email');
            $table->string('phone');
            $table->string('program_interested'); // e.g., 'Playgroup', 'Nursery', 'LKG', 'UKG'
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // 'pending', 'reviewed', 'contacted'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
