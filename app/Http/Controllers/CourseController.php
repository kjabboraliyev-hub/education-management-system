<?php

namespace App\Http\Controllers;

use App\Services\CourseService;
use App\Services\UserService;
use App\Http\Requests\StoreCourseRequest;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    protected $courseService;
    protected $userService;

    public function __construct(CourseService $courseService, UserService $userService)
    {
        $this->courseService = $courseService;
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['semester', 'teacher_id', 'search']);
        $courses = $this->courseService->getAllCourses($filters);
        $semesters = $this->courseService->getAvailableSemesters();
        $teachers = $this->userService->getAllUsers('teacher', null, 100);
        
        return view('courses.index', compact('courses', 'semesters', 'teachers'));
    }

    public function create()
    {
        $teachers = $this->userService->getAllUsers('teacher', null, 100);
        return view('courses.create', compact('teachers'));
    }

    public function store(StoreCourseRequest $request)
    {
        try {
            $this->courseService->createCourse($request->validated());
            return redirect()->route('courses.index')->with('success', 'Kurs muvaffaqiyatli qo\'shildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $course = $this->courseService->getCourseById($id);
        return view('courses.show', compact('course'));
    }

    public function edit($id)
    {
        $course = $this->courseService->getCourseById($id);
        $teachers = $this->userService->getAllUsers('teacher', null, 100);
        return view('courses.edit', compact('course', 'teachers'));
    }

    public function update(StoreCourseRequest $request, $id)
    {
        try {
            $this->courseService->updateCourse($id, $request->validated());
            return redirect()->route('courses.index')->with('success', 'Kurs ma\'lumotlari yangilandi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->courseService->deleteCourse($id);
            return redirect()->route('courses.index')->with('success', 'Kurs o\'chirildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }

    public function enroll(Request $request, $id)
    {
        try {
            $this->courseService->enrollStudent($id, $request->student_id);
            return back()->with('success', 'Talaba kursga yozildi!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function unenroll($courseId, $studentId)
    {
        try {
            $this->courseService->unenrollStudent($courseId, $studentId);
            return back()->with('success', 'Talaba kursdan chiqarildi!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
