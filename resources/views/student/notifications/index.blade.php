<x-student-layout>
    <div class="space-y-8">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight uppercase">Notice Board</h1>
            <p class="text-gray-500 font-medium mt-1">Stay updated with school announcements and alerts.</p>
        </div>

        <div class="max-w-4xl space-y-6">
            @forelse($notices as $notice)
                <div class="glass-card hover:border-accent/30 transition-all group relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-accent opacity-20 group-hover:opacity-100 transition-opacity"></div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-accent/10 text-accent">
                                    {{ $notice->target_role }}
                                </span>
                                <span class="text-xs text-gray-400 font-bold uppercase tracking-widest">
                                    <i class="far fa-clock mr-1"></i> {{ $notice->created_at->format('M d, Y • h:i A') }}
                                </span>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 tracking-tight">{{ $notice->title }}</h3>
                        <div class="text-gray-600 font-medium leading-relaxed whitespace-pre-line bg-white/40 p-6 rounded-2xl border border-white/60">
                            {{ $notice->message }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="glass-card p-20 text-center border-dashed border-2">
                    <div class="w-20 h-20 bg-accent/5 rounded-full flex items-center justify-center mx-auto mb-6 text-accent">
                        <i class="fas fa-bullhorn text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">No Notices Available</h3>
                    <p class="text-gray-500 font-medium">There are no announcements for you at this time. Check back later!</p>
                </div>
            @endforelse

            <div class="mt-8">
                {{ $notices->links() }}
            </div>
        </div>
    </div>
</x-student-layout>
