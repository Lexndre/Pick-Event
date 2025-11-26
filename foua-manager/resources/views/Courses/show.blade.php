<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $course->title }} - {{ config('app.name') }}</title>

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-white">

{{-- Barre de Navigation --}}
<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex-shrink-0"><a href="/" class="text-2xl font-bold text-blue-600">LogoSite</a></div>
            <div class="hidden md:block"><div class="ml-10 flex items-baseline space-x-4"><a href="{{ route('courses.index') }}" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Nos Cours</a><a href="#" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">À Propos</a><a href="#" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a></div></div>
            <div><a href="{{ route('auth.showLogin') }}" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Se Connecter</a><a href="{{ route('auth.showRegister') }}" class="ml-2 bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">S'inscrire</a></div>
        </div>
    </div>
</nav>

<main class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-3 lg:gap-8">

            {{-- Colonne de Gauche : Contenu du cours --}}
            <div class="lg:col-span-2">
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">{{ $course->title }}</h1>
                <p class="mt-4 text-xl text-gray-600">{{ $course->description }}</p>

                <div class="mt-4 flex items-center space-x-4 text-sm text-gray-500">
                    <span>Filiere : <a href="#" class="font-medium text-blue-600">{{ $course->filiere->title }}</a></span>
                    <span>Dernière mise à jour : {{ $course->updated_at->format('m/Y') }}</span>
                </div>

                {{-- Section "Programme du cours" (version statique) --}}
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-900">Programme du cours</h2>
                    <div class="mt-4 space-y-6">
                        {{--@foreach($course->sections as $section)
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 p-4 bg-gray-100 rounded-t-lg border">{{ $section->title }}</h3>
                                <ul class="space-y-2 border border-t-0 rounded-b-lg p-4">
                                    @foreach($section->lessons as $lesson)
                                        <li class="flex items-center text-gray-700">
                                            <svg class="w-4 h-4 mr-3 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"></path></svg>
                                            <span>{{ $lesson->title }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach--}}
                    </div>
                </div>
            </div>

            {{-- Colonne de Droite : Carte d'achat --}}
            <div class="mt-8 lg:mt-0">
                <div class="sticky top-24">
                    <div class="bg-white rounded-lg shadow-xl overflow-hidden">
                        <img src="{{ $course->thumbnail }}" alt="Image du cours" class="w-full object-cover">
                        <div class="p-6">
                            <p class="text-3xl font-bold text-gray-900">{{ $course->price }}</p>

                            <form action="" method="POST" class="mt-6">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition-colors">
                                    Ajouter au panier
                                </button>
                            </form>

                            <div class="mt-6 text-sm text-gray-600 space-y-3">
                                <p class="font-bold">Ce cours inclut :</p>
                                <p class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Accès à vie sur tous les appareils</p>
                                <p class="flex items-center"><svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Certificat de complétion</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

{{-- Pied de page (Footer) --}}
<footer class="bg-gray-800 text-white mt-12">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8"><div class="text-center"><p>&copy; {{ date('Y') }} Votre Nom de Site. Tous droits réservés.</p></div></div>
</footer>

</body>
</html>
