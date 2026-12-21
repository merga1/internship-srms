<x-admin-layout>
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">Teachers Management</h1>
                <p class="text-sm sm:text-base text-gray-500 mt-1">View and manage all registered teachers.</p>
            </div>
            <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center justify-center px-5 py-3 bg-accent text-white font-bold rounded-xl hover:scale-[1.02] transition-all shadow-lg shadow-accent/20 whitespace-nowrap self-start sm:self-auto">
                <i class="fas fa-plus mr-2"></i> Register Teacher
            </a>
        </div>

        @if(session('success'))
            <div class="glass-card bg-green-500/10 border-green-500/20 text-green-700 p-4 rounded-2xl flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="glass-card !p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="px-4 sm:px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Teacher Name</th>
                            <th class="px-4 sm:px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Subject & Class</th>
                            <th class="px-4 sm:px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Contact</th>
                            <th class="px-4 sm:px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-wider text-right whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($teachers as $teacher)
                            <tr class="hover:bg-accent/5 transition-colors group">
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-800 text-base">{{ $teacher->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $teacher->email }}</div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-gray-700">{{ $teacher->subject->name ?? 'N/A' }}</span>
                                        <span class="text-xs text-gray-400">{{ $teacher->assigned_class ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-600">
                                        <i class="fas fa-phone-alt mr-1 text-gray-300 text-xs"></i> {{ $teacher->phone ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-4 sm:px-6 py-4 text-right whitespace-nowrap">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="w-9 h-9 flex items-center justify-center bg-blue-500/10 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-9 h-9 flex items-center justify-center bg-red-500/10 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-all">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic">
                                    <i class="fas fa-search mb-2 text-2xl block"></i> No teachers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($teachers->hasPages())
                <div class="px-6 py-4 bg-gray-50/30 border-t border-gray-100">
                    {{ $teachers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
