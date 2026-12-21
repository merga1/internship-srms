<x-student-layout>
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-800 tracking-tight uppercase">Exam Schedule</h1>
                <p class="text-sm sm:text-base text-gray-500 font-medium mt-1">Prepare yourself for your upcoming assessments.</p>
            </div>
            <div class="flex gap-4 self-start sm:self-auto">
                <div class="glass-card !py-2.5 !px-5 flex items-center gap-3">
                    <i class="fas fa-calendar-check text-accent text-xl"></i>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase">Upcoming</p>
                        <p class="text-sm font-black text-gray-800">{{ $exams->count() }} Exams</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-8">
            @forelse($exams as $exam)
                <div class="glass-card group relative overflow-hidden flex flex-col">
                    <div class="absolute right-[-10%] top-[-10%] opacity-[0.03] group-hover:opacity-[0.08] transition-all duration-500 pointer-events-none transform group-hover:rotate-12 group-hover:scale-110">
                        <i class="fas fa-calendar-alt text-7xl sm:text-9xl text-accent"></i>
                    </div>

                    <div class="flex items-start gap-4 sm:gap-6 mb-6 sm:mb-8 relative z-10">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 shrink-0 rounded-2xl bg-accent text-white flex flex-col items-center justify-center font-black uppercase tracking-tight leading-none shadow-lg shadow-accent/20 group-hover:scale-105 transition-transform">
                            <span class="text-[10px] opacity-80 mb-1">{{ \Carbon\Carbon::parse($exam->date)->format('M') }}</span>
                            <span class="text-xl sm:text-2xl">{{ \Carbon\Carbon::parse($exam->date)->format('d') }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[10px] font-black text-accent uppercase tracking-widest mb-1">{{ $exam->subject->code }}</div>
                            <h3 class="text-lg sm:text-xl font-bold text-gray-800 leading-tight break-words">{{ $exam->subject->name }}</h3>
                            <p class="text-sm font-medium text-gray-500 mt-1">{{ $exam->name }}</p>
                        </div>
                    </div>

                    <div class="space-y-4 mt-auto relative z-10">
                        <div class="bg-white/50 backdrop-blur-sm p-4 rounded-xl border border-white/60">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2 text-xs font-bold text-gray-600">
                                    <i class="far fa-clock text-accent"></i>
                                    <span>{{ \Carbon\Carbon::parse($exam->date)->format('H:i') }}</span>
                                </div>
                                <div class="text-[10px] font-bold text-accent px-2 py-1 bg-accent/10 rounded-lg">
                                    {{ \Carbon\Carbon::parse($exam->date)->diffForHumans() }}
                                </div>
                            </div>
                            <div class="w-full bg-gray-200 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-accent h-full w-full opacity-50"></div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Exam Type</span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-accent/10 text-accent">
                                Standard Assessment
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full glass-card !p-10 sm:!p-16 lg:!p-20 text-center border-dashed border-2">
                    <div class="w-16 h-16 sm:w-24 sm:h-24 bg-accent/5 rounded-full flex items-center justify-center mx-auto mb-6 text-accent">
                        <i class="fas fa-calendar-times text-3xl sm:text-4xl"></i>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-800 mb-2">No Upcoming Exams</h3>
                    <p class="text-sm sm:text-base text-gray-500 font-medium">Enjoy your break! We'll notify you when a new exam is scheduled.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-student-layout>
