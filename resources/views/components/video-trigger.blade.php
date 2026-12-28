@props(['src', 'label', 'poster' => null, 'title' => 'Watch demo recording'])

<button
    type="button"
    data-video-trigger
    data-src="{{ $src }}"
    data-label="{{ $label }}"
    class="group relative flex aspect-video w-full items-end overflow-hidden rounded-xl border border-white/10 bg-ink-950"
>
    <video
        @if ($poster) poster="{{ $poster }}" @endif
        data-video-preview
        muted
        loop
        playsinline
        preload="metadata"
        class="absolute inset-0 h-full w-full object-cover"
    >
        <source src="{{ $src }}#t=0.1" type="video/mp4">
    </video>

    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-ink-950/90 via-ink-950/30 to-transparent"></div>

    <span class="pointer-events-none absolute inset-0 flex items-center justify-center">
        <span class="flex h-14 w-14 items-center justify-center rounded-full border border-white/25 bg-ink-950/50 text-white backdrop-blur-sm transition-transform duration-200 group-hover:scale-110 group-hover:border-signal-400/50 group-hover:bg-ink-950/70 group-hover:text-signal-300">
            <svg viewBox="0 0 24 24" class="ml-1 h-5 w-5" fill="currentColor"><path d="M8 5v14l11-7z" /></svg>
        </span>
    </span>

    <span class="relative z-10 flex w-full items-center justify-between gap-3 p-3">
        <span class="min-w-0 flex-1 truncate font-mono text-[11px] tracking-wide text-slate-200 uppercase">{{ $title }}</span>
        <span class="max-w-[42%] min-w-0 shrink-0 truncate font-mono text-[11px] text-slate-400">{{ $label }}</span>
    </span>
</button>
