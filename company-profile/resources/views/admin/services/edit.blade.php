@extends('layouts.admin')
@section('title', 'Edit Service')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.services.index') }}" class="text-gray-400 hover:text-white text-sm mb-6 inline-flex items-center"><i class="fa-solid fa-arrow-left mr-2"></i>Back to Services</a>

    <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8">
        <div class="flex items-center space-x-4 mb-6">
            <div class="w-12 h-12 rounded-xl bg-cyan-500/20 flex items-center justify-center">
                <i class="{{ $service->icon }} text-cyan-400 text-lg"></i>
            </div>
            <h3 class="text-lg font-semibold text-white">Edit Service</h3>
        </div>
        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Icon Class (FontAwesome) *</label>
                        <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none" placeholder="fa-solid fa-ship">
                        <p class="text-gray-500 text-xs mt-1">Example: fa-solid fa-ship, fa-solid fa-anchor</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                    </div>
                </div>

                {{-- Service Image --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Service Image</label>
                    @if($service->image)
                    <div class="relative group mb-3 inline-block">
                        <img src="{{ asset('storage/'.$service->image) }}" class="h-36 rounded-lg object-cover border border-white/10" alt="Current image">
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                            <span class="text-white text-xs">Will be replaced if new image uploaded</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="checkbox" name="remove_image" value="1" id="remove_image" class="w-4 h-4 rounded border-white/20 bg-[#0f172a] text-red-500 focus:ring-red-500">
                        <label for="remove_image" class="text-sm text-red-400">Remove current image</label>
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-500/20 file:text-cyan-400 file:text-sm file:cursor-pointer">
                    <p class="text-gray-500 text-xs mt-1">Optional. Max 5MB. Supported: JPG, PNG, WebP, SVG</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Title (Indonesia) *</label>
                        <input type="text" name="title_id" value="{{ old('title_id', $service->title_id) }}" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Title (English) *</label>
                        <input type="text" name="title_en" value="{{ old('title_en', $service->title_en) }}" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Description (Indonesia) *</label>
                    <textarea name="description_id" rows="3" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none resize-none">{{ old('description_id', $service->description_id) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Description (English) *</label>
                    <textarea name="description_en" rows="3" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none resize-none">{{ old('description_en', $service->description_en) }}</textarea>
                </div>

                <div class="flex items-center space-x-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active" {{ $service->is_active ? 'checked' : '' }} class="w-4 h-4 rounded border-white/20 bg-[#0f172a] text-cyan-500 focus:ring-cyan-500">
                    <label for="is_active" class="text-sm text-gray-300">Active (visible on website)</label>
                </div>

                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-sm font-medium hover:scale-105 transition-transform shadow-lg">
                    <i class="fa-solid fa-save mr-2"></i>Update Service
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
