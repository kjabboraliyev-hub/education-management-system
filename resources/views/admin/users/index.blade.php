<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Foydalanuvchilar boshqaruvi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Actions -->
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex space-x-2">
                             <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="px-4 py-2 rounded-md {{ $role == 'admin' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                                Adminlar
                            </a>
                            <a href="{{ route('admin.users.index', ['role' => 'teacher']) }}" class="px-4 py-2 rounded-md {{ $role == 'teacher' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                                O'qituvchilar
                            </a>
                            <a href="{{ route('admin.users.index', ['role' => 'student']) }}" class="px-4 py-2 rounded-md {{ $role == 'student' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                                Talabalar
                            </a>
                        </div>
                        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                            {{ __('Yangi foydalanuvchi qo\'shish') }}
                        </a>
                    </div>

                    <!-- Filter by Role is handled via tabs above, or we could just show all -->
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ism</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amallar</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($users as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $user->role === 'teacher' ? 'bg-green-100 text-green-800' : '' }}
                                                {{ $user->role === 'student' ? 'bg-blue-100 text-blue-800' : '' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Tahrirlash</a>
                                            
                                            @if(Auth::id() !== $user->id) 
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Haqiqatan ham ushbu foydalanuvchini o\'chirmoqchimisiz?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">O'chirish</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                            Foydalanuvchilar topilmadi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
