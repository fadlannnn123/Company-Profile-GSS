@extends('layouts.admin')
@section('title', 'Messages')

@section('content')
<h3 class="text-lg font-semibold text-white mb-6">Contact Messages</h3>

{{-- Desktop Table View (hidden on mobile/tablet) --}}
<div class="hidden lg:block bg-[#1e293b]/50 rounded-2xl border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-white/5">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Message</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($messages as $msg)
                <tr class="hover:bg-white/5 transition">
                    <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-white font-medium">{{ $msg->name }}</td>
                    <td class="px-6 py-4 text-cyan-400">{{ $msg->email }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ $msg->subject ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-400 max-w-xs truncate">{{ $msg->message }}</td>
                    <td class="px-6 py-4 text-gray-500 text-xs">{{ $msg->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-right">
                        <form id="delete-msg-desktop-{{ $msg->id }}" action="{{ route('admin.messages.destroy', $msg) }}" method="POST">@csrf @method('DELETE')</form>
                        <button onclick="confirmDelete('delete-msg-desktop-{{ $msg->id }}')" class="text-red-400 hover:text-red-300 transition">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No messages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4">{{ $messages->links() }}</div>
</div>

{{-- Mobile & Tablet Card View (visible below lg breakpoint) --}}
<div class="lg:hidden space-y-3">
    @forelse($messages as $msg)
    <div class="bg-[#1e293b]/60 rounded-xl border border-white/5 overflow-hidden hover:border-cyan-500/20 transition-all duration-300">
        {{-- Card Header --}}
        <div class="flex items-center justify-between px-4 py-3 bg-white/[0.03] border-b border-white/5">
            <div class="flex items-center space-x-3 min-w-0">
                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-br from-cyan-400/20 to-blue-600/20 border border-cyan-500/20 flex items-center justify-center">
                    <span class="text-cyan-400 text-xs font-bold">{{ strtoupper(substr($msg->name, 0, 1)) }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-white font-medium text-sm truncate">{{ $msg->name }}</p>
                    <p class="text-cyan-400 text-xs truncate">{{ $msg->email }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 flex-shrink-0">
                <span class="text-gray-500 text-[10px] sm:text-xs whitespace-nowrap">{{ $msg->created_at->format('d M Y') }}</span>
                <form id="delete-msg-mobile-{{ $msg->id }}" action="{{ route('admin.messages.destroy', $msg) }}" method="POST">@csrf @method('DELETE')</form>
                <button onclick="confirmDelete('delete-msg-mobile-{{ $msg->id }}')" class="w-8 h-8 rounded-lg bg-red-500/10 border border-red-500/20 flex items-center justify-center text-red-400 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200">
                    <i class="fa-solid fa-trash text-xs"></i>
                </button>
            </div>
        </div>

        {{-- Card Body --}}
        <div class="px-4 py-3 space-y-2">
            @if($msg->subject)
            <div>
                <span class="text-[10px] uppercase tracking-wider text-gray-500 font-medium">Subject</span>
                <p class="text-gray-300 text-sm mt-0.5">{{ $msg->subject }}</p>
            </div>
            @endif
            <div>
                <span class="text-[10px] uppercase tracking-wider text-gray-500 font-medium">Message</span>
                <p class="text-gray-400 text-sm mt-0.5 line-clamp-3">{{ $msg->message }}</p>
            </div>
        </div>

        {{-- Card Footer --}}
        <div class="px-4 py-2 bg-white/[0.02] border-t border-white/5">
            <div class="flex items-center justify-between">
                <span class="text-gray-600 text-[10px]">
                    <i class="fa-regular fa-clock mr-1"></i>{{ $msg->created_at->format('H:i') }}
                </span>
                <span class="text-gray-600 text-[10px]">#{{ $loop->iteration }}</span>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 px-6 py-12 text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-white/5 flex items-center justify-center mb-4">
            <i class="fa-solid fa-envelope-open text-2xl text-gray-600"></i>
        </div>
        <p class="text-gray-500 text-sm">No messages yet.</p>
    </div>
    @endforelse

    {{-- Pagination --}}
    <div class="px-2 py-3">{{ $messages->links() }}</div>
</div>
@endsection
