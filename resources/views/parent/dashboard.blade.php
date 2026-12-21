<x-parent-layout>
    <div class="space-y-6 sm:space-y-7">
        <x-srms.hero-banner
            badge="Family Academic Overview"
            badgeIcon="fa-user-friends"
            title="Stay Connected With Your Child's Progress"
            :subtitle="$childrenCount > 0
                ? 'Monitoring ' . $childrenCount . ' linked ' . \Illuminate\Support\Str::plural('student', $childrenCount) . ' with ' . $upcomingExamsCount . ' upcoming ' . \Illuminate\Support\Str::plural('exam', $upcomingExamsCount) . '.'
                : 'Your account is ready. Contact your school administrator to link your child\'s student profile.'"
        >
            <x-slot:actions>
                <a href="#grades" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-[#1D3557] text-sm font-bold shadow-lg hover:bg-teal-50 transition-all whitespace-nowrap">
                    <i class="fas fa-file-invoice"></i> View Grades
                </a>
                <a href="#exams" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 text-sm font-bold backdrop-blur-sm transition-all whitespace-nowrap">
                    <i class="fas fa-calendar-alt"></i> Exam Schedule
                </a>
            </x-slot:actions>
        </x-srms.hero-banner>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <x-srms.stat-card label="Linked Children" :value="$childrenCount" icon="fa-child" color="rose" href="#grades" />
            <x-srms.stat-card label="Overall Grade" :value="$overallGrade" icon="fa-award" color="indigo" />
            <x-srms.stat-card label="Average Score" :value="$hasGrades ? number_format($averageScore, 1) . '%' : 'N/A'" icon="fa-chart-line" color="teal" />
            <x-srms.stat-card label="Upcoming Exams" :value="$upcomingExamsCount" icon="fa-calendar-check" color="amber" href="#exams" />
        </div>

        <!-- Children's Grades Section -->
        <section id="grades">
            @if($children->isEmpty())
                <div class="srms-surface">
                    <x-srms.empty-state
                        icon="fa-users"
                        title="No Children Linked Yet"
                        description="Contact your school administrator to link your account to your child's student profile so you can view grades and updates here."
                    />
                </div>
            @elseif($children->count() === 1)
                @php $child = $children[0]; @endphp
                <x-srms.data-card :title="$child->name . '\'s Grades'" :subtitle="($child->grade_level ?? 'Student') . ($child->academic_year ? ' • ' . $child->academic_year : '')" :flush="true">
                    @if($child->grades->isNotEmpty())
                        <x-slot:headerActions>
                            <x-srms.status-badge variant="teal">Avg: {{ round($child->grades->avg('marks'), 1) }}%</x-srms.status-badge>
                        </x-slot:headerActions>
                    @endif

                    @if($child->grades->isEmpty())
                        <x-srms.empty-state compact icon="fa-folder-open" :title="'No grades for ' . $child->name . ' yet'" />
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50/70 border-b border-slate-100">
                                    <tr>
                                        <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Subject</th>
                                        <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Exam</th>
                                        <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Mark</th>
                                        <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Status</th>
                                        <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($child->grades as $grade)
                                        <tr class="hover:bg-white/60 transition-colors">
                                            <td class="px-4 sm:px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $grade->exam->subject->name ?? 'Subject' }}</td>
                                            <td class="px-4 sm:px-6 py-4 text-slate-600 whitespace-nowrap">{{ $grade->exam->name ?? 'Exam' }}</td>
                                            <td class="px-4 sm:px-6 py-4 text-center font-black {{ $grade->marks >= 50 ? 'text-slate-800' : 'text-red-600' }} whitespace-nowrap">{{ $grade->marks }}%</td>
                                            <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                                <x-srms.status-badge :variant="$grade->marks >= 50 ? 'success' : 'danger'" size="xs">
                                                    {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                                </x-srms.status-badge>
                                            </td>
                                            <td class="px-4 sm:px-6 py-4 text-slate-400 text-xs whitespace-nowrap">{{ $grade->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </x-srms.data-card>
            @else
                <div x-data="{ activeTab: '{{ $children[0]->id }}' }" class="srms-surface !p-0 overflow-hidden">
                    <div class="flex border-b border-slate-100 overflow-x-auto bg-slate-50/50">
                        @foreach($children as $child)
                            <button type="button" @click="activeTab = '{{ $child->id }}'"
                                    :class="activeTab === '{{ $child->id }}' ? 'border-[#0D9488] text-[#0D9488] bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'"
                                    class="px-5 sm:px-6 py-4 border-b-2 font-bold text-sm whitespace-nowrap transition-colors shrink-0">
                                {{ $child->name }}
                            </button>
                        @endforeach
                    </div>

                    @foreach($children as $child)
                        <div x-show="activeTab === '{{ $child->id }}'" style="display: none;">
                            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-lg font-bold text-slate-800">{{ $child->name }}'s Academic Record</h3>
                                @if($child->grades->isNotEmpty())
                                    <x-srms.status-badge variant="teal">Avg: {{ round($child->grades->avg('marks'), 1) }}%</x-srms.status-badge>
                                @endif
                            </div>

                            @if($child->grades->isEmpty())
                                <x-srms.empty-state compact icon="fa-folder-open" title="No grades recorded yet" />
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-sm">
                                        <thead class="bg-slate-50/70 border-b border-slate-100">
                                            <tr>
                                                <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Subject</th>
                                                <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Exam</th>
                                                <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Score</th>
                                                <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Status</th>
                                                <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($child->grades as $grade)
                                                <tr class="hover:bg-white/60 transition-colors">
                                                    <td class="px-4 sm:px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $grade->exam->subject->name ?? 'Subject' }}</td>
                                                    <td class="px-4 sm:px-6 py-4 text-slate-600 whitespace-nowrap">{{ $grade->exam->name ?? 'Exam' }}</td>
                                                    <td class="px-4 sm:px-6 py-4 text-center font-black {{ $grade->marks >= 50 ? 'text-slate-800' : 'text-red-600' }} whitespace-nowrap">{{ $grade->marks }}%</td>
                                                    <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                                        <x-srms.status-badge :variant="$grade->marks >= 50 ? 'success' : 'danger'" size="xs">
                                                            {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                                        </x-srms.status-badge>
                                                    </td>
                                                    <td class="px-4 sm:px-6 py-4 text-slate-400 text-xs whitespace-nowrap">{{ $grade->created_at->format('M d, Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Bottom Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <x-srms.data-card class="xl:col-span-2" title="Performance Trend" subtitle="Monthly average score across all linked children">
                @if($performanceData->isEmpty())
                    <div class="chart-container flex items-center justify-center border-2 border-dashed border-slate-200 rounded-2xl">
                        <x-srms.empty-state compact icon="fa-chart-area" title="No performance data yet" description="Monthly progress charts appear once teachers record grades." />
                    </div>
                @else
                    <div class="chart-container">
                        <canvas id="parentPerformanceChart"></canvas>
                    </div>
                @endif
            </x-srms.data-card>

            <x-srms.data-card id="exams" title="Upcoming Exams">
                <x-slot:headerActions>
                    <x-srms.status-badge variant="teal" size="xs">{{ $upcomingExams->count() }}</x-srms.status-badge>
                </x-slot:headerActions>

                @if($upcomingExams->isEmpty())
                    <x-srms.empty-state compact icon="fa-calendar-times" title="No upcoming exams scheduled" />
                @else
                    <ul class="space-y-3">
                        @foreach($upcomingExams as $exam)
                            <li class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white/75 border border-slate-100 hover:border-[#0D9488]/40 transition-colors">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-[#0D9488] text-white flex flex-col items-center justify-center font-bold uppercase leading-none shrink-0 shadow-sm">
                                        <span class="text-[9px] opacity-85">{{ \Carbon\Carbon::parse($exam->date)->format('M') }}</span>
                                        <span class="text-base mt-0.5">{{ \Carbon\Carbon::parse($exam->date)->format('d') }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 text-sm truncate">{{ $exam->subject->name ?? 'Subject' }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $exam->name }}</p>
                                    </div>
                                </div>
                                <x-srms.status-badge variant="teal" size="xs">Upcoming</x-srms.status-badge>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-srms.data-card>
        </div>

        <x-srms.data-card id="notices" title="School Notices" icon="fa-bullhorn" iconColor="text-[#0D9488]">
            <x-slot:headerActions>
                <span class="text-xs font-bold text-slate-400">{{ $notices->count() }} recent</span>
            </x-slot:headerActions>

            @if($notices->isEmpty())
                <x-srms.empty-state compact icon="fa-bullhorn" title="No announcements right now" description="School updates for parents will appear here." />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($notices as $notice)
                        <div class="p-4 rounded-2xl bg-white/75 border border-slate-100 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h4 class="font-bold text-slate-800 text-sm sm:text-base">{{ $notice->title }}</h4>
                                <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $notice->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $notice->message }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-srms.data-card>
    </div>

    @if($performanceData->isNotEmpty())
        @push('scripts')
        <script>
            const pCtx = document.getElementById('parentPerformanceChart');
            if (pCtx) {
                new Chart(pCtx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($performanceData->keys()->values()) !!},
                        datasets: [{
                            label: 'Average Score %',
                            data: {!! json_encode($performanceData->values()) !!},
                            borderColor: '#0D9488',
                            backgroundColor: 'rgba(13, 148, 136, 0.14)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointBackgroundColor: '#0D9488',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { backgroundColor: '#1D3557', padding: 10, cornerRadius: 10, callbacks: { label: (context) => ' ' + context.parsed.y + '%' } }
                        },
                        scales: {
                            y: { beginAtZero: true, max: 100, grid: { color: 'rgba(15, 23, 42, 0.06)' }, ticks: { callback: (val) => val + '%' } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }
        </script>
        @endpush
    @endif
</x-parent-layout>
