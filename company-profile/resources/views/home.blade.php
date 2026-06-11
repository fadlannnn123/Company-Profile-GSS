@extends('layouts.frontend')

@section('content')
{{-- HERO SECTION --}}
<section id="hero" class="relative min-h-[100dvh] flex flex-col overflow-hidden">
    {{-- Background Image --}}
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ !empty($settings['hero_image']) ? asset('storage/'.$settings['hero_image']) : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1920&q=80' }}');">
    </div>
    
    {{-- Dark overlay --}}
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#050a14] via-transparent to-transparent"></div>


    {{-- Main Content - Two Column Layout --}}
    <div class="relative z-20 w-full max-w-[1400px] mx-auto px-4 sm:px-8 lg:px-16 flex-grow flex items-center py-16 sm:py-20">
        <div class="w-full flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">
            
            {{-- Left: Company Name & Taglines --}}
            <div class="flex-1" data-aos="fade-up" data-aos-duration="1000">
                <h1 class="text-[2rem] sm:text-[2.8rem] md:text-[3.5rem] lg:text-[4.2rem] font-black uppercase leading-[1.1] tracking-tight text-white" style="font-family: 'Montserrat', 'Poppins', 'Inter', sans-serif; text-shadow: 0 4px 20px rgba(0,0,0,0.6);">
                    <span class="block">GLOBALINDO</span>
                    <span class="block">SHIPPING SERVICE</span>
                </h1>
                
                {{-- Blue Accent Line --}}
                <div class="w-14 h-1 bg-cyan-500 rounded-full mt-6 mb-5"></div>

                <div class="space-y-1.5" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                    <p class="text-white/90 text-sm sm:text-base md:text-lg font-light tracking-wide" style="font-family: 'Inter', sans-serif;">
                        {{ $settings['company_subtitle_' . app()->getLocale()] ?? 'Your Reliable Partner' }}
                    </p>
                    <p class="text-white/90 text-sm sm:text-base md:text-lg font-light tracking-wide" style="font-family: 'Inter', sans-serif;">
                        {{ $settings['company_tagline_' . app()->getLocale()] ?? 'Anchored in trust, Sailing with confidence' }}
                    </p>
                </div>
            </div>

            {{-- Right: Glassmorphism Card --}}
            <div class="flex-shrink-0 w-full sm:w-auto" data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
                <div class="flex flex-col items-center justify-center bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl sm:rounded-3xl shadow-2xl p-6 sm:p-8 md:p-10 w-full max-w-[320px] sm:max-w-[360px] mx-auto lg:mx-0">
                    
                    {{-- Logo (Transparent BG) --}}
                    @if(!empty($settings['logo']))
                        <div class="w-[140px] h-[140px] sm:w-[160px] sm:h-[160px] flex items-center justify-center mb-5">
                            <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="max-w-full max-h-full object-contain drop-shadow-lg">
                        </div>
                    @else
                        <div class="w-[140px] h-[140px] sm:w-[160px] sm:h-[160px] rounded-full border-2 border-white/30 flex items-center justify-center mb-5">
                            <i class="fa-solid fa-ship text-white text-5xl"></i>
                        </div>
                    @endif

                    {{-- Company Name --}}
                    <h2 class="text-white text-xs sm:text-sm font-bold tracking-widest text-center mb-4 uppercase" style="font-family: 'Montserrat', sans-serif; text-shadow: 0 1px 4px rgba(0,0,0,0.3);">
                        PT GLOBALINDO SHIPPING SERVICE
                    </h2>

                    {{-- Divider --}}
                    <div class="w-12 h-px bg-white/30 mb-4"></div>

                    {{-- Email --}}
                    <div class="text-center w-full px-2">
                        <p class="text-white/70 text-xs mb-1.5 tracking-wider uppercase">Email</p>
                        <a href="mailto:{{ $settings['email'] ?? 'general@globalindoshippingservice.com' }}" class="block text-white hover:text-cyan-300 text-[11px] sm:text-sm font-medium tracking-wide transition-colors break-all sm:break-normal">
                            {{ $settings['email'] ?? 'general@globalindoshippingservice.com' }}
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

</section>


