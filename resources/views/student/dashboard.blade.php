<x-student-layout>
    <div class="space-y-8">
        <!-- Welcome Banner -->
        <div class="glass-card relative overflow-hidden flex items-center justify-between min-h-[200px] sm:min-h-[220px] !bg-[#2d4078] !border-none p-6 sm:p-8">
            <div class="relative z-10 text-white max-w-lg">
                <h1 class="text-2xl sm:text-3xl font-black mb-3 sm:mb-4 tracking-tight uppercase !text-white">Welcome Back, {{ explode(' ', auth()->user()->name)[0] }}!</h1>
                <p class="text-sm sm:text-base text-blue-100/90 leading-relaxed font-medium">
                    Your academic journey is looking bright. You've passed {{ $subjectsPassed }} out of {{ $totalSubjects }} subjects so far. Keep pushing for excellence!
                </p>
                <div class="mt-6 sm:mt-8 flex flex-wrap gap-3 sm:gap-4">
                    <a href="{{ route('student.grades') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 bg-white text-[#2d4078] rounded-xl font-bold text-sm hover:bg-blue-50 transition-colors shadow-lg">
                        View Results
                    </a>
                    <a href="{{ route('student.performance') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 bg-white/10 text-white border border-white/25 rounded-xl font-bold text-sm hover:bg-white/20 transition-colors backdrop-blur-sm">
                        Performance Analytics
                    </a>
                </div>
            </div>

            <!-- Student Illustration -->
            <div class="absolute -right-4 -bottom-4 sm:right-2 sm:bottom-0 w-36 h-36 sm:w-52 sm:h-52 lg:w-72 lg:h-72 z-0 opacity-15 sm:opacity-35 lg:opacity-100 pointer-events-none">
                <img src="{{ asset('assets/images/student-logo.png') }}" alt="Student Illustration" class="w-full h-full object-contain filter drop-shadow-2xl">
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="glass-card stat-card">
                <div class="stat-icon bg-blue-500/10 text-blue-600">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Average Score</p>
                    <p class="text-2xl font-black text-gray-800">{{ $averageScore }}%</p>
                </div>
            </div>

            <div class="glass-card stat-card">
                <div class="stat-icon bg-emerald-500/10 text-emerald-600">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pass Rate</p>
                    <p class="text-2xl font-black text-gray-800">{{ round(($subjectsPassed / max($totalSubjects, 1)) * 100) }}%</p>
                </div>
            </div>

            <div class="glass-card stat-card">
                <div class="stat-icon bg-orange-500/10 text-orange-600">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Upcoming Exams</p>
                    <p class="text-2xl font-black text-gray-800">{{ $upcomingExamsCount }}</p>
                </div>
            </div>

            <div class="glass-card stat-card">
                <div class="stat-icon bg-purple-500/10 text-purple-600">
                    <i class="fas fa-bell"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">New Notices</p>
                    <p class="text-2xl font-black text-gray-800">{{ $notices->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
            <!-- Subject Proficiency vs Class Average -->
            <div class="glass-card">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-6 sm:mb-8">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800">Subject Proficiency</h3>
                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest">Vs Class Average</span>
                </div>
                <div class="chart-container">
                    <canvas id="subjectComparisonChart"></canvas>
                </div>
            </div>

            <!-- Academic Progress -->
            <div class="glass-card">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-6 sm:mb-8">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800">Academic Progress</h3>
                    <span class="text-[10px] sm:text-xs font-bold text-gray-400 uppercase tracking-widest">Monthly Growth</span>
                </div>
                <div class="chart-container">
                    <canvas id="academicProgressChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Recent Grades -->
            <div class="lg:col-span-2 glass-card !p-0 overflow-hidden">
                <div class="p-5 sm:p-8 border-b border-white/20 flex items-center justify-between gap-3">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800">Recent Exam Results</h3>
                    <a href="{{ route('student.grades') }}" class="text-sm font-bold text-accent hover:underline whitespace-nowrap">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-4 sm:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Subject & Exam</th>
                                <th class="px-4 sm:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Marks</th>
                                <th class="px-4 sm:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/20">
                            @forelse($recentGrades as $grade)
                            <tr class="hover:bg-white/30 transition-colors">
                                <td class="px-4 sm:px-8 py-4 sm:py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 shrink-0 rounded-lg bg-accent/5 flex items-center justify-center text-accent">
                                            <i class="fas fa-book"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-800">{{ $grade->exam->subject->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $grade->exam->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-8 py-4 sm:py-5 whitespace-nowrap">
                                    <span class="text-base sm:text-lg font-black text-gray-800">{{ $grade->marks }}%</span>
                                </td>
                                <td class="px-4 sm:px-8 py-4 sm:py-5 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $grade->marks >= 50 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                                        {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400">No grades recorded yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Upcoming Schedule -->
            <div class="glass-card">
                <div class="flex items-center justify-between gap-3 mb-6 sm:mb-8">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800">Exam Schedule</h3>
                    <a href="{{ route('student.exams') }}" class="text-sm font-bold text-accent hover:underline whitespace-nowrap">Full View</a>
                </div>
                <div class="space-y-4 sm:space-y-6">
                    @forelse($exams as $exam)
                    <div class="flex items-center gap-3 sm:gap-4 p-3 sm:p-4 rounded-2xl bg-white/40 border border-white/60 hover:border-accent/30 transition-all group">
                        <div class="w-12 h-12 shrink-0 rounded-xl bg-accent text-white flex flex-col items-center justify-center text-center shadow-lg group-hover:scale-105 transition-transform">
                            <span class="text-[9px] font-bold uppercase tracking-tighter">{{ \Carbon\Carbon::parse($exam->date)->format('M') }}</span>
                            <span class="text-sm font-black">{{ \Carbon\Carbon::parse($exam->date)->format('d') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-gray-800 text-sm truncate">{{ $exam->subject->name }}</h4>
                            <p class="text-[10px] text-gray-500 font-medium truncate">{{ $exam->name }}</p>
                        </div>
                        <div class="text-[10px] font-bold text-accent bg-accent/10 px-2 py-1 rounded-lg shrink-0">
                            {{ \Carbon\Carbon::parse($exam->date)->format('H:i') }}
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10 text-gray-400">No upcoming exams.</div>
                    @endforelse

                    <div class="pt-4 mt-6 border-t border-white/20">
                        <div class="flex items-center justify-between mb-4">
                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Notice Board</h5>
                        </div>
                        <div class="space-y-4">
                            @foreach($notices as $notice)
                            <div class="flex gap-3">
                                <div class="w-2 h-2 rounded-full bg-accent mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <p class="text-xs font-bold text-gray-800 leading-snug">{{ $notice->title }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $notice->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Subject Proficiency Chart
        const subjectChart = new Chart(document.getElementById('subjectComparisonChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($analytics->pluck('subject')) !!},
                datasets: [
                    {
                        label: 'My Average',
                        data: {!! json_encode($analytics->pluck('student')) !!},
                        backgroundColor: '#2C387E',
                        borderRadius: 8,
                        barThickness: undefined,
                        maxBarThickness: 24
                    },
                    {
                        label: 'Class Average',
                        data: {!! json_encode($analytics->pluck('class')) !!},
                        backgroundColor: '#E2E8F0',
                        borderRadius: 8,
                        barThickness: undefined,
                        maxBarThickness: 24
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top', align: 'end', labels: { boxWidth: 10, usePointStyle: true, font: { family: "'Expletus Sans'", weight: 'bold' } } }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Progress Chart
        const progressChart = new Chart(document.getElementById('academicProgressChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($performanceData->keys()) !!},
                datasets: [{
                    label: 'Monthly Average %',
                    data: {!! json_encode($performanceData->values()) !!},
                    borderColor: '#2C387E',
                    backgroundColor: 'rgba(44, 56, 126, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#2C387E',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
    @endpush
</x-student-layout>
