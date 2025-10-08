<nav x-data="{ open: false }" 
     class="sticky top-0 z-50 w-full bg-slate-900/90 backdrop-blur-md shadow-lg border-b border-blue-500/10 transition-shadow duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-3 transition-opacity duration-300 hover:opacity-80">
                <img src="<?php echo e(Vite::asset('resources/images/logo.png')); ?>"
                     alt="Xavier Logo"
                     class="h-10 object-contain filter invert hue-rotate-180 brightness-150" />
                <span class="text-2xl font-extrabold tracking-wider text-white hidden sm:block">XAVIER</span>
            </a>

            <div class="hidden md:flex space-x-10 text-lg font-medium">
                <?php
                    $navLinks = [
                        'Home' => route('home'),
                        'Features' => '#features',
                        'FAQ' => '#faq',
                        'Contact' => '#contact'
                    ];
                ?>

                <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($url); ?>" 
                       class="relative text-white/70 hover:text-white transition-colors duration-200 
                              <?php if(request()->url() === $url): ?> text-white font-semibold <?php endif; ?>">
                        <?php echo e($label); ?>

                        
                        <span class="absolute bottom-[-10px] left-0 w-full h-0.5 
                                     bg-gradient-to-r from-blue-400 to-cyan-400 
                                     transform scale-x-0 transition-transform duration-300
                                     <?php if(request()->url() === $url): ?> scale-x-100 <?php else: ?> group-hover:scale-x-75 <?php endif; ?>"></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="hidden md:block">
                <a href="<?php echo e(route('symptoms-questionnaire')); ?>" 
                   class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white 
                          px-6 py-2 rounded-full font-semibold text-base 
                          shadow-md shadow-blue-500/40 hover:shadow-lg transition-all transform hover:scale-105 duration-300">
                    Start Diagnosis
                </a>
            </div>
            
            <button @click="open = !open" 
                    class="md:hidden text-white hover:text-blue-400 focus:outline-none"
                    aria-label="Toggle navigation">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
                <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden pt-2 pb-3 space-y-1 sm:px-3 border-t border-blue-500/10">
        <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($url); ?>" 
               class="block px-3 py-2 text-base font-medium rounded-md text-white/80 hover:bg-slate-700 hover:text-white transition-colors duration-200">
                <?php echo e($label); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <div class="pt-4 px-3">
            <a href="<?php echo e(route('symptoms-questionnaire')); ?>" 
               class="block w-full text-center bg-gradient-to-r from-blue-600 to-cyan-500 text-white 
                      px-6 py-2 rounded-full font-semibold transition-all duration-200">
                Start Diagnosis
            </a>
        </div>
    </div>
</nav><?php /**PATH C:\Projects\Testing\Xavier-Website\resources\views/components/navbar.blade.php ENDPATH**/ ?>