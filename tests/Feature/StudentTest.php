<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a base student for tests that require an existing student
        Student::create([
            'student_name' => 'Alexander Hayes',
            'father_name'  => 'Robert Hayes',
            'email'        => 'alexander.hayes@example.com',
            'phone'        => '+1 (555) 234-5678',
            'gender'       => 'Male',
            'dob'          => '2006-03-14',
            'class'        => 'Grade 12 - Science',
            'address'      => '742 Evergreen Terrace, Springfield, OR',
        ]);
    }

    /**
     * Test that student index page loads successfully.
     */
    public function test_student_index_page_loads(): void
    {
        $response = $this->get(route('students.index'));

        $response->assertStatus(200);
        $response->assertSee('Student Directory');
        $response->assertSee('Alexander Hayes');
    }

    /**
     * Test that add student form loads.
     */
    public function test_add_student_page_loads(): void
    {
        $response = $this->get(route('students.create'));

        $response->assertStatus(200);
        $response->assertSee('Add New Student');
        $response->assertSee('Student Name');
    }

    /**
     * Test storing a new student with valid data.
     */
    public function test_store_new_student_successfully(): void
    {
        $data = [
            'student_name' => 'Oliver Queen',
            'father_name'  => 'Robert Queen',
            'email'        => 'oliver.queen@example.com',
            'phone'        => '+1 (555) 999-8888',
            'gender'       => 'Male',
            'dob'          => '2006-05-15',
            'class'        => 'Grade 12 - Archery',
            'address'      => 'Star City Manor, Star City',
        ];

        $response = $this->post(route('students.store'), $data);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'email' => 'oliver.queen@example.com',
            'student_name' => 'Oliver Queen',
        ]);
    }

    /**
     * Test validation requires mandatory fields.
     */
    public function test_store_validation_errors(): void
    {
        $response = $this->post(route('students.store'), []);

        $response->assertSessionHasErrors([
            'student_name',
            'father_name',
            'email',
            'phone',
            'gender',
            'dob',
            'class',
            'address',
        ]);
    }

    /**
     * Test viewing student profile details.
     */
    public function test_view_student_details(): void
    {
        $student = Student::first();

        $response = $this->get(route('students.show', $student->id));

        $response->assertStatus(200);
        $response->assertSee($student->student_name);
        $response->assertSee($student->father_name);
        $response->assertSee($student->email);
    }

    /**
     * Test editing student record.
     */
    public function test_edit_student_page_loads(): void
    {
        $student = Student::first();

        $response = $this->get(route('students.edit', $student->id));

        $response->assertStatus(200);
        $response->assertSee('Edit Student Information');
        $response->assertSee($student->student_name);
    }

    /**
     * Test updating student record.
     */
    public function test_update_student_successfully(): void
    {
        $student = Student::first();

        $data = [
            'student_name' => 'Alexander Hayes Updated',
            'father_name'  => 'Robert Hayes',
            'email'        => $student->email, // keeping same email
            'phone'        => '+1 (555) 234-9999',
            'gender'       => 'Male',
            'dob'          => '2006-03-14',
            'class'        => 'Grade 12 - Advanced Science',
            'address'      => '742 Evergreen Terrace, Springfield, OR',
        ];

        $response = $this->put(route('students.update', $student->id), $data);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'student_name' => 'Alexander Hayes Updated',
            'class' => 'Grade 12 - Advanced Science',
        ]);
    }

    /**
     * Test deleting a student.
     */
    public function test_delete_student_successfully(): void
    {
        $student = Student::create([
            'student_name' => 'Temporary Student',
            'father_name'  => 'Temp Father',
            'email'        => 'temp.student@example.com',
            'phone'        => '1234567890',
            'gender'       => 'Other',
            'dob'          => '2007-01-01',
            'class'        => 'Temp Class',
            'address'      => '123 Temp Road',
        ]);

        $response = $this->delete(route('students.destroy', $student->id));

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }
}
