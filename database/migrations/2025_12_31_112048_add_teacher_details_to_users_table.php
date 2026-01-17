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
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('current_address')->nullable();
            $table->string('qualification')->nullable();
            $table->boolean('has_experience')->default(false);
            $table->text('experience_details')->nullable();
            $table->text('reference_info')->nullable();
            $table->string('assigned_class')->nullable(); // e.g., "Grade 10A"
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['subject_id']);
            $table->dropColumn([
                'gender',
                'place_of_birth',
                'current_address',
                'qualification',
                'has_experience',
                'experience_details',
                'reference_info',
                'assigned_class',
                'subject_id'
            ]);
        });
    }
};
