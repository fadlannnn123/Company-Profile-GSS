@extends('layouts.admin')
@section('title', 'Our Services')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <h3 class="text-base sm:text-lg font-semibold text-white">Manage Services</h3>
    <a href="{{ route('admin.services.create') }}" class="px-4 sm:px-5 py-2 sm:py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-xs sm:text-sm font-medium hover:scale-105 transition-transform shadow-lg whitespace-nowrap">
        <i class="fa-solid fa-plus mr-1 sm:mr-2"></i>Add Service
    </a>
</div>

@if($services->count())

{{-- Desktop Table (hidden on mobile) --}}
<div class="hidden md:block bg-[#1e293b]/50 rounded-2xl border border-white/5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-white/5">
                    <th class="text-left px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">#</th>
                    <th class="text-left px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">Icon</th>
                    <th class="text-left px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">Image</th>
                    <th class="text-left px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">Title (ID)</th>
                    <th class="text-left px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">Title (EN)</th>
                    <th class="text-left px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 lg:px-6 py-4 text-gray-400 font-medium text-xs uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($services as $service)
                <tr class="hover:bg-white/5 transition">
                    <td class="px-4 lg:px-6 py-4 text-gray-300">{{ $service->sort_order }}</td>
                    <td class="px-4 lg:px-6 py-4">
                        <div class="w-10 h-10 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                            <i class="{{ $service->icon }} text-cyan-400"></i>
                        </div>
                    </td>
                    <td class="px-4 lg:px-6 py-4">
                        @if($service->image)
                        <img src="{{ asset('storage/'.$service->image) }}" class="w-12 h-12 rounded-lg object-cover border border-white/10" alt="">
                        @else
                        <span class="text-gray-600 text-xs">No image</span>
                        @endif
                    </td>
                    <td class="px-4 lg:px-6 py-4 text-white font-medium">{{ Str::limit($service->title_id, 30) }}</td>
                    <td class="px-4 lg:px-6 py-4 text-gray-300">{{ Str::limit($service->title_en, 30) }}</td>
                    <td class="px-4 lg:px-6 py-4">
                        @if($service->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Active</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs bg-red-500/20 text-red-400 border border-red-500/30">Inactive</span>
                        @endif
                    </td>
                    <td class="px-4 lg:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('admin.services.edit', $service) }}" class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400 hover:bg-blue-500/30 transition">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form id="delete-service-{{ $service->id }}" action="{{ route('admin.services.destroy', $service) }}" method="POST">
                                @csrf @method('DELETE')
                            </form>
                            <button onclick="confirmDelete('delete-service-{{ $service->id }}')" class="w-8 h-8 rounded-lg bg-red-500/20 flex items-center justify-center text-red-400 hover:bg-red-500/30 transition">
                                <i class="fa-solid fa-trash text-xs"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Mobile Card Layout (hidden on desktop) --}}
<div class="md:hidden space-y-3">
    @foreach($services as $service)
    <div class="bg-[#1e293b]/50 rounded-xl border border-white/5 p-4">
        <div class="flex items-start gap-3">
            {{-- Icon/Image --}}
            <div class="flex-shrink-0">
                @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}" class="w-14 h-14 rounded-xl object-cover border border-white/10" alt="">
                @else
                    <div class="w-14 h-14 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                        <i class="{{ $service->icon }} text-cyan-400 text-lg"></i>
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <h4 class="text-white font-medium text-sm truncate">{{ $service->title_id }}</h4>
                        <p class="text-gray-400 text-xs truncate mt-0.5">{{ $service->title_en }}</p>
                    </div>
                    @if($service->is_active)
                        <span class="flex-shrink-0 px-2 py-0.5 rounded-full text-[10px] bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Active</span>
                    @else
                        <span class="flex-shrink-0 px-2 py-0.5 rounded-full text-[10px] bg-red-500/20 text-red-400 border border-red-500/30">Inactive</span>
                    @endif
                </div>

                <div class="flex items-center justify-between mt-3">
                    <span class="text-gray-500 text-xs">Order: {{ $service->sort_order }}</span>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('admin.services.edit', $service) }}" class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400 hover:bg-blue-500/30 transition">
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                        </a>
                        <form id="delete-service-m-{{ $service->id }}" action="{{ route('admin.services.destroy', $service) }}" method="POST">
                            @csrf @method('DELETE')
                        </form>
                        <button onclick="confirmDelete('delete-service-m-{{ $service->id }}')" class="w-8 h-8 rounded-lg bg-red-500/20 flex items-center justify-center text-red-400 hover:bg-red-500/30 transition">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@else
<div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-8 sm:p-12 text-center">
    <i class="fa-solid fa-concierge-bell text-3xl sm:text-4xl text-gray-600 mb-4"></i>
    <p class="text-gray-400 text-sm">No services added yet.</p>
    <a href="{{ route('admin.services.create') }}" class="inline-block mt-4 px-5 py-2 bg-cyan-500/20 text-cyan-400 rounded-lg text-sm hover:bg-cyan-500/30 transition">
        <i class="fa-solid fa-plus mr-1"></i>Add your first service
    </a>
</div>
@endif
@endsection
