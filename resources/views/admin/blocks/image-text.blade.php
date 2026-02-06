@php
    $data = $block['data'] ?? [];
    $imageUrl = data_get($data, 'image_url');
    $position = data_get($data, 'image_position', 'left');
@endphp

<section class="rounded-lg border border-gray-200 p-6">
    <div class="flex flex-col gap-4 {{ $position === 'right' ? 'md:flex-row-reverse' : 'md:flex-row' }}">
        <div class="md:w-1/3 text-sm text-gray-500">
            @if ($imageUrl)
                <img src="{{ $imageUrl }}" alt="Block image" class="h-32 w-full rounded object-cover">
            @else
                No image selected.
            @endif
        </div>
        <div class="md:w-2/3">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ data_get($data, 'title') }}
            </h3>
            <p class="mt-2 text-gray-600">
                {{ data_get($data, 'text') }}
            </p>
        </div>
    </div>
</section>
