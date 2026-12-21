<x-admin-layout>
    <div class="space-y-6 sm:space-y-7">
        <x-srms.hero-banner
            badge="Academy Control Center"
            badgeIcon="fa-shield-alt"
            title="School Overview & Quick Actions"
            subtitle="Manage students, teachers, parents, and subjects while monitoring real-time enrollment and academic trends."
        >
            <x-slot:actions>
                <a href="{{ route('admin.students.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold shadow-lg shadow-black/20 transition-all whitespace-nowrap">
                    <i class="fas fa-user-plus"></i> Add Student
                </a>
                <a href="{{ route('admin.teachers.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#19203D] hover:bg-blue-50 text-sm font-bold shadow-lg transition-all whitespace-nowrap">
                    <i class="fas fa-chalkboard-teacher"></i> Add Teacher
                </a>
                <a href="{{ route('admin.subjects.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 text-sm font-bold backdrop-blur-sm transition-all whitespace-nowrap">
                    <i class="fas fa-book-medical"></i> Add Subject
                </a>
            </x-slot:actions>
        </x-srms.hero-banner>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <x-srms.stat-card label="Total Students" :value="$totalStudents" icon="fa-user-graduate" color="blue" :href="route('admin.students.index')" />
            <x-srms.stat-card label="Total Teachers" :value="$totalTeachers" icon="fa-chalkboard-teacher" color="orange" :href="route('admin.teachers.index')" />
            <x-srms.stat-card label="Total Parents" :value="$totalParents" icon="fa-users-viewfinder" color="green" :href="route('admin.parents.index')" />
            <x-srms.stat-card label="Subjects" :value="$totalClasses" icon="fa-book" color="purple" :href="route('admin.subjects.index')" />
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-srms.data-card title="Academic Performance" subtitle="Average grade per subject" icon="fa-chart-bar" iconColor="text-[#2C387E]">
                @if($performanceData->isEmpty())
                    <div class="chart-container flex items-center justify-center border-2 border-dashed border-slate-200 rounded-2xl">
                        <x-srms.empty-state compact icon="fa-chart-bar" title="No grade averages yet" description="Subject averages appear automatically once teachers record grades." />
                    </div>
                @else
                    <div class="chart-container">
                        <canvas id="performanceChart"></canvas>
                    </div>
                @endif
            </x-srms.data-card>

            <x-srms.data-card title="Enrollment Trends" subtitle="New students over the last 6 months" icon="fa-chart-area" iconColor="text-orange-500">
                <div class="chart-container">
                    <canvas id="enrollmentChart"></canvas>
                </div>
            </x-srms.data-card>
        </div>

        <!-- Activity & Academy Status -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <x-srms.data-card class="lg:col-span-2" title="Recent System Activity" icon="fa-history" iconColor="text-[#2C387E]">
                <x-slot:headerActions>
                    <a href="{{ route('admin.students.index') }}" class="text-[#2C387E] hover:underline text-sm font-bold whitespace-nowrap">Manage Users</a>
                </x-slot:headerActions>

                @php
                    $activityColorClasses = [
                        'blue' => 'bg-blue-500/10 text-blue-600',
                        'orange' => 'bg-orange-500/10 text-orange-500',
                        'green' => 'bg-green-500/10 text-green-600',
                        'purple' => 'bg-purple-500/10 text-purple-600',
                        'red' => 'bg-red-500/10 text-red-600',
                    ];
                @endphp
                @forelse($recentActivity as $activity)
                    <div class="activity-item">
                        <div class="activity-icon {{ $activityColorClasses[$activity['color']] ?? 'bg-blue-500/10 text-blue-600' }}">
                            <i class="fas fa-{{ $activity['icon'] }}"></i>
                        </div>
                        <div class="activity-content flex-1">
                            <h5 class="text-slate-800">{{ $activity['title'] }}</h5>
                            <p>{{ $activity['description'] }}</p>
                            <span class="activity-time">{{ $activity['time'] }}</span>
                        </div>
                    </div>
                @empty
                    <x-srms.empty-state compact icon="fa-clock" title="No recent activity detected" />
                @endforelse
            </x-srms.data-card>

            <x-srms.data-card title="Academy Status" icon="fa-server" iconColor="text-[#2C387E]" class="flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="flex items-center gap-3 p-3.5 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl">
                        <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shrink-0"></div>
                        <span class="text-sm font-bold text-emerald-800">All Systems Operational</span>
                    </div>

                    <div class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/80 border border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-2"><i class="fas fa-clipboard-check text-blue-500 w-4 text-center"></i> Grades Recorded</span>
                            <span class="font-black text-slate-800">{{ $totalGrades }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/80 border border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-2"><i class="fas fa-calendar-alt text-orange-500 w-4 text-center"></i> Upcoming Exams</span>
                            <span class="font-black text-slate-800">{{ $upcomingExams }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/80 border border-slate-100">
                            <span class="text-slate-500 font-medium flex items-center gap-2"><i class="fas fa-bullhorn text-purple-500 w-4 text-center"></i> Active Notices</span>
                            <span class="font-black text-slate-800">{{ $activeNotices }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-5 mt-5 border-t border-slate-100">
                    <a href="{{ route('profile.edit') }}" class="w-full inline-flex items-center justify-center gap-2 py-3 bg-[#2C387E] text-white rounded-xl font-bold shadow-lg shadow-[#2C387E]/20 hover:brightness-110 transition-all">
                        <i class="fas fa-user-cog"></i> Account Settings
                    </a>
                </div>
            </x-srms.data-card>
        </div>
    </div>

    @push('scripts')
    <script>
        @if($performanceData->isNotEmpty())
        const perfCanvas = document.getElementById('performanceChart');
        if (perfCanvas) {
            new Chart(perfCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($performanceData->pluck('subject')) !!},
                    datasets: [{
                        label: 'Avg Grade %',
                        data: {!! json_encode($performanceData->pluck('average')) !!},
                        backgroundColor: 'rgba(44, 56, 126, 0.8)',
                        borderColor: '#2C387E',
                        borderWidth: 1,
                        borderRadius: 10,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, max: 100, grid: { color: 'rgba(15, 23, 42, 0.06)' }, ticks: { callback: (val) => val + '%' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
        @endif

        const enrollCanvas = document.getElementById('enrollmentChart');
        if (enrollCanvas) {
            new Chart(enrollCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($registrationTrends->pluck('month')) !!},
                    datasets: [{
                        label: 'New Students',
                        data: {!! json_encode($registrationTrends->pluck('count')) !!},
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.14)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#f97316',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(15, 23, 42, 0.06)' }, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    </script>
    @endpush
</x-admin-layout>