{{-- ABOUT SECTION --}}
<section id="about" class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
            <div data-aos="fade-right">
                <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-50 text-cyan-600 text-xs font-semibold mb-4 uppercase tracking-wider">
                    <i class="fa-solid fa-info-circle"></i>
                    <span>{{ __('About Company') }}</span>
                </div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#0a1628] mb-4 sm:mb-6 leading-tight">
                    {{ $settings['about_title_' . app()->getLocale()] ?? __('About Company') }}
                </h2>
                <p class="text-gray-600 leading-relaxed mb-6 sm:mb-8 text-sm sm:text-base">
                    {{ $settings['about_content_' . app()->getLocale()] ?? '' }}
                </p>
                <div class="grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="p-3 sm:p-4 bg-gradient-to-br from-cyan-50 to-blue-50 rounded-xl">
                        <i class="fa-solid fa-shield-halved text-cyan-600 text-lg sm:text-xl mb-2"></i>
                        <h4 class="font-semibold text-[#0a1628] text-xs sm:text-sm">Trusted</h4>
                        <p class="text-gray-500 text-[10px] sm:text-xs mt-1">Reliable partner in maritime</p>
                    </div>
                    <div class="p-3 sm:p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl">
                        <i class="fa-solid fa-globe text-blue-600 text-lg sm:text-xl mb-2"></i>
                        <h4 class="font-semibold text-[#0a1628] text-xs sm:text-sm">Global Network</h4>
                        <p class="text-gray-500 text-[10px] sm:text-xs mt-1">Worldwide coverage</p>
                    </div>
                </div>
            </div>
            <div data-aos="fade-left">
                <div class="rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ !empty($settings['about_image']) ? asset('storage/'.$settings['about_image']) : 'https://images.unsplash.com/photo-1494412574643-ff11b0a5eb95?w=800&q=80' }}" alt="About" class="w-full h-[280px] sm:h-[350px] lg:h-[400px] object-cover" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BACKGROUND SECTION --}}
<section id="background" class="py-16 sm:py-24 bg-gradient-to-br from-[#0a1628] to-[#0d1f3c] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-400/10 text-cyan-400 text-xs font-semibold mb-4 uppercase tracking-wider">
                <i class="fa-solid fa-building"></i>
                <span>{{ __('Company Background') }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-6 sm:mb-8">{{ $settings['background_title_' . app()->getLocale()] ?? __('Company Background') }}</h2>
            <p class="text-gray-300 leading-relaxed text-sm sm:text-base md:text-lg">{{ $settings['background_content_' . app()->getLocale()] ?? '' }}</p>
        </div>
    </div>
</section>


{{-- VISION & MISSION SECTION --}}
<section id="vision" class="relative py-20 sm:py-28 lg:py-32 overflow-hidden">
    {{-- Background Image --}}
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ !empty($settings['vision_bg_image']) ? asset('storage/'.$settings['vision_bg_image']) : 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?w=1920&q=80' }}');"></div>
    {{-- Dark Overlay --}}
    <div class="absolute inset-0 bg-[#0a1628]/85"></div>
    {{-- Subtle Pattern --}}
    <div class="absolute inset-0 opacity-[0.04]" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22><path d=%22M20 0L40 20 20 40 0 20z%22 stroke=%22%2306b6d4%22 stroke-width=%220.5%22 fill=%22none%22/></svg>');"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="text-center mb-12 sm:mb-16 lg:mb-20" data-aos="fade-up">
            <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-sm text-cyan-300 text-xs font-semibold mb-5 uppercase tracking-wider border border-white/10">
                <i class="fa-solid fa-bullseye"></i>
                <span>{{ __('Vision & Mission') }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight">{{ __('Vision & Mission') }}</h2>
            <p class="text-cyan-200/60 mt-4 max-w-xl mx-auto text-sm sm:text-base font-light tracking-wide">
                {{ $settings['vision_subtitle_' . app()->getLocale()] ?? 'Our commitment toward excellence and global maritime services' }}
            </p>
            <div class="mt-6 h-1 w-16 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full mx-auto"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6 sm:gap-8">
            {{-- Vision Card --}}
            <div data-aos="fade-right" data-aos-duration="800" class="group relative bg-white/[0.06] backdrop-blur-xl rounded-2xl sm:rounded-3xl p-7 sm:p-9 lg:p-10 border border-white/[0.08] hover:border-cyan-400/20 hover:bg-white/[0.1] transition-all duration-700 hover:shadow-2xl hover:shadow-cyan-500/10 hover:-translate-y-1">
                {{-- Glow --}}
                <div class="absolute -top-20 -right-20 w-60 h-60 bg-cyan-500/10 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                <div class="relative">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center mb-6 sm:mb-8 shadow-xl shadow-cyan-500/20 group-hover:scale-105 transition-transform duration-500">
                        <i class="fa-solid fa-eye text-white text-xl sm:text-2xl"></i>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-5 text-white">{{ __('Our Vision') }}</h3>
                    <p class="text-gray-300/90 text-sm sm:text-base leading-relaxed lg:leading-loose">{{ $vision ? (app()->getLocale() == 'id' ? $vision->content_id : $vision->content_en) : '' }}</p>
                </div>
            </div>

            {{-- Mission Card --}}
            <div data-aos="fade-left" data-aos-duration="800" class="group relative bg-white/[0.06] backdrop-blur-xl rounded-2xl sm:rounded-3xl p-7 sm:p-9 lg:p-10 border border-white/[0.08] hover:border-cyan-400/20 hover:bg-white/[0.1] transition-all duration-700 hover:shadow-2xl hover:shadow-cyan-500/10 hover:-translate-y-1">
                {{-- Glow --}}
                <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-blue-500/10 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                <div class="relative">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center mb-6 sm:mb-8 shadow-xl shadow-blue-500/20 group-hover:scale-105 transition-transform duration-500">
                        <i class="fa-solid fa-rocket text-white text-xl sm:text-2xl"></i>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-5 text-white">{{ __('Our Mission') }}</h3>
                    <ul class="space-y-3 sm:space-y-4">
                        @foreach($missions as $j => $mission)
                        <li class="flex items-start space-x-3 sm:space-x-4">
                            <span class="mt-1 w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-cyan-500/20 flex items-center justify-center flex-shrink-0 text-cyan-400 text-[10px] sm:text-xs font-bold border border-cyan-500/20">{{ $j + 1 }}</span>
                            <span class="text-gray-300/90 text-sm sm:text-[0.95rem] leading-relaxed">{{ app()->getLocale() == 'id' ? $mission->content_id : $mission->content_en }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MOTTO SECTION --}}
