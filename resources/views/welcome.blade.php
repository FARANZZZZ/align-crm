<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Align CRM — Sales pipeline, simplified</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up {
            opacity: 0;
            animation: fadeUp 0.7s ease-out forwards;
        }
        .fade-up-1 { animation-delay: 0.05s; }
        .fade-up-2 { animation-delay: 0.15s; }
        .fade-up-3 { animation-delay: 0.25s; }
        .fade-up-4 { animation-delay: 0.35s; }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="font-body bg-white text-brand-navy antialiased">

    <!-- Header (sticky, navy) -->
    <header class="sticky top-0 z-50 bg-brand-navy border-b border-white/10">
        <div class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
            <x-logo variant="dark" class="h-11 w-auto" />
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium bg-brand-teal text-white px-4 py-2.5 rounded-lg hover:bg-sky-400 transition">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-white/80 px-3 py-2.5 hover:text-brand-teal transition">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="text-sm font-medium bg-brand-teal text-white px-4 py-2.5 rounded-lg hover:bg-sky-400 transition">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="max-w-6xl mx-auto px-6 pt-20 pb-16 text-center">
        <p class="fade-up fade-up-1 font-brand text-brand-teal text-sm font-semibold tracking-widest uppercase mb-4">
            Built for sales teams
        </p>
        <h1 class="fade-up fade-up-2 font-brand font-extrabold text-4xl md:text-6xl leading-tight max-w-3xl mx-auto">
            Every lead, deal, and follow-up — <span class="text-brand-teal">aligned</span> in one place.
        </h1>
        <p class="fade-up fade-up-3 text-slate text-lg mt-6 max-w-xl mx-auto">
            Align CRM tracks your pipeline from first contact to closed deal, so nothing slips through the cracks.
        </p>
        <div class="fade-up fade-up-4 flex items-center justify-center gap-4 mt-8">
            @auth
                <a href="{{ route('dashboard') }}" class="bg-brand-navy text-white px-6 py-3 rounded-lg font-medium hover:bg-brand-teal transition hover:-translate-y-0.5 duration-200">
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('register') }}" class="bg-brand-navy text-white px-6 py-3 rounded-lg font-medium hover:bg-brand-teal transition hover:-translate-y-0.5 duration-200">
                    Create free account
                </a>
                <a href="{{ route('login') }}" class="border border-gray-200 text-brand-navy px-6 py-3 rounded-lg font-medium hover:border-brand-teal transition hover:-translate-y-0.5 duration-200">
                    Log in
                </a>
            @endauth
        </div>
    </section>

    <!-- Feature grid -->
    <section class="max-w-6xl mx-auto px-6 pb-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $features = [
                    ['title' => 'Leads', 'desc' => 'Capture and qualify new prospects before they go cold.'],
                    ['title' => 'Customers', 'desc' => 'Keep every account\'s history in one clean record.'],
                    ['title' => 'Deals', 'desc' => 'Track pipeline value stage by stage, visually.'],
                    ['title' => 'Tasks', 'desc' => 'Never miss a follow-up with built-in reminders.'],
                    ['title' => 'Notes', 'desc' => 'Log context right where the conversation happened.'],
                    ['title' => 'Dashboard', 'desc' => 'See pipeline health and priorities at a glance.'],
                ];
            @endphp

            @foreach ($features as $i => $feature)
                <div class="reveal border border-gray-100 rounded-xl p-6 transition hover:border-brand-teal/40 hover:-translate-y-1 hover:shadow-md duration-200"
                     style="transition-delay: {{ $i * 60 }}ms">
                    <div class="w-2 h-2 rounded-full bg-brand-teal mb-4"></div>
                    <h3 class="font-brand font-semibold text-lg mb-1">{{ $feature['title'] }}</h3>
                    <p class="text-slate text-sm">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Footer (navy, matching header) -->
    <footer class="bg-brand-navy border-t border-white/10 py-6">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-between">
            <x-logo variant="dark" class="h-8 w-auto opacity-90" />
            <p class="text-xs text-white/50">&copy; {{ date('Y') }} Align CRM. All rights reserved.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const revealEls = document.querySelectorAll('.reveal');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            revealEls.forEach(el => observer.observe(el));
        });
    </script>

</body>
</html>
