<?php

namespace App\Services;

use App\Models\User;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;
use App\Exports\GradesExport;

class ReportService
{
    protected $gradeService;

    public function __construct(GradeService $gradeService)
    {
        $this->gradeService = $gradeService;
    }

    /**
     * Get dashboard statistics for admin.
     */
    public function getAdminDashboardStats()
    {
        return [
            'total_students' => User::students()->count(),
            'total_teachers' => User::teachers()->count(),
            'total_courses' => Course::count(),
            'active_courses' => Course::active()->count(),
            'total_enrollments' => DB::table('course_student')->count(),
            'total_lessons' => Lesson::count(),
            'upcoming_lessons' => Lesson::upcoming()->count(),
            'recent_grades' => Grade::with(['student', 'course'])
                ->latest('graded_at')
                ->take(5)
                ->get(),
            'enrollment_trend' => $this->getEnrollmentTrend(),
            'grade_distribution' => $this->getOverallGradeDistribution(),
        ];
    }

    /**
     * Get dashboard statistics for teacher.
     */
    public function getTeacherDashboardStats($teacherId)
    {
        $courses = Course::where('teacher_id', $teacherId)->get();
        $courseIds = $courses->pluck('id');

        return [
            'total_courses' => $courses->count(),
            'total_students' => DB::table('course_student')
                ->whereIn('course_id', $courseIds)
                ->distinct('student_id')
                ->count(),
            'upcoming_lessons' => Lesson::whereIn('course_id', $courseIds)
                ->upcoming()
                ->count(),
            'pending_grades' => $this->getPendingGradesCount($courseIds),
            'courses' => $courses->load(['students', 'lessons']),
            'upcoming_lessons_list' => Lesson::whereIn('course_id', $courseIds)
                ->with('course')
                ->upcoming()
                ->take(5)
                ->get(),
        ];
    }

    /**
     * Get dashboard statistics for student.
     */
    public function getStudentDashboardStats($studentId)
    {
        $enrolledCourses = Course::whereHas('students', function($query) use ($studentId) {
            $query->where('student_id', $studentId);
        })->get();

        $grades = Grade::forStudent($studentId)->with('course')->get();
        $gpa = $this->gradeService->calculateStudentGPA($studentId);

        return [
            'enrolled_courses' => $enrolledCourses->count(),
            'total_grades' => $grades->count(),
            'gpa' => $gpa,
            'upcoming_lessons' => Lesson::whereHas('course.students', function($query) use ($studentId) {
                    $query->where('student_id', $studentId);
                })
                ->with('course')
                ->upcoming()
                ->take(5)
                ->get(),
            'recent_grades' => $grades->take(5),
            'courses' => $enrolledCourses->load('teacher'),
        ];
    }

    /**
     * Generate student transcript PDF.
     */
    public function generateStudentTranscriptPDF($studentId)
{
    $user = auth()->user();

    // 1️⃣ STUDENT: faqat o‘zi
    if ($user->role === 'student' && $user->id !== (int) $studentId) {
        abort(403, 'You can only download your own transcript.');
    }

    // 2️⃣ TEACHER: faqat o‘z kursidagi student
    if ($user->role === 'teacher') {
        $allowed = Grade::where('student_id', $studentId)
            ->whereHas('course', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })
            ->exists();

        if (! $allowed) {
            abort(403, 'You are not allowed to access this student transcript.');
        }
    }

    // 3️⃣ ADMIN: ruxsat
    if (! in_array($user->role, ['student', 'teacher', 'admin'])) {
        abort(403);
    }

    // 4️⃣ DATA
    $student = User::with('profile')->findOrFail($studentId);

    $grades = Grade::forStudent($studentId)
        ->with('course')
        ->orderBy('graded_at', 'desc')
        ->get();

    if ($grades->isEmpty()) {
        return back()->with('error', 'Baholar topilmadi');
    }

    $gpa = $this->gradeService->calculateStudentGPA($studentId);

    // 5️⃣ PDF
    $pdf = Pdf::loadView('reports.student-transcript', [
        'student' => $student,
        'grades' => $grades,
        'gpa' => $gpa,
    ])->setPaper('a4', 'portrait');

    return $pdf->download("transcript_{$student->id}.pdf");
}


    /**
     * Generate course report PDF.
     */
    public function generateCourseReportPDF($courseId)
    {
        $course = Course::with(['teacher', 'students', 'grades'])->findOrFail($courseId);
        $statistics = $this->gradeService->getCourseGradeStatistics($courseId);

        $pdf = Pdf::loadView('reports.course-report', [
            'course' => $course,
            'statistics' => $statistics,
        ]);

        return $pdf->download("course_report_{$course->code}.pdf");
    }

    /**
     * Export students to Excel.
     */
    public function exportStudentsToExcel($filters = [])
    {
        return Excel::download(new StudentsExport($filters), 'students.xlsx');
    }

    /**
     * Export grades to Excel.
     */
    public function exportGradesToExcel($courseId = null)
    {
        return Excel::download(new GradesExport($courseId), 'grades.xlsx');
    }

    /**
     * Get enrollment trend data for charts.
     */
    private function getEnrollmentTrend()
    {
        return DB::table('course_student')
            ->select(DB::raw('DATE(enrolled_at) as date'), DB::raw('count(*) as count'))
            ->where('enrolled_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    /**
     * Get overall grade distribution.
     */
    private function getOverallGradeDistribution()
    {
        $grades = Grade::pluck('letter_grade');
        
        return [
            'A' => $grades->where('=', 'A')->count(),
            'B' => $grades->where('=', 'B')->count(),
            'C' => $grades->where('=', 'C')->count(),
            'D' => $grades->where('=', 'D')->count(),
            'F' => $grades->where('=', 'F')->count(),
        ];
    }

    /**
     * Get pending grades count for teacher.
     */
    private function getPendingGradesCount($courseIds)
    {
        $totalEnrolled = DB::table('course_student')
            ->whereIn('course_id', $courseIds)
            ->count();

        $totalGraded = Grade::whereIn('course_id', $courseIds)->count();

        return $totalEnrolled - $totalGraded;
    }

    /**
     * Prepare chart data for dashboard.
     */
    public function prepareChartData($type, $data = [])
    {
        switch ($type) {
            case 'enrollment_trend':
                return $this->getEnrollmentTrend();
            
            case 'grade_distribution':
                return $this->getOverallGradeDistribution();
            
            case 'courses_by_semester':
                return Course::select('semester', DB::raw('count(*) as count'))
                    ->groupBy('semester')
                    ->get();
            
            default:
                return [];
        }
    }
}
