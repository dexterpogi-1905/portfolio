@php $profile = config('portfolio.profile'); @endphp

<section id="about" class="section border-t border-white/5">
    <div class="container-shell grid grid-cols-1 gap-10 lg:grid-cols-[0.9fr_1.1fr]">
        <x-section-heading
            eyebrow="About"
            title="Engineering real systems, not demos"
        />

        <div class="reveal-stagger space-y-6">
            @foreach ($profile['about'] as $paragraph)
                <p class="leading-relaxed text-slate-300">{{ $paragraph }}</p>
            @endforeach

            <div class="flex flex-wrap gap-2 pt-2">
                <span class="chip chip-signal">Full-Stack Development</span>
                <span class="chip">Enterprise Applications</span>
                <span class="chip">SaaS Platforms</span>
                <span class="chip">API Integrations</span>
                <span class="chip">AI-Powered Automation</span>
                <span class="chip">System Maintenance</span>
            </div>
        </div>
    </div>
</section>
