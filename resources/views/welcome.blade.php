<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Institutional Voting System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-100 text-gray-800 flex flex-col min-h-screen justify-between">
        
        <header class="w-full bg-white shadow-sm py-4 px-6 flex justify-between items-center">
            <div class="text-blue-600 font-bold text-xl">Automated Institutional Election Portal</div>
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200 transition mr-2">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700 transition">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </header>

        <main class="flex-grow flex items-center justify-center px-4">
            <div class="max-w-xl w-full bg-white p-8 rounded-xl shadow-md text-center border border-gray-200">
                <div class="mb-6">
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">Secure Portal</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mt-2">Automated Institutional Election Portal</h1>
                <p class="text-gray-600 text-sm mb-8 leading-relaxed">
                    Welcome to the official institutional voting portal. Please log in using your credentials to participate in active elections and cast your secure ballot.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('login') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow transition">
                        Access Portal
                    </a>
                </div>
            </div>
        </main>

       <p class="text-sm text-gray-500">© 2026 Automated Institutional Election Portal. All rights reserved.</p>

    </body>
</html>