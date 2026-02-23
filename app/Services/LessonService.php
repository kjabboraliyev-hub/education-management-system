<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\Course;
use Carbon\Carbon;

class LessonService
{
    /**
     * Get all lessons for a course.
     */
    public function getLessonsByCourse($courseId, $upcoming = null)
    {
        $query = Lesson::where('course_id', $courseId);

        if ($upcoming === true) {
            $query->upcoming();
        } elseif ($upcoming === false) {
            $query->past();
        } else {
            $query->orderBy('date', 'asc')->orderBy('start_time', 'asc');
        }

        return $query->get();
    }

    /**
     * Get lesson by ID.
     */
    public function getLessonById($id)
    {
        return Lesson::with('course')->findOrFail($id);
    }

    /**
     * Create a new lesson.
     */
    public function createLesson(array $lessonData)
    {
        // Validate that the course exists
        Course::findOrFail($lessonData['course_id']);

        // Check for scheduling conflicts
        $this->checkSchedulingConflict($lessonData);

        return Lesson::create($lessonData);
    }

    /**
     * Update lesson.
     */
    public function updateLesson($id, array $lessonData)
    {
        $lesson = Lesson::findOrFail($id);

        // Check for scheduling conflicts (excluding current lesson)
        $this->checkSchedulingConflict($lessonData, $id);

        $lesson->update($lessonData);
        return $lesson->fresh();
    }

    /**
     * Delete lesson.
     */
    public function deleteLesson($id)
    {
        $lesson = Lesson::findOrFail($id);
        return $lesson->delete();
    }

    /**
     * Check for scheduling conflicts.
     */
    private function checkSchedulingConflict(array $lessonData, $excludeLessonId = null)
    {
        if (!isset($lessonData['course_id'], $lessonData['date'], $lessonData['start_time'])) {
            return;
        }

        $query = Lesson::where('course_id', $lessonData['course_id'])
            ->where('date', $lessonData['date'])
            ->where('start_time', $lessonData['start_time']);

        if ($excludeLessonId) {
            $query->where('id', '!=', $excludeLessonId);
        }

        if ($query->exists()) {
            throw new \Exception('A lesson is already scheduled at this time for this course.');
        }
    }

    /**
     * Get upcoming lessons for a student.
     */
    public function getUpcomingLessonsForStudent($studentId)
    {
        return Lesson::whereHas('course.students', function($query) use ($studentId) {
                $query->where('student_id', $studentId);
            })
            ->with('course')
            ->upcoming()
            ->take(10)
            ->get();
    }

    /**
     * Get upcoming lessons for a teacher.
     */
    public function getUpcomingLessonsForTeacher($teacherId)
    {
        return Lesson::whereHas('course', function($query) use ($teacherId) {
                $query->where('teacher_id', $teacherId);
            })
            ->with('course')
            ->upcoming()
            ->take(10)
            ->get();
    }

    /**
     * Get lesson statistics.
     */
    public function getLessonStatistics($courseId = null)
    {
        $query = Lesson::query();

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        return [
            'total_lessons' => $query->count(),
            'upcoming_lessons' => (clone $query)->upcoming()->count(),
            'past_lessons' => (clone $query)->past()->count(),
        ];
    }

    /**
 * Get all lessons (admin uchun).
 */
public function getAllLessons()
{
    return Lesson::with('course')
        ->orderBy('date', 'asc')
        ->orderBy('start_time', 'asc')
        ->get();
}

/**
 * Get lessons by teacher (teacher uchun).
 */
public function getLessonsByTeacher($teacherId)
{
    return Lesson::whereHas('course', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })
        ->with('course')
        ->orderBy('date', 'asc')
        ->orderBy('start_time', 'asc')
        ->get();
}


}
