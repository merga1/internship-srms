<x-student-layout>
    <div class="space-y-6 sm:space-y-7">
        <x-srms.hero-banner
            badge="Student Portal"
            badgeIcon="fa-graduation-cap"
            :title="'Welcome Back, ' . explode(' ', auth()->user()->name)[0] . '!'"
            :subtitle="'Your academic journey is looking bright. You\'ve passed ' . $subjectsPassed . ' out of ' . $totalSubjects . ' subjects so far. Keep pushing for excellence!'"
            :illustration="asset('assets/images/student-logo.png')"
            illustrationAlt="Student Illustration"
        >
            <x-slot:actions>
                <a href="{{ route('student.grades') }}" class="px-5 py-2.5 bg-white text-[#2d4078] rounded-xl font-bold text-sm hover:bg-blue-50 transition-colors shadow-lg whitespace-nowrap">
                    View Results
                </a>
                <a href="{{ route('student.performance') }}" class="px-5 py-2.5 bg-white/10 text-white border border-white/25 rounded-xl font-bold text-sm hover:bg-white/20 transition-colors backdrop-blur-sm whitespace-nowrap">
                    Performance Analytics
                </a>
            </x-slot:actions>
        </x-srms.hero-banner>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <x-srms.stat-card label="Average Score" :value="$averageScore . '%'" icon="fa-chart-line" color="blue" :href="route('student.performance')" />
            <x-srms.stat-card label="Pass Rate" :value="round(($subjectsPassed / max($totalSubjects, 1)) * 100) . '%'" icon="fa-check-circle" color="green" :href="route('student.grades')" />
            <x-srms.stat-card label="Upcoming Exams" :value="$upcomingExamsCount" icon="fa-calendar-alt" color="orange" :href="route('student.exams')" />
            <x-srms.stat-card label="New Notices" :value="$notices->count()" icon="fa-bell" color="purple" :href="route('student.notifications')" />
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-srms.data-card title="Subject Proficiency" subtitle="Compared with class average" icon="fa-chart-bar" iconColor="text-[#2C387E]">
                <div class="chart-container">
                    <canvas id="subjectComparisonChart"></canvas>
                </div>
            </x-srms.data-card>

            <x-srms.data-card title="Academic Progress" subtitle="Monthly score growth" icon="fa-chart-line" iconColor="text-[#2C387E]">
                <div class="chart-container">
                    <canvas id="academicProgressChart"></canvas>
                </div>
            </x-srms.data-card>
        </div>

        <!-- Bottom Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <x-srms.data-card class="lg:col-span-2" title="Recent Exam Results" :flush="true">
                <x-slot:headerActions>
                    <a href="{{ route('student.grades') }}" class="text-sm font-bold text-[#2C387E] hover:underline whitespace-nowrap">View All</a>
                </x-slot:headerActions>

                @if($recentGrades->isEmpty())
                    <x-srms.empty-state compact icon="fa-folder-open" title="No grades recorded yet" description="Your exam marks will appear here once graded by teachers." />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50/70 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Subject & Exam</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Marks</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentGrades as $grade)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 shrink-0 rounded-xl bg-indigo-50 flex items-center justify-center text-[#2C387E]">
                                                    <i class="fas fa-book"></i>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-800">{{ $grade->exam->subject->name ?? 'Subject' }}</p>
                                                    <p class="text-xs text-slate-500">{{ $grade->exam->name ?? 'Exam' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 sm:px-6 py-4 text-center font-black text-base text-slate-800 whitespace-nowrap">{{ $grade->marks }}%</td>
                                        <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                            <x-srms.status-badge :variant="$grade->marks >= 50 ? 'success' : 'danger'" size="xs">
                                                {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                            </x-srms.status-badge>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-srms.data-card>

            <x-srms.data-card title="Exam Schedule">
                <x-slot:headerActions>
                    <a href="{{ route('student.exams') }}" class="text-sm font-bold text-[#2C387E] hover:underline whitespace-nowrap">Full View</a>
                </x-slot:headerActions>

                <div class="space-y-3">
                    @forelse($exams as $exam)
                        <div class="flex items-center gap-3 p-3 rounded-2xl bg-white/70 border border-slate-100 hover:border-[#2C387E]/30 transition-colors">
                            <div class="w-12 h-12 shrink-0 rounded-xl bg-[#2C387E] text-white flex flex-col items-center justify-center font-bold uppercase leading-none shadow-sm">
                                <span class="text-[9px] opacity-80">{{ \Carbon\Carbon::parse($exam->date)->format('M') }}</span>
                                <span class="text-base mt-0.5">{{ \Carbon\Carbon::parse($exam->date)->format('d') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 text-sm truncate">{{ $exam->subject->name ?? 'Subject' }}</h4>
                                <p class="text-[11px] text-slate-500 truncate">{{ $exam->name }}</p>
                            </div>
                            <x-srms.status-badge variant="info" size="xs">{{ \Carbon\Carbon::parse($exam->date)->format('H:i') }}</x-srms.status-badge>
                        </div>
                    @empty
                        <x-srms.empty-state compact icon="fa-calendar-times" title="No upcoming exams" />
                    @endforelse
                </div>

                @if($notices->isNotEmpty())
                    <div class="pt-4 mt-5 border-t border-slate-100">
                        <h5 class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Notice Board</h5>
                        <div class="space-y-3">
                            @foreach($notices as $notice)
                                <div class="flex gap-2.5">
                                    <div class="w-2 h-2 rounded-full bg-[#2C387E] mt-1.5 shrink-0"></div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 leading-snug truncate">{{ $notice->title }}</p>
                                        <p class="text-[10px] text-slate-500">{{ $notice->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </x-srms.data-card>
        </div>
    </div>

    @push('scripts')
    <script>
        new Chart(document.getElementById('subjectComparisonChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($analytics->pluck('subject')) !!},
                datasets: [
                    {
                        label: 'My Average',
                        data: {!! json_encode($analytics->pluck('student')) !!},
                        backgroundColor: '#2C387E',
                        borderRadius: 8,
                        maxBarThickness: 28
                    },
                    {
                        label: 'Class Average',
                        data: {!! json_encode($analytics->pluck('class')) !!},
                        backgroundColor: '#CBD5E1',
                        borderRadius: 8,
                        maxBarThickness: 28
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'top', align: 'end', labels: { boxWidth: 10, usePointStyle: true } } },
                scales: { y: { beginAtZero: true, max: 100, grid: { color: 'rgba(15, 23, 42, 0.06)' } }, x: { grid: { display: false } } }
            }
        });

        new Chart(document.getElementById('academicProgressChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($performanceData->keys()) !!},
                datasets: [{
                    label: 'Monthly Average %',
                    data: {!! json_encode($performanceData->values()) !!},
                    borderColor: '#2C387E',
                    backgroundColor: 'rgba(44, 56, 126, 0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#2C387E',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 100, grid: { borderDash: [5, 5], color: 'rgba(15, 23, 42, 0.08)' } }, x: { grid: { display: false } } }
            }
        });
    </script>
    @endpush
</x-student-layout>
