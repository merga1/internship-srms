<x-app-layout>
    <div class="p-6 lg:p-8 space-y-8">
        <div>
            <h1 class="text-3xl font-bold text-foreground tracking-tight">Add New Subject</h1>
            <p class="text-muted-foreground mt-1">Register a new subject for a specific grade level.</p>
        </div>

        <div class="max-w-2xl bg-card text-card-foreground rounded-xl border border-border overflow-hidden shadow-sm">
            <form action="{{ route('admin.subjects.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1" for="name">Subject Name</label>
                        <input type="text" name="name" id="name" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required placeholder="e.g. Mathematics, Science, English">
                        @error('name') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Code -->
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1" for="code">Subject Code</label>
                        <input type="text" name="code" id="code" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required placeholder="e.g. MATH-101, SCI- elementary">
                        @error('code') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Grade Level -->
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1" for="grade_level">Grade Level</label>
                        <select name="grade_level" id="grade_level" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                            <option value="">Select Grade</option>
                            <optgroup label="Elementary School">
                                <option value="Grade 1">Grade 1</option>
                                <option value="Grade 2">Grade 2</option>
                                <option value="Grade 3">Grade 3</option>
                                <option value="Grade 4">Grade 4</option>
                                <option value="Grade 5">Grade 5</option>
                                <option value="Grade 6">Grade 6</option>
                                <option value="Grade 7">Grade 7</option>
                                <option value="Grade 8">Grade 8</option>
                            </optgroup>
                            <optgroup label="High School">
                                <option value="Grade 9">Grade 9</option>
                                <option value="Grade 10">Grade 10</option>
                                <option value="Grade 11">Grade 11</option>
                                <option value="Grade 12">Grade 12</option>
                            </optgroup>
                        </select>
                        @error('grade_level') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-border">
                    <a href="{{ route('admin.subjects.index') }}" class="px-4 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow-lg shadow-indigo-600/20 transition-all active:scale-95">
                        Create Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
