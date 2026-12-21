<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-foreground leading-tight">
            {{ __('Teacher Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12" x-data="{ activeTab: 'overview' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-foreground">Welcome, {{ auth()->user()->name }}!</h1>
                    <p class="text-muted-foreground mt-1">Manage your classes and students</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="#" class="inline-flex items-center justify-center px-4 py-2 border border-input bg-background hover:bg-muted text-foreground text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Schedule Exam
                    </a>
                    <a href="{{ route('teacher.grades.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-coral hover:bg-coral/90 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Grades
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <!-- Total Students -->
                <div class="bg-card text-card-foreground rounded-xl p-6 border border-border shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-coral/10 text-coral rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Total Students</p>
                            <h3 class="text-2xl font-bold">{{ $totalStudents }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Total Classes -->
                <div class="bg-card text-card-foreground rounded-xl p-6 border border-border shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-accent/10 text-accent rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Total Classes</p>
                            <h3 class="text-2xl font-bold">{{ $totalClasses }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Pending Grades -->
                <div class="bg-card text-card-foreground rounded-xl p-6 border border-border shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-warning/10 text-warning rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Pending Grades</p>
                            <h3 class="text-2xl font-bold">{{ $pendingGrades }}</h3>
                            <p class="text-xs text-muted-foreground mt-0.5">Due this week</p>
                        </div>
                    </div>
                </div>

                <!-- Class Average -->
                <div class="bg-card text-card-foreground rounded-xl p-6 border border-border shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-success/10 text-success rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Class Average</p>
                            <h3 class="text-2xl font-bold">{{ $classAverage }}%</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="space-y-6">
                 <div class="inline-flex max-w-full overflow-x-auto h-10 items-center justify-start rounded-lg bg-muted p-1 text-muted-foreground">
                    <button @click="activeTab = 'overview'" :class="{ 'bg-background text-foreground shadow-sm': activeTab === 'overview' }" class="inline-flex items-center justify-center whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">Overview</button>
                    <button @click="activeTab = 'classes'" :class="{ 'bg-background text-foreground shadow-sm': activeTab === 'classes' }" class="inline-flex items-center justify-center whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">Manage Classes</button>
                    <button @click="activeTab = 'parents'" :class="{ 'bg-background text-foreground shadow-sm': activeTab === 'parents' }" class="inline-flex items-center justify-center whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">Parent Links</button>
                </div>

                <!-- Tab: Overview -->
                <div x-show="activeTab === 'overview'" class="space-y-6">
                    <div class="grid lg:grid-cols-2 gap-6">
                        <!-- Today's Schedule -->
                        <div class="bg-card text-card-foreground rounded-2xl border border-border shadow-sm">
                            <div class="p-6 border-b border-border">
                                <h3 class="text-lg font-semibold">Today's Schedule</h3>
                            </div>
                            <div class="p-4 space-y-3">
                                @foreach($upcomingClasses as $cls)
                                    <div class="flex items-center gap-3 sm:gap-4 p-3 sm:p-4 rounded-xl bg-muted/50 hover:bg-muted transition-colors">
                                        <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-coral/10 text-coral flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-medium truncate">
                                                {{ $cls['class'] }} - {{ $cls['subject'] }}
                                            </h4>
                                            <p class="text-sm text-muted-foreground">{{ $cls['room'] }}</p>
                                        </div>
                                        <span class="text-xs sm:text-sm font-medium text-coral shrink-0 whitespace-nowrap">{{ $cls['time'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Recent Grades -->
                        <div class="bg-card text-card-foreground rounded-2xl border border-border shadow-sm overflow-hidden">
                            <div class="p-6 border-b border-border flex items-center justify-between">
                                <h3 class="text-lg font-semibold">Recent Grades</h3>
                                <button class="text-sm text-primary hover:underline">View All</button>
                            </div>
                            @if($recentGrades->isEmpty())
                                <p class="text-muted-foreground text-center py-8">No grades recorded yet.</p>
                            @else
                                <div class="relative w-full overflow-auto">
                                    <table class="w-full caption-bottom text-sm">
                                        <thead class="[&_tr]:border-b">
                                            <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Student</th>
                                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Score</th>
                                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Exam</th>
                                            </tr>
                                        </thead>
                                        <tbody class="[&_tr:last-child]:border-0">
                                            @foreach($recentGrades as $grade)
                                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                                    <td class="p-4 align-middle font-medium">{{ $grade->student->name }}</td>
                                                    <td class="p-4 align-middle">{{ $grade->marks }}%</td>
                                                    <td class="p-4 align-middle text-primary font-semibold">
                                                        {{ $grade->exam->subject->code }} - {{ $grade->exam->name }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Performance Chart (Mock) -->
                    <div class="bg-card text-card-foreground rounded-2xl border border-border shadow-sm p-4 sm:p-6">
                        <h3 class="text-lg font-semibold mb-6">Class Performance Trend</h3>
                        <div class="overflow-x-auto">
                            <div class="relative h-64 min-w-[280px] flex items-end space-x-2 sm:space-x-6 pl-4 sm:pl-8 pr-2 pb-8 border-l border-b border-border">
                            @foreach($classPerformance as $data)
                                <div class="relative flex-1 flex flex-col justify-end group">
                                    <div class="w-full bg-accent rounded-t-sm hover:bg-accent/80 transition-all relative" 
                                         style="height: {{ $data['score'] }}%;">
                                         <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-popover text-popover-foreground text-xs py-1 px-2 rounded shadow opacity-0 group-hover:opacity-100 transition">
                                            {{ $data['score'] }}%
                                         </div>
                                    </div>
                                    <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-xs text-muted-foreground">{{ $data['month'] }}</div>
                                </div>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Manage Classes (Placeholder) -->
                <div x-show="activeTab === 'classes'" style="display: none;">
                    <div class="bg-card rounded-2xl border border-border p-12 text-center text-muted-foreground">
                        <svg class="mx-auto h-12 w-12 text-muted-foreground mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <h3 class="text-lg font-semibold text-foreground">Class Management</h3>
                        <p class="mt-2">Class scheduling and student assignment features coming soon.</p>
                    </div>
                </div>

                <!-- Tab: Parent Links (Placeholder) -->
                <div x-show="activeTab === 'parents'" style="display: none;">
                    <div class="bg-card rounded-2xl border border-border p-12 text-center text-muted-foreground">
                         <svg class="mx-auto h-12 w-12 text-muted-foreground mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <h3 class="text-lg font-semibold text-foreground">Parent-Student Linking</h3>
                        <p class="mt-2">Tools to invite parents and link them to students are under development.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
