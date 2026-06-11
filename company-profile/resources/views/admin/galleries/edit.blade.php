@extends('layouts.admin')
@section('title', 'Edit Gallery')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.galleries.index') }}" class="text-gray-400 hover:text-white text-sm mb-6 inline-flex items-center"><i class="fa-solid fa-arrow-left mr-2"></i>Back to Gallery</a>

    <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8">
        <h3 class="text-lg font-semibold text-white mb-6">Edit Gallery Media</h3>
        @php
            $ext = strtolower(pathinfo($gallery->image, PATHINFO_EXTENSION));
            $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
        @endphp
        @if($isVideo)
            <video class="h-40 rounded-xl mb-6 object-cover" muted loop playsinline controls preload="metadata">
                <source src="{{ asset('storage/'.$gallery->image) }}" type="video/{{ $ext == 'mov' ? 'quicktime' : $ext }}">
            </video>
        @else
            <img src="{{ asset('storage/'.$gallery->image) }}" class="h-40 rounded-xl mb-6 object-cover" alt="">
        @endif
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none resize-none">{{ old('description', $gallery->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Replace Media</label>
                    <input type="file" name="image" accept="image/*,video/*" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-cyan-500/20 file:text-cyan-400 file:text-xs">
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-sm font-medium hover:scale-105 transition-transform shadow-lg">
                    <i class="fa-solid fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
