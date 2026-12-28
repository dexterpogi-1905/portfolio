@php $enterprise = config('portfolio.enterprise'); @endphp

<section id="enterprise" class="section border-t border-white/5">
    <div class="container-shell">
        <x-section-heading
            eyebrow="Enterprise Experience"
            title="eSOA Email Blast Systems"
            lede="Internal applications built for financial institution clients during my time at Xytron International."
        />

        <div class="reveal mt-8 flex gap-3 rounded-xl border border-amber-400/20 bg-amber-400/5 p-5">
            <svg viewBox="0 0 24 24" class="mt-0.5 h-5 w-5 shrink-0 text-amber-300" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
            <p class="text-sm leading-relaxed text-amber-100/80">{{ $enterprise['intro'] }}</p>
        </div>

        <div class="reveal-stagger mt-10 space-y-6">
            @foreach ($enterprise['clients'] as $client)
                <div class="panel p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h3 class="text-lg font-medium text-white">{{ $client['name'] }}</h3>
                        <span class="chip">Confidential — internal system</span>
                    </div>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">{{ $client['description'] }}</p>

                    @if (count($client['images']))
                        <div class="mt-6">
                            <x-gallery :images="$client['images']" cols="sm:grid-cols-2 lg:grid-cols-3" />
                        </div>
                    @elseif (!empty($client['note']))
                        <p class="mt-5 font-mono text-xs text-slate-500">{{ $client['note'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
