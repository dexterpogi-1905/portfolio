@php
    $profile = config('portfolio.profile');
    $roles = ['Laravel & PHP Engineer', 'SaaS Platform Builder', 'API Integration Specialist', 'AI-Powered Systems'];
@endphp

<section class="section overflow-hidden !pt-28 sm:!pt-32 lg:!pt-36">
    <div class="pointer-events-none absolute inset-0 grid-bg"></div>
    <div class="pointer-events-none absolute top-[-10%] left-1/2 h-[480px] w-[480px] -translate-x-1/2 rounded-full bg-signal-400/10 blur-[140px]"></div>

    <div class="container-shell relative grid grid-cols-1 items-start gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10">
        <div class="order-2 reveal-stagger lg:order-1">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 font-mono text-xs text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-glow-400 animate-pulse"></span>
                {{ $profile['location'] }} · Open to new roles
            </div>

            <p class="eyebrow mt-5 flex">{{ $profile['title'] }} · {{ $profile['subtitle'] }}</p>

            <h1 class="mt-2 text-5xl leading-[0.95] font-bold tracking-tight text-white sm:text-6xl lg:text-7xl">
                {{ $profile['name'] }}
            </h1>

            <p class="mt-4 font-mono text-base text-signal-300 sm:text-lg" data-typewriter='{{ json_encode($roles) }}'>
                <span data-typewriter-output>{{ $roles[0] }}</span><span class="cursor-blink"></span>
            </p>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-400 sm:text-lg">
                {{ $profile['hero_intro'] }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="#projects" class="btn-primary">
                    Explore My Projects
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" /></svg>
                </a>
                <a href="#contact" class="btn-ghost">Contact Me</a>
            </div>

            <div class="mt-7 flex flex-wrap gap-x-7 gap-y-2 font-mono text-xs text-slate-500">
                <span><span class="text-white">5+</span> yrs full stack development</span>
                <span><span class="text-white">5</span> production websites, 1 admin core</span>
                <span><span class="text-white">4</span> enterprise bank integrations</span>
            </div>
        </div>

        <div class="reveal order-1 lg:order-2">
            <div class="portrait-frame">
                <div class="pointer-events-none absolute inset-0 -z-10 rounded-full bg-signal-400/15 blur-[90px]"></div>
                <div class="portrait-mask is-revealing" data-portrait-reveal>
                    <img
                        src="{{ $profile['portrait'] }}"
                        alt="Portrait of {{ $profile['name'] }}"
                        class="aspect-[4/5] w-full object-cover object-top contrast-[1.03] lg:aspect-[9/11]"
                    >
                </div>
                <span class="portrait-caption">
                    <svg viewBox="0 0 24 24" class="h-3 w-3 text-signal-400" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    Dexter E. Surillo
                </span>
            </div>
        </div>
    </div>
</section>
