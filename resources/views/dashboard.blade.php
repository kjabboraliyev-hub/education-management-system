<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    
                    @if(Auth::user()->isAdmin())
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Add Student -->
                        <div class="bg-blue-50 overflow-hidden shadow sm:rounded-lg border border-blue-200">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-blue-900">Talabalar</h3>
                                <p class="mt-2 text-sm text-blue-600">Tizimga yangi talaba qo'shish.</p>
                                <div class="mt-4">
                                    <a href="{{ route('admin.users.create', ['role' => 'student']) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Talaba qo'shish
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Add Teacher -->
                        <div class="bg-green-50 overflow-hidden shadow sm:rounded-lg border border-green-200">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-green-900">O'qituvchilar</h3>
                                <p class="mt-2 text-sm text-green-600">Tizimga yangi o'qituvchi qo'shish.</p>
                                <div class="mt-4">
                                    <a href="{{ route('admin.users.create', ['role' => 'teacher']) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        O'qituvchi qo'shish
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Add Admin -->
                        <div class="bg-red-50 overflow-hidden shadow sm:rounded-lg border border-red-200">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-red-900">Adminlar</h3>
                                <p class="mt-2 text-sm text-red-600">Tizimga yangi admin qo'shish.</p>
                                <div class="mt-4">
                                    <a href="{{ route('admin.users.create', ['role' => 'admin']) }}" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Admin qo'shish
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
