@extends('layouts.app')

@section('page-title', "Kursni Tahrirlash")

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <form action="{{ route('courses.update', $course->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Course Name -->
                <div class="col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">Kurs Nomi</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $course->name) }}" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Course Code -->
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700">Kurs Kodi</label>
                    <input type="text" name="code" id="code" value="{{ old('code', $course->code) }}" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Credits -->
                <div>
                    <label for="credits" class="block text-sm font-medium text-gray-700">Kreditlar</label>
                    <input type="number" name="credits" id="credits" value="{{ old('credits', $course->credits) }}" required min="1" max="6"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('credits')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Semester -->
                <div>
                    <label for="semester" class="block text-sm font-medium text-gray-700">Semestr</label>
                    <input type="text" name="semester" id="semester" value="{{ old('semester', $course->semester) }}" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('semester')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teacher -->
                <div>
                    <label for="teacher_id" class="block text-sm font-medium text-gray-700">O'qituvchi</label>
                    <select name="teacher_id" id="teacher_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                        <option value="">Tanlang...</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Active Status -->
                <div class="flex items-center">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                        class="h-4 w-4 text-uzbek-blue focus:ring-uzbek-blue border-gray-300 rounded">
                    <label for="is_active" class="ml-2 block text-sm text-gray-900">
                        Kurs Faol (Talabalar ko'ra oladi)
                    </label>
                </div>

                <!-- Description -->
                <div class="col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700">Tavsif</label>
                    <textarea name="description" id="description" rows="4" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-between pt-6 border-t border-gray-100">
                <button type="button" onclick="if(confirm('Ushbu kursni o\'chirmoqchimisiz?')) document.getElementById('delete-form').submit();" class="text-red-600 hover:text-red-900 text-sm font-medium">
                    Kursni O'chirish
                </button>
                <div class="flex gap-3">
                    <a href="{{ route('courses.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Bekor qilish
                    </a>
                    <button type="submit" class="px-4 py-2 bg-uzbek-blue text-white rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-uzbek-blue">
                        Saqlash
                    </button>
                </div>
            </div>
        </form>
        <form id="delete-form" action="{{ route('courses.destroy', $course->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection
