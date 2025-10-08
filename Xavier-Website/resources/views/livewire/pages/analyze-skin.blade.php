<div class="min-h-screen bg-gradient-to-br from-blue-700 via-blue-900 to-indigo-900 relative overflow-hidden">
    <!-- Background Hexagons - Similar to landing page -->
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

        <!-- Additional decorative hexagons -->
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
                    Image Analysis
                </h1>
                <p class="text-white/90 text-xl max-w-2xl mx-auto leading-relaxed">
                    Upload an image of the affected skin area for CNN analysis combined with your symptoms data
                </p>
                
                <!-- Symptoms Summary -->
                @if (!empty($symptomsAnswers))
                    <div class="mt-6 max-w-2xl mx-auto">
                        <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-4">
                            <div class="flex items-center justify-center space-x-2 mb-2">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-white font-semibold">Symptoms Assessment Complete</span>
                            </div>
                            <p class="text-white/80 text-sm">
                                {{ count($symptomsAnswers) }} questionnaire steps completed
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Analysis Form Card -->
            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-3xl p-8 lg:p-12">
                @if (!$analysisResult)
                    <form wire:submit.prevent="analyze" class="space-y-8">
                        <!-- Image Upload Section -->
                        <div class="space-y-4">
                            <label class="block text-white text-lg font-semibold">
                                Upload Skin Image
                            </label>
                            <div class="relative">
                                <input type="file" 
                                       wire:model="skinImage" 
                                       accept="image/*"
                                       class="w-full px-4 py-4 border-2 border-dashed border-white/30 rounded-xl bg-white/5 text-white placeholder-white/50 focus:border-white/60 focus:outline-none transition-colors">
                                @if ($skinImage)
                                    <div class="mt-4 p-4 bg-white/10 rounded-lg">
                                        <p class="text-white/80 text-sm">Selected: {{ $skinImage->getClientOriginalName() }}</p>
                                        <p class="text-white/60 text-xs">Size: {{ number_format($skinImage->getSize() / 1024, 2) }} KB</p>
                                    </div>
                                @endif
                                @error('skinImage') 
                                    <span class="text-red-300 text-sm mt-2 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            
                            <!-- Image Guidelines -->
                            <div class="bg-blue-500/20 border border-blue-500/30 rounded-xl p-4">
                                <div class="flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-blue-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div class="text-left">
                                        <h4 class="text-blue-300 font-semibold mb-1">Image Guidelines</h4>
                                        <ul class="text-blue-200/90 text-sm space-y-1">
                                            <li>• Ensure good lighting and clear focus</li>
                                            <li>• Include the entire affected area</li>
                                            <li>• Avoid shadows or reflections</li>
                                            <li>• Supported formats: JPG, PNG, WebP</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="space-y-4">
                            <label for="additionalInfo" class="block text-white text-lg font-semibold">
                                Additional Information (Optional)
                            </label>
                            <textarea id="additionalInfo" 
                                      wire:model="additionalInfo"
                                      rows="4"
                                      class="w-full px-4 py-4 border border-white/30 rounded-xl bg-white/5 text-white placeholder-white/50 focus:border-white/60 focus:outline-none transition-colors resize-none"
                                      placeholder="Describe any additional symptoms, duration, or relevant information..."></textarea>
                            @error('additionalInfo') 
                                <span class="text-red-300 text-sm mt-2 block">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Back to Symptoms Button -->
                        <div class="flex justify-center pt-4">
                            <button wire:click="goBackToSymptoms" 
                                    class="flex items-center space-x-2 px-6 py-3 bg-white/10 text-white rounded-full font-semibold hover:bg-white/20 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                <span>Back to Symptoms</span>
                            </button>
                        </div>

                        <!-- Analyze Button -->
                        <div class="flex justify-center pt-6">
                            <button type="submit" 
                                    class="bg-gradient-to-r from-white to-blue-100 text-blue-700 px-12 py-4 rounded-full font-bold text-lg hover:from-blue-50 hover:to-white transform hover:scale-105 transition-all duration-200 shadow-lg"
                                    wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="analyze">
                                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Run CNN Analysis
                                </span>
                                <span wire:loading wire:target="analyze">
                                    <svg class="animate-spin w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Processing CNN + Decision Tree...
                                </span>
                            </button>
                        </div>
                    </form>
                @else
                    <!-- Analysis Results -->
                    <div class="space-y-8">
                        <!-- Results Header -->
                        <div class="text-center">
                            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h2 class="text-3xl font-bold text-white mb-2">Analysis Complete</h2>
                            <p class="text-white/80">AI analysis confidence: {{ $analysisResult['confidence'] }}%</p>
                        </div>

                        <!-- Results Card -->
                        <div class="bg-gradient-to-br from-white/20 to-white/10 backdrop-blur-sm border border-white/30 rounded-2xl p-8">
                            <div class="grid md:grid-cols-2 gap-8">
                                <!-- Left Column - Diagnosis -->
                                <div class="space-y-6">
                                    <div>
                                        <h3 class="text-2xl font-bold text-white mb-2">{{ $analysisResult['disease_name'] }}</h3>
                                        <p class="text-white/80 leading-relaxed">{{ $analysisResult['description'] }}</p>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="bg-white/10 rounded-xl p-4">
                                            <p class="text-white/70 text-sm">Severity</p>
                                            <p class="text-white font-semibold">{{ $analysisResult['severity'] }}</p>
                                        </div>
                                        <div class="bg-white/10 rounded-xl p-4">
                                            <p class="text-white/70 text-sm">Treatment Duration</p>
                                            <p class="text-white font-semibold">{{ $analysisResult['treatment_duration'] }}</p>
                                        </div>
                                    </div>

                                    <!-- Analysis Method -->
                                    <div class="bg-blue-500/20 border border-blue-500/30 rounded-xl p-4">
                                        <h4 class="text-blue-300 font-semibold mb-2">Analysis Method</h4>
                                        <p class="text-blue-200/90 text-sm">{{ $analysisResult['analysis_method'] }}</p>
                                        @if (isset($analysisResult['image_analysis']))
                                            <p class="text-blue-200/80 text-xs mt-1">Image: {{ $analysisResult['image_analysis'] }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Right Column - Recommendations -->
                                <div>
                                    <h4 class="text-xl font-semibold text-white mb-4">Recommendations</h4>
                                    <ul class="space-y-3">
                                        @foreach ($analysisResult['recommendations'] as $recommendation)
                                            <li class="flex items-start space-x-3">
                                                <svg class="w-5 h-5 text-green-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                                </svg>
                                                <span class="text-white/90">{{ $recommendation }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <!-- Symptoms Analysis Summary -->
                                    @if (isset($analysisResult['symptoms_analysis']) && !empty($analysisResult['symptoms_analysis']))
                                        <div class="mt-6 bg-white/10 rounded-xl p-4">
                                            <h5 class="text-white font-semibold mb-2">Symptoms Analysis</h5>
                                            <div class="space-y-1">
                                                @foreach ($analysisResult['symptoms_analysis'] as $symptomSummary)
                                                    <p class="text-white/80 text-xs">{{ $symptomSummary }}</p>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <button wire:click="resetForm" 
                                    class="bg-white/20 text-white px-8 py-3 rounded-full font-semibold hover:bg-white/30 transition-colors">
                                Analyze Another Image
                            </button>
                            <button wire:click="goBackToSymptoms" 
                                    class="bg-blue-500/20 text-white px-8 py-3 rounded-full font-semibold hover:bg-blue-500/30 transition-colors">
                                Update Symptoms
                            </button>
                            <a href="/" 
                               class="bg-gradient-to-r from-white to-blue-100 text-blue-700 px-8 py-3 rounded-full font-semibold hover:from-blue-50 hover:to-white transition-all text-center">
                                Back to Home
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Disclaimer -->
            <div class="mt-12 text-center">
                <div class="bg-yellow-500/20 border border-yellow-500/30 rounded-xl p-6 max-w-3xl mx-auto">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-yellow-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div class="text-left">
                            <h4 class="text-yellow-300 font-semibold mb-2">Medical Disclaimer</h4>
                            <p class="text-yellow-200/90 text-sm leading-relaxed">
                                This AI analysis is for informational purposes only and should not replace professional medical advice. 
                                Always consult with a healthcare provider for proper diagnosis and treatment.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
