<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        // Default to showing admins, but allow filtering
        $role = $request->input('role', 'admin');
        $users = $this->userService->getAllUsers($role, $request->search);
        
        return view('admin.users.index', compact('users', 'role'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request)
    {
        try {
            $this->userService->createUser(
                $request->only(['name', 'email', 'password', 'role']),
                $request->only(['phone', 'address', 'bio', 'date_of_birth']) // Profile data if needed
            );
            return redirect()->route('admin.users.index', ['role' => $request->role])
                           ->with('success', 'Foydalanuvchi muvaffaqiyatli qo\'shildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $user = $this->userService->getUserById($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, $id)
    {
        try {
            // Prevent changing own role if it would remove admin access? 
            // For now, UserService handles update. 
            // We should check if self-update of role is dangerous, but Request usually handles validation.
            
            $this->userService->updateUser(
                $id,
                $request->only(['name', 'email', 'password', 'role']),
                $request->only(['phone', 'address', 'bio', 'date_of_birth'])
            );
            return redirect()->route('admin.users.index', ['role' => $request->role])
                           ->with('success', 'Ma\'lumotlar yangilandi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $currentUser = Auth::user();
            
            if ($currentUser->id == $id) {
                return back()->with('error', 'Siz o\'z hisobingizni o\'chira olmaysiz!');
            }

            // Check if it's the last admin
            $userToDelete = $this->userService->getUserById($id);
            if ($userToDelete->isAdmin()) {
                $adminCount = \App\Models\User::admins()->count();
                if ($adminCount <= 1) {
                    return back()->with('error', 'Tizimda kamida bitta administrator qolishi kerak!');
                }
            }

            $this->userService->deleteUser($id);
            return redirect()->route('admin.users.index')->with('success', 'Foydalanuvchi o\'chirildi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Xatolik yuz berdi: ' . $e->getMessage());
        }
    }
}
