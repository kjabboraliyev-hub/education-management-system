@extends('layouts.app')

@section('page-title', "Bahoni Tahrirlash")

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <form action="{{ route('grades.update', $grade->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Info Display (Read only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kurs</label>
                    <input type="text" value="{{ $grade->course->name }}" disabled
                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm text-gray-500">
                    <input type="hidden" name="course_id" value="{{ $grade->course_id }}">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">Talaba</label>
                    <input type="text" value="{{ $grade->student->name }}" disabled
                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm text-gray-500">
                    <input type="hidden" name="student_id" value="{{ $grade->student_id }}">
                </div>

                <!-- Grade -->
                <div>
                    <label for="grade" class="block text-sm font-medium text-gray-700">Baho (0-100)</label>
                    <input type="number" name="grade" id="grade" value="{{ old('grade', $grade->grade) }}" required min="0" max="100" step="0.1"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('grade')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remarks -->
                <div class="col-span-2">
                    <label for="remarks" class="block text-sm font-medium text-gray-700">Izoh (ixtiyoriy)</label>
                    <textarea name="remarks" id="remarks" rows="3" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">{{ old('remarks', $grade->remarks) }}</textarea>
                    @error('remarks')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-between pt-6 border-t border-gray-100">
                <button type="button" onclick="if(confirm('Bahoni o\'chirmoqchimisiz?')) document.getElementById('delete-form').submit();" class="text-red-600 hover:text-red-900 text-sm font-medium">
                    Bahoni O'chirish
                </button>
                <div class="flex gap-3">
                    <a href="{{ route('grades.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Bekor qilish
                    </a>
                    <button type="submit" class="px-4 py-2 bg-uzbek-blue text-white rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-uzbek-blue">
                        Saqlash
                    </button>
                </div>
            </div>
        </form>
        <form id="delete-form" action="{{ route('grades.destroy', $grade->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection
