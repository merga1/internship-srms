<x-admin-layout>
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Register New Teacher</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Fill in the details to onboard a new faculty member.</p>
            </div>
            <a href="{{ route('admin.teachers.index') }}" class="text-gray-500 hover:text-gray-700 font-medium inline-flex items-center gap-2 self-start sm:self-auto whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('admin.teachers.store') }}">
                @csrf
                
                <!-- Section: Personal Details -->
                <div class="mb-10 pb-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-blue-600 mb-6 flex items-center gap-3">
                        <i class="fas fa-user-circle"></i> Personal Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        <!-- Name -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-500" for="name">Full Name</label>
                            <input type="text" name="name" id="name" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4 transition-all" required placeholder="Enter full name">
                            @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Gender -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-500" for="gender">Gender</label>
                            <select name="gender" id="gender" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4 transition-all" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('gender') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- DOB -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-500" for="dob">Date of Birth</label>
                            <input type="date" name="dob" id="dob" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4 transition-all" required>
                            @error('dob') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Place of Birth -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-500" for="place_of_birth">Place of Birth</label>
                            <input type="text" name="place_of_birth" id="place_of_birth" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4 transition-all" required placeholder="City/Town">
                            @error('place_of_birth') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Address -->
                        <div class="space-y-2 lg:col-span-2">
                            <label class="block text-sm font-bold text-gray-500" for="current_address">Current Address</label>
                            <input type="text" name="current_address" id="current_address" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4 transition-all" required placeholder="Street address, City, Country">
                            @error('current_address') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Section: Professional Background -->
                <div class="mb-10 pb-6 border-b border-gray-100">
                    <h3 class="text-xl font-bold text-orange-500 mb-6 flex items-center gap-3">
                        <i class="fas fa-briefcase"></i> Professional Background
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <!-- Qualification -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-500" for="qualification">Degree / Qualification</label>
                            <input type="text" name="qualification" id="qualification" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4 transition-all" required placeholder="e.g. B.A in Education">
                            @error('qualification') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Experience Check -->
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-500">Prior Experience?</label>
                            <div class="flex items-center h-12 gap-8 px-4 bg-gray-50/50 rounded-xl border border-gray-200">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" name="has_experience" value="1" class="text-accent focus:ring-accent" checked>
                                    <span class="ml-2 text-sm font-bold text-gray-700">Yes</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" name="has_experience" value="0" class="text-accent focus:ring-accent">
                                    <span class="ml-2 text-sm font-bold text-gray-700">No</span>
                                </label>
                            </div>
                        </div>

                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-bold text-gray-500" for="experience_details">Experience Summary</label>
                            <textarea name="experience_details" id="experience_details" rows="3" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent p-4 transition-all" placeholder="Previous roles, institutions, years..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section: Assignment -->
                <div class="mb-10">
                    <h3 class="text-xl font-bold text-purple-600 mb-6 flex items-center gap-3">
                        <i class="fas fa-id-card"></i> Account & Assignment
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-500 mb-2" for="email">Email (Login)</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4" required>
                            @error('email') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-500 mb-2" for="password">Password</label>
                            <input type="password" name="password" id="password" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4" required>
                            @error('password') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-500 mb-2" for="phone">Phone Number</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4" required>
                            @error('phone') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-500 mb-2" for="assigned_class">Assigned Class</label>
                            <input type="text" name="assigned_class" id="assigned_class" value="{{ old('assigned_class') }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4" required placeholder="e.g. 10A">
                            @error('assigned_class') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-500 mb-2" for="subject_id">Subject</label>
                            <select name="subject_id" id="subject_id" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-12 px-4" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.teachers.index') }}" class="px-5 py-3 font-bold text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 sm:px-8 py-3 bg-accent text-white font-bold rounded-xl shadow-lg shadow-accent/20 hover:scale-[1.02] transition-all">
                        Complete Registration
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