<section id="motto" class="py-16 sm:py-24 bg-gradient-to-r from-[#0a1628] via-[#0f2644] to-[#0a1628] relative overflow-hidden">
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 80 80%22><path d=%22M0 0h80v80H0z%22 fill=%22none%22/><path d=%22M0 80V0l40 40L0 80zm80 0V0L40 40l40 40z%22 fill=%2206b6d4%22 fill-opacity=%22.05%22/></svg>');"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center relative" data-aos="zoom-in">
        <i class="fa-solid fa-quote-left text-3xl sm:text-5xl text-cyan-500/30 mb-4 sm:mb-6"></i>
        <h3 class="text-lg sm:text-xl md:text-2xl font-bold text-cyan-400 mb-4 sm:mb-6">{{ __('Motto & Principle') }}</h3>
        <p class="text-base sm:text-xl md:text-2xl text-gray-200 leading-relaxed italic font-light">
            {{ $settings['motto_' . app()->getLocale()] ?? '' }}
        </p>
        <i class="fa-solid fa-quote-right text-3xl sm:text-5xl text-cyan-500/30 mt-4 sm:mt-6"></i>
    </div>
</section>

{{-- OUR SERVICES SECTION --}}
<section id="services" class="py-16 sm:py-24 bg-gradient-to-b from-white via-gray-50/50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="text-center mb-10 sm:mb-16" data-aos="fade-up">
            <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full bg-cyan-50 text-cyan-600 text-xs font-semibold mb-5 uppercase tracking-wider border border-cyan-100">
                <i class="fa-solid fa-concierge-bell"></i>
                <span>{{ __('Our Services') }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[2.75rem] font-bold text-[#0a1628] leading-tight">{{ __('Our Services') }}</h2>
            <p class="text-gray-500 mt-4 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">{{ __('We provide comprehensive maritime services to support all your shipping needs') }}</p>
        </div>

        {{-- Tagline Banner --}}
        @if(!empty($settings['services_tagline_' . app()->getLocale()]))
        <div class="mb-12 sm:mb-16" data-aos="fade-up" data-aos-delay="100">
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden bg-gradient-to-r from-[#0a1628] via-[#0f2644] to-[#0a1628] p-6 sm:p-8 md:p-10 lg:p-12">
                {{-- Background Pattern --}}
                <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2260%22><path d=%22M0 0h60v60H0z%22 fill=%22none%22/><path d=%22M30 5l25 25-25 25L5 30z%22 stroke=%22%2306b6d4%22 stroke-width=%221%22 fill=%22none%22/></svg>');"></div>
                {{-- Glow Effect --}}
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl translate-y-1/2"></div>

                <div class="relative flex flex-col sm:flex-row items-center gap-5 sm:gap-8">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center shadow-xl shadow-cyan-500/30 rotate-3 hover:rotate-0 transition-transform duration-500">
                            <i class="fa-solid fa-anchor text-white text-2xl sm:text-3xl"></i>
                        </div>
                    </div>
                    <div class="text-center sm:text-left">
                        <h3 class="text-base sm:text-xl md:text-2xl lg:text-3xl font-black text-white uppercase tracking-wider leading-tight">
                            {{ $settings['services_tagline_' . app()->getLocale()] }}
                        </h3>
                        <div class="mt-3 h-1 w-16 sm:w-24 bg-gradient-to-r from-cyan-400 to-blue-500 rounded-full mx-auto sm:mx-0"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Services List - Horizontal Layout --}}
        @if($services->count())
        <div class="space-y-8 sm:space-y-12 lg:space-y-16">
            @foreach($services as $i => $service)
            @php $isEven = $i % 2 === 0; @endphp
            <div data-aos="{{ $isEven ? 'fade-right' : 'fade-left' }}" data-aos-duration="800"
                 class="group relative bg-white rounded-2xl sm:rounded-3xl border border-gray-100/80 hover:border-cyan-200/60 shadow-sm hover:shadow-2xl hover:shadow-cyan-500/[0.07] transition-all duration-700 overflow-hidden">

                <div class="grid grid-cols-1 lg:grid-cols-2 {{ $isEven ? '' : 'lg:direction-rtl' }}">
                    {{-- Content Side --}}
                    <div class="relative p-6 sm:p-8 lg:p-10 xl:p-12 flex flex-col justify-center order-2 {{ $isEven ? 'lg:order-1' : 'lg:order-2' }}">
                        {{-- Subtle background decoration --}}
                        <div class="absolute top-0 {{ $isEven ? 'right-0' : 'left-0' }} w-64 h-64 bg-gradient-to-br from-cyan-500/[0.03] to-blue-500/[0.03] rounded-full -translate-y-1/2 {{ $isEven ? 'translate-x-1/2' : '-translate-x-1/2' }}"></div>

                        <div class="relative">
                            {{-- Service Number --}}
                            <div class="flex items-center gap-4 mb-5 sm:mb-6">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl sm:rounded-2xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/40 group-hover:scale-105 transition-all duration-500">
                                    <i class="{{ $service->icon }} text-white text-lg sm:text-xl"></i>
                                </div>
                                <span class="text-[#0a1628]/10 text-5xl sm:text-6xl font-black leading-none select-none">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            {{-- Title --}}
                            <h3 class="text-xl sm:text-2xl lg:text-[1.7rem] font-bold text-[#0a1628] mb-3 sm:mb-4 leading-tight group-hover:text-cyan-700 transition-colors duration-500">
                                {{ app()->getLocale() == 'id' ? $service->title_id : $service->title_en }}
                            </h3>

                            {{-- Description --}}
                            <p class="text-gray-500 text-sm sm:text-[0.95rem] leading-relaxed mb-6 sm:mb-8">
                                {{ app()->getLocale() == 'id' ? $service->description_id : $service->description_en }}
                            </p>

                            {{-- CTA Button --}}
                            <a href="#contact" class="inline-flex items-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 bg-[#0a1628] hover:bg-gradient-to-r hover:from-cyan-500 hover:to-blue-600 text-white text-xs sm:text-sm font-semibold rounded-xl transition-all duration-500 group-hover:shadow-lg group-hover:shadow-cyan-500/20 w-fit">
                                <span>{{ __('Contact Us') }}</span>
                                <i class="fa-solid fa-arrow-right text-[10px] sm:text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Image Side --}}
                    <div class="relative overflow-hidden order-1 {{ $isEven ? 'lg:order-2' : 'lg:order-1' }} min-h-[180px] sm:min-h-[240px] lg:min-h-[360px]">
                        @if($service->image)
                            <img src="{{ asset('storage/'.$service->image) }}"
                                 alt="{{ app()->getLocale() == 'id' ? $service->title_id : $service->title_en }}"
                                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-[1200ms] ease-out"
                                 loading="lazy">
                        @else
                            {{-- Fallback gradient when no image --}}
                            <div class="absolute inset-0 bg-gradient-to-br from-[#0a1628] to-[#162544] flex items-center justify-center">
                                <div class="text-center">
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white/10 flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                                        <i class="{{ $service->icon }} text-cyan-400 text-3xl sm:text-4xl"></i>
                                    </div>
                                    <p class="text-white/40 text-xs font-medium uppercase tracking-wider">{{ app()->getLocale() == 'id' ? $service->title_id : $service->title_en }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Image Overlay Gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-{{ $isEven ? 'r' : 'l' }} from-white/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 hidden lg:block"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent lg:hidden"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center text-gray-400 py-20">
            <div class="w-20 h-20 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-5">
                <i class="fa-solid fa-concierge-bell text-3xl text-gray-300"></i>
            </div>
            <p class="text-lg font-medium">{{ __('Services information coming soon.') }}</p>
        </div>
        @endif
    </div>
</section>

{{-- CUSTOMER EXPERIENCES SECTION --}}
<section id="customers" class="overflow-hidden">
    {{-- Navy Header Area --}}
    <div class="relative bg-gradient-to-b from-[#0a1628] via-[#0d1d35] to-[#101e33] pt-14 pb-20 sm:pt-16 sm:pb-24 lg:pt-20 lg:pb-28">
        {{-- Abstract Map Pattern --}}
        <div class="absolute inset-0 opacity-[0.04] pointer-events-none">
            <svg viewBox="0 0 1200 500" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full" preserveAspectRatio="xMidYMid slice">
                <circle cx="180" cy="120" r="60" stroke="#fff" stroke-width="0.5" stroke-dasharray="3 3"/>
                <circle cx="450" cy="280" r="90" stroke="#fff" stroke-width="0.5" stroke-dasharray="3 3"/>
                <circle cx="750" cy="160" r="75" stroke="#fff" stroke-width="0.5" stroke-dasharray="3 3"/>
                <circle cx="1020" cy="320" r="65" stroke="#fff" stroke-width="0.5" stroke-dasharray="3 3"/>
                <path d="M80 180 Q300 120 550 200 T1000 170" stroke="#fff" stroke-width="0.6" fill="none" stroke-dasharray="5 5"/>
                <path d="M150 350 Q400 290 650 370 T1100 330" stroke="#fff" stroke-width="0.6" fill="none" stroke-dasharray="5 5"/>
                <circle cx="250" cy="150" r="2" fill="#fff"/><circle cx="550" cy="250" r="2" fill="#fff"/>
                <circle cx="800" cy="180" r="2" fill="#fff"/><circle cx="950" cy="300" r="2" fill="#fff"/>
            </svg>
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 text-center">
            {{-- Mini Label --}}
            <div class="inline-flex items-center space-x-2 mb-5" data-aos="fade-up">
                <div class="w-4 h-4 rounded-full bg-gradient-to-br from-cyan-400 to-blue-400 flex items-center justify-center">
                    <i class="fa-solid fa-star text-white text-[6px]"></i>
                </div>
                <span class="text-cyan-300 text-[11px] font-semibold uppercase tracking-[0.2em]">{{ $settings['ce_label_' . app()->getLocale()] ?? __('What Our Clients Say') }}</span>
            </div>

            {{-- Title --}}
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white leading-tight" data-aos="fade-up" data-aos-delay="50" style="font-family: 'Playfair Display', 'Inter', serif;">
                Customer Experience
            </h2>

            {{-- Underline --}}
            <div class="mt-4 flex items-center justify-center gap-1" data-aos="fade-up" data-aos-delay="100">
                <div class="w-5 h-[2px] bg-white/15 rounded-full"></div>
                <div class="w-10 h-[2px] bg-gradient-to-r from-cyan-400 to-blue-400 rounded-full"></div>
                <div class="w-5 h-[2px] bg-white/15 rounded-full"></div>
            </div>

            {{-- Subtitle --}}
            <p class="text-white/50 mt-4 max-w-md mx-auto text-xs sm:text-sm leading-relaxed" data-aos="fade-up" data-aos-delay="150">
                {{ $settings['ce_subtitle_' . app()->getLocale()] ?? (app()->getLocale() == 'id' ? 'Kepercayaan klien adalah prioritas kami. Berikut beberapa perusahaan yang telah bekerja sama dengan kami.' : 'Client trust is our priority. Here are some companies that have partnered with us.') }}
            </p>
        </div>
    </div>

    {{-- Logo Area (Dark Theme) --}}
    <div class="relative bg-gradient-to-b from-[#101e33] to-[#0a1628] pb-14 sm:pb-18 lg:pb-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-4">
            @if($customerExperiences->count())
            <div data-aos="fade-up" data-aos-delay="200">
                <div class="relative">
                    {{-- Nav Arrows --}}
                    <button id="ce-prev" class="absolute left-0 sm:-left-4 lg:-left-10 top-1/2 -translate-y-1/2 z-10 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/10 backdrop-blur-sm text-white border border-white/10 shadow-lg hover:bg-cyan-500 hover:border-cyan-500 transition-all duration-300 flex items-center justify-center disabled:opacity-20 disabled:cursor-not-allowed disabled:hover:bg-white/10">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    </button>
                    <button id="ce-next" class="absolute right-0 sm:-right-4 lg:-right-10 top-1/2 -translate-y-1/2 z-10 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/10 backdrop-blur-sm text-white border border-white/10 shadow-lg hover:bg-cyan-500 hover:border-cyan-500 transition-all duration-300 flex items-center justify-center disabled:opacity-20 disabled:cursor-not-allowed disabled:hover:bg-white/10">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </button>

                    {{-- Logo Cards --}}
                    <div id="ce-container" class="overflow-hidden mx-8 sm:mx-10 lg:mx-0">
                        <div id="ce-track" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4 transition-opacity duration-300">
                            @foreach($customerExperiences as $i => $ce)
                            <div class="ce-item group" data-index="{{ $i }}">
                                <div class="bg-white/90 border border-white/20 rounded-xl hover:border-cyan-400/30 hover:bg-white transition-all duration-400 h-[90px] sm:h-[95px] lg:h-[100px] flex items-center justify-center p-4 sm:p-5 cursor-default hover:shadow-lg hover:shadow-cyan-500/10">
                                    <img src="{{ asset('storage/' . $ce->logo) }}"
                                         alt="{{ $ce->company_name }}"
                                         title="{{ $ce->company_name }}"
                                         class="max-w-[85%] max-h-[44px] sm:max-h-[48px] lg:max-h-[52px] object-contain opacity-70 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500 ease-out"
                                         loading="lazy">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Dot Indicators --}}
                <div id="ce-dots" class="flex items-center justify-center gap-1.5 mt-8"></div>
            </div>

            {{-- Pagination Script --}}
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const items = document.querySelectorAll('.ce-item');
                const prevBtn = document.getElementById('ce-prev');
                const nextBtn = document.getElementById('ce-next');
                const dotsC = document.getElementById('ce-dots');
                const track = document.getElementById('ce-track');
                let page = 0;

                function perPage() {
                    const w = window.innerWidth;
                    if (w >= 1024) return 5;
                    if (w >= 768) return 4;
                    if (w >= 640) return 3;
                    return 2;
                }

                function totalPages() { return Math.ceil(items.length / perPage()); }

                function render() {
                    const pp = perPage(), tp = totalPages();
                    if (page >= tp) page = tp - 1;
                    if (page < 0) page = 0;

                    const s = page * pp, e = s + pp;

                    track.style.opacity = '0';
                    setTimeout(() => {
                        items.forEach((el, i) => { el.style.display = (i >= s && i < e) ? '' : 'none'; });
                        track.style.opacity = '1';
                    }, 150);

                    prevBtn.disabled = page === 0;
                    nextBtn.disabled = page >= tp - 1;

                    dotsC.innerHTML = '';
                    if (tp > 1) {
                        for (let i = 0; i < tp; i++) {
                            const d = document.createElement('button');
                            d.className = i === page
                                ? 'w-6 h-[5px] rounded-full bg-cyan-400 transition-all duration-300'
                                : 'w-[5px] h-[5px] rounded-full bg-white/20 hover:bg-white/40 transition-all duration-300';
                            d.addEventListener('click', () => { page = i; render(); });
                            dotsC.appendChild(d);
                        }
                    }
                    prevBtn.style.display = tp <= 1 ? 'none' : '';
                    nextBtn.style.display = tp <= 1 ? 'none' : '';
                }

                prevBtn.addEventListener('click', () => { if (page > 0) { page--; render(); } });
                nextBtn.addEventListener('click', () => { if (page < totalPages() - 1) { page++; render(); } });
                render();
                window.addEventListener('resize', render);
            });
            </script>
            @else
            <div class="text-center text-white/40 py-12">
                <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-handshake text-lg text-white/30"></i>
                </div>
                <p class="text-xs font-medium">{{ __('Partner information coming soon.') }}</p>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- GALLERY SECTION --}}
