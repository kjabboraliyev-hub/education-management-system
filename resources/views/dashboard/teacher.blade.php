@extends('layouts.app')

@section('page-title', "O'qituvchi Kabineti")

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-blue">
            <div>
                <p class="text-sm text-gray-600">Mening Kurslarim</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_courses'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-turquoise">
            <div>
                <p class="text-sm text-gray-600">Jami Talabalar</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_students'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-green">
            <div>
                <p class="text-sm text-gray-600">Kelgusi Darslar</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['upcoming_lessons'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-red-400">
            <div>
                <p class="text-sm text-gray-600">Baholanmaganlar</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['pending_grades'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Lessons -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-uzbek-dark mb-4">Yaqin Darslar</h3>
            <div class="space-y-3">
                @forelse($stats['upcoming_lessons_list'] as $lesson)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div>
                        <p class="font-medium text-gray-900">{{ $lesson->course->name }}</p>
                        <p class="text-sm text-gray-500">{{ $lesson->title }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-uzbek-blue">{{ \Carbon\Carbon::parse($lesson->date)->format('d.m.Y') }}</p>
                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($lesson->start_time)->format('H:i') }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">Rejalashtirilgan darslar yo'q</p>
                @endforelse
            </div>
        </div>

        <!-- My Courses -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-uzbek-dark mb-4">Kurslarim</h3>
            <div class="space-y-3">
                @foreach($stats['courses'] as $course)
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-medium text-uzbek-dark">{{ $course->name }}</span>
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded">{{ $course->code }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Talabalar: {{ $course->students->count() }}</span>
                        <a href="{{ route('courses.show', $course->id) }}" class="text-uzbek-blue hover:underline">Ba'tafsil &rarr;</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
