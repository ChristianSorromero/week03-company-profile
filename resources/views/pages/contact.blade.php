@extends('layouts.app')

@section('title', 'Contact Mobloop — Get in Touch')

@section('content')

{{-- ============ PAGE HEADER ============ --}}
<section class="bg-mob-gradient-soft px-6 py-16 text-center lg:px-8 lg:py-20">
    <span class="eyebrow">We'd love to hear from you</span>
    <h1 class="mx-auto mt-5 max-w-2xl font-display text-4xl font-bold text-mob-ink sm:text-5xl">
        Let's get you moving
    </h1>
    <p class="mx-auto mt-5 max-w-xl text-lg text-mob-ink-soft">
        Questions about a ride, a delivery, or partnering with Mobloop? Send us a message and our team will reply within one business day.
    </p>
</section>

{{-- ============ FORM + INFO ============ --}}
<section class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="grid grid-cols-1 gap-12 lg:grid-cols-5">

        {{-- Contact form (UI only) --}}
        <div class="lg:col-span-3">
            <div class="rounded-xl2 border border-mob-line bg-white p-8 shadow-soft sm:p-10">
                <h2 class="font-display text-2xl font-bold text-mob-ink">Send us a message</h2>
                <p class="mt-2 text-sm text-mob-ink-soft">Fill out the form and we'll get back to you shortly.</p>

                <form action="#" method="POST" class="mt-8 space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-mob-ink">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" required
                               class="w-full rounded-xl border border-mob-line bg-mob-paper px-4 py-3 text-sm text-mob-ink
                                      placeholder:text-mob-ink-soft/60 transition-colors duration-200
                                      focus:border-mob-green-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-mob-green-100">
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-mob-ink">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="juan@email.com" required
                               class="w-full rounded-xl border border-mob-line bg-mob-paper px-4 py-3 text-sm text-mob-ink
                                      placeholder:text-mob-ink-soft/60 transition-colors duration-200
                                      focus:border-mob-green-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-mob-green-100">
                    </div>

                    <div>
                        <label for="subject" class="mb-2 block text-sm font-semibold text-mob-ink">Subject</label>
                        <select id="subject" name="subject"
                                class="w-full rounded-xl border border-mob-line bg-mob-paper px-4 py-3 text-sm text-mob-ink
                                       transition-colors duration-200
                                       focus:border-mob-green-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-mob-green-100">
                            <option>General Inquiry</option>
                            <option>Ride Support</option>
                            <option>Delivery / Parcel</option>
                            <option>Business Logistics Partnership</option>
                            <option>Rider Application</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="mb-2 block text-sm font-semibold text-mob-ink">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us how we can help..." required
                                  class="w-full resize-none rounded-xl border border-mob-line bg-mob-paper px-4 py-3 text-sm text-mob-ink
                                         placeholder:text-mob-ink-soft/60 transition-colors duration-200
                                         focus:border-mob-green-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-mob-green-100"></textarea>
                    </div>

                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        Send Message
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z"/></svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Company info --}}
        <div class="lg:col-span-2">
            <div class="space-y-4">
                <div class="mob-card">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-mob-green-100">
                            <svg class="h-5 w-5 text-mob-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-mob-ink">Head Office</h3>
                            <p class="mt-1 text-sm leading-relaxed text-mob-ink-soft">8F Loop Tower, 123 Sampaguita Ave, Makati City, Philippines 1200</p>
                        </div>
                    </div>
                </div>

                <div class="mob-card">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-mob-yellow-100">
                            <svg class="h-5 w-5 text-mob-yellow-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .8 2.9a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.4a2 2 0 0 1 2.1-.4c.9.4 1.9.7 2.9.8a2 2 0 0 1 1.7 2Z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-mob-ink">Phone</h3>
                            <p class="mt-1 text-sm text-mob-ink-soft">
                                <span class="mt-1 text-sm text-mob-ink-soft cursor-pointer hover:text-mob-green-600">(02) 8123-4567</span>
                                <br>Mon–Sun, 7:00 AM – 11:00 PM
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mob-card">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-mob-green-100">
                            <svg class="h-5 w-5 text-mob-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-mob-ink">Email</h3>
                            <p class="mt-1 text-sm text-mob-ink-soft">
                                <span class="cursor-pointer hover:text-mob-green-600">hello@mobloop.ph</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Social links --}}
                <div class="mob-card">
                    <h3 class="font-display font-semibold text-mob-ink">Follow Mobloop</h3>
                    <div class="mt-4 flex gap-3">
                        @php
                            $socials = [
                                ['label' => 'Facebook', 'href' => 'https://facebook.com/mobloop', 'path' => 'M13.5 9H15V6h-1.5C11.6 6 10.5 7.1 10.5 8.5V10H9v3h1.5v5h3v-5H15l.5-3h-2V8.7c0-.4.3-.7.7-.7Z'],
                                ['label' => 'Instagram', 'href' => 'https://instagram.com/mobloop', 'path' => 'M12 8.2a3.8 3.8 0 1 0 0 7.6 3.8 3.8 0 0 0 0-7.6ZM17.5 6.8a.9.9 0 1 1 0 1.8.9.9 0 0 1 0-1.8Z'],
                                ['label' => 'TikTok', 'href' => 'https://tiktok.com/@mobloop', 'path' => 'M15 5c.3 1.7 1.4 2.9 3 3.2v2.1c-1.1 0-2.1-.3-3-1v5.3a4.4 4.4 0 1 1-4.4-4.4c.2 0 .5 0 .7.1v2.2a2.2 2.2 0 1 0 1.6 2.1V5H15Z'],
                            ];
                        @endphp
                        @foreach ($socials as $s)
                            <button type="button" aria-label="{{ $s['label'] }}"
                               class="flex h-10 w-10 items-center justify-center rounded-full bg-mob-paper text-mob-ink transition-colors duration-200 hover:bg-mob-green-500 hover:text-white">
                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="currentColor"><path d="{{ $s['path'] }}"/></svg>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ MAP ============ --}}
<section class="mx-auto max-w-7xl px-6 pb-20 lg:px-8">
    <div class="overflow-hidden rounded-xl2 border border-mob-line shadow-soft">
        <iframe
            title="Mobloop Head Office Location"
            src="https://www.google.com/maps?q=Makati+City,+Philippines&output=embed"
            class="h-96 w-full"
            style="border:0;"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

@endsection