@extends('layouts.app')

@section('title', 'Mobloop Services — Rides, Delivery, Parcel, Food & Logistics')

@section('content')

{{-- ============ PAGE HEADER ============ --}}
<section class="bg-mob-gradient-soft px-6 py-16 text-center lg:px-8 lg:py-20">
    <span class="eyebrow">What we offer</span>
    <h1 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold text-mob-ink sm:text-5xl">
        Six ways to get there faster
    </h1>
    <p class="mx-auto mt-5 max-w-xl text-lg text-mob-ink-soft">
        Whichever direction you need to move — yourself, a parcel, or a business shipment — Mobloop has a ride for it.
    </p>
</section>

{{-- ============ SERVICES GRID ============ --}}
<section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

        @php
            $services = [
                [
                    'id' => 'ride-hailing',
                    'title' => 'Ride-Hailing',
                    'desc' => 'Book a motorcycle ride to anywhere in the city. Real-time tracking, upfront fares, and pickup in minutes.',
                    'color' => 'green',
                    'path' => 'M5.5 17.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm13 0a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM15 6h2l2.5 5.5H12L9 6H5M9 6 5.5 14h9',
                ],
                [
                    'id' => 'delivery',
                    'title' => 'Delivery Service',
                    'desc' => 'Send documents, gifts, or everyday items across town. Same-day delivery with live courier tracking.',
                    'color' => 'yellow',
                    'path' => 'M11 2 2 6.5v9L11 20l9-4.5v-9L11 2ZM2 6.5 11 11l9-4.5M11 11v9',
                ],
                [
                    'id' => 'parcel',
                    'title' => 'Parcel Express',
                    'desc' => 'Fast, insured parcel transport for time-sensitive shipments — from small packages to bulky items.',
                    'color' => 'green',
                    'path' => 'M4 9h16v10H4zM4 9l3-5h10l3 5M9 13h6',
                ],
                [
                    'id' => 'food-delivery',
                    'title' => 'Food Delivery',
                    'desc' => 'Order from nearby restaurants and get it delivered hot and fresh, with real-time rider updates.',
                    'color' => 'yellow',
                    'path' => 'M4 8h16l-1.5 10a2 2 0 0 1-2 1.7H7.5a2 2 0 0 1-2-1.7L4 8Zm3-3.5c1 0 1.5 1 1.5 2.5m3.5-2.5c1 0 1.5 1 1.5 2.5m3-2.5c1 0 1.5 1 1.5 2.5',
                ],
                [
                    'id' => 'business',
                    'title' => 'Business Logistics',
                    'desc' => 'Recurring pickups and last-mile delivery for online sellers, restaurants, and retail partners.',
                    'color' => 'green',
                    'path' => 'M3 7h11v9H3zM14 10h4l3 3v3h-7zM6.5 20a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm11 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z',
                ],
                [
                    'id' => 'scheduled',
                    'title' => 'Scheduled Rides',
                    'desc' => 'Book a ride ahead of time for early meetings, airport runs, or your daily commute.',
                    'color' => 'yellow',
                    'path' => 'M12 8v4l3 2M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z',
                ],
            ];
        @endphp

        @foreach ($services as $s)
            <div id="{{ $s['id'] }}" class="mob-card group scroll-mt-24">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl
                            {{ $s['color'] === 'yellow' ? 'bg-mob-yellow-100' : 'bg-mob-green-100' }}
                            transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6">
                    <svg class="h-7 w-7 {{ $s['color'] === 'yellow' ? 'text-mob-yellow-600' : 'text-mob-green-600' }}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="{{ $s['path'] }}"/>
                    </svg>
                </div>
                <h3 class="mt-6 font-display text-xl font-semibold text-mob-ink">{{ $s['title'] }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-mob-ink-soft">{{ $s['desc'] }}</p>
                <a href="{{ route('contact') }}"
                   class="mt-5 inline-flex items-center gap-1.5 font-display text-sm font-semibold text-mob-green-700
                          transition-colors group-hover:text-mob-green-600">
                    Book this service
                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ CTA STRIP ============ --}}
<section class="mx-auto max-w-7xl px-6 pb-20 lg:px-8">
    <div class="flex flex-col items-center justify-between gap-6 rounded-xl2 border border-mob-line bg-white p-10 shadow-soft sm:flex-row">
        <div class="text-center sm:text-left">
            <h3 class="font-display text-xl font-bold text-mob-ink">Not sure which service fits your business?</h3>
            <p class="mt-1 text-mob-ink-soft">Talk to our logistics team and we'll set up a plan that fits your volume.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn-primary shrink-0">Talk to Sales</a>
    </div>
</section>

@endsection