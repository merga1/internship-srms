<x-student-layout>
    <div class="space-y-6">
        <x-srms.page-header title="Academic Grades" subtitle="A detailed record of your performance across all assessments.">
            <x-slot:actions>
                <div class="srms-surface !py-2.5 !px-4 flex items-center gap-3">
                    <i class="fas fa-graduation-cap text-[#2C387E] text-lg"></i>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Avg. Grade</p>
                        <p class="text-sm font-black text-slate-800">{{ auth()->user()->grades->avg('marks') ? round(auth()->user()->grades->avg('marks'), 1) . '%' : 'N/A' }}</p>
                    </div>
                </div>
            </x-slot:actions>
        </x-srms.page-header>

        <x-srms.data-card :flush="true">
            @if($grades->isEmpty())
                <x-srms.empty-state icon="fa-folder-open" title="No Records Found" description="Your academic history will appear here once exams are graded." />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/70 border-b border-slate-100">
                            <tr>
                                <th class="px-4 sm:px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Subject</th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Exam Details</th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Score</th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center whitespace-nowrap">Result</th>
                                <th class="px-4 sm:px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Teacher Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($grades as $grade)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 shrink-0 rounded-xl bg-indigo-50 flex items-center justify-center text-[#2C387E]">
                                                <i class="fas fa-book"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 text-base">{{ $grade->exam->subject->name ?? 'Subject' }}</div>
                                                <div class="text-[10px] text-slate-400 font-black uppercase tracking-widest">{{ $grade->exam->subject->code ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-700">{{ $grade->exam->name ?? 'Exam' }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ isset($grade->exam->date) ? \Carbon\Carbon::parse($grade->exam->date)->format('M d, Y') : '' }}</div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                        <span class="text-xl font-black {{ $grade->marks >= 50 ? 'text-slate-800' : 'text-red-600' }}">{{ $grade->marks }}%</span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 text-center whitespace-nowrap">
                                        <x-srms.status-badge :variant="$grade->marks >= 50 ? 'success' : 'danger'" size="xs">
                                            {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                        </x-srms.status-badge>
                                    </td>
                                    <td class="px-4 sm:px-6 py-4 min-w-[180px] max-w-xs">
                                        <p class="text-sm text-slate-500 line-clamp-2 hover:line-clamp-none cursor-pointer" title="{{ $grade->remarks }}">
                                            {{ $grade->remarks ?: 'No remarks provided.' }}
                                        </p>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-srms.data-card>
    </div>
</x-student-layout>
