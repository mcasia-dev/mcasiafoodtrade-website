@php
    $data = $block['data'] ?? [];
    $alignment = data_get($data, 'alignment', 'left');
@endphp

<section class="rounded-lg border border-gray-200 p-6 text-{{ $alignment }}">
    @if (data_get($data, 'eyebrow'))
        <div class="text-xs font-semibold uppercase tracking-wide text-gray-500">
            {{ data_get($data, 'eyebrow') }}
        </div>
    @endif

    <h2 class="mt-2 text-xl font-semibold text-gray-900">
        {{ data_get($data, 'title') }}
    </h2>

    @if (data_get($data, 'subtitle'))
        <p class="mt-2 text-gray-600">
            {{ data_get($data, 'subtitle') }}
        </p>
    @endif
</section>
