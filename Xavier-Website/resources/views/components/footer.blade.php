{{-- Footer Component using Flux UI --}}
<footer class="relative bg-gradient-to-br from-indigo-900 via-blue-800 to-purple-900 text-white overflow-hidden">
    {{-- Custom Wave Background Pattern --}}
    <div class="absolute inset-0">
        <svg class="absolute bottom-0 w-full h-38" preserveAspectRatio="none" viewBox="0 0 1439 152" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 24.3918L46.9961 14.2867C121.206 -1.66996 198.165 0.464988 271.376 20.5112L307.472 30.3949C372.742 48.2669 441.81 46.6995 506.202 25.885C571.55 4.76182 641.69 3.46751 707.772 22.1654L752.07 34.6997C806.081 49.9818 862.28 56.0526 918.308 52.6571L996.346 47.9276C1028.48 45.9804 1060.34 40.9352 1091.5 32.8623L1115.82 26.5616C1199.49 4.88385 1287.35 5.26621 1370.83 27.6714L1400 35.5V144.514L0 149V24.3918Z" fill="url(#paint0_linear_0_1)" fill-opacity="0.5"/>
            <path d="M0 40.5L95.1689 15.7052C153.237 0.576264 214.49 3.02767 271.164 22.7487L300.114 32.8227C351.361 50.6552 407.362 49.1174 457.552 28.4995C508.474 7.58142 565.348 6.31321 617.151 24.9407L634.976 31.3504C687.311 50.169 744.63 49.7814 796.705 30.2567C842.263 13.1758 892.004 10.6831 939.041 23.1239L965.957 30.243C1023.06 45.347 1083.51 41.7025 1138.39 19.847C1187.33 0.357874 1240.82 -4.69872 1292.54 5.27602L1400 26V152H0V40.5Z" fill="url(#paint1_linear_0_1)"/>
            <path d="M0 4L97.9733 24.1201C159.179 36.6895 222.379 35.8833 283.245 21.7566C333.837 10.0144 386.127 7.45625 437.623 14.2041L477.184 19.388C521.279 25.1659 565.948 25.0352 610.008 18.9994L636.88 15.3181C691.549 7.82899 747.101 9.83935 801.086 21.2605C867.196 35.2471 935.518 35.0918 1001.56 20.8048L1003.47 20.3915C1053.68 9.53184 1105.28 6.66124 1156.38 11.8856L1207.91 17.1546C1241.63 20.6025 1275.62 20.6121 1309.34 17.183L1439 4V150H0V4Z" fill="url(#paint2_linear_0_1)" fill-opacity="0.8"/>
            <defs>
                <linearGradient id="paint0_linear_0_1" x1="-73.4538" y1="68.2539" x2="1700.14" y2="68.2539" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#1A2F9C"/>
                    <stop offset="0.5" stop-color="#8AA4FF"/>
                    <stop offset="1" stop-color="#1A2F9C"/>
                </linearGradient>
                <linearGradient id="paint1_linear_0_1" x1="0" y1="71" x2="1400" y2="71" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#426CFF"/>
                    <stop offset="0.5" stop-color="#1A2F9C"/>
                    <stop offset="1" stop-color="#1A2F9C"/>
                </linearGradient>
                <linearGradient id="paint2_linear_0_1" x1="0" y1="77" x2="1439" y2="77" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#426CFF"/>
                    <stop offset="0.494" stop-color="#8AA4FF"/>
                    <stop offset="1" stop-color="#1A2F9C"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="relative z-10">
        {{-- Main Footer Content --}}
        <flux:container class="px-6 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
                
                {{-- Logo and Description Section --}}
                <div class="lg:col-span-1 space-y-6">
                    {{-- Logo with Microscopic Icon --}}
                    <flux:brand href="#" class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zM7 13.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM12 13.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM17 13.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold tracking-wide">XAVIER</span>
                    </flux:brand>
                    
                    {{-- Description --}}
                    <flux:text class="text-blue-100 text-lg leading-relaxed max-w-md">
                        Don't wait for symptoms - take control of your health with early risk assessment.
                    </flux:text>
                </div>

                {{-- Navigation Links --}}
                <div class="lg:col-span-2 grid grid-cols-2 gap-12">
                    
                    {{-- Landings Column --}}
                    <div class="space-y-6">
                        <flux:heading size="lg" class="text-blue-200 font-semibold">
                            Landings
                        </flux:heading>
                        
                        <nav class="space-y-4">
                            <flux:link href="#" variant="subtle" class="block text-blue-100 hover:text-white transition-colors duration-200">
                                Home
                            </flux:link>
                            <flux:link href="#" variant="subtle" class="block text-blue-100 hover:text-white transition-colors duration-200">
                                About
                            </flux:link>
                        </nav>
                    </div>

                    {{-- Socials Column --}}
                    <div class="space-y-6">
                        <flux:heading size="lg" class="text-blue-200 font-semibold">
                            Socials
                        </flux:heading>
                        
                        <nav class="space-y-4">
                            <flux:link href="#" variant="subtle" class="block text-blue-100 hover:text-white transition-colors duration-200">
                                LinkedIn
                            </flux:link>
                            <flux:link href="#" variant="subtle" class="block text-blue-100 hover:text-white transition-colors duration-200">
                                Github
                            </flux:link>
                        </nav>
                    </div>
                </div>
            </div>
        </flux:container>

        {{-- Bottom Section with Copyright and Scroll to Top --}}
        <div class="border-t border-blue-600/30 bg-black/20 backdrop-blur-sm">
            <flux:container class="px-6 py-6">
                <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                    
                    {{-- Copyright --}}
                    <flux:text class="text-blue-200/80 text-sm">
                        © 2025 All Rights Reserved
                    </flux:text>
                    
                    {{-- Scroll to Top Button --}}
                    <flux:button 
                        variant="ghost" 
                        size="sm" 
                        class="p-2 rounded-full border border-white/20 hover:border-white/40 hover:bg-white/10 transition-all duration-200"
                        onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                        </svg>
                        <span class="sr-only">Scroll to top</span>
                    </flux:button>
                </div>
            </flux:container>
        </div>
    </div>
</footer>

{{-- Additional Styles for Wave Animation (Optional) --}}
<style>
@keyframes wave {
    0%, 100% { transform: translateX(0px); }
    50% { transform: translateX(-20px); }
}

.wave-animation {
    animation: wave 8s ease-in-out infinite;
}
</style>