@extends('layouts.admin')

@section('title', 'Customer Experiences')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white">Customer Experiences</h1>
            <p class="text-sm text-gray-400 mt-1">Manage your client & partner logos</p>
        </div>
        <a href="{{ route('admin.customer-experiences.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-cyan-500/25 transition-all duration-300 w-full sm:w-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Add Customer</span>
        </a>
    </div>

    {{-- Section Text (Bilingual) --}}
    <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-5 sm:p-6">
        <form action="{{ route('admin.customer-experiences.update-section') }}" method="POST">
            @csrf
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-semibold text-cyan-400 text-sm"><i class="fa-solid fa-language mr-2"></i>Section Text (ID & EN)</h4>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-xs font-semibold rounded-lg hover:shadow-lg hover:shadow-cyan-500/25 transition-all">
                    <i class="fa-solid fa-save"></i>
                    <span>Save</span>
                </button>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="space-y-3">
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold">🇮🇩 Indonesia</p>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Label</label>
                        <input type="text" name="ce_label_id" value="{{ $settings['ce_label_id'] ?? '' }}" placeholder="Apa Kata Klien Kami" class="w-full px-3 py-2.5 rounded-lg bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none placeholder-gray-600">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Subtitle</label>
                        <textarea name="ce_subtitle_id" rows="2" class="w-full px-3 py-2.5 rounded-lg bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none placeholder-gray-600" placeholder="Kepercayaan klien adalah prioritas kami...">{{ $settings['ce_subtitle_id'] ?? '' }}</textarea>
                    </div>
                </div>
                <div class="space-y-3">
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest font-semibold">🇬🇧 English</p>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Label</label>
                        <input type="text" name="ce_label_en" value="{{ $settings['ce_label_en'] ?? '' }}" placeholder="What Our Clients Say" class="w-full px-3 py-2.5 rounded-lg bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none placeholder-gray-600">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Subtitle</label>
                        <textarea name="ce_subtitle_en" rows="2" class="w-full px-3 py-2.5 rounded-lg bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none placeholder-gray-600" placeholder="Client trust is our priority...">{{ $settings['ce_subtitle_en'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Grid --}}
    @if($customers->count())
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
        @foreach($customers as $customer)
        <div class="group relative bg-[#1e293b] rounded-2xl border border-white/5 hover:border-cyan-500/30 transition-all duration-300 overflow-hidden">
            {{-- Logo Preview --}}
            <div class="aspect-square flex items-center justify-center p-5 bg-white/5">
                <img src="{{ asset('storage/' . $customer->logo) }}" alt="{{ $customer->company_name }}" class="max-w-full max-h-full object-contain opacity-60 group-hover:opacity-100 transition-opacity duration-300">
            </div>

            {{-- Info --}}
            <div class="p-3 border-t border-white/5">
                <p class="text-xs font-medium text-white truncate" title="{{ $customer->company_name }}">{{ $customer->company_name }}</p>
                <p class="text-[10px] text-gray-500 mt-0.5">{{ $customer->created_at->format('d M Y') }}</p>
            </div>

            {{-- Actions Overlay --}}
            <div class="absolute top-2 right-2 flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <a href="{{ route('admin.customer-experiences.edit', $customer) }}" class="w-7 h-7 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center hover:bg-cyan-500/30 transition text-xs">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <form id="delete-form-{{ $customer->id }}" action="{{ route('admin.customer-experiences.destroy', $customer) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete('delete-form-{{ $customer->id }}')" class="w-7 h-7 rounded-lg bg-red-500/20 text-red-400 flex items-center justify-center hover:bg-red-500/30 transition text-xs">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $customers->links() }}
    </div>
    @else
    <div class="text-center py-20 bg-[#1e293b] rounded-2xl border border-white/5">
        <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-handshake text-2xl text-gray-600"></i>
        </div>
        <h3 class="text-white font-semibold mb-1">No customers yet</h3>
        <p class="text-gray-500 text-sm mb-6">Add your first client or partner logo</p>
        <a href="{{ route('admin.customer-experiences.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-cyan-500/25 transition-all">
            <i class="fa-solid fa-plus"></i>
            <span>Add Customer</span>
        </a>
    </div>
    @endif
</div>
@endsection
