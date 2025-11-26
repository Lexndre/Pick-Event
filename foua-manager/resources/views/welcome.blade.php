<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') . " | Bienvenue" }}</title>

    {{-- Intégration de Tailwind CSS via le CDN pour un exemple simple --}}
    {{-- Pour un projet réel, utilisez la compilation via Vite --}}
    <script src="https://cdn.tailwindcss.com"></script>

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
<body class="bg-white text-gray-800">

{{-- 1. Barre de Navigation --}}
<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-bold text-blue-600">LogoSite</a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="{{ route('courses.index') }}" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Nos Cours</a>
                    <a href="#about" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">À Propos</a>
                    <a href="#contact" class="text-gray-600 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Contact</a>
                </div>
            </div>
            <div>
                <a href="{{ route('auth.showLogin') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">Se Connecter</a>
            </div>
        </div>
    </div>
</nav>

{{-- 2. Section Héros --}}
<main>
    <div class="bg-gray-50">
        <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                Montez en compétence. <span class="text-blue-600">Transformez votre carrière.</span>
            </h1>
            <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600">
                Des cours en ligne conçus par des experts pour vous aider à atteindre vos objectifs professionnels, à votre propre rythme.
            </p>
            <div class="mt-8">
                <a href="{{ route('courses.index') }}" class="inline-block bg-blue-600 text-white font-bold py-3 px-8 rounded-lg text-lg hover:bg-blue-700 transition-transform transform hover:scale-105">
                    Découvrir nos cours
                </a>
            </div>
        </div>
    </div>

    {{-- 3. Section Avantages Clés --}}
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Apprenez différemment</h2>
                <p class="mt-4 text-lg text-gray-600">Les outils pour votre succès.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
                <div class="p-6">
                    {{-- Icône (exemple avec SVG inline) --}}
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-xl font-semibold mb-2">Accès à vie</h3>
                    <p class="text-gray-600">Formez-vous sans contrainte de temps. Vos cours restent disponibles pour toujours.</p>
                </div>
                <div class="p-6">
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <h3 class="text-xl font-semibold mb-2">Projets concrets</h3>
                    <p class="text-gray-600">Appliquez vos connaissances avec des exercices pratiques et des projets réels.</p>
                </div>
                <div class="p-6">
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-9.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-9.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    <h3 class="text-xl font-semibold mb-2">Experts de l'industrie</h3>
                    <p class="text-gray-600">Nos cours sont créés et animés par des professionnels reconnus dans leur domaine.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Section Appel à l'action final --}}
    <section id="contact" class="bg-blue-600">
        <div class="max-w-4xl mx-auto text-center py-16 px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                Prêt à commencer ?
            </h2>
            <p class="mt-4 text-lg text-blue-100">
                Créez un compte et découvrez comment nos cours peuvent booster votre carrière dès aujourd'hui.
            </p>
            <a href="{{ route('auth.showRegister') }}" class="mt-8 w-full inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-blue-600 bg-white hover:bg-blue-50 sm:w-auto">
                S'inscrire gratuitement
            </a>
        </div>
    </section>
</main>

{{-- 5. Pied de page --}}
<footer class="bg-gray-800 text-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <p>&copy; {{ date('Y') }} Foua Manager. Tous droits réservés.</p>
        </div>
    </div>
</footer>

</body>
</html>
