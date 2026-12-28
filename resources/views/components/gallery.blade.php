@props(['images', 'cols' => 'sm:grid-cols-2 lg:grid-cols-3'])

<div data-gallery class="grid grid-cols-1 gap-4 {{ $cols }}">
    @foreach ($images as $image)
        <button
            type="button"
            data-lightbox-trigger
            data-src="{{ $image['src'] }}"
            data-caption="{{ $image['label'] ?? '' }}"
            class="group relative overflow-hidden rounded-xl border border-white/10 bg-ink-900 text-left"
        >
            <img
                src="{{ $image['src'] }}"
                alt="{{ $image['label'] ?? '' }}"
                loading="lazy"
                class="aspect-[16/10] w-full object-cover object-top transition-transform duration-500 ease-out group-hover:scale-105"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/80 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-between p-3 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                <span class="font-mono text-xs text-white">{{ $image['label'] ?? '' }}</span>
                <span class="flex h-7 w-7 items-center justify-center rounded-full border border-white/20 bg-black/40 text-white">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4h4M16 4h4v4M20 16v4h-4M8 20H4v-4" /></svg>
                </span>
            </div>
        </button>
    @endforeach
</div>
