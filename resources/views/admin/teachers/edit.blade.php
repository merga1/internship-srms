<x-admin-layout>
    <div class="space-y-6 sm:space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Edit Teacher: {{ $teacher->name }}</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">Update faculty details and subject assignment.</p>
            </div>
            <a href="{{ route('admin.teachers.index') }}" class="text-gray-500 hover:text-gray-700 font-medium inline-flex items-center gap-2 self-start sm:self-auto whitespace-nowrap">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}">
                @csrf
                @method('PUT')

                <!-- Section: Personal Details -->
                <div class="mb-8 pb-6 border-b border-gray-100">
                    <h3 class="text-lg sm:text-xl font-bold text-blue-600 mb-5 flex items-center gap-3">
                        <i class="fas fa-user-circle"></i> Personal Details
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="name">Full Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $teacher->name) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('name') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="gender">Gender</label>
                            <select name="gender" id="gender" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                                <option value="Male" {{ old('gender', $teacher->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $teacher->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $teacher->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="dob">Date of Birth</label>
                            <input type="date" name="dob" id="dob" value="{{ old('dob', $teacher->dob) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('dob') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="place_of_birth">Place of Birth</label>
                            <input type="text" name="place_of_birth" id="place_of_birth" value="{{ old('place_of_birth', $teacher->place_of_birth) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('place_of_birth') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2 md:col-span-2">
                            <label class="block text-sm font-bold text-gray-600" for="current_address">Address / Origin</label>
                            <input type="text" name="current_address" id="current_address" value="{{ old('current_address', $teacher->current_address) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('current_address') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Section: Professional Background -->
                <div class="mb-8 pb-6 border-b border-gray-100">
                    <h3 class="text-lg sm:text-xl font-bold text-orange-500 mb-5 flex items-center gap-3">
                        <i class="fas fa-briefcase"></i> Professional Background
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="qualification">Educational Background</label>
                            <input type="text" name="qualification" id="qualification" value="{{ old('qualification', $teacher->qualification) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600">Experienced?</label>
                            <div class="flex items-center h-11 gap-8 px-4 bg-gray-50/50 rounded-xl border border-gray-200">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" name="has_experience" value="1" {{ old('has_experience', $teacher->has_experience) ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span class="ml-2 text-sm font-bold text-gray-700">Yes</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" name="has_experience" value="0" {{ !old('has_experience', $teacher->has_experience) ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                    <span class="ml-2 text-sm font-bold text-gray-700">No</span>
                                </label>
                            </div>
                        </div>

                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="experience_details">Experience Summary</label>
                            <textarea name="experience_details" id="experience_details" rows="3" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent p-4">{{ old('experience_details', $teacher->experience_details) }}</textarea>
                        </div>

                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="reference_info">Reference Info</label>
                            <input type="text" name="reference_info" id="reference_info" value="{{ old('reference_info', $teacher->reference_info) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4">
                        </div>
                    </div>
                </div>

                <!-- Section: Login & Assignment -->
                <div class="mb-8">
                    <h3 class="text-lg sm:text-xl font-bold text-purple-600 mb-5 flex items-center gap-3">
                        <i class="fas fa-id-card"></i> Assignment & Login
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="email">Teacher Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $teacher->email) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                            @error('email') <p class="text-red-500 text-xs font-bold mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="password">New Password (leave blank to keep)</label>
                            <input type="password" name="password" id="password" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="phone">Contact Number</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $teacher->phone) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="assigned_class">Assigned Class</label>
                            <input type="text" name="assigned_class" id="assigned_class" value="{{ old('assigned_class', $teacher->assigned_class) }}" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-gray-600" for="subject_id">Subject to Teach</label>
                            <select name="subject_id" id="subject_id" class="w-full rounded-xl border-gray-200 bg-gray-50/50 focus:border-accent focus:ring-accent h-11 px-4" required>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ old('subject_id', $teacher->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 sm:gap-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.teachers.index') }}" class="px-5 py-3 font-bold text-gray-500 hover:text-gray-700 transition-colors">Cancel</a>
                    <button type="submit" class="px-6 sm:px-8 py-3 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl shadow-lg shadow-primary/20 transition-all">
                        Update Teacher Information
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
