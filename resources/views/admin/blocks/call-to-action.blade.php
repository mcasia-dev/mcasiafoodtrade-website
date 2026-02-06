@php
    $data = $block['data'] ?? [];
    $fullWidth = data_get($data, 'full_width', true);
@endphp

<section class="rounded-lg border border-gray-200 p-6 {{ $fullWidth ? 'w-full' : 'max-w-xl' }}">
    <h3 class="text-lg font-semibold text-gray-900">
        {{ data_get($data, 'title') }}
    </h3>
    <p class="mt-2 text-gray-600">
        {{ data_get($data, 'text') }}
    </p>
    <div class="mt-4">
        <a href="{{ data_get($data, 'button_url') }}"
            class="inline-flex items-center rounded-md bg-primary-600 px-4 py-2 text-sm font-medium text-white">
            {{ data_get($data, 'button_label') }}
        </a>
    </div>
</section>
