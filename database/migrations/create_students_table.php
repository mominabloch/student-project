<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: CreateStudentsTable
 * 
 * This migration creates the 'students' table in the MySQL database.
 * It contains all fields required for the Student Management System.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the 'students' table with necessary columns.
     */
    public function up(): void
    {
        if (!Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $table) {
                // 1. Automatic unique Student ID (Primary Key)
                $table->id();

                // 2. Full Name of the student
                $table->string('student_name', 100);

                // 3. Father's Name of the student
                $table->string('father_name', 100);

                // 4. Student Email (Unique for each student)
                $table->string('email', 100)->unique();

                // 5. Contact Phone Number
                $table->string('phone', 20);

                // 6. Gender (Male, Female, Other)
                $table->enum('gender', ['Male', 'Female', 'Other']);

                // 7. Date of Birth
                $table->date('dob');

                // 8. Class / Grade / Standard
                $table->string('class', 50);

                // 9. Residential Address
                $table->text('address');

                // 10. Automatic timestamps: created_at & updated_at
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     * Drops the 'students' table if rolling back.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
