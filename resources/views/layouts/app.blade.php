<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mobloop — Fast, Safe, Reliable Motorcycle Rides & Delivery')</title>
    <meta name="description" content="@yield('description', 'Mobloop connects riders and senders across the city with fast, safe, and reliable motorcycle rides and deliveries.')">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind (compiled via Vite) --}}
    <script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          'mob-ink': '#14171A',
          'mob-ink-soft': '#5B6168',
          'mob-paper': '#FAFAF7',
          'mob-line': '#E7E7E2',
          'mob-yellow': '#FFC629',
          'mob-yellow-50': '#FFFBEB',
          'mob-yellow-100': '#FFF1C2',
          'mob-yellow-600': '#CC9500',
          'mob-green-100': '#DCF5E6',
          'mob-green-400': '#4ADE80',
          'mob-green-500': '#22B573',
          'mob-green-600': '#0F9D58',
          'mob-green-700': '#0B7A45',
        },
        fontFamily: {
          display: ['Poppins', 'sans-serif'],
          sans: ['Inter', 'sans-serif'],
        },
        borderRadius: { xl2: '1.25rem' },
        boxShadow: {
          soft: '0 2px 12px rgba(20,23,26,0.06)',
          card: '0 8px 24px rgba(20,23,26,0.08)',
          lift: '0 16px 40px rgba(20,23,26,0.12)',
        },
        backgroundImage: {
          'mob-gradient-soft': 'linear-gradient(135deg, #FFFBEB 0%, #FAFAF7 60%)',
        },
      },
    },
  }
</script>

    {{-- Alpine.js — powers the mobile menu and small UI interactions declaratively --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="flex min-h-screen flex-col bg-mob-paper text-mob-ink">

    <x-navbar />

    <main class="flex-1">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>