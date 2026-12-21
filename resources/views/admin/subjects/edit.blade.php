<x-admin-layout>
    <div class="space-y-6 sm:space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Edit Subject: {{ $subject->name }}</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Update subject details and grade level.</p>
            </div>
            <a href="{{ route('admin.subjects.index') }}" class="text-gray-500 hover:text-gray-700 font-medium inline-flex items-center gap-2 self-start sm:self-auto whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="glass-card max-w-2xl">
            <form action="{{ route('admin.subjects.update', $subject) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="name">Subject Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $subject->name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="code">Subject Code</label>
                        <input type="text" name="code" id="code" value="{{ old('code', $subject->code) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        @error('code') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-600" for="grade_level">Grade Level</label>
                        <select name="grade_level" id="grade_level" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            <option value="">Select Grade</option>
                            <optgroup label="Elementary School">
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="Grade {{ $i }}" {{ old('grade_level', $subject->grade_level) == "Grade $i" ? 'selected' : '' }}>Grade {{ $i }}</option>
                                @endfor
                            </optgroup>
                            <optgroup label="High School">
                                @for($i = 9; $i <= 12; $i++)
                                    <option value="Grade {{ $i }}" {{ old('grade_level', $subject->grade_level) == "Grade $i" ? 'selected' : '' }}>Grade {{ $i }}</option>
                                @endfor
                            </optgroup>
                        </select>
                        @error('grade_level') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.subjects.index') }}" class="px-5 py-2.5 font-bold text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-95">
                        Update Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
