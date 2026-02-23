<?php

namespace App\Http\Controllers;

use App\Services\LessonService;
use App\Services\CourseService;
use App\Http\Requests\StoreLessonRequest;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    protected $lessonService;
    protected $courseService;

    public function __construct(LessonService $lessonService, CourseService $courseService)
    {
        $this->lessonService = $lessonService;
        $this->courseService = $courseService;
    }

    public function index(Request $request)
{
    $courseId = $request->course_id;

    if ($courseId) {
        $lessons = $this->lessonService->getLessonsByCourse($courseId);
    } else {
        if (auth()->user()->role === 'teacher') {
            $lessons = $this->lessonService->getLessonsByTeacher(auth()->id());
        } else {
            $lessons = $this->lessonService->getAllLessons();
        }
    }

    $courses = $this->courseService->getAllCourses([], 100);

    return view('lessons.index', compact('lessons', 'courses', 'courseId'));
}

    

    public function create(Request $request)
    {
        $courses = $this->courseService->getAllCourses([], 100);
        $courseId = $request->course_id;
        return view('lessons.create', compact('courses', 'courseId'));
    }

    public function store(StoreLessonRequest $request)
    {
        try {
            $this->lessonService->createLesson($request->validated());
            return redirect()->route('lessons.index', ['course_id' => $request->course_id])
                ->with('success', 'Dars muvaffaqiyatli qo\'shildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $lesson = $this->lessonService->getLessonById($id);
        $courses = $this->courseService->getAllCourses([], 100);
        return view('lessons.edit', compact('lesson', 'courses'));
    }

    public function update(StoreLessonRequest $request, $id)
    {
        try {
            $this->lessonService->updateLesson($id, $request->validated());
            return redirect()->route('lessons.index', ['course_id' => $request->course_id])
                ->with('success', 'Dars ma\'lumotlari yangilandi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $lesson = $this->lessonService->getLessonById($id);
            $courseId = $lesson->course_id;
            $this->lessonService->deleteLesson($id);
            return redirect()->route('lessons.index', ['course_id' => $courseId])
                ->with('success', 'Dars o\'chirildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }
}
