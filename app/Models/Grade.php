<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'grade',
        'letter_grade',
        'remarks',
        'graded_by',
        'graded_at',
    ];

    protected $casts = [
        'graded_at' => 'datetime',
        'grade' => 'decimal:2',
    ];

    /**
     * Get the student that owns this grade.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the course for this grade.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the teacher who graded.
     */
    public function gradedBy()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    /**
     * Automatically calculate letter grade when grade is set.
     */
    protected static function booted()
    {
        static::saving(function ($grade) {
            if ($grade->grade !== null && $grade->letter_grade === null) {
                $grade->letter_grade = self::calculateLetterGrade($grade->grade);
            }
        });
    }

    /**
     * Calculate letter grade from numeric grade.
     */
    public static function calculateLetterGrade($numericGrade)
    {
        if ($numericGrade >= 90) return 'A';
        if ($numericGrade >= 80) return 'B';
        if ($numericGrade >= 70) return 'C';
        if ($numericGrade >= 60) return 'D';
        return 'F';
    }

    /**
     * Scope a query to filter by student.
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope a query to filter by course.
     */
    public function scopeForCourse($query, $courseId)
    {
        return $query->where('course_id', $courseId);
    }
}
