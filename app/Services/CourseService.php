<?php

namespace App\Services;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CourseService
{
    /**
     * Get all courses with optional filters.
     */
    public function getAllCourses($filters = [], $perPage = 15)
    {
        $query = Course::with(['teacher', 'lessons']);

        if (isset($filters['semester'])) {
            $query->bySemester($filters['semester']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['teacher_id'])) {
            $query->where('teacher_id', $filters['teacher_id']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get course by ID with all relationships.
     */
    public function getCourseById($id)
    {
        return Course::with(['teacher', 'lessons', 'students', 'grades'])
            ->withCount('students')
            ->findOrFail($id);
    }

    /**
     * Create a new course.
     */
    public function createCourse(array $courseData)
    {
        return Course::create($courseData);
    }

    /**
     * Update course.
     */
    public function updateCourse($id, array $courseData)
    {
        $course = Course::findOrFail($id);
        $course->update($courseData);
        return $course->fresh();
    }

    /**
     * Delete course.
     */
    public function deleteCourse($id)
    {
        $course = Course::findOrFail($id);
        return $course->delete();
    }

    /**
     * Enroll student in course.
     */
    public function enrollStudent($courseId, $studentId)
    {
        $course = Course::findOrFail($courseId);
        $student = User::students()->findOrFail($studentId);

        if ($course->students()->where('student_id', $studentId)->exists()) {
            throw new \Exception('Student is already enrolled in this course.');
        }

        $course->students()->attach($studentId, [
            'enrolled_at' => now(),
        ]);

        return true;
    }

    /**
     * Unenroll student from course.
     */
    public function unenrollStudent($courseId, $studentId)
    {
        $course = Course::findOrFail($courseId);
        $course->students()->detach($studentId);
        
        // Also delete any grades for this student in this course
        $course->grades()->where('student_id', $studentId)->delete();

        return true;
    }

    /**
     * Get course statistics.
     */
    public function getCourseStatistics()
    {
        return [
            'total_courses' => Course::count(),
            'active_courses' => Course::active()->count(),
            'total_enrollments' => DB::table('course_student')->count(),
            'courses_by_semester' => Course::select('semester', DB::raw('count(*) as count'))
                ->groupBy('semester')
                ->get(),
        ];
    }

    /**
     * Get courses for a specific teacher.
     */
    public function getCoursesByTeacher($teacherId, $perPage = 15)
    {
        return Course::where('teacher_id', $teacherId)
            ->with(['lessons', 'students'])
            ->withCount('students')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get courses for a specific student.
     */
    public function getCoursesByStudent($studentId)
    {
        return Course::whereHas('students', function($query) use ($studentId) {
                $query->where('student_id', $studentId);
            })
            ->with(['teacher', 'lessons'])
            ->get();
    }

    /**
     * Get available semesters.
     */
    public function getAvailableSemesters()
    {
        return Course::select('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');
    }
}
