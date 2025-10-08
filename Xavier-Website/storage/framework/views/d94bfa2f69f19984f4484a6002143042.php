<div id="faq" class="relative bg-slate-800 py-24 overflow-hidden">
  
  <div class="relative z-10 container mx-auto px-6 max-w-6xl">
    
    <div class="text-center mb-16">
        <h2 class="text-sm font-semibold uppercase tracking-wider text-blue-400 mb-2">Need to know more?</h2>
        <p class="text-4xl md:text-5xl font-extrabold text-white leading-tight">
          Frequently Asked Questions
        </p>
    </div>

    <div class="space-y-4 max-w-4xl mx-auto">
        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          
          <div x-data="{}" class="bg-slate-700/50 border border-slate-700 rounded-xl overflow-hidden hover:border-blue-500/50 transition duration-300">
            <button
              wire:click="toggleFaq(<?php echo e($faq['id']); ?>)"
              class="w-full px-6 py-4 text-left flex justify-between items-center transition-colors duration-200"
            >
              <span class="text-white font-semibold text-lg pr-4">
                <?php echo e($faq['question']); ?>

              </span>
              
              <div class="text-blue-400 transition-transform duration-300 transform <?php echo e($openFaq === $faq['id'] ? 'rotate-45' : ''); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
              </div>
            </button>
            
            <!--[if BLOCK]><![endif]--><?php if($openFaq === $faq['id']): ?>
              <div 
                class="px-6 pb-4 text-gray-300 leading-relaxed text-base border-t border-slate-600/50"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-2"
                x-transition:enter-end="opacity-100 transform translate-y-0"
              >
                <?php echo e($faq['answer']); ?>

              </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
  </div>
</div><?php /**PATH C:\Projects\Testing\Xavier-Website\resources\views/livewire/faqs.blade.php ENDPATH**/ ?>