<div id="features" class="relative bg-slate-900 py-24 overflow-hidden">
    
    <div class="relative z-10 container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-blue-400 mb-2">How it works</h2>
            <p class="text-4xl md:text-5xl font-extrabold text-white mb-6">
                A Reliable, Two-Step Process
            </p>
            <p class="text-gray-400 text-lg max-w-3xl mx-auto leading-relaxed">
                Our AI-powered system combines user-provided context with advanced computer vision to provide the most accurate possible assessment.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    class="bg-slate-800/70 border border-slate-700 rounded-2xl p-8 text-center 
                            hover:bg-slate-700/80 transition-all duration-300 shadow-xl space-y-6">
                    <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <?php echo $card['icon']; ?>

                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3"><?php echo e($card['title']); ?></h3>
                    <p class="text-gray-400 leading-relaxed text-base">
                        <?php echo e($card['desc']); ?>

                    </p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </div>
</div><?php /**PATH C:\Projects\Testing\Xavier-Website\resources\views/livewire/info.blade.php ENDPATH**/ ?>