<x-student-layout>
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-800 tracking-tight uppercase">Academic Grades</h1>
                <p class="text-sm sm:text-base text-gray-500 font-medium mt-1">A detailed record of your performance across all assessments.</p>
            </div>
            <div class="flex gap-4 self-start sm:self-auto">
                <div class="glass-card !py-2.5 !px-5 flex items-center gap-3">
                    <i class="fas fa-graduation-cap text-accent text-xl"></i>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase">Avg. Grade</p>
                        <p class="text-sm font-black text-gray-800">{{ auth()->user()->grades->avg('marks') ? round(auth()->user()->grades->avg('marks'), 1) . '%' : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card !p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-4 sm:px-6 lg:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Subject</th>
                            <th class="px-4 sm:px-6 lg:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Exam Details</th>
                            <th class="px-4 sm:px-6 lg:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center whitespace-nowrap">Score</th>
                            <th class="px-4 sm:px-6 lg:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-center whitespace-nowrap">Result</th>
                            <th class="px-4 sm:px-6 lg:px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Teacher Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/20">
                        @forelse($grades as $grade)
                        <tr class="hover:bg-white/30 transition-colors">
                            <td class="px-4 sm:px-6 lg:px-8 py-4 sm:py-5 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 shrink-0 rounded-lg bg-accent/5 flex items-center justify-center text-accent">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-base sm:text-lg">{{ $grade->exam->subject->name }}</div>
                                        <div class="text-[10px] text-gray-400 font-black uppercase tracking-widest">{{ $grade->exam->subject->code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 sm:px-6 lg:px-8 py-4 sm:py-5 text-gray-500 font-medium whitespace-nowrap">
                                <div class="font-bold text-gray-700">{{ $grade->exam->name }}</div>
                                <div class="text-[10px] mt-1">{{ \Carbon\Carbon::parse($grade->exam->date)->format('M d, Y') }}</div>
                            </td>
                            <td class="px-4 sm:px-6 lg:px-8 py-4 sm:py-5 text-center whitespace-nowrap">
                                <span class="text-xl sm:text-2xl font-black {{ $grade->marks >= 50 ? 'text-gray-800' : 'text-red-600' }}">
                                    {{ $grade->marks }}%
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 lg:px-8 py-4 sm:py-5 text-center whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $grade->marks >= 50 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-700' }}">
                                    {{ $grade->marks >= 50 ? 'Passed' : 'Failed' }}
                                </span>
                            </td>
                            <td class="px-4 sm:px-6 lg:px-8 py-4 sm:py-5 min-w-[180px] max-w-xs">
                                <p class="text-sm text-gray-500 leading-relaxed font-medium line-clamp-2 hover:line-clamp-none transition-all cursor-pointer" title="{{ $grade->remarks }}">
                                    {{ $grade->remarks ?: 'No remarks provided.' }}
                                </p>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 sm:py-20 text-center text-gray-400">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-accent/5 rounded-full flex items-center justify-center mx-auto mb-4 text-accent">
                                    <i class="fas fa-folder-open text-2xl sm:text-3xl"></i>
                                </div>
                                <p class="text-lg font-bold">No Records Found</p>
                                <p class="text-sm font-medium">Your academic history will appear here once exams are graded.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-student-layout>
