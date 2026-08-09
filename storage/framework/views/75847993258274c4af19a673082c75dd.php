<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'backgroundImage' => null,
    'background_image' => null,
    'title' => '',
    'subtitle' => '',
    'ctaText' => null,
    'cta_text' => null,
    'ctaUrl' => null,
    'cta_url' => null,
    'ctaType' => 'primary',
    'secondaryCtaText' => null,
    'secondaryCtaUrl' => null,
    'overlay' => true,
    'overlayOpacity' => '50',
    'height' => 'lg',
    'align' => 'center',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'backgroundImage' => null,
    'background_image' => null,
    'title' => '',
    'subtitle' => '',
    'ctaText' => null,
    'cta_text' => null,
    'ctaUrl' => null,
    'cta_url' => null,
    'ctaType' => 'primary',
    'secondaryCtaText' => null,
    'secondaryCtaUrl' => null,
    'overlay' => true,
    'overlayOpacity' => '50',
    'height' => 'lg',
    'align' => 'center',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $bgImage = $backgroundImage ?? $background_image;
    $buttonText = $ctaText ?? $cta_text;
    $buttonUrl = $ctaUrl ?? $cta_url;

    $heightClasses = match($height) {
        'sm' => 'min-h-[300px] py-16',
        'md' => 'min-h-[400px] py-20',
        'xl' => 'min-h-[600px] py-32',
        'full' => 'min-h-screen py-20',
        default => 'min-h-[500px] py-24', // lg
    };

    $alignClasses = match($align) {
        'left' => 'text-left items-start',
        'right' => 'text-right items-end',
        default => 'text-center items-center',
    };

    $overlayClass = match($overlayOpacity) {
        '30' => 'bg-black/30',
        '40' => 'bg-black/40',
        '60' => 'bg-black/60',
        '70' => 'bg-black/70',
        default => 'bg-black/50',
    };
?>

<section <?php echo e($attributes->merge(['class' => "relative {$heightClasses} flex items-center"])); ?>>
    
    <?php if($bgImage): ?>
        <div class="absolute inset-0 z-0">
            <img
                src="<?php echo e($bgImage); ?>"
                alt="<?php echo e($title); ?>"
                class="w-full h-full object-cover"
                loading="eager"
            >
            <?php if($overlay): ?>
                <div class="absolute inset-0 <?php echo e($overlayClass); ?>"></div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        
        <div class="absolute inset-0 z-0 bg-gradient-to-br from-green-700 via-green-600 to-green-800"></div>
    <?php endif; ?>

    
    <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col <?php echo e($alignClasses); ?> max-w-4xl <?php echo e($align === 'center' ? 'mx-auto' : ''); ?>">
            
            <?php if($title): ?>
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 leading-tight">
                    <?php echo e($title); ?>

                </h1>
            <?php endif; ?>

            
            <?php if($subtitle): ?>
                <p class="text-lg sm:text-xl md:text-2xl text-white/90 mb-8 max-w-2xl <?php echo e($align === 'center' ? 'mx-auto' : ''); ?>">
                    <?php echo e($subtitle); ?>

                </p>
            <?php endif; ?>

            
            <?php if($slot->isNotEmpty()): ?>
                <div class="hero-extra mb-8">
                    <?php echo e($slot); ?>

                </div>
            <?php endif; ?>

            
            <?php if($buttonText || $secondaryCtaText): ?>
                <div class="flex flex-wrap gap-4 <?php echo e($align === 'center' ? 'justify-center' : ($align === 'right' ? 'justify-end' : 'justify-start')); ?>">
                    <?php if($buttonText && $buttonUrl): ?>
                        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => $ctaType,'text' => $buttonText,'url' => $buttonUrl,'size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ctaType),'text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($buttonText),'url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($buttonUrl),'size' => 'lg']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                    <?php endif; ?>

                    <?php if($secondaryCtaText && $secondaryCtaUrl): ?>
                        <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['type' => 'outline','text' => $secondaryCtaText,'url' => $secondaryCtaUrl,'size' => 'lg','class' => 'border-white text-white hover:bg-white hover:text-gray-900']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'outline','text' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($secondaryCtaText),'url' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($secondaryCtaUrl),'size' => 'lg','class' => 'border-white text-white hover:bg-white hover:text-gray-900']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="absolute bottom-0 left-0 right-0 z-10">
        <svg class="w-full h-12 sm:h-16 text-white" viewBox="0 0 1440 48" fill="currentColor" preserveAspectRatio="none">
            <path d="M0,48 L1440,48 L1440,0 C1200,32 960,48 720,48 C480,48 240,32 0,0 L0,48 Z"></path>
        </svg>
    </div>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\components\hero.blade.php ENDPATH**/ ?>