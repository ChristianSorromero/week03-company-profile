@extends('layouts.app')

@section('title', 'Mobloop — Fast, Safe, and Reliable Rides Around the City')

@section('content')

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-mob-gradient-soft">
    <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:gap-8 lg:px-8 lg:py-24">

        {{-- Copy --}}
        <div class="relative z-10 text-center lg:text-left">
            <span class="eyebrow">Now live in Metro Manila</span>
            <h1 class="mt-6 font-display text-4xl font-bold leading-[1.1] tracking-tight text-mob-ink sm:text-5xl lg:text-6xl">
                Fast, safe, and reliable rides with
                <span class="relative inline-block">
                    <span class="relative z-10 text-mob-green-600">Mobloop</span>
                    <svg class="absolute -bottom-1 left-0 z-0 w-full" viewBox="0 0 200 12" preserveAspectRatio="none" fill="none">
                        <path d="M2 9C40 2 160 2 198 9" stroke="#FFC629" stroke-width="8" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>
            <p class="mx-auto mt-6 max-w-md text-lg leading-relaxed text-mob-ink-soft lg:mx-0">
                Skip the traffic. Book a motorcycle ride or send a parcel across town in minutes — tracked, insured, and driven by verified riders.
            </p>

            {{-- Quick stats --}}
            <dl class="mx-auto mt-12 grid max-w-md grid-cols-3 gap-4 lg:mx-0">
                <div>
                    <dt class="font-display text-2xl font-bold text-mob-ink sm:text-3xl">80k+</dt>
                    <dd class="text-sm text-mob-ink-soft">Riders onboard</dd>
                </div>
                <div>
                    <dt class="font-display text-2xl font-bold text-mob-ink sm:text-3xl">6 min</dt>
                    <dd class="text-sm text-mob-ink-soft">Avg. pickup time</dd>
                </div>
                <div>
                    <dt class="font-display text-2xl font-bold text-mob-ink sm:text-3xl">4.9★</dt>
                    <dd class="text-sm text-mob-ink-soft">Average rating</dd>
                </div>
            </dl>
        </div>

        {{-- Route-line illustration (signature motif) --}}
        <div class="relative flex items-center justify-center">
            <div class="relative w-full max-w-md rounded-xl2 bg-white p-6 shadow-lift ring-1 ring-mob-line sm:p-8">
                <svg viewBox="0 0 400 420" class="w-full">
                    {{-- dashed route --}}
                    <path d="M60 60 C 40 150, 160 150, 140 230 S 300 320, 320 380"
                          fill="none" stroke="#22B573" stroke-width="4" stroke-dasharray="2 14" stroke-linecap="round"/>
                    {{-- start pin --}}
                    <g transform="translate(60,60)">
                        <circle r="16" fill="#FFC629"/>
                        <circle r="6" fill="#14171A"/>
                    </g>
                    {{-- end pin --}}
                    <g transform="translate(320,380)">
                        <path d="M0 -26c14 0 24 11 24 24 0 18-24 40-24 40s-24-22-24-40c0-13 10-24 24-24Z" fill="#14171A"/>
                        <circle cy="-2" r="8" fill="#FFC629"/>
                    </g>
                    {{-- rider icon on route --}}
                    <g transform="translate(155,215)">
                        <circle r="34" fill="#0F9D58" opacity="0.12"/>
                        <g transform="translate(-17,-13)" stroke="#0F9D58" stroke-width="2.6" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="5.5" cy="20.5" r="4.2"/>
                            <circle cx="22.5" cy="20.5" r="4.2"/>
                            <path d="M17.5 7h3l3 6.5H14L10.5 7H6"/>
                            <path d="M10.5 7 6.5 17h11"/>
                        </g>
                    </g>
                    {{-- delivery box marker --}}
                    <g transform="translate(300,120)">
                        <circle r="26" fill="#FFC629" opacity="0.16"/>
                        <g transform="translate(-11,-11)" stroke="#CC9500" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 2 2 6.5v9L11 20l9-4.5v-9L11 2Z"/>
                            <path d="M2 6.5 11 11l9-4.5M11 11v9"/>
                        </g>
                    </g>
                </svg>
            </div>
            {{-- floating live badge --}}
            <div class="absolute -left-4 top-8 hidden items-center gap-2 rounded-full bg-white px-4 py-2 shadow-card ring-1 ring-mob-line sm:flex">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-mob-green-400 opacity-75"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-mob-green-500"></span>
                </span>
                <span class="text-xs font-semibold text-mob-ink-soft">Rider en route</span>
            </div>
        </div>
    </div>
