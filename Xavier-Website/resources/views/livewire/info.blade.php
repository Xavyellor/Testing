<div class="relative bg-gradient-to-br from-blue-800 via-blue-900 to-blue-950 py-20 overflow-hidden">
    <!-- Background Decorative Elements -->
    <div class="absolute inset-0">
        <!-- Left polygon -->
        <div class="absolute left-0 top-0 w-64 h-64 opacity-20">
            <svg viewBox="0 0 100 115" class="w-full h-full">
                <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" fill="url(#leftHex)" stroke="none" />
                <defs>
                    <linearGradient id="leftHex" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#1e40af" />
                        <stop offset="100%" style="stop-color:#3b82f6" />
                    </linearGradient>
                </defs>
            </svg>
        </div>

        <!-- Right polygon -->
        <div class="absolute right-0 top-10 w-80 h-80 opacity-15">
            <svg viewBox="0 0 100 115" class="w-full h-full">
                <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" fill="url(#rightHex)" stroke="none" />
                <defs>
                    <linearGradient id="rightHex" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#1e40af" />
                        <stop offset="100%" style="stop-color:#3b82f6" />
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    <!-- Content -->
    <div class="relative z-10 container mx-auto px-6">
        <!-- Header -->
        <div class="text-center mb-20">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                How does it work?
            </h2>
            <p class="text-white/80 text-lg max-w-2xl mx-auto leading-relaxed">
                Our AI-powered system combines advanced image analysis with user-provided information to accurately identify fungal skin diseases. Here's how it works:
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @foreach ($cards as $card)
                <div
                    class="w-[350px] h-[516px] bg-gradient-to-b from-[#133092] via-[#23073A] to-[#7115c1] backdrop-blur-sm border border-[#4D1082] rounded-2xl p-8 text-center hover:transform hover:scale-105 transition-all duration-300">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $card['icon'] !!}
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-white mb-4">{{ $card['title'] }}</h3>
                    <p class="text-white/70 leading-relaxed">
                        {{ $card['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</div>
