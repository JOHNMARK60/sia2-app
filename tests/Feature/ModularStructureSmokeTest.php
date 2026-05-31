<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ModularStructureSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_and_courses_module_routes_render_records(): void
    {
        Student::create([
            'student_no' => '2026-0001',
            'name' => 'Maria Santos',
            'email' => 'maria.santos@example.com',
        ]);

        Course::create([
            'course_code' => 'IT312L',
            'course_name' => 'System Integration and Architecture 2',
            'units' => 3,
        ]);

        $this->assertSame(
            'App\Modules\Students\Controllers\StudentController@index',
            Route::getRoutes()->getByName('students.index')->getActionName()
        );

        $this->assertSame(
            'App\Modules\Courses\Controllers\CourseController@index',
            Route::getRoutes()->getByName('courses.index')->getActionName()
        );

        $this->get('/students')
            ->assertOk()
            ->assertSee('Student List')
            ->assertSee('2026-0001')
            ->assertSee('Maria Santos');

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Course Catalog')
            ->assertSee('IT312L')
            ->assertSee('System Integration and Architecture 2');
    }
}
