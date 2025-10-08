<div class="relative bg-gradient-to-br from-blue-700 to-blue-900 min-h-screen overflow-hidden">
  <!-- Background Hexagons -->
  <div class="absolute inset-0">
    <!-- Main Hex -->
    <div class="absolute right-10 top-16 w-[500px] h-[500px] opacity-15">
      <svg viewBox="0 0 100 115" class="w-full h-full">
        <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" 
                 fill="url(#hex1)" stroke="none"/>
        <defs>
          <linearGradient id="hex1" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" style="stop-color:#1e3a8a"/>
            <stop offset="100%" style="stop-color:#3b82f6"/>
          </linearGradient>
        </defs>
      </svg>
    </div>
    
    <!-- Secondary Hex -->
    <div class="absolute right-0 bottom-0 w-[400px] h-[400px] opacity-10">
      <svg viewBox="0 0 100 115" class="w-full h-full">
        <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" 
                 fill="url(#hex2)" stroke="none"/>
        <defs>
          <linearGradient id="hex2" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" style="stop-color:#1e3a8a"/>
            <stop offset="100%" style="stop-color:#3b82f6"/>
          </linearGradient>
        </defs>
      </svg>
    </div>
  </div>

  <!-- Content -->
  <div class="relative z-6 px-10 py-40 flex items-center ">
    <div class="max-w-1/2">
      <h1 class="text-8xl md:text-6xl font-bold text-white leading-snug mb-12text-left">
        Your Fungi<br>
        <span class="inline-block bg-white text-blue-700 px-4 py-2 rounded-full">
          Assistant
        </span> is Here
      </h1>
      
      <p class="text-white/90 text-xl mt-4 mb-8 leading-relaxed">
        Predict multiple fungal skin diseases quickly and accurately with XAVIER AI.
      </p>

      <div class="flex items-center gap-6">
        <flux:button href="/symptoms-questionnaire" variant="primary" color="zinc" class="bg-white text-blue-700 hover:bg-gray-100 px-8 py-3 rounded-full font-semibold shadow-lg">
          Analyze Your Skin
        </flux:button>
        <a href="#" class="text-white text-lg hover:text-white/80 transition-colors">
          Learn More
        </a>
      </div>
    </div>
  </div>
</div>