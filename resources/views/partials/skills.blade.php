@php $categories = config('portfolio.skills'); @endphp

<section id="skills" class="section border-t border-white/5 bg-ink-900/30">
    <div class="container-shell">
        <x-section-heading
            eyebrow="Technical Skills"
            title="A stack built for production, not slideware"
            lede="Organized by how these technologies actually show up in my day-to-day work, not as a wall of logos."
            align="center"
        />

        <div class="reveal-stagger mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $i => $category)
                <div class="panel flex flex-col gap-4 p-6">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-signal-400/25 bg-signal-400/10 font-mono text-xs text-signal-300">
                            {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="font-medium text-white">{{ $category['category'] }}</h3>
                    </div>
                    <p class="text-sm leading-relaxed text-slate-400">{{ $category['description'] }}</p>
                    <div class="mt-auto flex flex-wrap gap-2 pt-2">
                        @foreach ($category['items'] as $item)
                            <span class="chip">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
