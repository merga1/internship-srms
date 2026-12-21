<x-student-layout>
    <div class="space-y-6">
        <x-srms.page-header title="Exam Schedule" subtitle="Prepare yourself for your upcoming assessments.">
            <x-slot:actions>
                <div class="srms-surface !py-2.5 !px-4 flex items-center gap-3">
                    <i class="fas fa-calendar-check text-[#2C387E] text-lg"></i>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Upcoming</p>
                        <p class="text-sm font-black text-slate-800">{{ $exams->count() }} {{ \Illuminate\Support\Str::plural('Exam', $exams->count()) }}</p>
                    </div>
                </div>
            </x-slot:actions>
        </x-srms.page-header>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
            @forelse($exams as $exam)
                <div class="srms-surface srms-surface-hover group relative overflow-hidden flex flex-col">
                    <div class="flex items-start gap-4 mb-5 relative z-10">
                        <div class="w-14 h-14 shrink-0 rounded-2xl bg-[#2C387E] text-white flex flex-col items-center justify-center font-black uppercase leading-none shadow-md">
                            <span class="text-[10px] opacity-80 mb-0.5">{{ \Carbon\Carbon::parse($exam->date)->format('M') }}</span>
                            <span class="text-xl">{{ \Carbon\Carbon::parse($exam->date)->format('d') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[10px] font-black text-[#2C387E] uppercase tracking-widest mb-1">{{ $exam->subject->code ?? '' }}</div>
                            <h3 class="text-lg font-bold text-slate-800 leading-tight break-words">{{ $exam->subject->name ?? 'Subject' }}</h3>
                            <p class="text-sm text-slate-500 mt-0.5">{{ $exam->name }}</p>
                        </div>
                    </div>

                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                        <span class="font-bold text-slate-600 inline-flex items-center gap-1.5">
                            <i class="far fa-clock text-[#2C387E]"></i> {{ \Carbon\Carbon::parse($exam->date)->format('H:i') }}
                        </span>
                        <x-srms.status-badge variant="info" size="xs">{{ \Carbon\Carbon::parse($exam->date)->diffForHumans() }}</x-srms.status-badge>
                    </div>
                </div>
            @empty
                <div class="col-span-full srms-surface border-dashed border-2">
                    <x-srms.empty-state icon="fa-calendar-times" title="No Upcoming Exams" description="Enjoy your break! We'll notify you when a new exam is scheduled." />
                </div>
            @endforelse
        </div>
    </div>
</x-student-layout>
