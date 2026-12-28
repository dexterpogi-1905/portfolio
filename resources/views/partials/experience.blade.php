@php
    $experience = config('portfolio.experience');
    $education = config('portfolio.education');
    $languages = config('portfolio.languages');
@endphp

<section id="experience" class="section border-t border-white/5">
    <div class="container-shell grid grid-cols-1 gap-12 lg:grid-cols-[1.3fr_0.9fr]">
        <div>
            <x-section-heading
                eyebrow="Professional Experience"
                title="Career timeline"
            />

            <div class="reveal-stagger relative mt-8 space-y-9 pl-7 sm:pl-9">
                <div class="timeline-rail"></div>

                @foreach ($experience as $job)
                    <div class="relative">
                        <div class="timeline-dot"></div>
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="text-lg font-medium text-white">{{ $job['company'] }}</h3>
                            <span class="chip {{ $job['current'] ? 'chip-signal' : '' }}">
                                {{ $job['start'] }} &ndash; {{ $job['end'] }}
                            </span>
                        </div>
                        <p class="mt-0.5 font-mono text-xs text-signal-300">{{ $job['role'] }}</p>
                        <ul class="mt-4 space-y-2">
                            @foreach ($job['points'] as $point)
                                <li class="flex items-start gap-2.5 text-sm leading-relaxed text-slate-400">
                                    <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-slate-600"></span>
                                    {{ $point }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="reveal-stagger space-y-6">
            <div class="panel p-6">
                <h3 class="eyebrow">Education</h3>
                <div class="mt-5 space-y-5">
                    @foreach ($education as $school)
                        <div>
                            <p class="font-medium text-white">{{ $school['degree'] }}</p>
                            <p class="mt-0.5 text-sm text-slate-400">{{ $school['school'] }}</p>
                            <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $school['period'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="panel p-6">
                <h3 class="eyebrow">Languages</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($languages as $language)
                        <span class="chip">{{ $language }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
