@extends('layouts.app')

@section('page-title', "Baholar Jurnali")

@section('content')
<div class="space-y-6">
    <!-- Filters and Actions -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
        <form action="{{ route('grades.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label for="course_id" class="block text-sm font-medium text-gray-700">Kurs</label>
                <select name="course_id" id="course_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    <option value="">Barchasi</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="student_id" class="block text-sm font-medium text-gray-700">Talaba</label>
                <select name="student_id" id="student_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    <option value="">Barchasi</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="w-full px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-600 hover:bg-gray-700">
                    Filtrlash
                </button>
                <a href="{{ route('grades.export-pdf', request()->all()) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    PDF Yuklash
                </a>
                @if(request('course_id'))
                <a href="{{ route('reports.grades.export', ['course_id' => request('course_id')]) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Excel Yuklash
                </a>
                @endif
            </div>

            <div>
                <a href="{{ route('grades.create', ['course_id' => request('course_id')]) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-uzbek-blue hover:bg-blue-700">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Baho Qo'yish
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Talaba</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kurs</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Baho</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Izoh</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Baholagan</th>
                    <th scope="col" class="relative px-6 py-3">
                        <span class="sr-only">Amallar</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($grades as $grade)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8 rounded-full bg-uzbek-blue text-white flex items-center justify-center font-bold text-xs">
                                {{ substr($grade->student->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">{{ $grade->student->name }}</div>
                                <div class="text-xs text-gray-500">{{ $grade->student->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $grade->course->name }}</div>
                        <div class="text-xs text-gray-500">{{ $grade->course->code }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($grade->letter_grade == 'A') bg-green-100 text-green-800
                            @elseif($grade->letter_grade == 'B') bg-blue-100 text-blue-800
                            @elseif($grade->letter_grade == 'C') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ $grade->grade }} ({{ $grade->letter_grade }})
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900 truncate max-w-xs">{{ $grade->remarks ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $grade->gradedBy->name }}
                        <br>
                        <span class="text-xs">{{ $grade->graded_at->format('d.m.Y') }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('grades.edit', $grade->id) }}" class="text-uzbek-blue hover:text-blue-900 mr-3">Tahrirlash</a>
                        <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Haqiqatan ham o\'chirmoqchimisiz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">O'chirish</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        Ma'lumot topilmadi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($grades instanceof \Illuminate\Pagination\LengthAwarePaginator && $grades->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $grades->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
