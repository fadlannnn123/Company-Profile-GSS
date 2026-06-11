@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">

    <div class="bg-gradient-to-br from-blue-500/10 to-indigo-500/5 rounded-2xl p-6 border border-blue-500/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wider">Gallery Images</p>
                <p class="text-3xl font-bold text-blue-400 mt-1">{{ $totalGalleries }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center">
                <i class="fa-solid fa-images text-blue-400 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-emerald-500/10 to-green-500/5 rounded-2xl p-6 border border-emerald-500/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wider">Messages</p>
                <p class="text-3xl font-bold text-emerald-400 mt-1">{{ $totalMessages }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center">
                <i class="fa-solid fa-envelope text-emerald-400 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500/10 to-violet-500/5 rounded-2xl p-6 border border-purple-500/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wider">Services</p>
                <p class="text-3xl font-bold text-purple-400 mt-1">{{ $totalServices }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center">
                <i class="fa-solid fa-concierge-bell text-purple-400 text-xl"></i>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-cyan-500/10 to-teal-500/5 rounded-2xl p-6 border border-cyan-500/20">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wider">Customers</p>
                <p class="text-3xl font-bold text-cyan-400 mt-1">{{ $totalCustomers }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                <i class="fa-solid fa-handshake text-cyan-400 text-xl"></i>
            </div>
        </div>
    </div>
    <a href="{{ route('home') }}" target="_blank" class="bg-gradient-to-br from-amber-500/10 to-orange-500/5 rounded-2xl p-6 border border-amber-500/20 hover:border-amber-400/40 transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wider">Website</p>
                <p class="text-sm font-semibold text-amber-400 mt-2">View Live Site →</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center">
                <i class="fa-solid fa-globe text-amber-400 text-xl"></i>
            </div>
        </div>
    </a>
</div>

{{-- Recent Messages --}}
<div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 overflow-hidden">
    <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
        <h3 class="font-semibold text-white">Recent Messages</h3>
        <a href="{{ route('admin.messages.index') }}" class="text-cyan-400 text-sm hover:underline">View All</a>
    </div>
    <div class="divide-y divide-white/5">
        @forelse($recentMessages as $msg)
        <div class="px-6 py-4">
            <div class="flex items-center justify-between mb-1">
                <span class="font-medium text-white text-sm">{{ $msg->name }}</span>
                <span class="text-gray-500 text-xs">{{ $msg->created_at->diffForHumans() }}</span>
            </div>
            <p class="text-gray-400 text-xs">{{ $msg->email }} — {{ Str::limit($msg->message, 80) }}</p>
        </div>
        @empty
        <div class="px-6 py-8 text-center text-gray-500 text-sm">No messages yet.</div>
        @endforelse
    </div>
</div>
@endsection
