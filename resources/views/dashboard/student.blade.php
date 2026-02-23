@extends('layouts.app')

@section('page-title', "Talaba Kabineti")

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-blue">
            <div>
                <p class="text-sm text-gray-600">Jami Kurslar</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['enrolled_courses'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-turquoise">
            <div>
                <p class="text-sm text-gray-600">O'rtacha Ball (GPA)</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['gpa'] }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-uzbek-green">
            <div>
                <p class="text-sm text-gray-600">Olingan Baholar</p>
                <p class="text-3xl font-bold text-uzbek-dark mt-1">{{ $stats['total_grades'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Grades -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-uzbek-dark mb-4">So'nggi Baholar</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fan</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Baho</th>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sana</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($stats['recent_grades'] as $grade)
                        <tr>
                            <td class="px-3 py-2 text-sm text-gray-900">{{ $grade->course->name }}</td>
                            <td class="px-3 py-2">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    @if($grade->letter_grade == 'A') bg-green-100 text-green-800
                                    @elseif($grade->letter_grade == 'B') bg-blue-100 text-blue-800
                                    @elseif($grade->letter_grade == 'C') bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $grade->grade }} ({{ $grade->letter_grade }})
                                </span>
                            </td>
                            <td class="px-3 py-2 text-sm text-gray-500">{{ \Carbon\Carbon::parse($grade->graded_at)->format('d.m.Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-3 py-4 text-center text-sm text-gray-500">Hozircha baholar yo'q</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-right">
                <a href="{{ route('grades.export-pdf', ['student_id' => auth()->id()]) }}" class="text-sm text-uzbek-blue hover:text-blue-700 font-medium mr-4">Baholar PDF &rarr;</a>
                <a href="{{ route('reports.student.transcript', auth()->id()) }}" class="text-sm text-uzbek-blue hover:text-blue-700 font-medium">Transkriptni yuklash &rarr;</a>
            </div>
        </div>

        <!-- Upcoming Lessons -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-uzbek-dark mb-4">Dars Jadvali</h3>
            <div class="space-y-4">
                @forelse($stats['upcoming_lessons'] as $lesson)
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-12 text-center">
                        <span class="block text-sm font-bold text-gray-900">{{ \Carbon\Carbon::parse($lesson->date)->format('d') }}</span>
                        <span class="block text-xs text-gray-500">{{ \Carbon\Carbon::parse($lesson->date)->format('M') }}</span>
                    </div>
                    <div class="ml-4 flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $lesson->course->name }}</p>
                        <p class="text-xs text-gray-500">{{ $lesson->title }}</p>
                        <p class="text-xs text-uzbek-blue mt-1">{{ \Carbon\Carbon::parse($lesson->start_time)->format('H:i') }} ({{ $lesson->duration }} daqiqa)</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">Yaqin orada darslar yo'q</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
