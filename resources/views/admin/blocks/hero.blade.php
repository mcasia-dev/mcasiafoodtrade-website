@php
    $data = $block['data'] ?? [];
    $bgImageUrl = data_get($data, 'background_image_url');
    $centered = data_get($data, 'centered', true);
    $textColor = data_get($data, 'text_color', '#ffffff');
    $textSize = data_get($data, 'text_size', 'md');
    $subheadlineColor = data_get($data, 'subheadline_color', $textColor);
    $subheadlineSize = data_get($data, 'subheadline_size', 'sm');
    $sizeClasses = [
        'sm' => 'text-lg',
        'md' => 'text-2xl',
        'lg' => 'text-3xl',
    ];
    $subSizeClasses = [
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-lg',
    ];
@endphp

<section class="rounded-lg border border-gray-200 overflow-hidden">
    <div class="relative">
        @if ($bgImageUrl)
            <img src="{{ $bgImageUrl }}" alt="Hero background" class="h-48 w-full object-cover">
        @else
            <div class="h-48 w-full bg-gray-100"></div>
        @endif
        <div class="absolute inset-0 bg-black/45"></div>
        <div class="absolute inset-0 flex items-center p-6">
            <div class="w-full {{ $centered ? 'text-center' : 'text-left' }}" style="color: {{ $textColor }};">
                <h1 class="{{ $sizeClasses[$textSize] ?? 'text-2xl' }} font-semibold">
                    {{ data_get($data, 'headline') }}
                </h1>
                @if (data_get($data, 'subheadline'))
                    <p class="mt-2 opacity-80 {{ $subSizeClasses[$subheadlineSize] ?? 'text-sm' }}"
                        style="color: {{ $subheadlineColor }};">
                        {{ data_get($data, 'subheadline') }}
                    </p>
                @endif

                @if (data_get($data, 'button_label') && data_get($data, 'button_url'))
                    <div class="mt-4">
                        <a href="{{ data_get($data, 'button_url') }}"
                            class="inline-flex items-center rounded-md bg-primary-600 px-4 py-2 text-sm font-medium text-white">
                            {{ data_get($data, 'button_label') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
