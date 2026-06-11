@extends('layouts.admin')
@section('title', 'Settings')

@section('content')
<div class="max-w-4xl">
    <h3 class="text-lg font-semibold text-white mb-6">Website Settings</h3>

    {{-- Image Uploads --}}
    <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
        <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-image mr-2"></i>Images</h4>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach(['logo' => 'Company Logo', 'hero_image' => 'Hero Banner', 'about_image' => 'About Image', 'vision_bg_image' => 'Vision BG'] as $key => $label)
            <div class="bg-[#0f172a]/50 rounded-xl border border-white/5 p-4">
                <p class="text-sm text-gray-300 mb-3 font-medium">{{ $label }}</p>
                @if(!empty($settings[$key]))
                <div class="relative group mb-3">
                    <img src="{{ asset('storage/'.$settings[$key]) }}" class="w-full h-32 rounded-lg object-cover border border-white/10" alt="{{ $label }}">
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                        <form id="delete-image-{{ $key }}" action="{{ route('admin.settings.delete-image') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="key" value="{{ $key }}">
                        </form>
                        <button onclick="confirmDeleteImage('delete-image-{{ $key }}', '{{ $label }}')" class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center text-white hover:scale-110 transition shadow-lg" title="Delete {{ $label }}">
                            <i class="fa-solid fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
                @else
                <div class="w-full h-32 rounded-lg bg-[#0f172a] border border-dashed border-white/10 flex items-center justify-center mb-3">
                    <div class="text-center text-gray-600">
                        <i class="fa-solid fa-image text-2xl mb-1"></i>
                        <p class="text-[10px]">No image</p>
                    </div>
                </div>
                @endif
                <form action="{{ route('admin.settings.upload-image') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="key" value="{{ $key }}">
                    <input type="file" name="image" accept="image/*" required class="w-full text-xs text-gray-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-cyan-500/20 file:text-cyan-400 file:text-xs file:cursor-pointer mb-2">
                    <button type="submit" class="w-full py-2 text-xs text-cyan-400 hover:text-cyan-300 bg-cyan-500/10 hover:bg-cyan-500/20 rounded-lg transition font-medium">
                        <i class="fa-solid fa-upload mr-1"></i>Upload
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Text Settings --}}
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        {{-- Hero --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-home mr-2"></i>Hero Section</h4>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Subtitle (ID)</label>
                        <input type="text" name="company_subtitle_id" value="{{ $settings['company_subtitle_id'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Subtitle (EN)</label>
                        <input type="text" name="company_subtitle_en" value="{{ $settings['company_subtitle_en'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Tagline (ID)</label>
                        <input type="text" name="company_tagline_id" value="{{ $settings['company_tagline_id'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Tagline (EN)</label>
                        <input type="text" name="company_tagline_en" value="{{ $settings['company_tagline_en'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                </div>
            </div>
        </div>

        {{-- About --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-info-circle mr-2"></i>About Section</h4>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Title (ID)</label>
                        <input type="text" name="about_title_id" value="{{ $settings['about_title_id'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Title (EN)</label>
                        <input type="text" name="about_title_en" value="{{ $settings['about_title_en'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Content (ID)</label>
                    <textarea name="about_content_id" rows="4" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['about_content_id'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Content (EN)</label>
                    <textarea name="about_content_en" rows="4" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['about_content_en'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Background --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-building mr-2"></i>Company Background</h4>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Title (ID)</label>
                        <input type="text" name="background_title_id" value="{{ $settings['background_title_id'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-300 mb-1">Title (EN)</label>
                        <input type="text" name="background_title_en" value="{{ $settings['background_title_en'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Content (ID)</label>
                    <textarea name="background_content_id" rows="4" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['background_content_id'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Content (EN)</label>
                    <textarea name="background_content_en" rows="4" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['background_content_en'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Motto --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-quote-left mr-2"></i>Motto</h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Motto (ID)</label>
                    <textarea name="motto_id" rows="3" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['motto_id'] ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Motto (EN)</label>
                    <textarea name="motto_en" rows="3" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['motto_en'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        {{-- Services Tagline --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-anchor mr-2"></i>Services Tagline</h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Tagline (ID)</label>
                    <input type="text" name="services_tagline_id" value="{{ $settings['services_tagline_id'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Tagline (EN)</label>
                    <input type="text" name="services_tagline_en" value="{{ $settings['services_tagline_en'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
            </div>
        </div>

        {{-- Vision & Mission Subtitle --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-bullseye mr-2"></i>Vision & Mission Section</h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Subtitle (ID)</label>
                    <input type="text" name="vision_subtitle_id" value="{{ $settings['vision_subtitle_id'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Subtitle (EN)</label>
                    <input type="text" name="vision_subtitle_en" value="{{ $settings['vision_subtitle_en'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none">
                </div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-address-book mr-2"></i>Contact Info</h4>
            <div class="space-y-4">
                <div><label class="block text-sm text-gray-300 mb-1">Address</label><textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['address'] ?? '' }}</textarea></div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm text-gray-300 mb-1">Phone</label><input type="text" name="phone" value="{{ $settings['phone'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                    <div><label class="block text-sm text-gray-300 mb-1">Email</label><input type="text" name="email" value="{{ $settings['email'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm text-gray-300 mb-1">Contact Person</label><input type="text" name="contact_person" value="{{ $settings['contact_person'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                    <div><label class="block text-sm text-gray-300 mb-1">Contact Phone</label><input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                </div>
                <div><label class="block text-sm text-gray-300 mb-1">Google Maps Embed URL</label><input type="text" name="google_maps" value="{{ $settings['google_maps'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
            </div>
        </div>

        {{-- Social & SEO --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-share-alt mr-2"></i>Social Media & SEO</h4>
            <div class="space-y-4">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm text-gray-300 mb-1">Facebook</label><input type="text" name="facebook" value="{{ $settings['facebook'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                    <div><label class="block text-sm text-gray-300 mb-1">Instagram</label><input type="text" name="instagram" value="{{ $settings['instagram'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                    <div><label class="block text-sm text-gray-300 mb-1">LinkedIn</label><input type="text" name="linkedin" value="{{ $settings['linkedin'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                    <div><label class="block text-sm text-gray-300 mb-1">Twitter/X</label><input type="text" name="twitter" value="{{ $settings['twitter'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                </div>
                <div><label class="block text-sm text-gray-300 mb-1">Meta Title</label><input type="text" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none"></div>
                <div><label class="block text-sm text-gray-300 mb-1">Meta Description</label><textarea name="meta_description" rows="2" class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 outline-none resize-none">{{ $settings['meta_description'] ?? '' }}</textarea></div>
            </div>
        </div>


        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-sm font-medium hover:scale-105 transition-transform shadow-lg">
            <i class="fa-solid fa-save mr-2"></i>Save All Settings
        </button>
    </form>
</div>
@endsection
