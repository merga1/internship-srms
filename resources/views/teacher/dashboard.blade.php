<x-teacher-layout>
    <div class="space-y-6 sm:space-y-7"
         x-data="{
            activeTab: ['overview', 'classes', 'parents'].includes(window.location.hash.replace('#', ''))
                ? window.location.hash.replace('#', '')
                : 'overview',
            setTab(tab) {
                this.activeTab = tab;
                history.replaceState(null, '', '#' + tab);
            }
         }"
         @hashchange.window="
            const h = window.location.hash.replace('#', '');
            if (['overview', 'classes', 'parents'].includes(h)) activeTab = h;
         ">

        <x-srms.hero-banner
            :badge="($teacher->subject->name ?? 'Faculty Portal') . ($teacher->assigned_class ? ' • Class ' . $teacher->assigned_class : '')"
            badgeIcon="fa-chalkboard-teacher"
            :title="'Welcome back, ' . $teacher->name . '!'"
            subtitle="Track class performance, record student assessment marks, and stay connected with parents from one workspace."
        >
            <x-slot:actions>
                <a href="{{ route('teacher.grades.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E86F51] hover:bg-[#d95f41] text-white text-sm font-bold shadow-lg shadow-black/20 transition-all whitespace-nowrap">
                    <i class="fas fa-plus"></i> Record Grade
                </a>
                <button type="button" @click="setTab('classes')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 text-sm font-bold backdrop-blur-sm transition-all whitespace-nowrap">
                    <i class="fas fa-users"></i> View Students
                </button>
            </x-slot:actions>
        </x-srms.hero-banner>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <x-srms.stat-card label="Total Students" :value="$totalStudents" icon="fa-user-graduate" color="coral" />
            <x-srms.stat-card label="Subjects" :value="$totalClasses" icon="fa-book-open" color="blue" />
            <x-srms.stat-card label="Past / Due Exams" :value="$pendingGrades" icon="fa-clipboard-list" color="amber" />
            <x-srms.stat-card label="Class Average" :value="$classAverage . '%'" icon="fa-chart-line" color="green" :badge="$passRate . '% pass'" />
        </div>

        <!-- Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <button type="button" @click="setTab('overview')"
                    :class="activeTab === 'overview' ? 'bg-[#1E2A4A] text-white shadow-md' : 'bg-white/80 text-slate-600 hover:bg-white'"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap transition-all border border-white/60 shrink-0">
                <i class="fas fa-chart-pie"></i> Overview
            </button>
            <button type="button" @click="setTab('classes')"
                    :class="activeTab === 'classes' ? 'bg-[#1E2A4A] text-white shadow-md' : 'bg-white/80 text-slate-600 hover:bg-white'"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap transition-all border border-white/60 shrink-0">
                <i class="fas fa-chalkboard"></i> Classes & Students
                <span class="px-2 py-0.5 text-[10px] rounded-full" :class="activeTab === 'classes' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">{{ $students->count() }}</span>
            </button>
            <button type="button" @click="setTab('parents')"
                    :class="activeTab === 'parents' ? 'bg-[#1E2A4A] text-white shadow-md' : 'bg-white/80 text-slate-600 hover:bg-white'"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold whitespace-nowrap transition-all border border-white/60 shrink-0">
                <i class="fas fa-users"></i> Parent Links
                <span class="px-2 py-0.5 text-[10px] rounded-full" :class="activeTab === 'parents' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">{{ $parents->count() }}</span>
            </button>
        </div>

        <!-- TAB: Overview -->
        <div x-show="activeTab === 'overview'" x-transition.opacity class="space-y-6">
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <x-srms.data-card class="xl:col-span-2"
                    title="Class Performance Trend"
                    :subtitle="$hasRealTrend ? 'Average recorded scores by month' : 'Sample trend shown until grades are recorded'"
                >
                    <x-slot:headerActions>
                        <x-srms.status-badge :variant="$hasRealTrend ? 'success' : 'warning'" size="xs">
                            {{ $hasRealTrend ? 'Live Data' : 'Preview' }}
                        </x-srms.status-badge>
                    </x-slot:headerActions>
                    <div class="chart-container">
                        <canvas id="teacherPerformanceChart"></canvas>
                    </div>
                </x-srms.data-card>

                <x-srms.data-card title="Today's Schedule">
                    <x-slot:headerActions>
                        <x-srms.status-badge variant="coral" size="xs">{{ now()->format('D, M d') }}</x-srms.status-badge>
                    </x-slot:headerActions>

                    <div class="space-y-3">
                        @foreach($upcomingClasses as $cls)
                            <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-white/75 border border-slate-100 hover:border-[#E86F51]/40 transition-colors">
                                <div class="w-11 h-11 shrink-0 rounded-xl bg-[#E86F51]/12 text-[#E86F51] flex items-center justify-center">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-slate-800 text-sm truncate">{{ $cls['class'] }} &ndash; {{ $cls['subject'] }}</h4>
                                    <p class="text-xs text-slate-500 truncate">{{ $cls['room'] }}</p>
                                </div>
                                <x-srms.status-badge variant="info" size="xs">{{ $cls['time'] }}</x-srms.status-badge>
                            </div>
                        @endforeach
                    </div>

                    @if($upcomingExams->isNotEmpty())
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-3">Upcoming Exams</h4>
                            <div class="space-y-2.5">
                                @foreach($upcomingExams->take(2) as $exam)
                                    <div class="flex items-center justify-between gap-3 text-sm">
                                        <p class="font-bold text-slate-700 truncate">{{ $exam->subject->name ?? 'Subject' }} &ndash; {{ $exam->name }}</p>
                                        <span class="text-xs font-semibold text-slate-500 shrink-0 whitespace-nowrap">{{ \Carbon\Carbon::parse($exam->date)->format('M d') }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </x-srms.data-card>
            </div>

            <x-srms.data-card title="Recent Grades" subtitle="Latest recorded assessment marks" :flush="true">
                <x-slot:headerActions>
                    <a href="{{ route('teacher.grades.create') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#E86F51] hover:underline whitespace-nowrap">
                        <i class="fas fa-plus-circle"></i> Add New Grade
                    </a>
                </x-slot:headerActions>

                @if($recentGrades->isEmpty())
                    <x-srms.empty-state compact icon="fa-clipboard-check" title="No grades recorded yet" description="Start entering student exam results to see live analytics here.">
                        <a href="{{ route('teacher.grades.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#2C387E] text-white text-sm font-bold hover:brightness-110 transition">
                            <i class="fas fa-plus"></i> Record First Grade
                        </a>
                    </x-srms.empty-state>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50/70 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Student</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Subject & Exam</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Score</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Status</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentGrades as $grade)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-4 sm:px-6 py-4 font-bold text-slate-800 whitespace-nowrap">{{ $grade->student->name ?? 'Unknown Student' }}</td>
                                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                            <span class="font-semibold text-[#2C387E]">{{ $grade->exam->subject->code ?? 'N/A' }}</span>
                                            <span class="text-slate-400 mx-1">&ndash;</span>
                                            <span class="text-slate-600">{{ $grade->exam->name ?? 'Exam' }}</span>
                                        </td>
                                        <td class="px-4 sm:px-6 py-4 text-center font-black text-base {{ $grade->marks >= 50 ? 'text-slate-800' : 'text-red-600' }} whitespace-nowrap">{{ $grade->marks }}%</td>
                                        <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                            <x-srms.status-badge :variant="$grade->marks >= 50 ? 'success' : 'danger'" size="xs">
                                                {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                            </x-srms.status-badge>
                                        </td>
                                        <td class="px-4 sm:px-6 py-4 text-xs text-slate-500 whitespace-nowrap">{{ $grade->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-srms.data-card>
        </div>

        <!-- TAB: Classes & Students -->
        <div x-show="activeTab === 'classes'" x-transition.opacity style="display: none;" class="space-y-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800 mb-4">Registered Subjects</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($subjects as $subject)
                        <div class="srms-surface srms-surface-hover flex items-center gap-4">
                            <div class="w-12 h-12 shrink-0 rounded-2xl bg-[#2C387E]/10 text-[#2C387E] flex items-center justify-center">
                                <i class="fas fa-book text-lg"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h4 class="font-bold text-slate-800 truncate">{{ $subject->name }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $subject->code }} &bull; {{ $subject->grade_level }}</p>
                            </div>
                            <x-srms.status-badge variant="info" size="xs">{{ $subject->exams_count }} {{ \Illuminate\Support\Str::plural('exam', $subject->exams_count) }}</x-srms.status-badge>
                        </div>
                    @empty
                        <div class="srms-surface sm:col-span-2 lg:col-span-3">
                            <x-srms.empty-state compact icon="fa-book" title="No subjects registered yet" />
                        </div>
                    @endforelse
                </div>
            </div>

            <x-srms.data-card title="Enrolled Students" :subtitle="$students->count() . ' total'" :flush="true">
                @if($students->isEmpty())
                    <x-srms.empty-state compact icon="fa-user-graduate" title="No students enrolled yet" />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50/70 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Student</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Grade Level</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Academic Year</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider text-right whitespace-nowrap">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($students as $student)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                            <div class="font-bold text-slate-800">{{ $student->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $student->email }}</div>
                                        </td>
                                        <td class="px-4 sm:px-6 py-4 text-slate-700 whitespace-nowrap">{{ $student->grade_level ?? 'N/A' }}</td>
                                        <td class="px-4 sm:px-6 py-4 text-slate-500 whitespace-nowrap">{{ $student->academic_year ?? 'N/A' }}</td>
                                        <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                            <a href="{{ route('teacher.grades.create', ['student_id' => $student->id]) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#E86F51]/12 text-[#E86F51] hover:bg-[#E86F51] hover:text-white text-xs font-bold transition-colors">
                                                <i class="fas fa-plus"></i> Add Grade
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-srms.data-card>
        </div>

        <!-- TAB: Parent Links -->
        <div x-show="activeTab === 'parents'" x-transition.opacity style="display: none;">
            <x-srms.data-card title="Parent & Guardian Directory" subtitle="Contact details and linked students" :flush="true">
                @if($parents->isEmpty())
                    <x-srms.empty-state compact icon="fa-users" title="No parent accounts found" />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50/70 border-b border-slate-100">
                                <tr>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Parent</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Contact</th>
                                    <th class="px-4 sm:px-6 py-3.5 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Linked Children</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($parents as $parent)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                            <div class="font-bold text-slate-800">{{ $parent->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $parent->email }}</div>
                                        </td>
                                        <td class="px-4 sm:px-6 py-4 text-slate-600 whitespace-nowrap">
                                            <i class="fas fa-phone-alt text-slate-400 mr-1.5 text-xs"></i>{{ $parent->phone ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 sm:px-6 py-4">
                                            <div class="flex flex-wrap gap-2 min-w-[140px]">
                                                @forelse($parent->students as $child)
                                                    <x-srms.status-badge variant="info" size="xs">
                                                        <i class="fas fa-user-graduate text-[9px]"></i> {{ $child->name }}
                                                    </x-srms.status-badge>
                                                @empty
                                                    <span class="text-xs text-slate-400 italic">No children linked</span>
                                                @endforelse
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-srms.data-card>
        </div>
    </div>

    @push('scripts')
    <script>
        const tCtx = document.getElementById('teacherPerformanceChart');
        if (tCtx) {
            new Chart(tCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($classPerformance->pluck('month')->values()) !!},
                    datasets: [{
                        label: 'Class Average %',
                        data: {!! json_encode($classPerformance->pluck('score')->values()) !!},
                        borderColor: '#E86F51',
                        backgroundColor: 'rgba(232, 111, 81, 0.14)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#E86F51',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#1E2A4A', padding: 10, cornerRadius: 10, callbacks: { label: (context) => ' ' + context.parsed.y + '%' } }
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
</x-teacher-layout>
