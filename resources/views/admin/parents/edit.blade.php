<x-admin-layout>
    <div class="space-y-6 sm:space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Edit Parent: {{ $parent->name }}</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Manage parent/guardian account information.</p>
            </div>
            <a href="{{ route('admin.parents.index') }}" class="text-gray-500 hover:text-gray-700 font-medium inline-flex items-center gap-2 self-start sm:self-auto whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('admin.parents.update', $parent) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="name">Parent Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $parent->name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="email">Email address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $parent->email) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        @error('email') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="phone">Contact Phone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $parent->phone) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        @error('phone') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="password">New Password (leave blank to keep current)</label>
                        <input type="password" name="password" id="password" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4">
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-100 pt-6">
                    <h4 class="font-bold text-gray-800 mb-3">Linked Students</h4>
                    <div class="flex flex-wrap gap-2">
                        @forelse($parent->students as $child)
                            <div class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full border border-blue-200 text-sm font-semibold inline-flex items-center gap-2">
                                <i class="fas fa-user-graduate text-xs"></i>
                                {{ $child->name }} ({{ $child->grade_level }})
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 italic">No students linked to this parent account.</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4 mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.parents.index') }}" class="px-5 py-3 font-bold text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 sm:px-8 py-3 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl shadow-lg shadow-primary/20 transition-all">
                        Update Parent Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
