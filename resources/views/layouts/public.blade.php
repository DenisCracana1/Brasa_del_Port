<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('restaurant.name'))</title>

    {{-- CSS i JS de Breeze (Tailwind). Recorda: npm run build --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 antialiased min-h-screen flex flex-col">

    <header class="bg-white border-b border-stone-200">
        <nav class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-amber-800">
                {{ config('restaurant.name') }}
            </a>

            <div class="flex flex-wrap items-center gap-5 text-sm">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'font-semibold text-amber-800' : 'hover:text-amber-800' }}">Inici</a>
                <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'font-semibold text-amber-800' : 'hover:text-amber-800' }}">Carta</a>
                <a href="{{ route('reservations.create') }}" class="{{ request()->routeIs('reservations.create') ? 'font-semibold text-amber-800' : 'hover:text-amber-800' }}">Reserves</a>

                @auth
                    {{-- Usuari autenticat: enllaç segons el rol --}}
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-amber-800">Administració</a>
                    @else
                        <a href="{{ route('reservations.mine') }}" class="{{ request()->routeIs('reservations.mine') ? 'font-semibold text-amber-800' : 'hover:text-amber-800' }}">Les meves reserves</a>
                        <a href="{{ route('profile.edit') }}" class="hover:text-amber-800">El meu perfil</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-amber-800">Tancar sessió</button>
                    </form>
                @else
                    {{-- Visitant --}}
                    <a href="{{ route('login') }}" class="hover:text-amber-800">Iniciar sessió</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-amber-700 px-3 py-1.5 text-white hover:bg-amber-800">Registrar-se</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-10">
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="max-w-5xl mx-auto px-4 py-6 text-sm text-stone-500">
            <p>{{ config('restaurant.name') }} · {{ config('restaurant.address') }}, {{ config('restaurant.city') }} · Tel. {{ config('restaurant.phone') }}</p>
            <p class="mt-1">Restaurant fictici · Projecte final de 2n DAW</p>
        </div>
    </footer>

</body>
</html>
