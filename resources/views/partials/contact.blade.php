@php $profile = config('portfolio.profile'); @endphp

<section id="contact" class="section border-t border-white/5">
    <div class="pointer-events-none absolute inset-0 grid-bg"></div>
    <div class="container-shell relative">
        <div class="reveal panel-glow mx-auto max-w-3xl p-8 text-center sm:p-10">
            <span class="eyebrow justify-center">Contact</span>
            <h2 class="section-title">Let's build something that ships</h2>
            <p class="mx-auto mt-5 max-w-xl text-slate-400">
                Open to full-stack, SaaS, and AI-integration roles. If you've got a system that needs building,
                maintaining, or made smarter with AI — I'd like to hear about it.
            </p>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
                <a href="mailto:{{ $profile['email'] }}" class="btn-primary">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" /></svg>
                    {{ $profile['email'] }}
                </a>
                <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="btn-ghost">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.95v5.66H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.07 2.07 0 110-4.13 2.07 2.07 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45z" /></svg>
                    LinkedIn
                </a>
            </div>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-5 font-mono text-xs text-slate-500">
                <span>{{ $profile['phone'] }}</span>
                <span class="text-ink-600">·</span>
                <span>{{ $profile['location'] }}</span>
            </div>
        </div>
    </div>
</section>
