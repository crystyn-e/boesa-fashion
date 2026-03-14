@extends('layouts.app')

@section('title', 'Boesa Fashion - Experience Premium Fashion Rental')

@section('content')
<!-- ===== HERO SECTION - CINEMATIC EXPERIENCE ===== -->
<section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-amber-50 via-orange-50 to-pink-50">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0">
        <!-- Floating Orbs -->
        <div class="absolute top-20 left-20 w-96 h-96 bg-amber-400/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-20 right-20 w-[30rem] h-[30rem] bg-pink-400/20 rounded-full blur-3xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=2000')] bg-cover bg-center opacity-[0.03]"></div>
        </div>
        
        <!-- Luxury Pattern Overlay -->
        <svg class="absolute inset-0 w-full h-full opacity-5" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="luxury-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                    <circle cx="20" cy="20" r="1" fill="currentColor" class="text-amber-900"/>
                    <circle cx="20" cy="20" r="5" fill="none" stroke="currentColor" stroke-width="0.5" class="text-amber-900/20"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#luxury-pattern)"/>
        </svg>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Left Content - Luxury Typography -->
            <div class="space-y-8 animate-fade-in-up">
                <!-- Premium Badge -->
                <div class="inline-flex items-center space-x-2 px-5 py-2.5 bg-white/80 backdrop-blur-xl rounded-full border border-amber-200/50 shadow-xl">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                    </span>
                    <span class="text-sm font-medium bg-gradient-to-r from-amber-600 to-pink-600 bg-clip-text text-transparent">
                        ✦ Premium Fashion Rental Since 2024 ✦
                    </span>
                </div>

                <!-- Main Headline with Gradient Animation -->
                <h1 class="text-6xl lg:text-8xl font-black leading-[1.1]">
                    <span class="block bg-gradient-to-r from-amber-600 via-orange-500 to-pink-500 bg-clip-text text-transparent bg-[length:200%_auto] animate-gradient">
                        Experience
                    </span>
                    <span class="block text-amber-900 mt-2">The Art of</span>
                    <span class="block relative mt-2">
                        <span class="relative z-10 text-amber-900">Elegance</span>
                        <svg class="absolute -bottom-4 left-0 w-full" viewBox="0 0 300 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 0L300 12H0V0Z" fill="url(#gradient)" fill-opacity="0.2"/>
                            <defs>
                                <linearGradient id="gradient" x1="0" y1="0" x2="300" y2="0" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#F59E0B"/>
                                    <stop offset="0.5" stop-color="#F97316"/>
                                    <stop offset="1" stop-color="#EC4899"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </span>
                </h1>

                <p class="text-xl text-gray-600 leading-relaxed max-w-lg font-light tracking-wide">
                    Discover our exclusive collection of premium fashion pieces. Each garment tells a story of craftsmanship and timeless beauty.
                </p>

                <!-- CTA Buttons with Advanced Animations -->
                <div class="flex flex-wrap gap-6 pt-8">
                    <a href="{{ route('katalog') }}" 
                       class="group relative px-10 py-5 bg-gradient-to-r from-amber-500 to-pink-500 text-white rounded-2xl font-semibold text-lg overflow-hidden shadow-2xl hover:shadow-amber-500/25 transition-all duration-500 hover:scale-105">
                        <span class="relative z-10 flex items-center space-x-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <span>Explore Collection</span>
                            <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-amber-600 to-pink-600 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </a>

                    <button onclick="openContactModal()" 
                            class="group relative px-10 py-5 bg-white text-amber-900 rounded-2xl font-semibold text-lg border-2 border-amber-200/50 overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 hover:border-amber-300">
                        <span class="relative z-10 flex items-center space-x-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>Concierge Service</span>
                        </span>
                        <div class="absolute inset-0 bg-amber-50 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </button>
                </div>

                <!-- Luxury Features Grid -->
                <div class="grid grid-cols-2 gap-8 pt-12">
                    @foreach([
                        ['icon' => 'M5 13l4 4L19 7', 'title' => 'Complimentary Shipping', 'desc' => 'For orders over Rp 500K'],
                        ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Authenticity Guarantee', 'desc' => '100% genuine products'],
                        ['icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z', 'title' => 'Trusted Service', 'desc' => '10,000+ satisfied clients'],
                        ['icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'title' => 'Premium Quality', 'desc' => 'Finest materials only']
                    ] as $feature)
                    <div class="flex items-start space-x-4 group cursor-pointer">
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-amber-400 to-pink-400 rounded-xl blur-lg opacity-0 group-hover:opacity-50 transition-opacity duration-500"></div>
                            <div class="relative p-3 bg-gradient-to-br from-amber-100 to-pink-100 rounded-xl group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $feature['icon'] }}"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <p class="font-bold text-amber-900">{{ $feature['title'] }}</p>
                            <p class="text-sm text-gray-500">{{ $feature['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Content - Artistic Gallery -->
            <div class="relative hidden lg:block">
                <!-- Main Gallery Grid -->
                <div class="grid grid-cols-2 gap-4 perspective-1000">
                    <!-- Featured Piece - Tall -->
                    <div class="col-span-1 row-span-2 group relative transform-gpu hover:rotate-y-6 hover:scale-105 transition-all duration-700 cursor-pointer">
                        <div class="relative h-full rounded-3xl overflow-hidden shadow-2xl">
                            <img src="https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                                 alt="Luxury Suit" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            
                            <!-- Luxury Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-amber-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                            
                            <!-- Hover Info -->
                            <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-full group-hover:translate-y-0 transition-transform duration-700">
                                <p class="text-white text-2xl font-bold">The Executive</p>
                                <p class="text-white/80">Handcrafted Italian Wool</p>
                                <div class="flex items-center space-x-2 mt-3">
                                    <span class="text-amber-300 font-bold">Rp 489K</span>
                                    <span class="text-white/60 line-through text-sm">Rp 978K</span>
                                </div>
                            </div>
                            
                            <!-- Floating Badge -->
                            <div class="absolute top-6 left-6 px-4 py-2 bg-gradient-to-r from-amber-400 to-pink-400 text-white text-sm font-bold rounded-full shadow-2xl transform -rotate-6 hover:rotate-0 transition-transform">
                                ✦ Limited Edition ✦
                            </div>
                        </div>
                    </div>

                    <!-- Top Right Piece -->
                    <div class="group relative transform-gpu hover:-translate-y-4 hover:scale-105 transition-all duration-700 cursor-pointer">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl">
                            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                                 alt="Evening Gown" 
                                 class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-t from-amber-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        </div>
                    </div>

                    <!-- Bottom Right Piece -->
                    <div class="group relative transform-gpu hover:translate-y-4 hover:scale-105 transition-all duration-700 cursor-pointer">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl">
                            <img src="https://images.unsplash.com/photo-1608256246200-53e635b7089e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                                 alt="Designer Shoes" 
                                 class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-t from-amber-900/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        </div>
                    </div>
                </div>

                <!-- Floating Elements -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-amber-300/30 rounded-full blur-3xl animate-float"></div>
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-pink-300/30 rounded-full blur-3xl animate-float delay-1000"></div>
                
                <!-- Decorative Text -->
                <div class="absolute top-1/2 -right-20 transform -rotate-90 text-6xl font-black text-amber-900/5 whitespace-nowrap">
                    BOESA FASHION
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== STATISTICS COUNTER - DYNAMIC ===== -->
<section class="relative py-24 overflow-hidden bg-gradient-to-r from-amber-900 to-pink-900">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-10">
        <svg class="absolute inset-0 w-full h-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)" />
        </svg>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-12">
            @foreach([
                ['number' => '10K+', 'label' => 'Happy Clients'],
                ['number' => '500+', 'label' => 'Premium Items'],
                ['number' => '3', 'label' => 'Days Rental'],
                ['number' => '100%', 'label' => 'Satisfaction']
            ] as $stat)
            <div class="text-center text-white group cursor-pointer">
                <div class="text-5xl font-black mb-3 bg-gradient-to-r from-amber-200 to-pink-200 bg-clip-text text-transparent group-hover:scale-110 transition-transform">
                    {{ $stat['number'] }}
                </div>
                <div class="text-sm uppercase tracking-widest text-white/70">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== LUXURY CATEGORIES ===== -->
<section class="py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <span class="text-sm uppercase tracking-[0.3em] text-amber-600 font-semibold">Curated Collection</span>
            <h2 class="text-5xl font-bold text-amber-900 mt-4 mb-6">Discover Our Categories</h2>
            <p class="text-xl text-gray-500 max-w-3xl mx-auto font-light">Each piece is meticulously selected to bring you the finest in fashion</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6 perspective-2000">
            @foreach([
                ['name' => 'Blazers', 'items' => '32', 'color' => 'amber'],
                ['name' => 'Gowns', 'items' => '28', 'color' => 'pink'],
                ['name' => 'Footwear', 'items' => '45', 'color' => 'amber'],
                ['name' => 'Accessories', 'items' => '51', 'color' => 'emerald'],
                ['name' => 'Costumes', 'items' => '19', 'color' => 'purple']
            ] as $index => $cat)
            <a href="{{ route('katalog') }}?kategori={{ $cat['name'] }}" 
               class="group relative transform-gpu hover:rotate-y-12 hover:scale-110 transition-all duration-700 cursor-pointer">
                <div class="relative aspect-square rounded-3xl overflow-hidden shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-br from-{{ $cat['color'] }}-400 to-{{ $cat['color'] }}-600 opacity-90 group-hover:opacity-100 transition-opacity"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                        <span class="text-2xl font-bold mb-2">{{ $cat['name'] }}</span>
                        <span class="text-sm opacity-80">{{ $cat['items'] }} exclusive items</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== FEATURED COLLECTION ===== -->
<section class="py-32 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-16">
            <div>
                <span class="text-sm uppercase tracking-[0.3em] text-amber-600 font-semibold">Editor's Pick</span>
                <h2 class="text-5xl font-bold text-amber-900 mt-4">Most Desired Pieces</h2>
            </div>
            <a href="{{ route('katalog') }}" class="group flex items-center space-x-3 text-amber-700 font-semibold text-lg">
                <span>View All</span>
                <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
        
        <div class="grid md:grid-cols-4 gap-8">
            @foreach(range(1,4) as $index)
            <div class="group relative bg-white rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-700 transform hover:-translate-y-4">
                <div class="relative h-80 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1598965675045-45c5e72c7d05?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Luxury Piece" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-amber-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    
                    <!-- Quick View -->
                    <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-all duration-700 transform translate-x-4 group-hover:translate-x-0">
                        <button class="p-3 bg-white rounded-full shadow-xl hover:bg-amber-50 transition-colors">
                            <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="p-6 bg-white">
                    <h3 class="font-bold text-xl text-amber-900 mb-2">Luxury Piece {{ $index }}</h3>
                    <p class="text-gray-500 text-sm mb-4">Exclusive Collection</p>
                    <div class="flex items-center justify-between">
                        <span class="text-2xl font-black bg-gradient-to-r from-amber-600 to-pink-600 bg-clip-text text-transparent">
                            Rp {{ 250 + ($index * 50) }}K
                        </span>
                        <span class="text-gray-400 text-sm line-through">Rp {{ 500 + ($index * 100) }}K</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS - SOCIAL PROOF ===== -->
<section class="py-32 bg-amber-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <span class="text-sm uppercase tracking-[0.3em] text-amber-300 font-semibold">Testimonials</span>
            <h2 class="text-5xl font-bold mt-4">Voices of Elegance</h2>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['initial' => 'S', 'name' => 'Sarah Wijaya', 'role' => 'Influencer', 'text' => 'The gown was absolutely stunning! Made me feel like royalty at the gala.'],
                ['initial' => 'B', 'name' => 'Budi Santoso', 'role' => 'CEO', 'text' => 'Impeccable service and quality. The suit fit perfectly for my board meeting.'],
                ['initial' => 'M', 'name' => 'Maya Putri', 'role' => 'Artist', 'text' => 'Their costume collection is extraordinary. I found exactly what I needed.']
            ] as $testimonial)
            <div class="group relative bg-white/10 backdrop-blur-lg rounded-3xl p-8 hover:bg-white/20 transition-all duration-700 hover:scale-105">
                <div class="absolute -top-4 -right-4 text-6xl text-amber-300/30 group-hover:text-amber-300/50 transition-colors">❝</div>
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-amber-400 to-pink-400 rounded-full flex items-center justify-center text-2xl font-bold">
                        {{ $testimonial['initial'] }}
                    </div>
                    <div>
                        <h4 class="font-bold text-lg">{{ $testimonial['name'] }}</h4>
                        <p class="text-sm text-amber-200">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
                <p class="text-white/80 italic">{{ $testimonial['text'] }}</p>
                <div class="flex text-amber-300 mt-4">★★★★★</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ===== LUXURY CONTACT MODAL ===== -->
<div id="contactModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
    <div class="fixed inset-0 bg-black/70 backdrop-blur-xl transition-opacity" onclick="closeContactModal()"></div>
    <div class="relative min-h-screen flex items-center justify-center p-4">
        <div class="relative bg-white rounded-3xl max-w-3xl w-full shadow-2xl overflow-hidden transform transition-all scale-95 animate-modal-in">
            <!-- Close Button -->
            <button onclick="closeContactModal()" 
                    class="absolute top-6 right-6 z-10 p-3 bg-white/90 backdrop-blur-sm rounded-full shadow-xl hover:bg-gradient-to-r hover:from-amber-500 hover:to-pink-500 hover:text-white transition-all duration-300 group">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Header -->
            <div class="bg-gradient-to-r from-amber-600 to-pink-600 p-12 text-white">
                <h2 class="text-4xl font-bold mb-3">Concierge Service</h2>
                <p class="text-white/80 text-lg">Our luxury consultants await your request</p>
            </div>

            <!-- Content -->
            <div class="p-12">
                <div class="grid md:grid-cols-2 gap-8">
                    @foreach([
                        ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'title' => 'White Glove Service', 'contact' => '+62 812 3456 7890'],
                        ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Email Concierge', 'contact' => 'concierge@boesa.com'],
                        ['icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'title' => 'Live Chat', 'contact' => '24/7 Support'],
                        ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Boutique Location', 'contact' => 'Jl. Fashion No. 1, Jakarta']
                    ] as $contact)
                    <div class="flex items-start space-x-4 p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl hover:shadow-xl transition-all duration-500 group cursor-pointer">
                        <div class="p-3 bg-amber-100 rounded-xl group-hover:bg-gradient-to-r group-hover:from-amber-500 group-hover:to-pink-500 group-hover:text-white transition-all duration-500">
                            <svg class="w-6 h-6 text-amber-700 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $contact['icon'] }}"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-amber-900 mb-1">{{ $contact['title'] }}</h3>
                            <p class="text-gray-600">{{ $contact['contact'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Hours -->
                <div class="mt-10 p-6 bg-gradient-to-r from-amber-50 to-pink-50 rounded-2xl">
                    <div class="flex items-center space-x-3 mb-4">
                        <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h4 class="font-bold text-amber-900">Concierge Hours</h4>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-gray-600">
                        <div>Monday - Friday</div>
                        <div>09:00 - 21:00</div>
                        <div>Saturday</div>
                        <div>10:00 - 18:00</div>
                        <div>Sunday</div>
                        <div>12:00 - 16:00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== LUXURY CTA ===== -->
<section class="relative py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=2000" 
             alt="Luxury Background" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-amber-900/95 to-pink-900/95"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-5xl font-bold text-white mb-6">Begin Your Elegance Journey</h2>
        <p class="text-xl text-white/80 mb-12 max-w-3xl mx-auto">Experience the pinnacle of fashion rental with our personalized service</p>
        <div class="flex flex-wrap justify-center gap-6">
            <a href="{{ route('katalog') }}" 
               class="px-10 py-5 bg-white text-amber-900 rounded-2xl font-bold text-lg hover:shadow-2xl hover:scale-105 transition-all duration-500 shadow-xl">
                Explore Collection
            </a>
            <button onclick="openContactModal()" 
                    class="px-10 py-5 bg-transparent border-2 border-white text-white rounded-2xl font-bold text-lg hover:bg-white hover:text-amber-900 transition-all duration-500 hover:shadow-2xl">
                Request Consultation
            </button>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-gradient {
        animation: gradient 3s ease infinite;
        background-size: 200% auto;
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .perspective-1000 {
        perspective: 1000px;
    }
    
    .perspective-2000 {
        perspective: 2000px;
    }
    
    .hover\:rotate-y-6:hover {
        transform: rotateY(6deg);
    }
    
    .hover\:rotate-y-12:hover {
        transform: rotateY(12deg);
    }
    
    .animate-modal-in {
        animation: modalIn 0.4s ease-out;
    }
    
    @keyframes modalIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
    
    .delay-1000 {
        animation-delay: 1s;
    }
</style>
@endpush

@push('scripts')
<script>
function openContactModal() {
    document.getElementById('contactModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeContactModal() {
    document.getElementById('contactModal').classList.add('hidden');
    document.body.style.overflow = 'unset';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeContactModal();
});

// Smooth scroll animation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
</script>
@endpush