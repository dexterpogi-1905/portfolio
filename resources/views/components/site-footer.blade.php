@php $profile = config('portfolio.profile'); @endphp

<footer class="border-t border-white/8 bg-ink-900/40">
    <div class="container-shell flex flex-col items-center gap-4 py-10 text-center sm:flex-row sm:justify-between sm:text-left">
        <p class="font-mono text-xs text-slate-500">
            &copy; <span data-year></span> {{ $profile['name'] }}. Built with Laravel &amp; Tailwind CSS.
        </p>
        <div class="flex items-center gap-5 font-mono text-xs text-slate-500">
            <a href="mailto:{{ $profile['email'] }}" class="transition-colors hover:text-signal-300">{{ $profile['email'] }}</a>
            <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-signal-300">LinkedIn</a>
        </div>
    </div>
</footer>
