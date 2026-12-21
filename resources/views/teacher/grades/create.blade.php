<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Grade') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('teacher.grades.store') }}">
                        @csrf
                        
                        <!-- Student -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="user_id">
                                Student
                            </label>
                            <select name="user_id" id="user_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>

                        <!-- Exam -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="exam_id">
                                Exam
                            </label>
                            <select name="exam_id" id="exam_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="">Select Exam</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}">{{ $exam->name }} - {{ $exam->subject->name }}</option>
                                @endforeach
                            </select>
                            @error('exam_id') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>

                        <!-- Marks -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="marks">
                                Marks
                            </label>
                            <input type="number" name="marks" id="marks" step="0.01" min="0" max="100" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @error('marks') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>

                        <!-- Remarks -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="remarks">
                                Remarks
                            </label>
                            <input type="text" name="remarks" id="remarks" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            @error('remarks') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" type="submit">
                                Save Grade
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
