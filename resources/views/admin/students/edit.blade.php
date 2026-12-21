<x-admin-layout>
    <div class="space-y-6 sm:space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Edit Student: {{ $student->name }}</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Update student and family details.</p>
            </div>
            <a href="{{ route('admin.students.index') }}" class="text-gray-500 hover:text-gray-700 font-medium inline-flex items-center gap-2 self-start sm:self-auto whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('admin.students.update', $student) }}">
                @csrf
                @method('PUT')

                <!-- Section: Student Personal Info -->
                <div class="mb-8 pb-6 border-b border-gray-100">
                    <h3 class="text-lg sm:text-xl font-bold text-orange-500 mb-5 flex items-center gap-3">
                        <i class="fas fa-user-graduate"></i> Student Personal Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="name">First Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="gender">Gender</label>
                            <select name="gender" id="gender" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                                <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="email">Student Email (Login ID)</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('email') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="password">New Password (leave blank to keep current)</label>
                            <input type="password" name="password" id="password" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="dob">Date of Birth</label>
                            <input type="date" name="dob" id="dob" value="{{ old('dob', $student->dob) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="grade_level">Grade Level</label>
                            <select name="grade_level" id="grade_level" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="Grade {{ $i }}" {{ old('grade_level', $student->grade_level) == "Grade $i" ? 'selected' : '' }}>Grade {{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="academic_year">Academic Year</label>
                            <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', $student->academic_year) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>
                    </div>
                </div>

                <!-- Section: Family Information -->
                <div class="mb-8">
                    <h3 class="text-lg sm:text-xl font-bold text-blue-600 mb-5 flex items-center gap-3">
                        <i class="fas fa-users"></i> Family Information
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="father_name">Father's Name</label>
                            <input type="text" name="father_name" id="father_name" value="{{ old('father_name', $student->father_name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="grandfather_name">Grandfather's Name</label>
                            <input type="text" name="grandfather_name" id="grandfather_name" value="{{ old('grandfather_name', $student->grandfather_name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="mother_name">Mother's Name</label>
                            <input type="text" name="mother_name" id="mother_name" value="{{ old('mother_name', $student->mother_name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="phone">Family Contact No.</label>
                            @php $parent = $student->parents->first(); @endphp
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $parent ? $parent->phone : '') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.students.index') }}" class="px-5 py-3 font-bold text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 sm:px-8 py-3 bg-coral hover:bg-coral/90 text-white font-bold rounded-xl shadow-lg transition-all">
                        Update Student Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
