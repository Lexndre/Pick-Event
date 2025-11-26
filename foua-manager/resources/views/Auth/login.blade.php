<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Votre Plateforme</title>

    {{-- Utilisation de Vite pour charger les assets --}}
    @vite('resources/css/app.css')

    {{-- Google Fonts pour une typographie élégante --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">

{{-- Conteneur principal pour centrer le contenu --}}
<div class="flex min-h-screen flex-col items-center justify-center px-4 sm:px-6 lg:px-8">

    <div class="w-full max-w-md space-y-8">

        {{-- Logo et Titre --}}
        <div class="text-center">
            <a href="/" class="text-3xl font-bold text-blue-600">LogoSite</a>
            <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
                Connectez-vous à votre compte
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Ou
                <a href="{{ route('auth.showRegister') }}" class="font-medium text-blue-600 hover:text-blue-500">
                    commencez votre apprentissage
                </a>
            </p>
        </div>

        {{-- Carte du formulaire --}}
        <div class="bg-white py-8 px-4 shadow-xl rounded-lg sm:px-10">

            {{-- Affichage des erreurs de validation --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                    <p>{{ $errors->first() }}</p>
                </div>
            @endif

            <form class="space-y-6" action="{{ route('auth.loginProcess') }}" method="POST">
                @csrf {{-- Protection CSRF --}}

                {{-- Champ Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Adresse e-mail</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                               class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                    </div>
                </div>

                {{-- Champ Mot de passe --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-2 placeholder-gray-400 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                    </div>
                </div>

                {{-- Options supplémentaires --}}
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox"
                               class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="remember-me" class="ml-2 block text-sm text-gray-900">Se souvenir de moi</label>
                    </div>

                    <div class="text-sm">
                        <a href="" class="font-medium text-blue-600 hover:text-blue-500">
                            Mot de passe oublié ?
                        </a>
                    </div>
                </div>

                {{-- Bouton de soumission --}}
                <div>
                    <button type="submit"
                            class="flex w-full justify-center rounded-md border border-transparent bg-blue-600 py-3 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Se connecter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
