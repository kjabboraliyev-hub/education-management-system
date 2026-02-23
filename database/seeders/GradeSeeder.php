<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::with(['students', 'teacher'])->get();

        foreach ($courses as $course) {
            // Grade 70% of enrolled students (some students don't have grades yet)
            $studentsToGrade = $course->students->random(
                min(ceil($course->students->count() * 0.7), $course->students->count())
            );

            foreach ($studentsToGrade as $student) {
                $numericGrade = $this->generateRealisticGrade();

                Grade::create([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'grade' => $numericGrade,
                    'remarks' => $this->generateRemarks($numericGrade),
                    'graded_by' => $course->teacher_id,
                    'graded_at' => now()->subDays(rand(1, 15)),
                ]);
            }
        }
    }

    private function generateRealisticGrade()
    {
        // Generate grades with a normal distribution centered around 75-80
        $mean = 77;
        $stdDev = 10;
        
        // Box-Muller transform for normal distribution
        $u1 = mt_rand() / mt_getrandmax();
        $u2 = mt_rand() / mt_getrandmax();
        $z = sqrt(-2 * log($u1)) * cos(2 * pi() * $u2);
        
        $grade = $mean + $stdDev * $z;
        
        // Clamp between 0 and 100
        return max(0, min(100, round($grade, 2)));
    }

    private function generateRemarks($grade)
    {
        if ($grade >= 90) {
            $remarks = [
                'Excellent work! Outstanding performance.',
                'Exceptional understanding of the material.',
                'Excellent grasp of concepts. Keep it up!',
            ];
        } elseif ($grade >= 80) {
            $remarks = [
                'Very good work. Strong understanding.',
                'Good performance overall.',
                'Well done. Solid grasp of the material.',
            ];
        } elseif ($grade >= 70) {
            $remarks = [
                'Good effort. Room for improvement.',
                'Satisfactory work. Keep practicing.',
                'Decent understanding. Continue working hard.',
            ];
        } elseif ($grade >= 60) {
            $remarks = [
                'Passing grade. More study needed.',
                'Needs improvement. Please review the material.',
                'Adequate but could be better.',
            ];
        } else {
            $remarks = [
                'Needs significant improvement. Please see me.',
                'Requires additional support and study.',
                'Please schedule a meeting to discuss.',
            ];
        }

        return $remarks[array_rand($remarks)];
    }
}