</section>

<div class="route-divider"><span></span></div>

{{-- ============ COMPANY INTRO ============ --}}
<section class="mx-auto max-w-4xl px-6 py-4 text-center lg:px-8">
    <span class="eyebrow">Who we are</span>
    <h2 class="mt-5 font-display text-3xl font-bold text-mob-ink sm:text-4xl">Built for a city that never stops moving</h2>
    <p class="mt-5 text-lg leading-relaxed text-mob-ink-soft">
        Mobloop started with a simple frustration: getting anywhere in the city takes too long. We built a network of
        verified motorcycle riders who weave through traffic so you don't have to — whether you're heading to a
        meeting, sending a document across town, or waiting on a food order. Every ride is tracked, every rider is
        vetted, and every trip is insured from pickup to drop-off.
    </p>
</section>

{{-- ============ FEATURED SERVICES ============ --}}
<section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="text-center">
        <span class="eyebrow">What we offer</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-mob-ink sm:text-4xl">One app, four ways to move</h2>
        <p class="mx-auto mt-4 max-w-xl text-mob-ink-soft">From a quick ride across town to same-day business logistics — pick what you need.</p>
    </div>

    <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $featured = [
                [
                    'title' => 'Ride-Hailing',
                    'desc' => 'Beat the traffic with a motorcycle ride to your next stop, tracked in real time.',
                    'color' => 'green',
                    'path' => 'M5.5 17.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm13 0a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM15 6h2l2.5 5.5H12L9 6H5M9 6 5.5 14h9',
                ],
                [
                    'title' => 'Delivery Service',
                    'desc' => 'Send documents, gifts, or groceries across the city in under an hour.',
                    'color' => 'yellow',
                    'path' => 'M11 2 2 6.5v9L11 20l9-4.5v-9L11 2ZM2 6.5 11 11l9-4.5M11 11v9',
                ],
                [
                    'title' => 'Food Delivery',
                    'desc' => 'Order from your favorite spots and get it delivered hot, fast, and fresh.',
                    'color' => 'green',
                    'path' => 'M4 8h16l-1.5 10a2 2 0 0 1-2 1.7H7.5a2 2 0 0 1-2-1.7L4 8Zm3-3.5c1 0 1.5 1 1.5 2.5m3.5-2.5c1 0 1.5 1 1.5 2.5m3-2.5c1 0 1.5 1 1.5 2.5',
                ],
                [
                    'title' => 'Business Logistics',
                    'desc' => 'Scheduled, recurring pickups for merchants who need reliable last-mile delivery.',
                    'color' => 'yellow',
                    'path' => 'M3 7h11v9H3zM14 10h4l3 3v3h-7zM6.5 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm11 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z',
                ],
            ];
        @endphp

        @foreach ($featured as $item)
            <div class="mob-card group text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl
                            {{ $item['color'] === 'yellow' ? 'bg-mob-yellow-100' : 'bg-mob-green-100' }}
                            transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <svg class="h-7 w-7 {{ $item['color'] === 'yellow' ? 'text-mob-yellow-600' : 'text-mob-green-600' }}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $item['path'] }}"/>
                    </svg>
                </div>
                <h3 class="mt-5 font-display text-lg font-semibold text-mob-ink">{{ $item['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-mob-ink-soft">{{ $item['desc'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-10 text-center">
        <a href="{{ route('services') }}" class="inline-flex items-center gap-1.5 font-display text-sm font-semibold text-mob-green-700 hover:text-mob-green-600">
            View all services
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="mx-auto max-w-7xl px-6 pb-20 lg:px-8">
    <div class="relative overflow-hidden rounded-xl2 bg-mob-ink px-8 py-16 text-center shadow-card sm:px-16">
        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-mob-green-500/20 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-10 h-64 w-64 rounded-full bg-mob-yellow-400/20 blur-3xl"></div>
        <div class="relative">
            <h2 class="font-display text-3xl font-bold text-white sm:text-4xl">Ready to skip the traffic?</h2>
            <p class="mx-auto mt-4 max-w-xl text-white/70">
                Download Mobloop and get your first ride, or talk to our team about setting up business deliveries.
            </p>
            <div class="mt-8 flex flex-col items-center justify-center gap-4">
                <a href="{{ route('contact') }}" class="btn-primary">Get Started</a>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-1.5 font-display text-sm font-semibold text-white/80 hover:text-white">
                    Learn more about us
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection