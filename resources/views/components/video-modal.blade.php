<div
    data-video-modal
    role="dialog"
    aria-modal="true"
    aria-hidden="true"
    aria-label="Video preview"
    class="lightbox-backdrop"
>
    <button
        type="button"
        data-video-modal-close
        aria-label="Close video"
        class="absolute top-4 right-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/15 text-white transition-colors hover:border-signal-400/50 hover:text-signal-300 sm:top-6 sm:right-6"
    >
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" /></svg>
    </button>

    <div class="w-full max-w-5xl" onclick="event.stopPropagation()">
        <div class="overflow-hidden rounded-xl border border-white/10 bg-black shadow-2xl">
            <video controls playsinline class="aspect-video w-full bg-black">
                <source src="" type="video/mp4">
                Your browser doesn't support embedded video.
            </video>
        </div>
        <p data-video-modal-label class="mt-4 text-center font-mono text-xs text-slate-400"></p>
    </div>
</div>
