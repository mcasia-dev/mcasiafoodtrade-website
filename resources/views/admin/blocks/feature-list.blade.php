@php
    $data = $block['data'] ?? [];
    $features = data_get($data, 'features', []);
@endphp

<section class="rounded-lg border border-gray-200 p-6">
    <h3 class="text-lg font-semibold text-gray-900">
        {{ data_get($data, 'title') }}
    </h3>
    @if (data_get($data, 'intro'))
        <p class="mt-2 text-gray-600">
            {{ data_get($data, 'intro') }}
        </p>
    @endif

    @if (count($features))
        <ul class="mt-4 grid gap-3 md:grid-cols-2">
            @foreach ($features as $feature)
                <li class="rounded-md border border-gray-100 p-3">
                    <div class="font-medium text-gray-900">
                        {{ data_get($feature, 'feature_title') }}
                    </div>
                    <div class="mt-1 text-sm text-gray-600">
                        {{ data_get($feature, 'feature_text') }}
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="mt-4 text-sm text-gray-500">No features added yet.</p>
    @endif
</section>
