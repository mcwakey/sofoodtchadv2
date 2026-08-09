<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'latitude' => null,
    'longitude' => null,
    'zoom' => 15,
    'markerTitle' => 'Location',
    'marker_title' => null,
    'height' => '400px',
    'style' => 'roadmap', // roadmap, satellite, hybrid, terrain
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
    'latitude' => null,
    'longitude' => null,
    'zoom' => 15,
    'markerTitle' => 'Location',
    'marker_title' => null,
    'height' => '400px',
    'style' => 'roadmap', // roadmap, satellite, hybrid, terrain
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $title = $marker_title ?? $markerTitle;
    $lat = floatval($latitude);
    $lng = floatval($longitude);
    $mapId = 'map-' . uniqid();
?>

<?php if($latitude && $longitude): ?>
    <div
        <?php echo e($attributes->merge(['class' => 'map-container w-full bg-gray-200 relative overflow-hidden'])); ?>

        style="height: <?php echo e($height); ?>;"
        id="<?php echo e($mapId); ?>"
    >
        
        <div class="absolute inset-0 flex items-center justify-center bg-gray-100">
            <iframe
                width="100%"
                height="100%"
                frameborder="0"
                scrolling="no"
                marginheight="0"
                marginwidth="0"
                src="https://www.openstreetmap.org/export/embed.html?bbox=<?php echo e($lng - 0.01); ?>%2C<?php echo e($lat - 0.01); ?>%2C<?php echo e($lng + 0.01); ?>%2C<?php echo e($lat + 0.01); ?>&layer=mapnik&marker=<?php echo e($lat); ?>%2C<?php echo e($lng); ?>"
                style="border: 0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>

        
        <div class="absolute bottom-4 left-4 z-10">
            <a href="https://www.openstreetmap.org/?mlat=<?php echo e($lat); ?>&mlon=<?php echo e($lng); ?>#map=<?php echo e($zoom); ?>/<?php echo e($lat); ?>/<?php echo e($lng); ?>"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center px-4 py-2 bg-white rounded-lg shadow-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                View Larger Map
            </a>
        </div>

        
        <?php if($title): ?>
            <div class="absolute top-4 left-4 z-10">
                <div class="bg-white rounded-lg shadow-md px-4 py-2">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="font-medium text-gray-900"><?php echo e($title); ?></span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    
    
<?php else: ?>
    
    <div <?php echo e($attributes->merge(['class' => 'map-container w-full bg-gray-100 flex items-center justify-center'])); ?> style="height: <?php echo e($height); ?>;">
        <div class="text-center text-gray-500">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <p>Map location not available</p>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\components\map.blade.php ENDPATH**/ ?>