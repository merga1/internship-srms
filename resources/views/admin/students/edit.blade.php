<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Student: ') }} {{ $student->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.students.update', $student) }}">
                        @csrf
                        @method('PUT')
                        
                        <!-- Section: Student Personal Info -->
                        <div class="mb-6 border-b pb-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Student Personal Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">First Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                                
                                <!-- Gender -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="gender">Gender</label>
                                    <select name="gender" id="gender" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                        <option value="Male" {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    @error('gender') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Email (Login) -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Student Email (Login ID)</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('email') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Password -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">New Password (leave blank to keep current)</label>
                                    <input type="password" name="password" id="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>

                                <!-- DOB -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="dob">Date of Birth</label>
                                    <input type="date" name="dob" id="dob" value="{{ old('dob', $student->dob) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>

                                <!-- Grade Level -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="grade_level">Grade Level</label>
                                    <select name="grade_level" id="grade_level" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                        <option value="Grade 9" {{ old('grade_level', $student->grade_level) == 'Grade 9' ? 'selected' : '' }}>Grade 9</option>
                                        <option value="Grade 10" {{ old('grade_level', $student->grade_level) == 'Grade 10' ? 'selected' : '' }}>Grade 10</option>
                                        <option value="Grade 11" {{ old('grade_level', $student->grade_level) == 'Grade 11' ? 'selected' : '' }}>Grade 11</option>
                                        <option value="Grade 12" {{ old('grade_level', $student->grade_level) == 'Grade 12' ? 'selected' : '' }}>Grade 12</option>
                                    </select>
                                </div>

                                <!-- Academic Year -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="academic_year">Academic Year</label>
                                    <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', $student->academic_year) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Family Information -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Family Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                                <!-- Father's Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="father_name">Father's Name</label>
                                    <input type="text" name="father_name" id="father_name" value="{{ old('father_name', $student->father_name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>

                                <!-- Grandfather's Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="grandfather_name">Grandfather's Name</label>
                                    <input type="text" name="grandfather_name" id="grandfather_name" value="{{ old('grandfather_name', $student->grandfather_name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>

                                <!-- Mother's Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="mother_name">Mother's Name</label>
                                    <input type="text" name="mother_name" id="mother_name" value="{{ old('mother_name', $student->mother_name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>

                                <!-- Contact Number -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Family Contact No.</label>
                                    @php $parent = $student->parents->first(); @endphp
                                    <input type="text" name="phone" id="phone" value="{{ old('phone', $parent ? $parent->phone : '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4 gap-4">
                             <a href="{{ route('admin.students.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                            <button class="bg-coral hover:bg-coral/90 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                Update Student Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
