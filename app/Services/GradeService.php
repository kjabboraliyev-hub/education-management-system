<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GradeService
{
    /**
     * Get all grades with optional filters.
     */
    public function getAllGrades($filters = [], $perPage = 15)
    {
        $query = Grade::with(['student', 'course', 'gradedBy']);

        if (isset($filters['student_id'])) {
            $query->forStudent($filters['student_id']);
        }

        if (isset($filters['course_id'])) {
            $query->forCourse($filters['course_id']);
        }

        if (isset($filters['teacher_id'])) {
            $query->where('graded_by', $filters['teacher_id']);
        }

        return $query->latest('graded_at')->paginate($perPage);
    }

    /**
     * Get grade by ID.
     */
    public function getGradeById($id)
    {
        return Grade::with(['student', 'course', 'gradedBy'])->findOrFail($id);
    }

    /**
     * Create or update a grade.
     */
    public function saveGrade(array $gradeData)
    {
        // Check if grade already exists
        $existingGrade = Grade::where('student_id', $gradeData['student_id'])
            ->where('course_id', $gradeData['course_id'])
            ->first();

        if ($existingGrade) {
            $existingGrade->update($gradeData);
            return $existingGrade->fresh();
        }

        return Grade::create($gradeData);
    }

    /**
     * Delete grade.
     */
    public function deleteGrade($id)
    {
        $grade = Grade::findOrFail($id);
        return $grade->delete();
    }

    /**
     * Get grades for a student.
     */
    public function getGradesForStudent($studentId)
    {
        return Grade::forStudent($studentId)
            ->with(['course', 'gradedBy'])
            ->latest('graded_at')
            ->get();
    }

    /**
     * Get grades for a course.
     */
    public function getGradesForCourse($courseId)
    {
        return Grade::forCourse($courseId)
            ->with(['student', 'gradedBy'])
            ->orderBy('grade', 'desc')
            ->get();
    }

    /**
     * Calculate student GPA.
     */
    public function calculateStudentGPA($studentId)
    {
        $grades = Grade::forStudent($studentId)
            ->with('course')
            ->get();

        if ($grades->isEmpty()) {
            return 0;
        }

        $totalPoints = 0;
        $totalCredits = 0;

        foreach ($grades as $grade) {
            $gradePoint = $this->convertGradeToPoint($grade->grade);
            $credits = $grade->course->credits;

            $totalPoints += $gradePoint * $credits;
            $totalCredits += $credits;
        }

        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : 0;
    }

    /**
     * Convert numeric grade to grade point (4.0 scale).
     */
    private function convertGradeToPoint($numericGrade)
    {
        if ($numericGrade >= 90) return 4.0;
        if ($numericGrade >= 80) return 3.0;
        if ($numericGrade >= 70) return 2.0;
        if ($numericGrade >= 60) return 1.0;
        return 0.0;
    }

    /**
     * Get grade statistics for a course.
     */
    public function getCourseGradeStatistics($courseId)
    {
        $grades = Grade::forCourse($courseId)->pluck('grade');

        if ($grades->isEmpty()) {
            return [
                'average' => 0,
                'highest' => 0,
                'lowest' => 0,
                'total_graded' => 0,
            ];
        }

        return [
            'average' => round($grades->average(), 2),
            'highest' => $grades->max(),
            'lowest' => $grades->min(),
            'total_graded' => $grades->count(),
            'grade_distribution' => $this->getGradeDistribution($grades),
        ];
    }

    /**
     * Get grade distribution (A, B, C, D, F counts).
     */
    private function getGradeDistribution($grades)
    {
        $distribution = [
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
            'F' => 0,
        ];

        foreach ($grades as $grade) {
            $letterGrade = Grade::calculateLetterGrade($grade);
            $distribution[$letterGrade]++;
        }

        return $distribution;
    }

    /**
     * Get students without grades for a course.
     */
    public function getUngradedStudents($courseId)
    {
        $course = Course::with('students')->findOrFail($courseId);
        $gradedStudentIds = Grade::forCourse($courseId)->pluck('student_id');

        return $course->students->whereNotIn('id', $gradedStudentIds);
    }

    /**
     * Bulk grade students.
     */
    public function bulkGradeStudents($courseId, array $gradesData, $gradedBy)
    {
        DB::transaction(function () use ($courseId, $gradesData, $gradedBy) {
            foreach ($gradesData as $gradeData) {
                $this->saveGrade([
                    'student_id' => $gradeData['student_id'],
                    'course_id' => $courseId,
                    'grade' => $gradeData['grade'],
                    'remarks' => $gradeData['remarks'] ?? null,
                    'graded_by' => $gradedBy,
                    'graded_at' => now(),
                ]);
            }
        });

        return true;
    }
}
