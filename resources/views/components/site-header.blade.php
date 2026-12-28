@php
    $navItems = [
        '#about' => 'About',
        '#skills' => 'Skills',
        '#projects' => 'Projects',
        '#websites' => 'Websites',
        '#enterprise' => 'Enterprise',
        '#architecture' => 'Architecture',
        '#experience' => 'Experience',
        '#contact' => 'Contact',
    ];
@endphp

<header
    data-site-header
    class="fixed inset-x-0 top-0 z-50 border-b border-transparent transition-colors duration-300 [&.is-scrolled]:border-white/8 [&.is-scrolled]:bg-ink-950/80 [&.is-scrolled]:backdrop-blur-md"
>
    <div class="container-shell flex h-16 items-center justify-between">
        <a href="#main" class="flex items-center gap-2 font-mono text-sm text-white">
            <span class="flex h-7 w-7 items-center justify-center rounded-md border border-signal-400/30 bg-signal-400/10 text-signal-300">&gt;_</span>
            <span class="hidden sm:inline">dexter<span class="text-signal-400">.surillo</span></span>
        </a>

        <nav class="hidden items-center gap-7 lg:flex">
            @foreach ($navItems as $href => $label)
                <a href="{{ $href }}" data-nav-link class="nav-link">{{ $label }}</a>
            @endforeach
        </nav>

        <a href="#contact" class="hidden btn-ghost !px-4 !py-2 lg:inline-flex">
            <span class="h-1.5 w-1.5 rounded-full bg-glow-400"></span>
            Available for work
        </a>

        <button
            type="button"
            data-nav-toggle
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            class="group relative flex h-9 w-9 flex-col items-center justify-center gap-1.5 rounded-md border border-white/10 lg:hidden"
        >
            <span class="block h-px w-4.5 bg-slate-200 transition-transform duration-200 group-[.is-open]:translate-y-[7px] group-[.is-open]:rotate-45"></span>
            <span class="block h-px w-4.5 bg-slate-200 transition-opacity duration-200 group-[.is-open]:opacity-0"></span>
            <span class="block h-px w-4.5 bg-slate-200 transition-transform duration-200 group-[.is-open]:-translate-y-[7px] group-[.is-open]:-rotate-45"></span>
        </button>
    </div>

    <div
        data-mobile-nav
        class="hidden flex-col gap-1 border-t border-white/8 bg-ink-950/95 px-6 py-4 backdrop-blur-md lg:hidden"
    >
        @foreach ($navItems as $href => $label)
            <a href="{{ $href }}" class="rounded-md px-3 py-2.5 font-mono text-sm text-slate-300 hover:bg-white/5 hover:text-white">{{ $label }}</a>
        @endforeach
        <a href="#contact" class="mt-2 rounded-md bg-signal-400 px-3 py-2.5 text-center font-mono text-sm font-medium text-ink-950">
            Available for work
        </a>
    </div>
</header>
