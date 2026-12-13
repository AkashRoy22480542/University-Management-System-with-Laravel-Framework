<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'course_id', 'marks'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function letterGrade(): ?string
    {
        return $this->grade()[0] ?? null;
    }

    public function gradePoint(): ?float
    {
        return $this->grade()[1] ?? null;
    }

    private function grade(): ?array
    {
        if ($this->marks === null) {
            return null;
        }

        foreach (config('university.grades') as $minimum => $grade) {
            if ($this->marks >= $minimum) {
                return $grade;
            }
        }

        return null;
    }
}
