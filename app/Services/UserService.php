<?php

namespace App\Services;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserService
{
    /**
     * Get all users with optional role filter.
     */
    public function getAllUsers($role = null, $search = null, $perPage = 15)
    {
        $query = User::with('profile');

        if ($role) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get user by ID with relationships.
     */
    public function getUserById($id)
    {
        return User::with(['profile', 'taughtCourses', 'enrolledCourses', 'grades'])->findOrFail($id);
    }

    /**
     * Create a new user with profile.
     */
    public function createUser(array $userData, array $profileData = [])
    {
        return DB::transaction(function () use ($userData, $profileData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
                'role' => $userData['role'] ?? 'student',
            ]);

            if (!empty($profileData)) {
                $user->profile()->create($profileData);
            } else {
                $user->profile()->create([]);
            }

            return $user->load('profile');
        });
    }

    /**
     * Update user and profile.
     */
    public function updateUser($id, array $userData, array $profileData = [])
    {
        return DB::transaction(function () use ($id, $userData, $profileData) {
            $user = User::findOrFail($id);

            $updateData = [];
            if (isset($userData['name'])) $updateData['name'] = $userData['name'];
            if (isset($userData['email'])) $updateData['email'] = $userData['email'];
            if (isset($userData['role'])) $updateData['role'] = $userData['role'];
            if (isset($userData['password'])) $updateData['password'] = Hash::make($userData['password']);

            $user->update($updateData);

            if (!empty($profileData)) {
                $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    $profileData
                );
            }

            return $user->load('profile');
        });
    }

    /**
     * Delete user.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }

    /**
     * Get user statistics for dashboard.
     */
    public function getUserStatistics()
    {
        return [
            'total_users' => User::count(),
            'total_students' => User::students()->count(),
            'total_teachers' => User::teachers()->count(),
            'total_admins' => User::admins()->count(),
            'recent_users' => User::with('profile')->latest()->take(5)->get(),
        ];
    }

    /**
     * Get students enrolled in a specific course.
     */
    public function getStudentsByCourse($courseId)
    {
        return User::students()
            ->whereHas('enrolledCourses', function($query) use ($courseId) {
                $query->where('courses.id', $courseId);
            })
            ->with('profile')
            ->get();
    }

    /**
     * Get teachers with their course count.
     */
    public function getTeachersWithCourseCount()
    {
        return User::teachers()
            ->withCount('taughtCourses')
            ->with('profile')
            ->get();
    }
}
