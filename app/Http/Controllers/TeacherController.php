<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $teachers = $this->userService->getAllUsers('teacher', $request->search);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $this->userService->createUser(
                $request->only(['name', 'email', 'password', 'role']),
                $request->only(['phone', 'address', 'bio', 'date_of_birth'])
            );
            return redirect()->route('admin.teachers.index')->with('success', 'O\'qituvchi muvaffaqiyatli qo\'shildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $teacher = $this->userService->getUserById($id);
        return view('teachers.show', compact('teacher'));
    }

    public function edit($id)
    {
        $teacher = $this->userService->getUserById($id);
        return view('teachers.edit', compact('teacher'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            $this->userService->updateUser(
                $id,
                $request->only(['name', 'email', 'password', 'role']),
                $request->only(['phone', 'address', 'bio', 'date_of_birth'])
            );
            return redirect()->route('admin.teachers.index')->with('success', 'O\'qituvchi ma\'lumotlari yangilandi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $this->userService->deleteUser($id);
            return redirect()->route('admin.teachers.index')->with('success', 'O\'qituvchi o\'chirildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }
}
