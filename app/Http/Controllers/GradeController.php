<?php

namespace App\Http\Controllers;

use App\Services\GradeService;
use App\Services\CourseService;
use App\Services\UserService;
use App\Http\Requests\StoreGradeRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Grade;
use App\Models\Course;

class GradeController extends Controller
{
    protected $gradeService;
    protected $courseService;
    protected $userService;

    public function __construct(GradeService $gradeService, CourseService $courseService, UserService $userService)
    {
        $this->gradeService = $gradeService;
        $this->courseService = $courseService;
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['student_id', 'course_id']);
        $grades = $this->gradeService->getAllGrades($filters);
        $courses = $this->courseService->getAllCourses([], 100);
        $students = $this->userService->getAllUsers('student', null, 100);
        
        return view('grades.index', compact('grades', 'courses', 'students'));
    }

    public function create(Request $request)
    {
        $courseId = $request->course_id;
        $courses = $this->courseService->getAllCourses([], 100);
        $students = $courseId 
            ? $this->gradeService->getUngradedStudents($courseId)
            : $this->userService->getAllUsers('student', null, 100);
        
        return view('grades.create', compact('courses', 'students', 'courseId'));
    }

    public function store(StoreGradeRequest $request)
    {
        try {
            $this->gradeService->saveGrade(array_merge(
                $request->validated(),
                ['graded_by' => auth()->id(), 'graded_at' => now()]
            ));
            return redirect()->route('grades.index')->with('success', 'Baho muvaffaqiyatli qo\'yildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $grade = $this->gradeService->getGradeById($id);
        $courses = $this->courseService->getAllCourses([], 100);
        $students = $this->userService->getAllUsers('student', null, 100);
        
        return view('grades.edit', compact('grade', 'courses', 'students'));
    }

    public function update(StoreGradeRequest $request, $id)
    {
        try {
            $grade = $this->gradeService->getGradeById($id);
            $grade->update(array_merge(
                $request->validated(),
                ['graded_by' => auth()->id(), 'graded_at' => now()]
            ));
            return redirect()->route('grades.index')->with('success', 'Baho yangilandi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->gradeService->deleteGrade($id);
            return redirect()->route('grades.index')->with('success', 'Baho o\'chirildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = Grade::with(['student', 'course', 'gradedBy']);

        if ($user->isStudent()) {
            // Student: Own grades only
            if ($request->filled('student_id') && $request->student_id != $user->id) {
                abort(403, 'Unauthorized access.');
            }
            $query->where('student_id', $user->id);

            // Optional course filter for student
            if ($request->filled('course_id')) {
                $query->where('course_id', $request->course_id);
            }

        } elseif ($user->isTeacher()) {
            // Teacher: Students in their courses
            $teacherCourseIds = Course::where('teacher_id', $user->id)->pluck('id');
            // Force filter to only courses they teach
            $query->whereIn('course_id', $teacherCourseIds);

            if ($request->filled('course_id')) {
                if (!$teacherCourseIds->contains($request->course_id)) {
                    abort(403, 'Unauthorized access to this course grades.');
                }
                $query->where('course_id', $request->course_id);
            }

            if ($request->filled('student_id')) {
                $query->where('student_id', $request->student_id);
            }

        } elseif ($user->isAdmin()) {
            // Admin: All
            if ($request->filled('course_id')) {
                $query->where('course_id', $request->course_id);
            }
            if ($request->filled('student_id')) {
                $query->where('student_id', $request->student_id);
            }
        } else {
            abort(403, 'Unauthorized access.');
        }

        $grades = $query->latest('graded_at')->get();

        $pdf = Pdf::loadView('grades.pdf', compact('grades'));
        return $pdf->download('grades.pdf');
    }
}
