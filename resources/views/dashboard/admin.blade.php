@extends('layouts.app')

@section('page-title', 'Administrator Paneli')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-blue">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Talabalar</p>
                    <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_students'] }}</p>
                </div>
                <div class="w-12 h-12 bg-uzbek-blue bg-opacity-10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-uzbek-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-turquoise">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">O'qituvchilar</p>
                    <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_teachers'] }}</p>
                </div>
                <div class="w-12 h-12 bg-uzbek-turquoise bg-opacity-10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-uzbek-turquoise" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-green">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Kurslar</p>
                    <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_courses'] }}</p>
                </div>
                <div class="w-12 h-12 bg-uzbek-green bg-opacity-10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-uzbek-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-primary-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Yozilganlar</p>
                    <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_enrollments'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-500 bg-opacity-10 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

   {{-- Admin Quick Actions --}}
@if(auth()->user()->isAdmin())
<div class="bg-white rounded-xl shadow p-6 border">
    <h3 class="text-xl font-bold text-gray-800 mb-6">
        Administrator amallari
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="{{ route('admin.students.create') }}"
           class="flex items-center gap-4 p-5 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
            <span class="text-3xl">🎓</span>
            <div>
                <p class="text-lg font-semibold">Talaba qo‘shish</p>
                <p class="text-sm text-blue-100">Yangi talabani qo‘shish</p>
            </div>
        </a>

        <a href="{{ route('admin.teachers.create') }}"
           class="flex items-center gap-4 p-5 rounded-xl bg-green-600 text-white hover:bg-green-700">
            <span class="text-3xl">👨‍🏫</span>
            <div>
                <p class="text-lg font-semibold">O‘qituvchi qo‘shish</p>
                <p class="text-sm text-green-100">Yangi o‘qituvchi yaratish</p>
            </div>
        </a>

        <a href="{{ route('admin.users.create') }}"
           class="flex items-center gap-4 p-5 rounded-xl bg-teal-600 text-white hover:bg-teal-700">
            <span class="text-3xl">🛡️</span>
            <div>
                <p class="text-lg font-semibold">Admin qo‘shish</p>
                <p class="text-sm text-teal-100">Administrator qo‘shish</p>
            </div>
        </a>

    </div>
</div>
@endif



    <!-- Charts -->
    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-uzbek-dark mb-4">So'nggi Baholar</h3>
            <div class="space-y-3">
                @forelse($stats['recent_grades'] as $grade)
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $grade->student->name }}</p>
                        <p class="text-xs text-gray-500">{{ $grade->course->name }}</p>
                    </div>
                    <span class="px-3 py-1 text-sm font-semibold rounded-full
                        @if($grade->letter_grade == 'A') bg-green-100 text-green-800
                        @elseif($grade->letter_grade == 'B') bg-blue-100 text-blue-800
                        @elseif($grade->letter_grade == 'C') bg-yellow-100 text-yellow-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $grade->letter_grade }}
                    </span>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">Baholar yo'q</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Chart removed as per request --}}
@endsection
