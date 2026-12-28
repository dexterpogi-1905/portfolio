@php
    $projects = config('portfolio.featured_projects');
    $flagship = collect($projects)->firstWhere('flagship', true);
    $rest = collect($projects)->reject(fn ($p) => $p['flagship']);
@endphp

<section id="projects" class="section border-t border-white/5">
    <div class="container-shell">
        <x-section-heading
            eyebrow="Featured Projects"
            title="What I've actually shipped"
            lede="Real production systems — from a SaaS engagement platform to the enterprise tooling behind it."
        />

        {{-- Flagship: DragonFly CEP --}}
        <div id="{{ $flagship['slug'] }}" class="reveal panel-glow mt-10 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="p-6 sm:p-8 lg:p-10">
                    <span class="chip chip-signal">★ Flagship Project</span>
                    <h3 class="mt-4 text-2xl font-semibold text-white sm:text-3xl">{{ $flagship['name'] }}</h3>
                    <p class="mt-1 font-mono text-sm text-signal-300">{{ $flagship['tagline'] }}</p>
                    <p class="mt-5 leading-relaxed text-slate-300">{{ $flagship['description'] }}</p>

                    <p class="mt-5 rounded-lg border border-white/10 bg-white/5 p-4 text-sm leading-relaxed text-slate-400">
                        <span class="font-mono text-xs tracking-wide text-slate-500 uppercase">My Role —</span>
                        {{ $flagship['role'] }}
                    </p>

                    <ul class="mt-6 space-y-2.5">
                        @foreach ($flagship['features'] as $feature)
                            <li class="flex items-start gap-2.5 text-sm text-slate-300">
                                <svg viewBox="0 0 24 24" class="mt-0.5 h-4 w-4 shrink-0 text-signal-400" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($flagship['tech'] as $tech)
                            <span class="chip">{{ $tech }}</span>
                        @endforeach
                    </div>

                    <div class="mt-5">
                        <p class="font-mono text-xs tracking-wide text-slate-500 uppercase">Integrated with</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($flagship['integrations'] as $integration)
                                <span class="chip chip-signal">{{ $integration }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-center border-t border-white/8 bg-black/20 p-8 sm:p-10 lg:border-t-0 lg:border-l lg:p-12">
                    @if (count($flagship['media']))
                        <x-video-trigger
                            :src="$flagship['media'][0]['src']"
                            :poster="$flagship['media'][0]['poster'] ?? null"
                            :label="$flagship['media'][0]['label']"
                            title="Watch the product walkthrough"
                        />
                    @endif
                    @if ($flagship['confidential'])
                        <p class="mt-5 flex items-start gap-2 font-mono text-xs leading-relaxed text-slate-500">
                            <svg viewBox="0 0 24 24" class="mt-0.5 h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
                            {{ $flagship['confidential_note'] }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Remaining featured projects --}}
        <div class="reveal-stagger mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
            @foreach ($rest as $project)
                <div id="{{ $project['slug'] }}" class="panel flex flex-col overflow-hidden">
                    <div class="flex flex-col gap-3.5 p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-medium text-white">{{ $project['name'] }}</h3>
                                <p class="mt-0.5 font-mono text-xs text-signal-300">{{ $project['tagline'] }}</p>
                            </div>
                            @if (!empty($project['url']))
                                <a href="{{ $project['url'] }}" target="_blank" rel="noopener noreferrer" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white/15 text-slate-400 transition-colors hover:border-signal-400/40 hover:text-signal-300" aria-label="Visit {{ $project['name'] }}">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M8 7h9v9" /></svg>
                                </a>
                            @endif
                        </div>

                        <p class="text-sm leading-relaxed text-slate-400">{{ $project['description'] }}</p>
                        <p class="text-xs leading-relaxed text-slate-500">
                            <span class="font-mono tracking-wide text-slate-500 uppercase">Role —</span>
                            {{ $project['role'] }}
                        </p>

                        @if (count($project['media']))
                            <div class="mt-1">
                                @if ($project['media'][0]['type'] === 'video')
                                    <x-video-trigger :src="$project['media'][0]['src']" :poster="$project['media'][0]['poster'] ?? null" :label="$project['media'][0]['label']" />
                                @else
                                    <x-gallery :images="$project['media']" cols="grid-cols-2" />
                                @endif
                            </div>
                        @endif

                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach ($project['tech'] as $tech)
                                <span class="chip">{{ $tech }}</span>
                            @endforeach
                        </div>

                        @if ($project['confidential'])
                            <p class="flex items-start gap-2 pt-1 font-mono text-[11px] leading-relaxed text-slate-500">
                                <svg viewBox="0 0 24 24" class="mt-0.5 h-3 w-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" /></svg>
                                @if (!empty($project['jump_to']))
                                    <span>{{ $project['confidential_note'] }} <a href="#{{ $project['jump_to'] }}" class="text-signal-300 underline underline-offset-2">View section &rarr;</a></span>
                                @else
                                    {{ $project['confidential_note'] }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
