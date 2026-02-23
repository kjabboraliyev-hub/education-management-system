@extends('layouts.app')

@section('page-title', $course->name)

@section('content')
<div class="space-y-6">
    <!-- Course Info Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row justify-between items-start gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $course->code }}
                    </span>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                </div>
                <div class="mt-2 text-sm text-gray-600 flex flex-wrap gap-4">
                    <span class="flex items-center">
                        <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ $course->teacher->name }}
                    </span>
                    <span class="flex items-center">
                        <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $course->semester }} Semestr
                    </span>
                    <span class="flex items-center">
                        <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        {{ $course->credits }} Kredit
                    </span>
                </div>
                <p class="mt-4 text-gray-700">{{ $course->description }}</p>
            </div>
            
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                <a href="{{ route('courses.edit', $course->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Tahrirlash
                </a>
                @endif
                <a href="{{ route('reports.grades.export', ['course_id' => $course->id]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                    Baholarni Yuklash
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lessons Column -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                    <h2 class="text-lg font-medium text-gray-900">Dars Rejasi</h2>
                    <a href="{{ route('lessons.create', ['course_id' => $course->id]) }}" class="text-sm text-uzbek-blue hover:text-blue-900 font-medium">
                        + Dars qo'shish
                    </a>
                </div>
                <ul class="divide-y divide-gray-200">
                    @forelse($course->lessons()->orderBy('date')->get() as $lesson)
                    <li class="p-6 hover:bg-gray-50 transition duration-150 ease-in-out">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <h4 class="text-md font-medium text-gray-900">{{ $lesson->title }}</h4>
                                    @if($lesson->date->isToday())
                                        <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-800">Bugun</span>
                                    @elseif($lesson->date->isPast())
                                        <span class="px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-600">O'tdi</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-800">Rejalashtirilgan</span>
                                    @endif
                                </div>
                                <div class="mt-1 flex items-center text-sm text-gray-500">
                                    <span class="mr-4">{{ $lesson->date->format('d.m.Y') }} • {{ \Carbon\Carbon::parse($lesson->start_time)->format('H:i') }}</span>
                                    <span>{{ $lesson->duration }} daqiqa</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-600">{{ $lesson->description }}</p>
                            </div>
                            <div class="ml-4 flex-shrink-0 flex items-center space-x-2">
                                <a href="{{ route('lessons.edit', $lesson->id) }}" class="text-gray-400 hover:text-gray-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </li>
                    @empty
                    <li class="p-6 text-center text-gray-500 text-sm">
                        Darslar hali kiritilmagan.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Students Column -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h2 class="text-lg font-medium text-gray-900">Talabalar ro'yxati</h2>
                </div>
                
                <!-- Enroll Form -->
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <form action="{{ route('courses.enroll', $course->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="number" name="student_id" placeholder="Talaba ID raqami" required
                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50 text-sm">
                        <button type="submit" class="px-3 py-2 bg-uzbek-blue text-white rounded-md text-sm hover:bg-blue-700">
                            Qo'shish
                        </button>
                    </form>
                </div>

                <ul class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                    @forelse($course->students as $student)
                    <li class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-uzbek-turquoise flex items-center justify-center text-white text-xs font-bold">
                                {{ substr($student->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $student->name }}</p>
                                <p class="text-xs text-gray-500">ID: {{ $student->id }}</p>
                            </div>
                        </div>
                        <form action="{{ route('courses.unenroll', ['course' => $course->id, 'student' => $student->id]) }}" method="POST" onsubmit="return confirm('Talabani kursdan chiqarmoqchimisiz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>
                    </li>
                    @empty
                    <li class="px-6 py-4 text-center text-gray-500 text-sm">
                        Talabalar ro'yxatdan o'tmagan.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
