<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

/**
 * DatabaseSeeder
 * 
 * Populates the 'students' table with realistic sample data
 * so beginners can immediately test all features (view, edit, delete, search).
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sample student records for demonstration
        $sampleStudents = [
            [
                'student_name' => 'Alexander Hayes',
                'father_name'  => 'Robert Hayes',
                'email'        => 'alexander.hayes@example.com',
                'phone'        => '+1 (555) 234-5678',
                'gender'       => 'Male',
                'dob'          => '2006-03-14',
                'class'        => 'Grade 12 - Science',
                'address'      => '742 Evergreen Terrace, Springfield, OR',
            ],
            [
                'student_name' => 'Sophia Montgomery',
                'father_name'  => 'David Montgomery',
                'email'        => 'sophia.m@example.com',
                'phone'        => '+1 (555) 345-6789',
                'gender'       => 'Female',
                'dob'          => '2007-08-22',
                'class'        => 'Grade 11 - Commerce',
                'address'      => '1004 Pinecrest Avenue, Portland, OR',
            ],
            [
                'student_name' => 'Marcus Vance',
                'father_name'  => 'Edward Vance',
                'email'        => 'marcus.vance@example.com',
                'phone'        => '+1 (555) 456-7890',
                'gender'       => 'Male',
                'dob'          => '2005-11-09',
                'class'        => 'Grade 12 - Arts',
                'address'      => '320 Elmwood Blvd, Eugene, OR',
            ],
            [
                'student_name' => 'Emily Chen',
                'father_name'  => 'Jonathan Chen',
                'email'        => 'emily.chen@example.com',
                'phone'        => '+1 (555) 567-8901',
                'gender'       => 'Female',
                'dob'          => '2008-01-30',
                'class'        => 'Grade 10 - General',
                'address'      => '88 Blossom Hill Road, Salem, OR',
            ],
            [
                'student_name' => 'Jordan Taylor',
                'father_name'  => 'Michael Taylor',
                'email'        => 'jordan.taylor@example.com',
                'phone'        => '+1 (555) 678-9012',
                'gender'       => 'Other',
                'dob'          => '2006-06-18',
                'class'        => 'Grade 12 - Science',
                'address'      => '55 Riverfront Way, Corvallis, OR',
            ],
            [
                'student_name' => 'Daniel Ramirez',
                'father_name'  => 'Carlos Ramirez',
                'email'        => 'daniel.ramirez@example.com',
                'phone'        => '+1 (555) 789-0123',
                'gender'       => 'Male',
                'dob'          => '2007-04-12',
                'class'        => 'Grade 11 - Computer Science',
                'address'      => '412 Oakridge Court, Beaverton, OR',
            ],
        ];

        foreach ($sampleStudents as $student) {
            // Check if record already exists by email before creating
            Student::firstOrCreate(
                ['email' => $student['email']],
                $student
            );
        }
    }
}
