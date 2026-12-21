<x-admin-layout>
    <div class="space-y-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <!-- Total Students -->
            <div class="glass-card stat-card">
                <div class="stat-icon bg-blue-500/10 text-blue-500">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Students</p>
                    <h3 class="text-2xl font-bold">{{ $totalStudents }}</h3>
                </div>
            </div>

            <!-- Total Teachers -->
            <div class="glass-card stat-card">
                <div class="stat-icon bg-orange-500/10 text-orange-500">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Teachers</p>
                    <h3 class="text-2xl font-bold">{{ $totalTeachers }}</h3>
                </div>
            </div>

            <!-- Total Parents -->
            <div class="glass-card stat-card">
                <div class="stat-icon bg-green-500/10 text-green-500">
                    <i class="fas fa-users-viewfinder"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Parents</p>
                    <h3 class="text-2xl font-bold">{{ $totalParents }}</h3>
                </div>
            </div>

            <!-- Total Classes -->
            <div class="glass-card stat-card">
                <div class="stat-icon bg-purple-500/10 text-purple-500">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500">Subjects</p>
                    <h3 class="text-2xl font-bold">{{ $totalClasses }}</h3>
                </div>
            </div>
        </div>

        <!-- Charts & Performance Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
            <div class="glass-card">
                <h3 class="text-lg sm:text-xl font-bold mb-4 sm:mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-line text-accent"></i> Academic Performance
                </h3>
                <div class="chart-container">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>

            <div class="glass-card">
                <h3 class="text-lg sm:text-xl font-bold mb-4 sm:mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-area text-accent"></i> Enrollment Trends
                </h3>
                <div class="chart-container">
                    <canvas id="enrollmentChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Management Hub -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Activity Stream -->
            <div class="glass-card lg:col-span-2">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-6">
                    <h3 class="text-lg sm:text-xl font-bold flex items-center gap-2">
                        <i class="fas fa-history text-accent"></i> Recent System Activity
                    </h3>
                    <button class="text-accent hover:underline text-sm font-medium">View All</button>
                </div>
                <div class="space-y-2">
                    @php
                        $activityColorClasses = [
                            'blue' => 'bg-blue-500/10 text-blue-500',
                            'orange' => 'bg-orange-500/10 text-orange-500',
                            'green' => 'bg-green-500/10 text-green-500',
                            'purple' => 'bg-purple-500/10 text-purple-500',
                            'red' => 'bg-red-500/10 text-red-500',
                        ];
                    @endphp
                    @forelse($recentActivity as $activity)
                        <div class="activity-item">
                            <div class="activity-icon {{ $activityColorClasses[$activity['color']] ?? 'bg-blue-500/10 text-blue-500' }}">
                                <i class="fas fa-{{ $activity['icon'] }}"></i>
                            </div>
                            <div class="activity-content flex-1">
                                <h5>{{ $activity['title'] }}</h5>
                                <p>{{ $activity['description'] }}</p>
                                <span class="activity-time">{{ $activity['time'] }}</span>
                            </div>
                            <div class="flex items-center shrink-0">
                                <i class="fas fa-chevron-right text-gray-300 text-xs"></i>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4 italic">No recent activity detected.</p>
                    @endforelse
                </div>
            </div>

            <!-- System Info -->
            <div class="glass-card space-y-6">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <i class="fas fa-server text-accent"></i> System Health
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-green-500/5 border border-green-500/10 rounded-2xl">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                            <span class="text-sm font-bold text-green-700">All Systems Operational</span>
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs font-medium text-gray-500">
                            <span>Storage Usage</span>
                            <span>42%</span>
                        </div>
                        <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-accent" style="width: 42%"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between text-xs font-medium text-gray-500">
                            <span>Memory Load</span>
                            <span>18%</span>
                        </div>
                        <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-green-500" style="width: 18%"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100">
                    <button class="w-full py-3 bg-accent text-white rounded-xl font-bold shadow-lg shadow-accent/20 hover:scale-[1.02] transition-transform">
                        Run System Diagnostic
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Performance Chart
        const perfCtx = document.getElementById('performanceChart').getContext('2d');
        new Chart(perfCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($performanceData->pluck('subject')) !!},
                datasets: [{
                    label: 'Avg Grade %',
                    data: {!! json_encode($performanceData->pluck('average')) !!},
                    backgroundColor: 'rgba(44, 56, 126, 0.7)',
                    borderColor: '#2C387E',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100 }
                }
            }
        });

        // Enrollment Chart
        const enrollCtx = document.getElementById('enrollmentChart').getContext('2d');
        new Chart(enrollCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($registrationTrends->pluck('month')) !!},
                datasets: [{
                    label: 'New Students',
                    data: {!! json_encode($registrationTrends->pluck('count')) !!},
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#f97316'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    </script>
    @endpush
</x-admin-layout>
