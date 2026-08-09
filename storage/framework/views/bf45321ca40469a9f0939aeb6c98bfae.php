<?php $__env->startSection('title', $post->title); ?>
<?php $__env->startSection('page-title', 'View Post'); ?>

<?php $__env->startSection('page-header'); ?>
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <nav class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="<?php echo e(route('admin.posts.index')); ?>" class="hover:text-gray-700">Blog Posts</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900"><?php echo e(Str::limit($post->title, 40)); ?></span>
            </nav>
            <h1 class="text-2xl font-bold text-gray-900"><?php echo e($post->title); ?></h1>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center gap-3">
            <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-green-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit Post
            </a>
            <?php if($post->isPublished()): ?>
                <a href="<?php echo e(route('blog.show', $post->slug)); ?>" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-200 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    View on Site
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                
                <?php if($post->featured_image): ?>
                    <div class="aspect-video bg-gray-100">
                        <img src="<?php echo e($post->image_url); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover">
                    </div>
                <?php else: ?>
                    <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                <?php endif; ?>

                <div class="p-6">
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        <?php if($post->status === 'published'): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Published
                            </span>
                        <?php elseif($post->status === 'draft'): ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                Draft
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                Archived
                            </span>
                        <?php endif; ?>

                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($post->type === 'blog' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'); ?>">
                            <?php echo e(ucfirst($post->type)); ?>

                        </span>
                    </div>

                    
                    <?php if($post->excerpt): ?>
                        <div class="mb-4 p-4 bg-gray-50 rounded-lg border-l-4 border-green-500">
                            <p class="text-gray-700 italic"><?php echo e($post->excerpt); ?></p>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($post->content): ?>
                        <div class="prose prose-sm max-w-none text-gray-700">
                            <?php echo $post->content; ?>

                        </div>
                    <?php else: ?>
                        <p class="text-gray-400 italic">No content provided.</p>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($post->images && $post->images->count() > 0): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">
                        Gallery Images
                        <span class="text-sm font-normal text-gray-500">(<?php echo e($post->images->count()); ?>)</span>
                    </h2>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        <?php $__currentLoopData = $post->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative group aspect-square rounded-lg overflow-hidden bg-gray-100">
                                <img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" alt="<?php echo e($image->alt_text); ?>" class="w-full h-full object-cover transition-transform group-hover:scale-105">
                                <?php if($image->caption): ?>
                                    <div class="absolute bottom-0 left-0 right-0 p-2 bg-gradient-to-t from-black/70 to-transparent">
                                        <p class="text-white text-xs truncate"><?php echo e($image->caption); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if($post->meta_title || $post->meta_description): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">SEO Preview</h2>

                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-blue-600 text-lg font-medium hover:underline cursor-pointer truncate">
                            <?php echo e($post->meta_title ?? $post->title); ?>

                        </p>
                        <p class="text-green-700 text-sm truncate">
                            <?php echo e(url('/blog/' . $post->slug)); ?>

                        </p>
                        <?php if($post->meta_description): ?>
                            <p class="text-gray-600 text-sm mt-1 line-clamp-2">
                                <?php echo e($post->meta_description); ?>

                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Details</h2>

                <dl class="space-y-4">
                    
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <dt class="text-sm text-gray-500">Author</dt>
                        <dd class="text-sm font-medium text-gray-900">
                            <?php if($post->author): ?>
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                        <span class="text-xs font-medium text-green-700"><?php echo e(substr($post->author->name, 0, 1)); ?></span>
                                    </div>
                                    <?php echo e($post->author->name); ?>

                                </div>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </dd>
                    </div>

                    
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <dt class="text-sm text-gray-500">Type</dt>
                        <dd class="text-sm font-medium text-gray-900"><?php echo e(ucfirst($post->type)); ?></dd>
                    </div>

                    
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <dt class="text-sm text-gray-500">Status</dt>
                        <dd class="text-sm font-medium text-gray-900"><?php echo e(ucfirst($post->status)); ?></dd>
                    </div>

                    
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <dt class="text-sm text-gray-500">Slug</dt>
                        <dd class="text-sm font-mono text-gray-600 truncate max-w-[150px]" title="<?php echo e($post->slug); ?>"><?php echo e($post->slug); ?></dd>
                    </div>

                    
                    <div class="flex items-center justify-between py-2 border-b border-gray-100">
                        <dt class="text-sm text-gray-500">Published</dt>
                        <dd class="text-sm font-medium text-gray-900">
                            <?php echo e($post->published_at ? $post->published_at->format('M d, Y') : '—'); ?>

                        </dd>
                    </div>

                    
                    <div class="flex items-center justify-between py-2">
                        <dt class="text-sm text-gray-500">Gallery Images</dt>
                        <dd class="text-sm font-medium text-gray-900"><?php echo e($post->images ? $post->images->count() : 0); ?></dd>
                    </div>
                </dl>
            </div>

            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Timeline</h2>

                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Created</p>
                            <p class="text-sm text-gray-500"><?php echo e($post->created_at->format('M d, Y \a\t g:i A')); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($post->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Last Updated</p>
                            <p class="text-sm text-gray-500"><?php echo e($post->updated_at->format('M d, Y \a\t g:i A')); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($post->updated_at->diffForHumans()); ?></p>
                        </div>
                    </div>

                    <?php if($post->published_at): ?>
                        <div class="flex items-start gap-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Published</p>
                                <p class="text-sm text-gray-500"><?php echo e($post->published_at->format('M d, Y \a\t g:i A')); ?></p>
                                <p class="text-xs text-gray-400"><?php echo e($post->published_at->diffForHumans()); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>

                <div class="space-y-3">
                    <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" class="w-full inline-flex justify-center items-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Post
                    </a>

                    <a href="<?php echo e(route('admin.posts.index')); ?>" class="w-full inline-flex justify-center items-center gap-2 rounded-lg bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Posts
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\admin\posts\show.blade.php ENDPATH**/ ?>