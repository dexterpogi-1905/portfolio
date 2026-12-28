@php $websites = config('portfolio.websites'); @endphp

<section id="websites" class="section border-t border-white/5 bg-ink-900/30">
    <div class="container-shell">
        <x-section-heading
            eyebrow="Website Portfolio"
            title="Five sites, one admin core"
            lede="These five gaming-offer websites look independent to visitors, but every one of them is managed through the single centralized admin platform I built."
        />

        <div class="reveal-stagger mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($websites as $site)
                <div class="panel group flex flex-col overflow-hidden">
                    <div data-gallery class="relative overflow-hidden">
                        <button type="button" data-lightbox-trigger data-src="{{ $site['image'] }}" data-caption="{{ $site['name'] }}" class="block w-full">
                            <img src="{{ $site['image'] }}" alt="{{ $site['name'] }} homepage" loading="lazy" class="aspect-[16/10] w-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                        </button>
                        <span class="absolute top-3 left-3 chip !bg-ink-950/70 !py-1">Live site</span>
                    </div>
                    <div class="flex flex-1 flex-col gap-3 p-6">
                        <h3 class="font-medium text-white">{{ $site['name'] }}</h3>
                        <p class="text-sm leading-relaxed text-slate-400">{{ $site['description'] }}</p>
                        <a href="{{ $site['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-auto inline-flex items-center gap-1.5 font-mono text-xs text-signal-300 hover:text-signal-200">
                            Visit site
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9" /></svg>
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="panel flex flex-col items-center justify-center gap-3 border-dashed p-6 text-center">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg border border-signal-400/30 bg-signal-400/10 text-signal-300 font-mono text-sm">01</span>
                <p class="font-mono text-xs text-slate-400">Centralized Admin Tool</p>
                <p class="text-sm leading-relaxed text-slate-500">All five sites above publish content, offers, and configuration from this single platform.</p>
                <a href="#admin-tool" class="font-mono text-xs text-signal-300 hover:text-signal-200">See how it works &rarr;</a>
            </div>
        </div>
    </div>
</section>
