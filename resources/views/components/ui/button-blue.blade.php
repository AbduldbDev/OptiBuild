@props([
    'text' => '',
    'icon' => '',
    'loadingText' => 'Please wait...',
])

<button type="submit"
    {{ $attributes->merge([
        'class' =>
            'cursor-pointer group h-11 px-space-lg inline-flex items-center justify-center rounded-full bg-linear-to-r from-primary to-primary-light text-on-primary text-[13px]  shadow-md transition-all hover:from-primary-dark hover:to-primary disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:from-primary disabled:hover:to-primary-light',
    ]) }}>
    <i class="{{ $icon }} mr-2"></i>
    <span class="group-disabled:hidden">{{ $text }}</span>
    <span class="hidden group-disabled:inline">{{ $loadingText }}</span>
</button>
