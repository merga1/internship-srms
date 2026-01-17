<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Teacher: ') }} {{ $teacher->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-border">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}">
                        @csrf
                        @method('PUT')
                        
                        <!-- Section: Personal Details -->
                        <div class="mb-8 pb-4 border-b border-border">
                            <h3 class="text-lg font-semibold text-primary mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Personal Details
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Name -->
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="name">Full Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $teacher->name) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                    @error('name') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Gender -->
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="gender">Gender</label>
                                    <select name="gender" id="gender" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                        <option value="Male" {{ old('gender', $teacher->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender', $teacher->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ old('gender', $teacher->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- DOB -->
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="dob">Date of Birth</label>
                                    <input type="date" name="dob" id="dob" value="{{ old('dob', $teacher->dob) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                    @error('dob') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Place of Birth -->
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="place_of_birth">Place of Birth</label>
                                    <input type="text" name="place_of_birth" id="place_of_birth" value="{{ old('place_of_birth', $teacher->place_of_birth) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                    @error('place_of_birth') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Address -->
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="current_address">Address / Origin</label>
                                    <input type="text" name="current_address" id="current_address" value="{{ old('current_address', $teacher->current_address) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                    @error('current_address') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Professional Background -->
                        <div class="mb-8 pb-4 border-b border-border">
                            <h3 class="text-lg font-semibold text-coral mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                Professional Background
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="qualification">Educational Background</label>
                                    <input type="text" name="qualification" id="qualification" value="{{ old('qualification', $teacher->qualification) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="has_experience">Experienced?</label>
                                    <div class="flex items-center mt-2 gap-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="has_experience" value="1" {{ old('has_experience', $teacher->has_experience) ? 'checked' : '' }} class="text-primary focus:ring-primary">
                                            <span class="ml-2 text-sm text-gray-700">Yes</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="has_experience" value="0" {{ !old('has_experience', $teacher->has_experience) ? 'checked' : '' }} class="text-primary focus:ring-primary">
                                            <span class="ml-2 text-sm text-gray-700">No</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="experience_details">Experience Summary</label>
                                    <textarea name="experience_details" id="experience_details" rows="2" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary px-3 py-2">{{ old('experience_details', $teacher->experience_details) }}</textarea>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="reference_info">Reference Info</label>
                                    <input type="text" name="reference_info" id="reference_info" value="{{ old('reference_info', $teacher->reference_info) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3">
                                </div>
                            </div>
                        </div>

                        <!-- Section: Login & Assignment -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-accent mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                Assignment & Login
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="email">Teacher Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $teacher->email) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                    @error('email') <p class="text-destructive text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="password">New Password (leave blank to keep current)</label>
                                    <input type="password" name="password" id="password" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="phone">Contact Number</label>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone', $teacher->phone) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="assigned_class">Assigned Class</label>
                                    <input type="text" name="assigned_class" id="assigned_class" value="{{ old('assigned_class', $teacher->assigned_class) }}" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1" for="subject_id">Subject to Teach</label>
                                    <select name="subject_id" id="subject_id" class="w-full rounded-md border-border shadow-sm focus:border-primary focus:ring-primary h-10 px-3" required>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ old('subject_id', $teacher->subject_id) == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-6 border-t border-border">
                            <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 text-sm font-medium text-muted-foreground hover:text-foreground transition-colors">Cancel</a>
                            <button type="submit" class="inline-flex items-center px-6 py-2 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all active:scale-95">
                                Update Teacher Information
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
