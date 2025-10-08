<div class="min-h-screen bg-gradient-to-br from-blue-700 via-blue-900 to-indigo-900 relative overflow-hidden">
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

        <!-- Additional Hex -->
        <div class="absolute left-10 top-32 w-[300px] h-[300px] opacity-20">
            <svg viewBox="0 0 100 115" class="w-full h-full">
                <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" 
                         fill="url(#hex3)" stroke="none"/>
                <defs>
                    <linearGradient id="hex3" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" style="stop-color:#3b82f6"/>
                        <stop offset="100%" style="stop-color:#60a5fa"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    <!-- Navigation Header -->
    <div class="relative z-10 px-6 py-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-white hover:text-blue-200 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 px-6 py-12">
        <div class="max-w-4xl mx-auto">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">
                    Symptoms Assessment
                </h1>
                <p class="text-white/90 text-xl max-w-2xl mx-auto leading-relaxed mb-8">
                    Help us understand your symptoms better with a quick questionnaire
                </p>

                <!-- Progress Bar -->
                <div class="max-w-2xl mx-auto">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-white/70 text-sm">Step {{ $currentStep }} of {{ $totalSteps }}</span>
                        <span class="text-white/70 text-sm">{{ round($this->getProgressPercentage()) }}% Complete</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-3">
                        <div class="bg-gradient-to-r from-white to-blue-200 h-3 rounded-full transition-all duration-500" 
                             style="width: {{ $this->getProgressPercentage() }}%;"></div>
                    </div>
                </div>
            </div>

            <!-- Question Card -->
            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-3xl p-8 lg:p-12">
                @if ($this->getCurrentQuestion())
                    <div class="space-y-8">
                        <!-- Question -->
                        <div class="text-center">
                            <h2 class="text-3xl font-bold text-white mb-4">
                                {{ $this->getCurrentQuestion()['question'] }}
                            </h2>
                            @if ($this->getCurrentQuestion()['type'] === 'multiple')
                                <p class="text-white/70 text-lg">Select all that apply</p>
                            @elseif($this->getCurrentQuestion()['type'] === 'single')
                                <p class="text-white/70 text-lg">Select one option</p>
                            @endif
                        </div>

                        <!-- Answer Options -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
                            @if ($this->getCurrentQuestion()['type'] === 'input')
                                <div class="col-span-2">
                                    <input 
                                        type="number" 
                                        step="0.1"
                                        wire:model="answers.{{ $currentStep }}"
                                        wire:input="$refresh"
                                        class="w-full p-6 rounded-2xl border-2 bg-white/5 border-white/20 text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-blue-400 transition-all"
                                        placeholder="Enter your answer here">
                                </div>
                            @else
                                @foreach ($this->getCurrentQuestion()['options'] as $option)
                                    <button wire:click="selectAnswer({{ $currentStep }}, '{{ $option }}')"
                                            class="p-6 text-left rounded-2xl border-2 transition-all duration-200 {{ $this->isAnswerSelected($currentStep, $option) 
                                                ? 'bg-white/20 border-white/60 text-white' 
                                                : 'bg-white/5 border-white/20 text-white/80 hover:bg-white/10 hover:border-white/40' }}">
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-lg">{{ $option }}</span>
                                            @if ($this->isAnswerSelected($currentStep, $option))
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            @else
                                                <div class="w-6 h-6 border-2 border-white/40 rounded-full"></div>
                                            @endif
                                        </div>
                                    </button>
                                @endforeach
                            @endif
                        </div>

                        <!-- Navigation Buttons -->
                        <div class="flex justify-between items-center pt-8">
                            <!-- Previous Button -->
                            <button wire:click="previousStep" 
                                    class="flex items-center space-x-2 px-6 py-3 bg-white/10 text-white rounded-full font-semibold hover:bg-white/20 transition-colors {{ $currentStep === 1 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ $currentStep === 1 ? 'disabled' : '' }}>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                <span>Previous</span>
                            </button>

                            <!-- Next / Complete Button -->
                            @if ($currentStep < $totalSteps)
                                <button wire:click="nextStep" 
                                        class="flex items-center space-x-2 px-8 py-3 bg-gradient-to-r from-white to-blue-100 text-blue-700 rounded-full font-semibold hover:from-blue-50 hover:to-white transition-all transform hover:scale-105 {{ !$this->canProceed() ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ !$this->canProceed() ? 'disabled' : '' }}>
                                    <span>Next</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            @else
                                <button wire:click="completeQuestionnaire" 
                                        class="flex items-center space-x-2 px-8 py-3 bg-gradient-to-r from-green-500 to-green-400 text-white rounded-full font-semibold hover:from-green-400 hover:to-green-300 transition-all transform hover:scale-105 {{ !$this->canProceed() ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ !$this->canProceed() ? 'disabled' : '' }}>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span>Complete & Continue</span>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- Help Text -->
            <div class="mt-12 text-center">
                <div class="bg-blue-500/20 border border-blue-500/30 rounded-xl p-6 max-w-3xl mx-auto">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-left">
                            <h4 class="text-blue-300 font-semibold mb-2">Why do we ask these questions?</h4>
                            <p class="text-blue-200/90 text-sm leading-relaxed">
                                Our AI system uses both visual analysis and symptom patterns to provide more accurate diagnosis. 
                                This questionnaire helps our decision tree algorithm narrow down the most likely conditions.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
