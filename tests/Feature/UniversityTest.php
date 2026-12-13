<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UniversityTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_main_pages_load(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $student = Student::first();

        foreach (['/', '/students', '/students/create', "/students/{$student->id}", "/students/{$student->id}/edit",
            '/teachers', '/teachers/create', '/courses', '/courses/create', '/departments', '/departments/create'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_student_can_be_enrolled_and_graded(): void
    {
        $student = Student::factory()->create();
        $course = Course::factory()->create();
        $this->actingAs($this->user('staff'));

        $this->post(route('enrollments.store', $student), ['course_id' => $course->id])->assertSessionHasNoErrors();
        $this->patch(route('enrollments.update', $student->enrollments()->first()), ['marks' => 82]);

        $this->assertSame(4.0, $student->fresh()->cgpa());
    }

    public function test_only_admin_can_delete_a_student(): void
    {
        $student = Student::factory()->create();

        $this->actingAs($this->user('staff'))->delete(route('students.destroy', $student))->assertForbidden();
        $this->actingAs($this->user('admin'))->delete(route('students.destroy', $student))->assertRedirect();

        $this->assertModelMissing($student);
    }
}
