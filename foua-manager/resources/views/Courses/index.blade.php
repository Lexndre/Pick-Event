<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nos Cours - Votre Plateforme</title>

    {{-- Utilisation de Vite pour charger les assets (standard dans Laravel) --}}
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
<body class="bg-gray-50">

{{-- Barre de Navigation --}}
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-bold text-blue-600">LogoSite</a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="" class="bg-blue-100 text-blue-700 px-3 py-2 rounded-md text-sm font-medium">Nos Cours</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">À Propos</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
                </div>
            </div>
            <div>
                <a href="{{ route('auth.showLogin') }}" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Se Connecter</a>
                <a href="{{ route('auth.showRegister') }}" class="ml-2 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">S'inscrire</a>
            </div>
        </div>
    </div>
</nav>

{{-- Contenu Principal de la Page --}}
<main>
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">

        {{-- En-tête de la section --}}
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                Explorez nos cours
            </h2>
            <p class="mt-4 text-lg text-gray-600">
                Trouvez la formation parfaite pour atteindre vos objectifs.
            </p>
        </div>

        {{-- Filtres (exemple simple) --}}
        <div class="mt-10 flex justify-center space-x-2 sm:space-x-4">
            <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm font-medium">Tous</a>
            <a href="#" class="bg-white text-gray-700 hover:bg-gray-200 px-4 py-2 rounded-full text-sm font-medium">Développement</a>
            <a href="#" class="bg-white text-gray-700 hover:bg-gray-200 px-4 py-2 rounded-full text-sm font-medium">Design</a>
            <a href="#" class="bg-white text-gray-700 hover:bg-gray-200 px-4 py-2 rounded-full text-sm font-medium">Marketing</a>
        </div>

        {{-- Grille des cours --}}
        <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Boucle sur les cours --}}
            {{-- La variable $courses doit être passée depuis votre contrôleur --}}
            @foreach($courses as $course)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                    {{-- Image du cours --}}
                    <img class="h-48 w-full object-cover" src="{{ $course->thumbnail }}" alt="Image du cours {{ $course->title }}">

                    <div class="p-6 flex flex-col flex-grow">
                        {{-- Titre et description --}}
                        <h3 class="text-xl font-semibold text-gray-900">{{ $course->title }}</h3>
                        <p class="mt-2 text-gray-600 text-sm flex-grow">
                            {{ Str::limit($course->description, 120) }}
                        </p>

                        {{-- Auteur et Prix --}}
                        <div class="mt-4 flex items-center justify-between">
                            <p class="font-bold text-gray-900">{{ $course->filiere->title }}</p>
                            <p class="text-xl font-bold text-blue-600">{{ $course->price }}</p>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="p-6 bg-gray-50 grid grid-cols-2 gap-4">
                        <a href="{{ route('courses.show', ['slug' => $course->slug]) }}"
                           class="w-full text-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-100 transition-colors">
                            Voir plus
                        </a>
                        <form action="" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full text-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                                Ajouter au panier
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <br>
        {{ $courses->links() }}
    </div>

</main>
{{-- Pied de page (Footer) --}}
<footer class="bg-gray-800 text-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <p>&copy; {{ date('Y') }} Votre Nom de Site. Tous droits réservés.</p>
        </div>
    </div>
</footer>

</body>
</html>
