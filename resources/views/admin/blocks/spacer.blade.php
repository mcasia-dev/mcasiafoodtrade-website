@php
    $data = $block['data'] ?? [];
    $size = data_get($data, 'size', 'md');
    $classes = [
        'xs' => 'h-2',
        'sm' => 'h-4',
        'md' => 'h-8',
        'lg' => 'h-12',
        'xl' => 'h-16',
    ];
@endphp

<div class="{{ $classes[$size] ?? 'h-8' }} bg-gray-50 rounded"></div>
