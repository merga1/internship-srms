<x-app-layout>
    <div class="p-6 lg:p-8 space-y-8">
        <div>
            <h1 class="text-3xl font-bold text-foreground tracking-tight">Edit Subject: {{ $subject->name }}</h1>
            <p class="text-muted-foreground mt-1">Update subject details and grade level.</p>
        </div>

        <div class="max-w-2xl bg-card text-card-foreground rounded-xl border border-border overflow-hidden shadow-sm">
            <form action="{{ route('admin.subjects.update', $subject) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1" for="name">Subject Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $subject->name) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                        @error('name') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Code -->
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1" for="code">Subject Code</label>
                        <input type="text" name="code" id="code" value="{{ old('code', $subject->code) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                        @error('code') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Grade Level -->
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1" for="grade_level">Grade Level</label>
                        <select name="grade_level" id="grade_level" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                            <option value="">Select Grade</option>
                            <optgroup label="Elementary School">
                                @for($i=1; $i<=8; $i++)
                                    <option value="Grade {{ $i }}" {{ old('grade_level', $subject->grade_level) == "Grade $i" ? 'selected' : '' }}>Grade {{ $i }}</option>
                                @endfor
                            </optgroup>
                            <optgroup label="High School">
                                @for($i=9; $i<=12; $i++)
                                    <option value="Grade {{ $i }}" {{ old('grade_level', $subject->grade_level) == "Grade $i" ? 'selected' : '' }}>Grade {{ $i }}</option>
                                @endfor
                            </optgroup>
                        </select>
                        @error('grade_level') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-border">
                    <a href="{{ route('admin.subjects.index') }}" class="px-4 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-95">
                        Update Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
