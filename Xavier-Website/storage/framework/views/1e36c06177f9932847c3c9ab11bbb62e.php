<div id="contact" class="min-h-screen bg-slate-900 py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-blue-400 mb-2">Get in touch</h2>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Contact Our Team</h1>
            <p class="text-xl text-gray-400">Any questions or remarks about the system? Just write us a message!</p>
        </div>

        <div class="bg-slate-800/90 rounded-3xl shadow-2xl overflow-hidden border border-slate-700">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                <div class="bg-gradient-to-br from-indigo-900 via-blue-900 to-blue-800 p-8 lg:p-12 text-white relative overflow-hidden">
                    
                    <div class="absolute bottom-0 right-0 opacity-20">
                        <svg width="200" height="200" viewBox="0 0 100 115" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <polygon points="50,0 93.3,25 93.3,75 50,100 6.7,75 6.7,25" fill="currentColor" opacity="0.5" />
                        </svg>
                    </div>
                    
                    <div class="relative z-10 space-y-10">
                        <h2 class="text-3xl font-bold mb-4">Contact Information</h2>
                        <p class="text-blue-200">Reach out to our project developers and researchers.</p>
                        
                        <div class="space-y-6">
                            
                            <div class="flex items-center space-x-4">
                                <div class="w-6 h-6 flex-shrink-0 text-cyan-300">
                                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                                </div>
                                <span class="text-lg">+91 86193XXXXX</span>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <div class="w-6 h-6 flex-shrink-0 text-cyan-300">
                                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.89 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                                </div>
                                <span class="text-lg">demo@gmail.com</span>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="w-6 h-6 flex-shrink-0 mt-1 text-cyan-300">
                                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                                </div>
                                <div>
                                    <p class="text-lg leading-relaxed text-blue-200">Polytechnic University of the Philippines, <br>
                                    South Wing 5F, Mabini Campus<br>
                                    Anonas St., City of Manila, 1016</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8 lg:p-12">
                    <!--[if BLOCK]><![endif]--><?php if(session()->has('success')): ?>
                        <div class="mb-6 p-4 bg-green-900 border border-green-700 text-green-400 rounded-lg">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

                    <form wire:submit.prevent="submit" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-300 mb-2">First Name</label>
                                <input type="text" 
                                       id="first_name" 
                                       wire:model="first_name"
                                       class="w-full px-4 py-3 bg-slate-700 border-b-2 border-slate-600 focus:border-blue-500 outline-none transition-colors text-white rounded-lg"
                                       placeholder="Enter your first name">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-sm mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-300 mb-2">Last Name</label>
                                <input type="text" 
                                       id="last_name" 
                                       wire:model="last_name"
                                       class="w-full px-4 py-3 bg-slate-700 border-b-2 border-slate-600 focus:border-blue-500 outline-none transition-colors text-white rounded-lg"
                                       placeholder="Enter your last name">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-sm mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                                <input type="email" 
                                       id="email" 
                                       wire:model="email"
                                       class="w-full px-4 py-3 bg-slate-700 border-b-2 border-slate-600 focus:border-blue-500 outline-none transition-colors text-white rounded-lg"
                                       placeholder="Enter your email">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-sm mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-gray-300 mb-2">Phone Number</label>
                                <input type="text" 
                                       id="phone_number" 
                                       wire:model="phone_number"
                                       class="w-full px-4 py-3 bg-slate-700 border-b-2 border-slate-600 focus:border-blue-500 outline-none transition-colors text-white rounded-lg"
                                       placeholder="+1 012 3456 789">
                                <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-sm mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-4">Select Subject?</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php
                                    $subjects = [
                                        'General Inquiries', 
                                        'Technical Inquiries', 
                                        'Medical Disclaimer', 
                                        'Data Privacy and Security'
                                    ];
                                ?>

                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="flex items-center">
                                        <input type="radio" 
                                               wire:model="subject" 
                                               value="<?php echo e($s); ?>" 
                                               class="w-4 h-4 text-blue-500 focus:ring-blue-400 bg-slate-700 border-slate-600">
                                        <span class="ml-2 text-gray-300"><?php echo e($s); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            </div>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-sm mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                            <textarea id="message" 
                                      wire:model="message"
                                      rows="5"
                                      class="w-full px-4 py-3 bg-slate-700 border border-slate-600 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition-colors resize-none text-white"
                                      placeholder="Write your message..."></textarea>
                            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-sm mt-1 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-gradient-to-r from-blue-600 to-cyan-500 text-white 
                                           px-8 py-3 rounded-xl font-bold shadow-md shadow-blue-500/40 
                                           hover:from-blue-700 hover:to-cyan-600 transition-all duration-200"
                                    wire:loading.attr="disabled">
                                <span wire:loading.remove>Send Message</span>
                                <span wire:loading>Sending...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\Projects\Testing\Xavier-Website\resources\views/livewire/contact-us.blade.php ENDPATH**/ ?>