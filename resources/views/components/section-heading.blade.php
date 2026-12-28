@props(['eyebrow', 'title', 'lede' => null, 'align' => 'left'])

<div @class(['reveal', 'max-w-2xl' => $align === 'left', 'mx-auto text-center' => $align === 'center'])>
    <span class="eyebrow">{{ $eyebrow }}</span>
    <h2 class="section-title">{{ $title }}</h2>
    @if ($lede)
        <p @class(['section-lede', 'mx-auto' => $align === 'center'])>{{ $lede }}</p>
    @endif
</div>
