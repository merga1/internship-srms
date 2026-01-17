<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Register New Student') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.students.store') }}">
                        @csrf
                        
                        <!-- Section: Student Personal Info -->
                        <div class="mb-6 border-b pb-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Student Personal Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                                        First Name
                                    </label>
                                    <input type="text" name="name" id="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="Student's First Name">
                                    @error('name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                                
                                <!-- Gender Selector (Boolean Style Select) -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="gender">
                                        Gender
                                    </label>
                                    <select name="gender" id="gender" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    @error('gender') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Email (Login) -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                                        Student Email (Login ID)
                                    </label>
                                    <input type="email" name="email" id="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('email') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Password -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="password">
                                        Password
                                    </label>
                                    <input type="password" name="password" id="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('password') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- DOB -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="dob">
                                        Date of Birth
                                    </label>
                                    <input type="date" name="dob" id="dob" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('dob') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Grade Level -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="grade_level">
                                        Grade Level
                                    </label>
                                    <select name="grade_level" id="grade_level" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                        <option value="">Select Grade</option>
                                        <option value="Grade 1">Grade 1</option>
                                        <option value="Grade 2">Grade 2</option>
                                        <option value="Grade 3">Grade 3</option>
                                        <option value="Grade 4">Grade 4</option>
                                        <option value="Grade 5">Grade 5</option>
                                        <option value="Grade 6">Grade 6 (Elementary)</option>
                                        <option value="Grade 7">Grade 7 (Elementary)</option>
                                        <option value="Grade 8">Grade 8 (Elementary)</option>
                                        <option value="Grade 9">Grade 9 (High School)</option>
                                        <option value="Grade 10">Grade 10 (High School)</option>
                                        <option value="Grade 11">Grade 11 (High School)</option>
                                        <option value="Grade 12">Grade 12 (High School)</option>
                                    </select>
                                    @error('grade_level') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Academic Year -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="academic_year">
                                        Academic Year
                                    </label>
                                    <input type="text" name="academic_year" id="academic_year" value="2024-2025" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('academic_year') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Family Information -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Family Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                                <!-- Father's Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="father_name">
                                        Father's Name
                                    </label>
                                    <input type="text" name="father_name" id="father_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('father_name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Grandfather's Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="grandfather_name">
                                        Grandfather's Name
                                    </label>
                                    <input type="text" name="grandfather_name" id="grandfather_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('grandfather_name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Mother's Name -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="mother_name">
                                        Mother's Name
                                    </label>
                                    <input type="text" name="mother_name" id="mother_name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    @error('mother_name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>

                                <!-- Contact Number -->
                                <div>
                                    <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">
                                        Family Contact No.
                                    </label>
                                    <input type="text" name="phone" id="phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="+251...">
                                    @error('phone') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="bg-blue-50 p-4 rounded-md border border-blue-200">
                                <h4 class="font-semibold text-blue-900 mb-2">Parent/Guardian Account</h4>
                                <p class="text-sm text-blue-800 mb-4">This email will be used for the Parent to log in and monitor the student.</p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2" for="parent_email">
                                            Parent Email Address
                                        </label>
                                        <input type="email" name="parent_email" id="parent_email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required placeholder="parent@example.com">
                                        @error('parent_email') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 text-sm font-bold mb-2" for="parent_password">
                                            Parent Password (Optional)
                                        </label>
                                        <input type="password" name="parent_password" id="parent_password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Leave blank for default: 'password'">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button class="bg-primary hover:bg-primary/90 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                Register Student & Family
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
