@extends('layouts.app')

@section('page-title', "Talaba Ma'lumotlarini Tahrirlash")

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow-sm rounded-lg border border-gray-200">
        <form action="{{ route('admin.students.update', $student->id) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" name="role" value="student">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700">F.I.Sh (To'liq ism)</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Manzil</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" required 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Telefon Raqam</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $student->profile->phone ?? '') }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password (Optional) -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Yangi Parol (ixtiyoriy)</label>
                    <input type="password" name="password" id="password" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    <p class="mt-1 text-xs text-gray-500">O'zgartirish uchun to'ldiring</p>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Parolni Tasdiqlash</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                </div>

                <!-- Date of Birth -->
                <div>
                    <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Tug'ilgan Sana</label>
                    <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', optional($student->profile->date_of_birth)->format('Y-m-d')) }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">
                    @error('date_of_birth')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div class="col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700">Manzil</label>
                    <textarea name="address" id="address" rows="3" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-uzbek-blue focus:ring focus:ring-uzbek-blue focus:ring-opacity-50">{{ old('address', $student->profile->address ?? '') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.students.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Bekor qilish
                </a>
                <button type="submit" class="px-4 py-2 bg-uzbek-blue text-white rounded-md text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-uzbek-blue">
                    Saqlash
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
