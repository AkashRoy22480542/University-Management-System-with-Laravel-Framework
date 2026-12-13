<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['department_id', 'student_id', 'name', 'email', 'phone', 'admission_date'];

    protected function casts(): array
    {
        return ['admission_date' => 'date'];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /** Credit weighted CGPA of graded courses, or null if nothing is graded. */
    public function cgpa(): ?float
    {
        $graded = $this->enrollments->whereNotNull('marks');
        $credits = $graded->sum(fn ($e) => $e->course->credit);

        if ($credits === 0) {
            return null;
        }

        return round($graded->sum(fn ($e) => $e->gradePoint() * $e->course->credit) / $credits, 2);
    }
}
