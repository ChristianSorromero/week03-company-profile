@extends('layouts.app')

@section('title', 'About Mobloop — Our Story, Mission, and Team')

@section('content')

{{-- ============ PAGE HEADER ============ --}}
<section class="bg-mob-gradient-soft px-6 py-16 text-center lg:px-8 lg:py-20">
    <span class="eyebrow">About Mobloop</span>
    <h1 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold text-mob-ink sm:text-5xl">
        Moving the city, one loop at a time
    </h1>
    <p class="mx-auto mt-5 max-w-xl text-lg text-mob-ink-soft">
        We're a team of riders, engineers, and city natives building the fastest way to get around and get things delivered.
    </p>
</section>

{{-- ============ HISTORY ============ --}}
<section class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:px-8">
    <div>
        <span class="eyebrow">Our story</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-mob-ink sm:text-4xl">Started by riders stuck in traffic</h2>
        <p class="mt-5 leading-relaxed text-mob-ink-soft">
            Mobloop began in 2021 when a group of daily commuters got tired of watching hours disappear in gridlock.
            We started with a handful of riders in one district, matching them with neighbors who needed a fast way
            to get somewhere — or get something delivered.
        </p>
        <p class="mt-4 leading-relaxed text-mob-ink-soft">
            Today, Mobloop has grown into a citywide network of verified riders, moving people and parcels through
            routes that cars simply can't take. We're still building the same way we started: one good ride at a time.
        </p>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="mob-card">
            <p class="font-display text-3xl font-bold text-mob-green-600">2021</p>
            <p class="mt-1 text-sm text-mob-ink-soft">Founded in Quezon City with 12 riders</p>
        </div>
        <div class="mob-card mt-8">
            <p class="font-display text-3xl font-bold text-mob-yellow-600">15+</p>
            <p class="mt-1 text-sm text-mob-ink-soft">Cities covered nationwide</p>
        </div>
        <div class="mob-card">
            <p class="font-display text-3xl font-bold text-mob-green-600">80k+</p>
            <p class="mt-1 text-sm text-mob-ink-soft">Verified riders onboard</p>
        </div>
        <div class="mob-card mt-8">
            <p class="font-display text-3xl font-bold text-mob-yellow-600">2M+</p>
            <p class="mt-1 text-sm text-mob-ink-soft">Rides and deliveries completed</p>
        </div>
    </div>
</section>

<div class="route-divider"><span></span></div>

{{-- ============ MISSION & VISION ============ --}}
<section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-xl2 bg-mob-ink p-10 text-white shadow-card">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-mob-yellow">
                <svg class="h-6 w-6 text-mob-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 6v6c0 5 3.5 8.5 8 10 4.5-1.5 8-5 8-10V6l-8-4Z"/></svg>
            </div>
            <h3 class="mt-6 font-display text-2xl font-bold">Our Mission</h3>
            <p class="mt-3 leading-relaxed text-white/70">
                To give every rider and every sender their time back, by making motorcycle transport the fastest,
                safest, and most dependable way to move through the city.
            </p>
        </div>
        <div class="rounded-xl2 border border-mob-line bg-white p-10 shadow-soft">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-mob-green-100">
                <svg class="h-6 w-6 text-mob-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/></svg>
            </div>
            <h3 class="mt-6 font-display text-2xl font-bold text-mob-ink">Our Vision</h3>
            <p class="mt-3 leading-relaxed text-mob-ink-soft">
                A future where no one in the city loses hours to traffic — where a ride, a package, or a meal is
                always just minutes away, delivered by a rider you can trust.
            </p>
        </div>
    </div>
</section>

{{-- ============ CORE VALUES ============ --}}
<section class="bg-mob-yellow-50/50 px-6 py-20 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div class="text-center">
            <span class="eyebrow">What drives us</span>
            <h2 class="mt-5 font-display text-3xl font-bold text-mob-ink sm:text-4xl">Our core values</h2>
        </div>

        <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $values = [
                    ['title' => 'Safety First', 'desc' => 'Every rider is vetted, trained, and insured before their first trip.', 'path' => 'M12 2 4 6v6c0 5 3.5 8.5 8 10 4.5-1.5 8-5 8-10V6l-8-4Zm-1.5 11L8 10.5l1.4-1.4 1.1 1.1 3.1-3.1L15 8.5 10.5 13Z'],
                    ['title' => 'Speed with Care', 'desc' => 'We move fast, but never at the cost of a safe, comfortable ride.', 'path' => 'M13 2 3 14h7l-1 8 10-12h-7l1-8Z'],
                    ['title' => 'Transparency', 'desc' => 'Upfront pricing and real-time tracking — no surprises, ever.', 'path' => 'M12 2 4 6v6c0 5 3.5 8.5 8 10 4.5-1.5 8-5 8-10V6l-8-4Zm0 5v6m0 3h.01'],
                    ['title' => 'Community', 'desc' => 'We grow by putting riders and customers first, in that order.', 'path' => 'M17 20v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2m18 0v-2a4 4 0 0 0-3-3.87M15 3.13a4 4 0 0 1 0 7.75M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z'],
                ];
            @endphp
            @foreach ($values as $v)
                <div class="mob-card text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-mob-green-100">
                        <svg class="h-7 w-7 text-mob-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $v['path'] }}"/></svg>
                    </div>
                    <h3 class="mt-5 font-display text-lg font-semibold text-mob-ink">{{ $v['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-mob-ink-soft">{{ $v['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TEAM ============ --}}
<section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="text-center">
        <span class="eyebrow">The people behind Mobloop</span>
        <h2 class="mt-5 font-display text-3xl font-bold text-mob-ink sm:text-4xl">Meet the team</h2>
    </div>

    <div class="mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $team = [
                ['name' => 'Renz Cabahug', 'role' => 'Co-Founder & CEO', 'seed' => 'renz'],
                ['name' => 'Mika Dizon', 'role' => 'Co-Founder & COO', 'seed' => 'mika'],
                ['name' => 'Julian Reyes', 'role' => 'Head of Engineering', 'seed' => 'julian'],
                ['name' => 'Anna Villareal', 'role' => 'Head of Rider Operations', 'seed' => 'anna'],
            ];
        @endphp
        @foreach ($team as $member)
            <div class="mob-card text-center">
                <img src="https://api.dicebear.com/7.x/notionists/svg?seed={{ $member['seed'] }}&backgroundColor=FFF1C2"
                     alt="Portrait of {{ $member['name'] }}"
                     class="mx-auto h-24 w-24 rounded-full border-4 border-mob-yellow-100 object-cover">
                <h3 class="mt-5 font-display text-lg font-semibold text-mob-ink">{{ $member['name'] }}</h3>
                <p class="mt-1 text-sm text-mob-green-600">{{ $member['role'] }}</p>
            </div>
        @endforeach
    </div>
</section>

@endsection