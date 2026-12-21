<x-admin-layout>
    <div class="space-y-6 sm:space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Register New Student</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Create a student profile and link a parent/guardian account.</p>
            </div>
            <a href="{{ route('admin.students.index') }}" class="text-gray-500 hover:text-gray-700 font-medium inline-flex items-center gap-2 self-start sm:self-auto whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('admin.students.store') }}">
                @csrf

                <!-- Section: Student Personal Info -->
                <div class="mb-8 pb-6 border-b border-gray-100">
                    <h3 class="text-lg sm:text-xl font-bold text-orange-500 mb-5 flex items-center gap-3">
                        <i class="fas fa-user-graduate"></i> Student Personal Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <!-- Name -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="name">First Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required placeholder="Student's First Name">
                            @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Gender -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="gender">Gender</label>
                            <select name="gender" id="gender" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email (Login) -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="email">Student Email (Login ID)</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('email') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Password -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="password">Password</label>
                            <input type="password" name="password" id="password" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('password') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- DOB -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="dob">Date of Birth</label>
                            <input type="date" name="dob" id="dob" value="{{ old('dob') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('dob') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Grade Level -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="grade_level">Grade Level</label>
                            <select name="grade_level" id="grade_level" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                                <option value="">Select Grade</option>
                                @for($i = 1; $i <= 12; $i++)
                                    @php
                                        $val = "Grade $i";
                                        $label = $i >= 6 && $i <= 8 ? "Grade $i (Elementary)" : ($i >= 9 ? "Grade $i (High School)" : "Grade $i");
                                    @endphp
                                    <option value="{{ $val }}" {{ old('grade_level') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endfor
                            </select>
                            @error('grade_level') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Academic Year -->
                        <div class="space-y-2 md:col-span-2 lg:col-span-1">
                            <label class="block text-sm font-bold text-gray-600" for="academic_year">Academic Year</label>
                            <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', '2024-2025') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('academic_year') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Section: Family Information -->
                <div class="mb-8">
                    <h3 class="text-lg sm:text-xl font-bold text-blue-600 mb-5 flex items-center gap-3">
                        <i class="fas fa-users"></i> Family Information
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="father_name">Father's Name</label>
                            <input type="text" name="father_name" id="father_name" value="{{ old('father_name') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('father_name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="grandfather_name">Grandfather's Name</label>
                            <input type="text" name="grandfather_name" id="grandfather_name" value="{{ old('grandfather_name') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('grandfather_name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="mother_name">Mother's Name</label>
                            <input type="text" name="mother_name" id="mother_name" value="{{ old('mother_name') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('mother_name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="phone">Family Contact No.</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required placeholder="+251...">
                            @error('phone') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="bg-blue-50/80 p-4 sm:p-5 rounded-2xl border border-blue-200">
                        <h4 class="font-bold text-blue-900 mb-1">Parent/Guardian Account</h4>
                        <p class="text-sm text-blue-800 mb-4">This email will be used for the Parent to log in and monitor the student.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-gray-700" for="parent_email">Parent Email Address</label>
                                <input type="email" name="parent_email" id="parent_email" value="{{ old('parent_email') }}" class="w-full rounded-xl border-gray-200 bg-white focus:border-accent focus:ring-accent h-11 px-4" required placeholder="parent@example.com">
                                @error('parent_email') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-gray-700" for="parent_password">Parent Password (Optional)</label>
                                <input type="password" name="parent_password" id="parent_password" class="w-full rounded-xl border-gray-200 bg-white focus:border-accent focus:ring-accent h-11 px-4" placeholder="Leave blank for default: 'password'">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.students.index') }}" class="px-5 py-3 font-bold text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 sm:px-8 py-3 bg-orange-500 text-white font-bold rounded-xl shadow-lg shadow-orange-500/20 hover:scale-[1.02] transition-all">
                        Register Student & Family
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
