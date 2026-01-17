<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Parent: ') }} {{ $parent->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.parents.update', $parent) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Parent Full Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $parent->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email address</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $parent->email) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('email') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Contact Phone</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $parent->phone) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('phone') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2" for="password">New Password (leave blank to keep current)</label>
                                <input type="password" name="password" id="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                        </div>

                        <div class="mt-8 border-t pt-6">
                            <h4 class="font-semibold text-gray-900 mb-4">Linked Students</h4>
                            <div class="flex flex-wrap gap-2">
                                @forelse($parent->students as $child)
                                    <div class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full border border-blue-200 text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ $child->name }} ({{ $child->grade_level }})
                                    </div>
                                @empty
                                    <p class="text-sm text-muted-foreground italic">No students linked to this parent account.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 gap-4">
                             <a href="{{ route('admin.parents.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                            <button class="bg-primary hover:bg-primary/90 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                Update Parent Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
