@extends('layouts.admin')

@section('title', 'Edit Customer Experience')

@section('content')
<div class="max-w-2xl mx-auto">
    {{-- Back Link --}}
    <a href="{{ route('admin.customer-experiences.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-white text-sm mb-6 transition">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Back to Customer Experiences</span>
    </a>

    {{-- Form Card --}}
    <div class="bg-[#1e293b] rounded-2xl border border-white/5 overflow-hidden">
        <div class="p-6 border-b border-white/5">
            <h2 class="text-lg font-bold text-white">Edit Customer</h2>
            <p class="text-sm text-gray-400 mt-1">Update company name or logo</p>
        </div>

        <form action="{{ route('admin.customer-experiences.update', $customerExperience) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Company Name --}}
            <div>
                <label for="company_name" class="block text-sm font-medium text-gray-300 mb-2">Company Name <span class="text-red-400">*</span></label>
                <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $customerExperience->company_name) }}" required
                    class="w-full px-4 py-3 bg-[#0f172a] border border-white/10 rounded-xl text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition placeholder-gray-500"
                    placeholder="e.g. PT Example Corporation">
                @error('company_name')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Current Logo --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Current Logo</label>
                <div class="bg-[#0f172a] border border-white/10 rounded-xl p-6 flex items-center justify-center">
                    <img src="{{ asset('storage/' . $customerExperience->logo) }}" alt="{{ $customerExperience->company_name }}" class="max-h-24 object-contain">
                </div>
            </div>

            {{-- New Logo Upload --}}
            <div>
                <label for="logo" class="block text-sm font-medium text-gray-300 mb-2">Replace Logo <span class="text-gray-500">(optional)</span></label>
                <div id="drop-zone" class="relative border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-cyan-500/40 transition-colors cursor-pointer">
                    <input type="file" name="logo" id="logo" accept="image/*"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        onchange="previewLogo(this)">
                    <div id="upload-placeholder">
                        <div class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center mx-auto mb-3">
                            <i class="fa-solid fa-cloud-arrow-up text-xl text-gray-500"></i>
                        </div>
                        <p class="text-sm text-gray-400">Drop a new logo or <span class="text-cyan-400">click to browse</span></p>
                        <p class="text-xs text-gray-500 mt-1">JPG, PNG, WebP, SVG • Max 2MB</p>
                    </div>
                    <div id="logo-preview" class="hidden">
                        <img id="preview-image" src="" alt="Preview" class="max-h-24 mx-auto mb-3 object-contain">
                        <p class="text-xs text-gray-400" id="preview-name"></p>
                    </div>
                </div>
                @error('logo')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-cyan-500/25 transition-all">
                    <i class="fa-solid fa-check mr-2"></i>Update Customer
                </button>
                <a href="{{ route('admin.customer-experiences.index') }}" class="px-6 py-3 bg-white/5 text-gray-400 text-sm font-medium rounded-xl hover:bg-white/10 hover:text-white transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('preview-name').textContent = input.files[0].name;
                document.getElementById('upload-placeholder').classList.add('hidden');
                document.getElementById('logo-preview').classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
