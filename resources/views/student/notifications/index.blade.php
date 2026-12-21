<x-student-layout>
    <div class="space-y-6">
        <x-srms.page-header title="Notice Board" subtitle="Stay updated with school announcements and alerts." />

        <div class="max-w-4xl space-y-5">
            @forelse($notices as $notice)
                <x-srms.data-card class="relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#2C387E]"></div>
                    <div class="pl-2 space-y-3">
                        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                            <x-srms.status-badge variant="info" size="xs">{{ $notice->target_role }}</x-srms.status-badge>
                            <span class="text-[11px] sm:text-xs text-slate-400 font-bold uppercase tracking-wider">
                                <i class="far fa-clock mr-1"></i> {{ $notice->created_at->format('M d, Y • h:i A') }}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">{{ $notice->title }}</h3>
                        <div class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line bg-white/70 p-4 rounded-2xl border border-slate-100">
                            {{ $notice->message }}
                        </div>
                    </div>
                </x-srms.data-card>
            @empty
                <div class="srms-surface border-dashed border-2">
                    <x-srms.empty-state icon="fa-bullhorn" title="No Notices Available" description="There are no announcements for you at this time. Check back later!" />
                </div>
            @endforelse

            <div>{{ $notices->links() }}</div>
        </div>
    </div>
</x-student-layout>
