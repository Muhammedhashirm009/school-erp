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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('admission_number')->unique();
            $table->string('class'); // e.g. LKG, UKG, etc.
            $table->string('status')->default('active'); // active, left, graduated
            $table->string('academic_year');
            $table->date('joining_date');
            $table->string('parent_name')->nullable();
            $table->string('parent_phone')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->string('left_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
