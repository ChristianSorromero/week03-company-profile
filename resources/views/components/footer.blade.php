<footer class="border-t border-mob-line bg-mob-ink text-white/70">
    <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8">

        <div class="grid grid-cols-1 gap-12 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Brand + social --}}
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-mob-yellow to-mob-green-500">
                        <svg class="h-5 w-5 text-mob-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="5.5" cy="17.5" r="3.2"/>
                            <circle cx="18.5" cy="17.5" r="3.2"/>
                            <path d="M15 6h2l2.3 5H12l-3-5H5.5"/>
                            <path d="M9 6 5.5 14h9"/>
                        </svg>
                    </span>
                    <span class="font-display text-xl font-bold text-white">Mob<span class="text-mob-green-400">loop</span></span>
                </a>
                <p class="mt-5 max-w-xs text-sm leading-relaxed">
                    Fast, safe, and reliable motorcycle rides and deliveries — moving the city, one loop at a time.
                </p>

                @php
                    $socials = [
                        ['label' => 'Facebook', 'href' => 'https://facebook.com/mobloop', 'path' => 'M13.5 9H15V6h-1.5C11.6 6 10.5 7.1 10.5 8.5V10H9v3h1.5v5h3v-5H15l.5-3h-2V8.7c0-.4.3-.7.7-.7Z'],
                        ['label' => 'Instagram', 'href' => 'https://instagram.com/mobloop', 'path' => 'M12 8.2a3.8 3.8 0 1 0 0 7.6 3.8 3.8 0 0 0 0-7.6ZM17.5 6.8a.9.9 0 1 1 0 1.8.9.9 0 0 1 0-1.8Z'],
                        ['label' => 'TikTok', 'href' => 'https://tiktok.com/@mobloop', 'path' => 'M15 5c.3 1.7 1.4 2.9 3 3.2v2.1c-1.1 0-2.1-.3-3-1v5.3a4.4 4.4 0 1 1-4.4-4.4c.2 0 .5 0 .7.1v2.2a2.2 2.2 0 1 0 1.6 2.1V5H15Z'],
                    ];
                @endphp
                <div class="mt-6 flex gap-3">
                    @foreach ($socials as $s)
                        <button type="button" aria-label="{{ $s['label'] }}"
                           class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition-colors duration-200 hover:bg-mob-green-500">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor"><path d="{{ $s['path'] }}"/></svg>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Quick links --}}
            <div>
                <h3 class="font-display text-sm font-semibold uppercase tracking-wide text-white">Quick Links</h3>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="transition-colors duration-200 hover:text-mob-yellow-400">Home</a></li>
                    <li><a href="{{ route('about') }}" class="transition-colors duration-200 hover:text-mob-yellow-400">About</a></li>
                    <li><a href="{{ route('services') }}" class="transition-colors duration-200 hover:text-mob-yellow-400">Services</a></li>
                    <li><a href="{{ route('contact') }}" class="transition-colors duration-200 hover:text-mob-yellow-400">Contact</a></li>
                </ul>
            </div>

            {{-- Services --}}
            <div>
                <h3 class="font-display text-sm font-semibold uppercase tracking-wide text-white">Services</h3>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a href="{{ route('services') }}#ride-hailing" class="transition-colors duration-200 hover:text-mob-yellow-400">Ride-Hailing</a></li>
                    <li><a href="{{ route('services') }}#delivery" class="transition-colors duration-200 hover:text-mob-yellow-400">Delivery Service</a></li>
                    <li><a href="{{ route('services') }}#parcel" class="transition-colors duration-200 hover:text-mob-yellow-400">Parcel Express</a></li>
                    <li><a href="{{ route('services') }}#business" class="transition-colors duration-200 hover:text-mob-yellow-400">Business Logistics</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="font-display text-sm font-semibold uppercase tracking-wide text-white">Contact</h3>
                <ul class="mt-5 space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-mob-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        <span>8F Loop Tower, 123 Sampaguita Ave, Makati City, PH 1200</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-4 w-4 shrink-0 text-mob-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .8 2.9a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.4a2 2 0 0 1 2.1-.4c.9.4 1.9.7 2.9.8a2 2 0 0 1 1.7 2Z"/></svg>
                        <span class="cursor-pointer transition-colors duration-200 hover:text-mob-yellow-400">(02) 8123-4567</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="h-4 w-4 shrink-0 text-mob-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                        <span class="cursor-pointer transition-colors duration-200 hover:text-mob-yellow-400">hello@mobloop.ph</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 sm:flex-row">
            <p class="text-xs text-white/50">&copy; {{ date('Y') }} Mobloop Technologies Inc. All rights reserved.</p>
            <div class="flex gap-6 text-xs text-white/50">
                <a href="#" class="transition-colors duration-200 hover:text-white">Privacy Policy</a>
                <a href="#" class="transition-colors duration-200 hover:text-white">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>