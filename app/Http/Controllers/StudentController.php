<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $students = $this->userService->getAllUsers('student', $request->search);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $this->userService->createUser(
                $request->only(['name', 'email', 'password', 'role']),
                $request->only(['phone', 'address', 'bio', 'date_of_birth'])
            );
            return redirect()->route('admin.students.index')->with('success', 'Talaba muvaffaqiyatli qo\'shildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $student = $this->userService->getUserById($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = $this->userService->getUserById($id);
        return view('students.edit', compact('student'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $this->userService->updateUser(
                $id,
                $request->only(['name', 'email', 'password', 'role']),
                $request->only(['phone', 'address', 'bio', 'date_of_birth'])
            );
            return redirect()->route('admin.students.index')->with('success', 'Talaba ma\'lumotlari yangilandi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->userService->deleteUser($id);
            return redirect()->route('admin.students.index')->with('success', 'Talaba o\'chirildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }
}
