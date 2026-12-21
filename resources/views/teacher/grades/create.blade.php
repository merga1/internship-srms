<x-teacher-layout>
    <div class="space-y-6">
        <x-srms.page-header title="Record Student Grade" subtitle="Select a student and exam to submit marks and feedback." :backHref="route('teacher.dashboard')" backLabel="Back to Dashboard" />

        @if(session('success'))
            <div class="teacher-card !p-4 !bg-emerald-50 !border-emerald-200 flex flex-wrap items-center justify-between gap-3 text-emerald-800">
                <div class="flex items-center gap-2.5 font-semibold text-sm">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <a href="{{ route('teacher.dashboard') }}" class="text-xs font-bold underline hover:text-emerald-950 whitespace-nowrap">
                    View on Dashboard
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form -->
            <div class="teacher-card lg:col-span-2">
                <form method="POST" action="{{ route('teacher.grades.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Student -->
                        <div class="space-y-2 sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-600" for="user_id">Student</label>
                            <select name="user_id" id="user_id" class="w-full rounded-xl border-gray-200 bg-gray-50/60 focus:border-[#2C387E] focus:ring-[#2C387E] h-11 px-4" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('user_id', request('student_id')) == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-xs font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Exam -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="exam_id">Exam</label>
                            <select name="exam_id" id="exam_id" class="w-full rounded-xl border-gray-200 bg-gray-50/60 focus:border-[#2C387E] focus:ring-[#2C387E] h-11 px-4" required>
                                <option value="">Select Exam</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->name }} - {{ $exam->subject->name ?? 'Subject' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('exam_id') <p class="text-red-500 text-xs font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Marks -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="marks">Marks (0 - 100)</label>
                            <input type="number" name="marks" id="marks" value="{{ old('marks') }}" step="0.01" min="0" max="100" placeholder="e.g. 87.5"
                                   class="w-full rounded-xl border-gray-200 bg-gray-50/60 focus:border-[#2C387E] focus:ring-[#2C387E] h-11 px-4" required>
                            @error('marks') <p class="text-red-500 text-xs font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Remarks -->
                        <div class="space-y-2 sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-600" for="remarks">Teacher Remarks (Optional)</label>
                            <textarea name="remarks" id="remarks" rows="3" placeholder="Constructive feedback for the student and parent..."
                                      class="w-full rounded-xl border-gray-200 bg-gray-50/60 focus:border-[#2C387E] focus:ring-[#2C387E] p-4">{{ old('remarks') }}</textarea>
                            @error('remarks') <p class="text-red-500 text-xs font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('teacher.dashboard') }}" class="px-5 py-2.5 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#E86F51] hover:bg-[#d95f41] text-white text-sm font-bold shadow-lg shadow-[#E86F51]/25 transition-all">
                            <i class="fas fa-save"></i> Save Grade
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grading Scale Guide -->
            <div class="teacher-card space-y-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-info-circle text-[#2C387E]"></i> Grading Scale
                </h3>
                <div class="space-y-2.5 text-sm">
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-emerald-50 text-emerald-800 font-bold">
                        <span>A &ndash; Excellent</span><span>90 &ndash; 100%</span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-blue-50 text-blue-800 font-bold">
                        <span>B &ndash; Very Good</span><span>80 &ndash; 89%</span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-indigo-50 text-indigo-800 font-bold">
                        <span>C &ndash; Good</span><span>70 &ndash; 79%</span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-amber-50 text-amber-800 font-bold">
                        <span>D &ndash; Pass</span><span>50 &ndash; 69%</span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-red-50 text-red-800 font-bold">
                        <span>F &ndash; Needs Support</span><span>0 &ndash; 49%</span>
                    </div>
                </div>
                <p class="text-xs text-gray-500 leading-relaxed pt-2 border-t border-gray-100">
                    Grades recorded here immediately update student and parent dashboards.
                </p>
            </div>
        </div>
    </div>
</x-teacher-layout>
