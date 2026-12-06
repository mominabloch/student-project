<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * Student Model
 * 
 * Represents the 'students' table in the database.
 * Uses Laravel's Eloquent ORM to interact with student records.
 */
class Student extends Model
{
    use HasFactory;

    /**
     * The database table associated with the model.
     *
     * @var string
     */
    protected $table = 'students';

    /**
     * The primary key associated with the table.
     * In MySQL this is 'id' and is auto-incrementing.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     * These correspond to the form inputs when creating or editing a student.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_name',
        'father_name',
        'email',
        'phone',
        'gender',
        'dob',
        'class',
        'address',
    ];

    /**
     * The attributes that should be cast to specific data types.
     * Casting 'dob' as date allows easy Carbon date manipulation.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'dob' => 'date',
    ];

    /**
     * Accessor: Format the Date of Birth nicely for display (e.g., "15 Oct 2005").
     * Usage in Blade: {{ $student->formatted_dob }}
     */
    public function getFormattedDobAttribute(): string
    {
        return $this->dob ? Carbon::parse($this->dob)->format('d M Y') : 'N/A';
    }

    /**
     * Accessor: Calculate the student's age dynamically based on DOB.
     * Usage in Blade: {{ $student->age }}
     */
    public function getAgeAttribute(): int
    {
        return $this->dob ? Carbon::parse($this->dob)->age : 0;
    }
}
