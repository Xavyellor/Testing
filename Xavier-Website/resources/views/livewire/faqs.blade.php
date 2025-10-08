<div class="relative bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 py-20 overflow-hidden">
  <!-- Geometric Background Elements -->
  <div class="absolute inset-0">
    <!-- Large hexagon on the left -->
    <div class="absolute left-0 top-10 w-80 h-80 opacity-20">
      <svg viewBox="0 0 100 115" class="w-full h-full">
        <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" 
                 fill="url(#hexLeft)" stroke="none"/>
        <defs>
          <linearGradient id="hexLeft" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#1e40af"/>
            <stop offset="100%" style="stop-color:#3b82f6"/>
          </linearGradient>
        </defs>
      </svg>
    </div>

    <!-- Medium hexagon -->
    <div class="absolute left-20 top-60 w-48 h-48 opacity-15">
      <svg viewBox="0 0 100 115" class="w-full h-full">
        <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" 
                 fill="url(#hexMid)" stroke="none"/>
        <defs>
          <linearGradient id="hexMid" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#2563eb"/>
            <stop offset="100%" style="stop-color:#60a5fa"/>
          </linearGradient>
        </defs>
      </svg>
    </div>

    <!-- Small hexagon -->
    <div class="absolute left-10 bottom-20 w-32 h-32 opacity-25">
      <svg viewBox="0 0 100 115" class="w-full h-full">
        <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" 
                 fill="url(#hexSmall)" stroke="none"/>
        <defs>
          <linearGradient id="hexSmall" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color:#3b82f6"/>
            <stop offset="100%" style="stop-color:#93c5fd"/>
          </linearGradient>
        </defs>
      </svg>
    </div>
  </div>

  <!-- Content -->
  <div class="relative z-10 container mx-auto px-6">
    <div class="flex items-start justify-between">
      <!-- Left side - Title -->
      <div class="w-1/2 pr-12">
        <h2 class="text-5xl md:text-6xl font-bold text-white leading-tight">
          Frequently Asked<br>Questions
        </h2>
      </div>

      <!-- Right side - FAQ Accordion -->
      <div class="w-1/2 space-y-4">
        @foreach($faqs as $faq)
          <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl overflow-hidden">
            <button
              wire:click="toggleFaq({{ $faq['id'] }})"
              class="w-full px-6 py-5 text-left flex justify-between items-center hover:bg-white/5 transition-colors duration-200"
            >
              <span class="text-white font-semibold text-lg pr-4">
                {{ $faq['question'] }}
              </span>
              <div class="transform transition-transform duration-200 {{ $openFaq === $faq['id'] ? 'rotate-45' : '' }}">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
              </div>
            </button>
            
            @if($openFaq === $faq['id'])
              <div 
                class="px-6 pb-5 text-white/80 leading-relaxed"
                x-data
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-2"
                x-transition:enter-end="opacity-100 transform translate-y-0"
              >
                {{ $faq['answer'] }}
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>