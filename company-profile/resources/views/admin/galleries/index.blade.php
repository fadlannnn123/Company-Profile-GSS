@extends('layouts.admin')
@section('title', 'Gallery')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-semibold text-white">Manage Gallery</h3>
    <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-sm font-medium hover:scale-105 transition-transform shadow-lg">
        <i class="fa-solid fa-plus mr-2"></i>Upload Media
    </a>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
    @foreach($galleries as $gallery)
    <div class="group relative rounded-2xl overflow-hidden bg-[#1e293b]/50 border border-white/5">
        @php
            $ext = strtolower(pathinfo($gallery->image, PATHINFO_EXTENSION));
            $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
        @endphp
        @if($isVideo)
            <video class="w-full aspect-square object-cover" muted loop playsinline preload="metadata">
                <source src="{{ asset('storage/'.$gallery->image) }}" type="video/{{ $ext == 'mov' ? 'quicktime' : $ext }}">
            </video>
        @else
            <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="w-full aspect-square object-cover">
        @endif
        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-3">
            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="w-10 h-10 rounded-full bg-cyan-500 flex items-center justify-center text-white hover:scale-110 transition"><i class="fa-solid fa-edit text-sm"></i></a>
            <form id="delete-gallery-{{ $gallery->id }}" action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST">@csrf @method('DELETE')</form>
            <button onclick="confirmDelete('delete-gallery-{{ $gallery->id }}')" class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center text-white hover:scale-110 transition"><i class="fa-solid fa-trash text-sm"></i></button>
        </div>
        @if($gallery->title)
        <div class="p-3"><p class="text-white text-xs font-medium truncate">{{ $gallery->title }}</p></div>
        @endif
    </div>
    @endforeach
</div>
@if($galleries->isEmpty())
<div class="text-center text-gray-500 py-16"><i class="fa-solid fa-images text-4xl mb-3"></i><p>No gallery media yet.</p></div>
@endif
<div class="mt-6">{{ $galleries->links() }}</div>
@endsection
