<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'staff'] as $role) {
            User::updateOrCreate(
                ['email' => "{$role}@example.com"],
                ['name' => ucfirst($role), 'role' => $role, 'password' => config('university.demo_password')],
            );
        }

        if (Department::exists()) {
            return;
        }

        $catalog = [
            'CSE' => ['Computer Science & Engineering', ['Structured Programming', 'Data Structures', 'Database Systems', 'Web Engineering']],
            'EEE' => ['Electrical & Electronic Engineering', ['Electrical Circuits', 'Digital Electronics', 'Power Systems']],
            'BBA' => ['Business Administration', ['Principles of Management', 'Financial Accounting', 'Marketing']],
            'ENG' => ['English', ['English Literature', 'Linguistics']],
        ];

        foreach ($catalog as $code => [$name, $titles]) {
            $department = Department::create(compact('code', 'name'));
            $teachers = Teacher::factory(3)->for($department)->create();

            $courses = collect($titles)->map(fn ($title, $i) => Course::factory()->for($department)->create([
                'code' => $code.'-'.(101 + $i),
                'title' => $title,
                'credit' => 3,
                'teacher_id' => $teachers->random()->id,
            ]));

            Student::factory(8)->for($department)->create()->each(function (Student $student) use ($courses) {
                foreach ($courses->random(2) as $course) {
                    $student->enrollments()->create(['course_id' => $course->id, 'marks' => rand(45, 95)]);
                }
            });
        }
    }
}
