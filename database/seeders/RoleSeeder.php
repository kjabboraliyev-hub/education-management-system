<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@ems.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        Profile::create([
            'user_id' => $admin->id,
            'phone' => '+1234567890',
            'address' => '123 Admin Street',
            'bio' => 'System Administrator',
        ]);

        // Create Teachers
        $teachers = [
            ['name' => 'Dr. John Smith', 'email' => 'john.smith@ems.com', 'phone' => '+1234567891', 'bio' => 'Professor of Computer Science'],
            ['name' => 'Dr. Sarah Johnson', 'email' => 'sarah.johnson@ems.com', 'phone' => '+1234567892', 'bio' => 'Professor of Mathematics'],
            ['name' => 'Dr. Michael Brown', 'email' => 'michael.brown@ems.com', 'phone' => '+1234567893', 'bio' => 'Professor of Physics'],
            ['name' => 'Dr. Emily Davis', 'email' => 'emily.davis@ems.com', 'phone' => '+1234567894', 'bio' => 'Professor of Chemistry'],
            ['name' => 'Dr. Robert Wilson', 'email' => 'robert.wilson@ems.com', 'phone' => '+1234567895', 'bio' => 'Professor of English Literature'],
        ];

        foreach ($teachers as $teacherData) {
            $teacher = User::create([
                'name' => $teacherData['name'],
                'email' => $teacherData['email'],
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]);

            Profile::create([
                'user_id' => $teacher->id,
                'phone' => $teacherData['phone'],
                'address' => 'Faculty Building',
                'bio' => $teacherData['bio'],
            ]);
        }

        // Create Students
        $students = [
            'Alice Williams', 'Bob Martinez', 'Charlie Garcia', 'Diana Rodriguez',
            'Edward Lopez', 'Fiona Gonzalez', 'George Hernandez', 'Hannah Perez',
            'Ian Sanchez', 'Julia Ramirez', 'Kevin Torres', 'Laura Flores',
            'Mark Rivera', 'Nancy Gomez', 'Oliver Diaz', 'Patricia Reyes',
            'Quinn Cruz', 'Rachel Morales', 'Samuel Ortiz', 'Tina Gutierrez',
        ];

        foreach ($students as $index => $studentName) {
            $student = User::create([
                'name' => $studentName,
                'email' => strtolower(str_replace(' ', '.', $studentName)) . '@student.ems.com',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);

            Profile::create([
                'user_id' => $student->id,
                'phone' => '+123456' . str_pad($index + 7900, 4, '0', STR_PAD_LEFT),
                'address' => ($index + 1) . ' Student Avenue',
                'bio' => 'Student at Education Management System',
            ]);
        }
    }
}
