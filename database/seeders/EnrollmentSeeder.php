<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::students()->get();
        $courses = Course::all();

        // Enroll each student in 3-5 random courses
        foreach ($students as $student) {
            $numberOfCourses = rand(3, 5);
            $selectedCourses = $courses->random($numberOfCourses);

            foreach ($selectedCourses as $course) {
                $course->students()->attach($student->id, [
                    'enrolled_at' => now()->subDays(rand(1, 30)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
