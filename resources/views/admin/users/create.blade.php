@extends('layouts.app')

@section('page-title', 'Yangi foydalanuvchi qo‘shish')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded-lg shadow">

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" value="Ism" />
                    <x-text-input id="name" class="mt-1 block w-full"
                                  type="text" name="name"
                                  value="{{ old('name') }}" required />
                    <x-input-error :messages="$errors->get('name')" />
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" class="mt-1 block w-full"
                                  type="email" name="email"
                                  value="{{ old('email') }}" required />
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <!-- Role -->
                <div class="mt-4">
                    <x-input-label for="role" value="Rol" />
                    <select name="role" id="role"
                        class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Rolni tanlang</option>
                        <option value="student">Talaba</option>
                        <option value="teacher">O‘qituvchi</option>
                        <option value="admin">Admin</option>
                    </select>
                    <x-input-error :messages="$errors->get('role')" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" value="Parol" />
                    <x-text-input id="password" class="mt-1 block w-full"
                                  type="password" name="password" required />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <!-- Confirm -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" value="Parolni tasdiqlash" />
                    <x-text-input id="password_confirmation"
                                  class="mt-1 block w-full"
                                  type="password"
                                  name="password_confirmation" required />
                </div>

                <div class="mt-6 flex justify-end gap-4">
                    <a href="{{ route('admin.users.index') }}"
                       class="text-gray-600 hover:underline">
                        Bekor qilish
                    </a>

                    <x-primary-button>
                        Saqlash
                    </x-primary-button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

