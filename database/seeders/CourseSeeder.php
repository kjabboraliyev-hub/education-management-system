<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = User::teachers()->get();

        $courses = [
            [
                'name' => 'Introduction to Programming',
                'code' => 'CS101',
                'description' => 'Learn the fundamentals of programming using Python',
                'credits' => 4,
                'semester' => 'Fall 2026',
                'teacher_index' => 0,
            ],
            [
                'name' => 'Data Structures and Algorithms',
                'code' => 'CS201',
                'description' => 'Advanced programming concepts and algorithmic thinking',
                'credits' => 4,
                'semester' => 'Fall 2026',
                'teacher_index' => 0,
            ],
            [
                'name' => 'Calculus I',
                'code' => 'MATH101',
                'description' => 'Differential and integral calculus',
                'credits' => 3,
                'semester' => 'Fall 2026',
                'teacher_index' => 1,
            ],
            [
                'name' => 'Linear Algebra',
                'code' => 'MATH201',
                'description' => 'Vectors, matrices, and linear transformations',
                'credits' => 3,
                'semester' => 'Spring 2027',
                'teacher_index' => 1,
            ],
            [
                'name' => 'Physics I: Mechanics',
                'code' => 'PHYS101',
                'description' => 'Classical mechanics and motion',
                'credits' => 4,
                'semester' => 'Fall 2026',
                'teacher_index' => 2,
            ],
            [
                'name' => 'Physics II: Electromagnetism',
                'code' => 'PHYS201',
                'description' => 'Electricity, magnetism, and waves',
                'credits' => 4,
                'semester' => 'Spring 2027',
                'teacher_index' => 2,
            ],
            [
                'name' => 'General Chemistry',
                'code' => 'CHEM101',
                'description' => 'Introduction to chemical principles',
                'credits' => 4,
                'semester' => 'Fall 2026',
                'teacher_index' => 3,
            ],
            [
                'name' => 'Organic Chemistry',
                'code' => 'CHEM201',
                'description' => 'Study of carbon-based compounds',
                'credits' => 4,
                'semester' => 'Spring 2027',
                'teacher_index' => 3,
            ],
            [
                'name' => 'English Literature',
                'code' => 'ENG101',
                'description' => 'Survey of classic and modern literature',
                'credits' => 3,
                'semester' => 'Fall 2026',
                'teacher_index' => 4,
            ],
            [
                'name' => 'Creative Writing',
                'code' => 'ENG201',
                'description' => 'Develop your creative writing skills',
                'credits' => 3,
                'semester' => 'Spring 2027',
                'teacher_index' => 4,
            ],
        ];

        foreach ($courses as $courseData) {
            $teacher = $teachers[$courseData['teacher_index']];
            
            $course = Course::create([
                'teacher_id' => $teacher->id,
                'name' => $courseData['name'],
                'code' => $courseData['code'],
                'description' => $courseData['description'],
                'credits' => $courseData['credits'],
                'semester' => $courseData['semester'],
                'is_active' => true,
            ]);

            // Create lessons for each course
            $this->createLessonsForCourse($course);
        }
    }

    private function createLessonsForCourse($course)
    {
        $startDate = Carbon::now()->addDays(7);
        $lessonTopics = [
            'Introduction and Overview',
            'Fundamental Concepts',
            'Advanced Topics Part 1',
            'Advanced Topics Part 2',
            'Practical Applications',
            'Case Studies',
            'Review and Practice',
            'Final Assessment Preparation',
        ];

        foreach ($lessonTopics as $index => $topic) {
            Lesson::create([
                'course_id' => $course->id,
                'title' => $topic,
                'description' => "Detailed exploration of {$topic} in {$course->name}",
                'date' => $startDate->copy()->addWeeks($index),
                'start_time' => '10:00:00',
                'duration' => 90, // 90 minutes
            ]);
        }
    }
}
