<x-student-layout>
    <div class="space-y-6">
        <x-srms.page-header title="Academic Performance" subtitle="In-depth analysis of your grades and subject-wise progress." />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <x-srms.stat-card label="GPA Projection" :value="$grades->isNotEmpty() ? round($grades->avg('marks') / 25, 2) : '0.00'" suffix="/ 4.0" icon="fa-chart-line" color="blue" />
            <x-srms.stat-card label="Average Grade" :value="round($grades->avg('marks') ?? 0, 1) . '%'" icon="fa-percentage" color="green" />
            <x-srms.stat-card label="Exams Taken" :value="$grades->count()" icon="fa-clipboard-check" color="orange" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-srms.data-card title="Subject-wise Analysis">
                @forelse($subjectsPerformance as $subject)
                    <div class="space-y-2 mb-5 last:mb-0">
                        <div class="flex justify-between items-center text-sm">
                            <span class="font-bold text-slate-700 uppercase text-xs tracking-wider">{{ $subject['name'] }}</span>
                            <span class="font-black {{ $subject['avg'] >= 50 ? 'text-[#2C387E]' : 'text-red-500' }}">{{ $subject['avg'] }}%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-700 {{ $subject['avg'] >= 50 ? 'bg-[#2C387E]' : 'bg-red-500' }}" style="width: {{ $subject['avg'] }}%"></div>
                        </div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Based on {{ $subject['count'] }} {{ \Illuminate\Support\Str::plural('exam', $subject['count']) }}</p>
                    </div>
                @empty
                    <x-srms.empty-state compact icon="fa-chart-bar" title="No subject data yet" />
                @endforelse
            </x-srms.data-card>

            <x-srms.data-card title="Academic History" :flush="true">
                @if($grades->isEmpty())
                    <x-srms.empty-state compact icon="fa-history" title="No history yet" />
                @else
                    <div class="max-h-[500px] overflow-auto custom-scrollbar divide-y divide-slate-100">
                        @foreach($grades->sortByDesc('created_at') as $grade)
                            <div class="p-4 sm:p-5 hover:bg-white/60 transition-colors">
                                <div class="flex flex-wrap justify-between items-start gap-3">
                                    <div class="flex gap-3 min-w-0">
                                        <div class="w-11 h-11 shrink-0 rounded-xl bg-[#2C387E] text-white flex items-center justify-center text-sm font-black shadow-sm">
                                            {{ isset($grade->exam->date) ? \Carbon\Carbon::parse($grade->exam->date)->format('d') : '--' }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-bold text-base text-slate-800 break-words">{{ $grade->exam->subject->name ?? 'Subject' }}</h4>
                                            <p class="text-[11px] font-bold text-slate-400 uppercase mt-0.5">
                                                {{ $grade->exam->name ?? 'Exam' }}
                                                @if(isset($grade->exam->date))
                                                    &bull; {{ \Carbon\Carbon::parse($grade->exam->date)->format('M Y') }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0 ml-auto space-y-1">
                                        <div class="text-xl font-black {{ $grade->marks >= 50 ? 'text-slate-800' : 'text-red-500' }}">{{ $grade->marks }}%</div>
                                        <x-srms.status-badge :variant="$grade->marks >= 50 ? 'success' : 'danger'" size="xs">
                                            {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                        </x-srms.status-badge>
                                    </div>
                                </div>
                                @if($grade->remarks)
                                    <p class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs italic text-slate-500">"{{ $grade->remarks }}"</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-srms.data-card>
        </div>
    </div>
</x-student-layout>
