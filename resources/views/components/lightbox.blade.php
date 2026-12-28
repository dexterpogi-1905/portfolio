<div
    data-lightbox
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-label="Image preview"
    class="lightbox-backdrop"
>
    <button
        type="button"
        data-lightbox-close
        aria-label="Close preview"
        class="absolute top-4 right-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 text-white transition-colors hover:border-signal-400/50 hover:text-signal-300 sm:top-6 sm:right-6"
    >
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" /></svg>
    </button>

    <button
        type="button"
        data-lightbox-prev
        aria-label="Previous image"
        class="absolute left-2 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 text-white transition-colors hover:border-signal-400/50 hover:text-signal-300 sm:left-6"
    >
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6" /></svg>
    </button>

    <button
        type="button"
        data-lightbox-next
        aria-label="Next image"
        class="absolute right-2 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 text-white transition-colors hover:border-signal-400/50 hover:text-signal-300 sm:right-6"
    >
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6" /></svg>
    </button>

    <figure class="flex max-h-full max-w-5xl flex-col items-center" onclick="event.stopPropagation()">
        <img data-lightbox-image src="" alt="" class="max-h-[75vh] w-auto max-w-full rounded-lg border border-white/10 object-contain shadow-2xl">
        <figcaption class="mt-4 flex items-center gap-3 font-mono text-xs text-slate-400">
            <span data-lightbox-caption></span>
            <span data-lightbox-counter class="text-slate-500"></span>
        </figcaption>
    </figure>
</div>
