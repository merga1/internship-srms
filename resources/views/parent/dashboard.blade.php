<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Parent Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Welcome Section -->
            <div class="mb-8">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}!</h1>
                <p class="text-gray-500 mt-1">Monitor your child's academic progress</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Linked Children -->
                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-rose-100 text-rose-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Linked Children</p>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $childrenCount }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Overall Grade -->
                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-indigo-100 text-indigo-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Overall Grade</p>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $overallGrade }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Average Score -->
                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-teal-100 text-teal-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Average Score</p>
                            <h3 class="text-2xl font-bold text-gray-900">{{ number_format($averageScore, 1) }}%</h3>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Exams -->
                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-amber-100 text-amber-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Upcoming Exams</p>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $upcomingExamsCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Children's Grades & Exams -->
            @if($children->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-100 p-8 text-center mb-8">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                         <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="mt-2 text-lg font-semibold text-gray-900">No Children Linked</h3>
                    <p class="mt-1 text-gray-500">Contact your school administrator to link your account to your child's profile.</p>
                </div>
            @elseif($children->count() === 1)
                <!-- Single Child View -->
                <div class="grid lg:grid-cols-2 gap-6 mb-8">
                    <!-- Grade Table -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">{{ $children[0]->name }}'s Grades</h3>
                        @if($children[0]->grades->isEmpty())
                             <p class="text-gray-500 text-center py-4">No grades available yet.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-left text-sm whitespace-nowrap">
                                    <thead class="uppercase tracking-wider border-b-2 border-gray-100 bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-4 py-3 text-gray-500 font-semibold">Subject</th>
                                            <th scope="col" class="px-4 py-3 text-gray-500 font-semibold">Exam</th>
                                            <th scope="col" class="px-4 py-3 text-gray-500 font-semibold">Mark</th>
                                            <th scope="col" class="px-4 py-3 text-gray-500 font-semibold">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($children[0]->grades as $grade)
                                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                                <td class="px-4 py-3 text-gray-700 font-medium">{{ $grade->exam->subject->name }}</td>
                                                <td class="px-4 py-3 text-gray-500">{{ $grade->exam->name }}</td>
                                                <td class="px-4 py-3 font-bold {{ $grade->marks >= 50 ? 'text-green-600' : 'text-red-500' }}">
                                                    {{ $grade->marks }}%
                                                </td>
                                                <td class="px-4 py-3 text-gray-400">{{ $grade->created_at->format('M d') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <!-- Upcoming Exams (Component-ish) -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Upcoming Exams</h3>
                        @if($upcomingExams->isEmpty())
                             <div class="text-center py-8 text-gray-500">No upcoming exams.</div>
                        @else
                            <ul class="space-y-3">
                                @foreach($upcomingExams as $exam)
                                    <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-gray-50 hover:bg-indigo-50 transition border border-gray-100">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="p-2 bg-white rounded-md shadow-sm text-indigo-500 font-bold text-xs uppercase w-12 shrink-0 text-center">
                                                {{ \Carbon\Carbon::parse($exam->date)->format('M d') }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-gray-800 truncate">{{ $exam->subject->name }}</p>
                                                <p class="text-xs text-gray-500 truncate">{{ $exam->name }}</p>
                                            </div>
                                        </div>
                                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded font-medium shrink-0 whitespace-nowrap">Coming Soon</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @else
                <!-- Multiple Children Tabs (Alpine.js) -->
                <div x-data="{ activeTab: '{{ $children[0]->id }}' }" class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-8">
                    <!-- Tab Headers -->
                    <div class="flex border-b border-gray-100 overflow-x-auto">
                        @foreach($children as $child)
                             <button 
                                @click="activeTab = '{{ $child->id }}'"
                                :class="{ 'border-indigo-500 text-indigo-600': activeTab === '{{ $child->id }}', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== '{{ $child->id }}' }"
                                class="px-6 py-4 border-b-2 font-medium text-sm whitespace-nowrap transition-colors focus:outline-none"
                            >
                                {{ $child->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Tab Contents -->
                    <div class="p-6">
                         @foreach($children as $child)
                            <div x-show="activeTab === '{{ $child->id }}'" style="display: none;">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">{{ $child->name }}'s Academic Record</h3>
                                @if($child->grades->isEmpty())
                                    <p class="text-gray-500 text-center py-8">No grades recorded yet.</p>
                                @else
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full text-left text-sm whitespace-nowrap">
                                            <thead class="uppercase tracking-wider border-b-2 border-gray-100 bg-gray-50">
                                                <tr>
                                                    <th class="px-4 py-3 text-gray-500">Subject</th>
                                                    <th class="px-4 py-3 text-gray-500">Exam</th>
                                                    <th class="px-4 py-3 text-gray-500">Score</th>
                                                    <th class="px-4 py-3 text-gray-500">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($child->grades as $grade)
                                                    <tr class="border-b border-gray-50">
                                                        <td class="px-4 py-3 font-medium">{{ $grade->exam->subject->name }}</td>
                                                        <td class="px-4 py-3 text-gray-500">{{ $grade->exam->name }}</td>
                                                        <td class="px-4 py-3 font-bold {{ $grade->marks >= 50 ? 'text-green-600' : 'text-red-500' }}">
                                                            {{ $grade->marks }}%
                                                        </td>
                                                        <td class="px-4 py-3 text-gray-400">{{ $grade->created_at->format('M d') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                         @endforeach
                    </div>
                </div>
            @endif

            <!-- Bottom Grid: Performance & Extra Info -->
            <div class="grid lg:grid-cols-2 gap-6">
                <!-- Performance Trend (Mock Visual) -->
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">Performance Trend</h3>
                    @if($performanceData->isEmpty())
                        <div class="text-center text-gray-500 py-10">Not enough data for performance analysis.</div>
                    @else
                        <div class="overflow-x-auto">
                            <div class="relative h-64 min-w-[280px] flex items-end space-x-2 sm:space-x-4 pl-4 sm:pl-8 pr-2 pb-8 border-l border-b border-gray-200">
                                <!-- Simple CSS Bar Chart -->
                                @foreach($performanceData as $month => $score)
                                    <div class="relative flex-1 flex flex-col justify-end group">
                                        <div class="w-full bg-indigo-500 rounded-t-sm hover:bg-indigo-600 transition-all cursor-help relative"
                                             style="height: {{ $score }}%;">
                                             <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition">
                                                {{ $score }}%
                                             </div>
                                        </div>
                                        <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-gray-500">{{ $month }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Upcoming Exams (If multiple children, show exams here too) -->
                 @if($children->count() !== 1)
                     <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Upcoming Global Exams</h3>
                        @if($upcomingExams->isEmpty())
                             <div class="text-center py-8 text-gray-500">No upcoming exams.</div>
                        @else
                            <ul class="space-y-3">
                                @foreach($upcomingExams as $exam)
                                    <li class="flex items-center justify-between gap-3 p-3 rounded-lg bg-gray-50 hover:bg-indigo-50 transition border border-gray-100">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="p-2 bg-white rounded-md shadow-sm text-indigo-500 font-bold text-xs uppercase w-12 shrink-0 text-center">
                                                {{ \Carbon\Carbon::parse($exam->date)->format('M d') }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-gray-800 truncate">{{ $exam->subject->name }}</p>
                                                <p class="text-xs text-gray-500 truncate">{{ $exam->name }}</p>
                                            </div>
                                        </div>
                                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded font-medium shrink-0 whitespace-nowrap">Upcoming</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
