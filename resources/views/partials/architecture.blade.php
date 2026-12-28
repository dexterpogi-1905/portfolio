@php
    $flow = [
        'Client Websites, Games & Apps',
        'Data Collection API',
        'Data Processing & Storage',
        'DragonFly CEP',
        'Google Vertex AI',
        'Insights, Email & SMS Campaigns',
    ];
    $websites = config('portfolio.websites');
@endphp

<section id="architecture" class="section border-t border-white/5 bg-ink-900/30">
    <div class="container-shell">
        <x-section-heading
            eyebrow="System Architecture"
            title="How the pieces connect"
            lede="Two diagrams that explain the engineering decisions behind the DragonFly ecosystem and the multi-site platform."
            align="center"
        />

        {{-- DragonFly data flow --}}
        <div class="reveal mt-10">
            <p class="mb-6 text-center font-mono text-xs tracking-[0.2em] text-slate-500 uppercase">DragonFly Data &amp; AI Pipeline</p>
            <div class="flex flex-col items-center gap-0 lg:flex-row lg:justify-center lg:gap-0">
                @foreach ($flow as $i => $step)
                    <div class="arch-node">
                        <span class="font-mono text-[10px] text-signal-400/70">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-sm font-medium text-white">{{ $step }}</span>
                    </div>
                    @if (!$loop->last)
                        <div class="arch-arrow h-8 lg:h-auto lg:w-8">
                            <svg viewBox="0 0 24 24" class="h-5 w-5 lg:hidden" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M6 13l6 6 6-6" /></svg>
                            <svg viewBox="0 0 24 24" class="hidden h-5 w-5 lg:block" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="mx-auto mt-10 max-w-xl text-center">
                <p class="font-mono text-xs tracking-wide text-slate-500 uppercase">Email &amp; SMS delivery integrations</p>
                <div class="mt-3 flex flex-wrap justify-center gap-2">
                    <span class="chip">Mailgun</span>
                    <span class="chip">SendGrid</span>
                    <span class="chip">Custom Mail Server</span>
                    <span class="chip">Mobivate (SMS)</span>
                </div>
            </div>
        </div>

        {{-- Multi-site admin architecture --}}
        <div class="reveal mt-16">
            <p class="mb-10 text-center font-mono text-xs tracking-[0.2em] text-slate-500 uppercase">Multi-Website Administration</p>

            <div class="arch-node panel-glow mx-auto !min-w-[260px] !py-5">
                <span class="font-mono text-[10px] text-signal-400/70">CORE</span>
                <span class="text-sm font-medium text-white">Centralized Administration Platform</span>
            </div>

            <div class="relative mx-auto mt-0 max-w-4xl">
                <div class="relative mt-10 border-t border-white/15 pt-8">
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                        @foreach ($websites as $site)
                            <div class="relative flex flex-col items-center">
                                <span class="absolute -top-8 h-8 w-px bg-white/15"></span>
                                <div class="arch-node w-full !min-w-0 !py-3">
                                    <span class="text-xs font-medium text-white">{{ $site['name'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <p class="mx-auto mt-8 max-w-xl text-center text-sm text-slate-500">
                One codebase, one login, one set of offer-management tools — publishing to all five live sites above.
            </p>
        </div>
    </div>
</section>
