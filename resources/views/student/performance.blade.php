<x-student-layout>
    <div class="space-y-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-gray-800 tracking-tight uppercase">Academic Performance</h1>
            <p class="text-sm sm:text-base text-gray-500 font-medium mt-1">In-depth analysis of your grades and subject-wise progress.</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-8">
            <div class="glass-card stat-card">
                <div class="stat-icon bg-blue-500/10 text-blue-600">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-tight">GPA Projection</p>
                    <div class="flex items-baseline gap-1">
                        <h3 class="text-3xl font-black text-gray-800">{{ round($grades->avg('marks') / 25, 2) }}</h3>
                        <span class="text-gray-400 font-bold text-xs">/ 4.0</span>
                    </div>
                </div>
            </div>
            <div class="glass-card stat-card">
                <div class="stat-icon bg-emerald-500/10 text-emerald-600">
                    <i class="fas fa-percentage"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-tight">Average Grade</p>
                    <h3 class="text-3xl font-black text-gray-800">{{ round($grades->avg('marks'), 1) }}%</h3>
                </div>
            </div>
            <div class="glass-card stat-card">
                <div class="stat-icon bg-orange-500/10 text-orange-600">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-tight">Exams Taken</p>
                    <h3 class="text-3xl font-black text-gray-800">{{ $grades->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Subject Breakdown -->
            <div class="glass-card">
                <h3 class="text-xl font-bold text-gray-800 mb-8">Subject-wise Analysis</h3>
                <div class="space-y-8">
                    @foreach($subjectsPerformance as $subject)
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-gray-700 uppercase text-xs tracking-widest">{{ $subject['name'] }}</span>
                                <span class="font-bold {{ $subject['avg'] >= 50 ? 'text-accent' : 'text-red-500' }} text-sm">{{ $subject['avg'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden border border-white/60">
                                <div class="h-full rounded-full transition-all duration-1000 {{ $subject['avg'] >= 50 ? 'bg-accent shadow-[0_0_10px_rgba(44,56,126,0.2)]' : 'bg-red-500 shadow-[0_0_10px_rgba(239,68,68,0.2)]' }}" style="width: {{ $subject['avg'] }}%"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Based on {{ $subject['count'] }} {{ Str::plural('exam', $subject['count']) }} tracked</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Full History Feed -->
            <div class="glass-card !p-0 flex flex-col overflow-hidden">
                <div class="p-5 sm:p-8 border-b border-white/20">
                    <h3 class="text-lg sm:text-xl font-bold text-primary">Academic History</h3>
                </div>
                <div class="flex-1 overflow-auto max-h-[500px] custom-scrollbar">
                    <div class="divide-y divide-white/20">
                        @forelse($grades->sortByDesc('created_at') as $grade)
                            <div class="p-4 sm:p-6 lg:p-8 hover:bg-white/30 transition-colors">
                                <div class="flex flex-wrap justify-between items-start gap-3 mb-4">
                                    <div class="flex gap-3 sm:gap-4 min-w-0">
                                        <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 rounded-xl bg-accent text-white flex items-center justify-center text-sm font-black shadow-lg">
                                            {{ \Carbon\Carbon::parse($grade->exam->date)->format('d') }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-bold text-base sm:text-lg text-gray-800 break-words">{{ $grade->exam->subject->name }}</h4>
                                            <div class="flex flex-wrap items-center gap-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">
                                                <span>{{ $grade->exam->name }}</span>
                                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                                <span>{{ \Carbon\Carbon::parse($grade->exam->date)->format('M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0 ml-auto">
                                        <div class="text-xl sm:text-2xl font-black {{ $grade->marks >= 50 ? 'text-gray-800' : 'text-red-500' }}">{{ $grade->marks }}%</div>
                                        <span class="text-[10px] font-bold uppercase tracking-widest {{ $grade->marks >= 50 ? 'text-emerald-500' : 'text-red-500' }}">
                                            {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                        </span>
                                    </div>
                                </div>
                                @if($grade->remarks)
                                    <div class="p-3 sm:p-4 rounded-xl bg-white/40 border border-white/60">
                                        <p class="text-xs italic text-gray-500 font-medium leading-relaxed">"{{ $grade->remarks }}"</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="py-14 sm:py-20 text-center text-gray-400">
                                <i class="fas fa-history text-3xl mb-4 opacity-20"></i>
                                <p class="font-bold uppercase tracking-widest">No history yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-student-layout>
