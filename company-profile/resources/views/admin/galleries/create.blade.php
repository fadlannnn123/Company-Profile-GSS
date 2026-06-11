@extends('layouts.admin')
@section('title', 'Upload Gallery')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.galleries.index') }}" class="text-gray-400 hover:text-white text-sm mb-6 inline-flex items-center"><i class="fa-solid fa-arrow-left mr-2"></i>Back to Gallery</a>

    <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8">
        <h3 class="text-lg font-semibold text-white mb-6">Upload Gallery Media</h3>
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Title (optional)</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Description (optional)</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none resize-none">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Media (multiple) *</label>
                    <input type="file" name="images[]" accept="image/*,video/*" multiple required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-cyan-500/20 file:text-cyan-400 file:text-xs">
                    <p class="text-gray-500 text-xs mt-1">You can select multiple media at once. Max 20MB each.</p>
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-sm font-medium hover:scale-105 transition-transform shadow-lg">
                    <i class="fa-solid fa-upload mr-2"></i>Upload Media
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
