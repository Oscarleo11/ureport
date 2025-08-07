<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bienvenue sur UReporting</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        @media (max-width: 640px) {
            .responsive-img {
                width: 90%;
                height: auto;
            }
            .responsive-padding {
                padding: 1.5rem;
            }
            .responsive-text {
                font-size: 0.875rem;
            }
            .responsive-flex {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
</head>

<body class="bg-[#FDFDFC] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
    <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6 responsive-padding">
        <nav class="flex items-center justify-between responsive-flex">
            <div class="flex items-center gap-2">
                <img src="{{ asset('favicon.png') }}" alt="Logo" class="h-4 w-4 rounded">
                <span class="font-semibold text-lg responsive-text">UREPORTING</span>
            </div>
            <div class="responsive-flex">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal responsive-text">
                            Accéder au tableau de bord
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal responsive-text">
                            Se connecter
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] rounded-sm text-sm leading-normal responsive-text">
                                S'inscrire
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <main class="w-full lg:max-w-4xl max-w-[335px] text-center mt-6 lg:mt-10 responsive-padding">
        <img src="{{ asset('welcome1.avif') }}" alt="Illustration" class="mx-auto mb-6 lg:mb-8 responsive-img" style="max-width:320px;">
    </main>

    <footer class="mt-8 lg:mt-12 text-xs text-[#706f6c] responsive-text">
        &copy; {{ date('Y') }} UReporting. Tous droits réservés.
    </footer>
</body>

</html>