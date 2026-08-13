<nav x-data="{ open: false }" class="sticky top-0 z-50 border-b border-mob-line bg-white/80 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <img src="/media/logo1.png" alt="Mobloop Logo" class="h-16 w-auto">
        </a>

        {{-- Desktop nav links --}}
        @php
            $navLinks = [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'About', 'route' => 'about'],
                ['label' => 'Services', 'route' => 'services'],
                ['label' => 'Contact', 'route' => 'contact'],
            ];
        @endphp

        <div class="hidden items-center gap-1 lg:flex">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="relative rounded-full px-4 py-2 font-display text-sm font-semibold transition-colors duration-200
                          {{ request()->routeIs($link['route']) ? 'text-mob-green-700' : 'text-mob-ink-soft hover:text-mob-ink' }}">
                    {{ $link['label'] }}
                    @if (request()->routeIs($link['route']))
                        <span class="absolute inset-x-4 -bottom-0.5 h-0.5 rounded-full bg-mob-green-500"></span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- Desktop CTA --}}
        <div class="hidden lg:block">
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-1.5 rounded-md bg-mob-green-600 px-5 py-2.5 font-display text-sm font-semibold text-white transition-colors duration-200 hover:bg-mob-green-700">
                Book a Ride
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>

        {{-- Mobile hamburger --}}
        <button
            @click="open = !open"
            type="button"
            aria-label="Toggle navigation menu"
            :aria-expanded="open.toString()"
            class="flex h-10 w-10 items-center justify-center rounded-xl border border-mob-line text-mob-ink transition-colors duration-200 hover:bg-mob-paper lg:hidden">
            <svg x-cloak x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            <svg x-cloak x-show="open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Mobile menu --}}
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click.outside="open = false"
        class="border-t border-mob-line bg-white px-6 pb-6 pt-4 lg:hidden">
        <div class="flex flex-col gap-1">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   @click="open = false"
                   class="rounded-xl px-4 py-3 font-display text-sm font-semibold transition-colors duration-200
                          {{ request()->routeIs($link['route']) ? 'bg-mob-green-100 text-mob-green-700' : 'text-mob-ink-soft hover:bg-mob-paper hover:text-mob-ink' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('contact') }}" class="mt-5 flex w-full items-center justify-center gap-1.5 rounded-md bg-mob-green-600 px-5 py-2.5 font-display text-sm font-semibold text-white transition-colors duration-200 hover:bg-mob-green-700">
            Book a Ride
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </div>
</nav>