<section id="gallery" class="py-16 sm:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-50 text-cyan-600 text-xs font-semibold mb-4 uppercase tracking-wider">
                <i class="fa-solid fa-images"></i>
                <span>{{ __('Portfolio & Gallery') }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#0a1628]">{{ __('Our Gallery') }}</h2>
        </div>
        @if($galleries->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach($galleries as $i => $gallery)
            @php
                $ext = strtolower(pathinfo($gallery->image, PATHINFO_EXTENSION));
                $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
            @endphp
            <div data-aos="zoom-in" data-aos-delay="{{ ($i % 4) * 100 }}" class="group relative rounded-2xl overflow-hidden {{ $isVideo ? '' : 'cursor-pointer' }} aspect-square" @if(!$isVideo) onclick="openImageModal('{{ asset('storage/'.$gallery->image) }}')" @endif>
                @if($isVideo)
                    <video class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" muted loop playsinline controls preload="metadata">
                        <source src="{{ asset('storage/'.$gallery->image) }}" type="video/{{ $ext == 'mov' ? 'quicktime' : $ext }}">
                        Your browser does not support the video tag.
                    </video>
                @else
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-[#0a1628]/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4 pointer-events-none">
                    <div>
                        <p class="text-white font-semibold text-sm">{{ $gallery->title }}</p>
                        <p class="text-cyan-300 text-xs">{{ $gallery->description }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center text-gray-400 py-16">
            <i class="fa-solid fa-images text-4xl mb-4"></i>
            <p>Gallery images coming soon.</p>
        </div>
        @endif
    </div>
</section>

{{-- CONTACT SECTION --}}
<section id="contact" class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-cyan-50 text-cyan-600 text-xs font-semibold mb-4 uppercase tracking-wider">
                <i class="fa-solid fa-paper-plane"></i>
                <span>{{ __('Get In Touch') }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-[#0a1628]">{{ __('Contact Us') }}</h2>
        </div>
        <div class="grid lg:grid-cols-2 gap-12">
            {{-- Contact Info --}}
            <div data-aos="fade-right">
                <div class="space-y-6 mb-8">
                    <div class="flex items-start space-x-4 p-4 rounded-xl bg-gray-50 hover:bg-cyan-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-location-dot text-white"></i></div>
                        <div><h4 class="font-semibold text-[#0a1628] text-sm">{{ __('Address') }}</h4><p class="text-gray-500 text-sm mt-1">{{ $settings['address'] ?? '' }}</p></div>
                    </div>
                    <div class="flex items-start space-x-4 p-4 rounded-xl bg-gray-50 hover:bg-cyan-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-phone text-white"></i></div>
                        <div><h4 class="font-semibold text-[#0a1628] text-sm">{{ __('Phone') }}</h4><p class="text-gray-500 text-sm mt-1">{{ $settings['phone'] ?? '' }}</p></div>
                    </div>
                    <div class="flex items-start space-x-4 p-4 rounded-xl bg-gray-50 hover:bg-cyan-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-envelope text-white"></i></div>
                        <div><h4 class="font-semibold text-[#0a1628] text-sm">{{ __('Email') }}</h4><p class="text-gray-500 text-sm mt-1">{{ $settings['email'] ?? '' }}</p></div>
                    </div>
                    <div class="flex items-start space-x-4 p-4 rounded-xl bg-gray-50 hover:bg-cyan-50 transition">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-user-tie text-white"></i></div>
                        <div><h4 class="font-semibold text-[#0a1628] text-sm">{{ __('Contact Person') }}</h4><p class="text-gray-500 text-sm mt-1">{{ $settings['contact_person'] ?? '' }} — {{ $settings['contact_phone'] ?? '' }}</p></div>
                    </div>
                </div>
                @if(!empty($settings['google_maps']))
                <div class="rounded-2xl overflow-hidden shadow-lg h-48 sm:h-64">
                    <iframe src="{{ $settings['google_maps'] }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                @endif

                {{-- Realtime Weather Widget --}}
                <div id="weather-widget" class="mt-4 rounded-2xl bg-gradient-to-br from-[#0a1628] to-[#162544] p-5 shadow-lg border border-white/10">
                    <div class="flex items-center space-x-2 mb-3">
                        <i class="fa-solid fa-cloud-sun text-cyan-400 text-lg"></i>
                        <h4 class="font-semibold text-white text-sm">{{ __('Current Weather') }}</h4>
                    </div>
                    <div id="weather-loading" class="flex items-center justify-center py-4">
                        <div class="w-5 h-5 border-2 border-cyan-400/30 border-t-cyan-400 rounded-full animate-spin"></div>
                        <span class="text-gray-400 text-xs ml-2">{{ __('Loading weather data...') }}</span>
                    </div>
                    <div id="weather-data" class="hidden">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center space-x-3">
                                <img id="weather-icon" src="" alt="weather" class="w-14 h-14">
                                <div>
                                    <div class="text-3xl font-bold text-white"><span id="weather-temp">--</span>°C</div>
                                    <div class="text-cyan-300 text-xs capitalize" id="weather-desc">--</div>
                                </div>
                            </div>
                            <div class="text-right space-y-1">
                                <div class="text-gray-400 text-xs"><i class="fa-solid fa-location-dot text-cyan-500 mr-1"></i><span id="weather-city">--</span></div>
                                <div class="text-gray-400 text-xs"><i class="fa-solid fa-droplet text-blue-400 mr-1"></i>{{ __('Humidity') }}: <span id="weather-humidity">--</span>%</div>
                                <div class="text-gray-400 text-xs"><i class="fa-solid fa-wind text-emerald-400 mr-1"></i>{{ __('Wind') }}: <span id="weather-wind">--</span> m/s</div>
                                <div class="text-gray-400 text-xs"><i class="fa-solid fa-temperature-half text-amber-400 mr-1"></i>{{ __('Feels like') }}: <span id="weather-feels">--</span>°C</div>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-white/10 flex items-center justify-between">
                            <span class="text-gray-500 text-[10px]" id="weather-update">{{ __('Last updated') }}: --</span>
                            <button onclick="fetchWeather()" class="text-cyan-400 text-[10px] hover:text-cyan-300 transition"><i class="fa-solid fa-arrows-rotate mr-1"></i>{{ __('Refresh') }}</button>
                        </div>
                    </div>
                    <div id="weather-error" class="hidden text-center py-3">
                        <i class="fa-solid fa-cloud-bolt text-gray-500 text-2xl mb-2"></i>
                        <p class="text-gray-500 text-xs">{{ __('Weather data unavailable') }}</p>
                    </div>
                </div>
            </div>
            {{-- Contact Form --}}
            <div data-aos="fade-left">
                <form action="{{ route('contact.send') }}" method="POST" class="bg-gray-50 rounded-2xl p-8 shadow-sm border border-gray-100">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Your Name') }} *</label>
                            <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Your Email') }} *</label>
                            <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }}</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition text-sm bg-white">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Your Message') }} *</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-cyan-500 focus:border-transparent outline-none transition text-sm bg-white resize-none">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-xl font-semibold shadow-lg shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:scale-[1.02] transition-all">
                            <i class="fa-solid fa-paper-plane mr-2"></i>{{ __('Send Message') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
