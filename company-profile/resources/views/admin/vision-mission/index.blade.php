@extends('layouts.admin')
@section('title', 'Vision & Mission')

@section('content')
<div class="max-w-4xl">
    <h3 class="text-lg font-semibold text-white mb-6">Manage Vision & Mission</h3>

    <form action="{{ route('admin.vision-mission.update') }}" method="POST">
        @csrf
        {{-- Vision --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <h4 class="font-semibold text-cyan-400 mb-4"><i class="fa-solid fa-eye mr-2"></i>Vision</h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Vision (Indonesia) *</label>
                    <textarea name="vision_id" rows="3" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none resize-none">{{ old('vision_id', $vision->content_id ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Vision (English) *</label>
                    <textarea name="vision_en" rows="3" required class="w-full px-4 py-3 rounded-xl bg-[#0f172a] border border-white/10 text-white text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none resize-none">{{ old('vision_en', $vision->content_en ?? '') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Missions --}}
        <div class="bg-[#1e293b]/50 rounded-2xl border border-white/5 p-6 sm:p-8 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-semibold text-cyan-400"><i class="fa-solid fa-rocket mr-2"></i>Missions</h4>
                <button type="button" onclick="addMission()" class="text-cyan-400 text-sm hover:text-cyan-300"><i class="fa-solid fa-plus mr-1"></i>Add Mission</button>
            </div>
            <div id="missions-container" class="space-y-4">
                @foreach($missions as $i => $mission)
                <div class="mission-item bg-[#0f172a] rounded-xl p-4 border border-white/5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-gray-400 text-xs">Mission {{ $i + 1 }}</span>
                        <button type="button" onclick="this.closest('.mission-item').remove()" class="text-red-400 text-xs hover:text-red-300"><i class="fa-solid fa-times"></i></button>
                    </div>
                    <input type="text" name="missions[{{ $i }}][content_id]" value="{{ $mission->content_id }}" placeholder="Mission (Indonesia)" class="w-full px-3 py-2 rounded-lg bg-white/5 border border-white/10 text-white text-sm mb-2 focus:ring-1 focus:ring-cyan-500 outline-none">
                    <input type="text" name="missions[{{ $i }}][content_en]" value="{{ $mission->content_en }}" placeholder="Mission (English)" class="w-full px-3 py-2 rounded-lg bg-white/5 border border-white/10 text-white text-sm focus:ring-1 focus:ring-cyan-500 outline-none">
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl text-sm font-medium hover:scale-105 transition-transform shadow-lg">
            <i class="fa-solid fa-save mr-2"></i>Save Changes
        </button>
    </form>
</div>

<script>
let missionIndex = {{ $missions->count() }};
function addMission() {
    const html = `<div class="mission-item bg-[#0f172a] rounded-xl p-4 border border-white/5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-gray-400 text-xs">New Mission</span>
            <button type="button" onclick="this.closest('.mission-item').remove()" class="text-red-400 text-xs hover:text-red-300"><i class="fa-solid fa-times"></i></button>
        </div>
        <input type="text" name="missions[${missionIndex}][content_id]" placeholder="Mission (Indonesia)" class="w-full px-3 py-2 rounded-lg bg-white/5 border border-white/10 text-white text-sm mb-2 focus:ring-1 focus:ring-cyan-500 outline-none">
        <input type="text" name="missions[${missionIndex}][content_en]" placeholder="Mission (English)" class="w-full px-3 py-2 rounded-lg bg-white/5 border border-white/10 text-white text-sm focus:ring-1 focus:ring-cyan-500 outline-none">
    </div>`;
    document.getElementById('missions-container').insertAdjacentHTML('beforeend', html);
    missionIndex++;
}
</script>
@endsection
