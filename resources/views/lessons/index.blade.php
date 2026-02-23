@extends('layouts.app')

@section('page-title', "Darslar Ro'yxati")

@section('content')
<div class="space-y-6">
    <!-- Actions -->
    <div class="flex flex-col sm:flex-row justify-between gap-4">
        <div class="w-full sm:w-1/2">
            @if($courseId)
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <a href="{{ route('courses.show', $courseId) }}" class="hover:underline text-uzbek-blue font-medium">Kursga qaytish</a>
                    <span>/</span>
                    <span>Darslar</span>
                </div>
            @else
                <p class="text-sm text-gray-500">Barcha kurslar bo'yicha darslar</p>
            @endif
        </div>
        <div class="flex gap-2">
            <a href="{{ route('lessons.create', ['course_id' => $courseId]) }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-uzbek-blue hover:bg-blue-700">
                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Dars Qo'shish
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mavzu</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kurs</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sana / Vaqt</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Holat</th>
                    <th scope="col" class="relative px-6 py-3">
                        <span class="sr-only">Amallar</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($lessons as $lesson)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $lesson->title }}</div>
                        <div class="text-sm text-gray-500 truncate max-w-xs">{{ $lesson->description }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $lesson->course->name }}</div>
                        <div class="text-xs text-blue-600 bg-blue-50 px-2 py-0.5 rounded inline-block">
                            {{ $lesson->course->code }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $lesson->date->format('d.m.Y') }}</div>
                        <div class="text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($lesson->start_time)->format('H:i') }}
                            ({{ $lesson->duration }} daq)
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($lesson->date->isToday())
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Bugun
                            </span>
                        @elseif($lesson->date->isPast())
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                O'tdi
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Rejalashtirilgan
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('lessons.edit', $lesson->id) }}" class="text-uzbek-blue hover:text-blue-900 mr-3">Tahrirlash</a>
                        <form action="{{ route('lessons.destroy', $lesson->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Haqiqatan ham o\'chirmoqchimisiz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">O'chirish</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        Ma'lumot topilmadi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($lessons instanceof \Illuminate\Pagination\LengthAwarePaginator && $lessons->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $lessons->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
