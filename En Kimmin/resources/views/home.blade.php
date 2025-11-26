@extends('layouts.app')

@section('title', 'Accueil - En Kimmin : Le Night Show du 24 Décembre')

@section('content')
    <div class=" text-white overflow-hidden">

        {{-- Section Héro (Adaptation du design moderne) --}}
        <section class="relative pt-24 pb-20 md:pt-32 md:pb-28 text-center px-4 sm:px-6 lg:px-8">
            {{-- Effets de fond subtils (Verts et Rouges) --}}
            <div class="absolute top-1/4 left-10 w-16 h-16 bg-green-400 rounded-full mix-blend-multiply filter blur-xl opacity-50 animate-blob"></div>
            <div class="absolute top-1/2 right-20 w-20 h-20 bg-red-400 rounded-full mix-blend-multiply filter blur-xl opacity-50 animate-blob animation-delay-2000"></div>

            {{-- Tag de l'édition --}}
            <p class="text-lg font-bold tracking-wider uppercase mb-3 relative z-10 text-green-400">
                ⭐ 1ère Édition - PICK EVENT
            </p>

            <h1 class="text-5xl md:text-7xl font-extrabold leading-tight tracking-tight mb-4 max-w-4xl mx-auto relative z-10">
                Vivez l'expérience <span class="text-red-500">En Kinmin</span>
            </h1>

            {{-- Date, Lieu et Heures --}}
            <p class="text-2xl md:text-3xl text-yellow-400 font-semibold mb-2 relative z-10">
                24 Décembre 2025
            </p>
            <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto relative z-10">
                Cocody Angré | De 19h à l'aube
            </p>

            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6 relative z-10">
                {{-- CTA Billetterie (Rouge Vif pour l'urgence) --}}
                <a href="#billetterie" class="inline-block px-8 py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-lg rounded-xl transition duration-300 transform hover:-translate-y-1 shadow-2xl shadow-red-500/50">
                    <span class="text-sm block leading-none">Homme : 5.000 FCFA</span>
                    <span class="text-2xl block leading-none">Femme : GRATUIT !</span>
                </a>
                <a href="/programme" class="inline-block px-8 py-3 bg-gray-800 border-2 border-gray-700 text-white hover:bg-gray-700 font-bold rounded-xl transition duration-300 transform hover:-translate-y-1 shadow-md">
                    Voir les activités du Night Show
                </a>
            </div>
        </section>

        {{-- Section des Chiffres Clés (Activités / Ambiance) --}}
        <section class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">

                {{-- Carte 1: Ambiance DJ --}}
                <div class="bg-gray-800 rounded-xl shadow-xl p-8 flex flex-col items-center justify-center transform hover:scale-105 transition duration-300 border-b-4 border-red-500">
                    <p class="text-5xl font-extrabold text-red-500 mb-2">🎧</p>
                    <p class="text-xl font-semibold text-white mt-3">Ambiance DJ</p>
                    <p class="text-sm text-gray-400 mt-1">Le meilleur du son pour danser jusqu'à l'aube.</p>
                </div>

                {{-- Carte 2: Piscine party --}}
                <div class="bg-gray-800 rounded-xl shadow-xl p-8 flex flex-col items-center justify-center transform hover:scale-105 transition duration-300 border-b-4 border-green-500">
                    <p class="text-5xl font-extrabold text-green-400 mb-2">🏊</p>
                    <p class="text-xl font-semibold text-white mt-3">Piscine Party</p>
                    <p class="text-sm text-gray-400 mt-1">Rafraîchissement et fun garantis.</p>
                </div>

                {{-- Carte 3: Cocktail d'entrée --}}
                <div class="bg-gray-800 rounded-xl shadow-xl p-8 flex flex-col items-center justify-center transform hover:scale-105 transition duration-300 border-b-4 border-yellow-500">
                    <p class="text-5xl font-extrabold text-yellow-400 mb-2">🍸</p>
                    <p class="text-xl font-semibold text-white mt-3">Cocktail d'Entrée</p>
                    <p class="text-sm text-gray-400 mt-1">Accueilli(e) avec une boisson festive.</p>
                </div>

                {{-- Carte 4: Projection De Match --}}
                <div class="bg-gray-800 rounded-xl shadow-xl p-8 flex flex-col items-center justify-center transform hover:scale-105 transition duration-300 border-b-4 border-indigo-500">
                    <p class="text-5xl font-extrabold text-indigo-400 mb-2">⚽</p>
                    <p class="text-xl font-semibold text-white mt-3">Projection De Match</p>
                    <p class="text-sm text-gray-400 mt-1">Ne manquez rien de l'actualité sportive.</p>
                </div>

            </div>
        </section>

        {{-- Section Contenu Principal / Aperçu --}}
        <section class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                {{-- Bloc Image Gauche --}}
                <div class="relative group rounded-3xl overflow-hidden shadow-xl">

                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="absolute bottom-6 left-6 text-white text-3xl font-bold opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        La fièvre de la nuit
                    </div>
                </div>

                {{-- Bloc Texte Droite --}}
                <div class="lg:pl-8">
                    <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-6 text-white">
                        Préparez-vous à une <span class="text-green-400">nuit complète</span> d'évasion
                    </h2>
                    <p class="text-lg text-gray-300 mb-6">
                        Le 24 décembre, Cocody Angré se transforme. Nous avons réuni tous les éléments pour une soirée mémorable : de la musique non-stop, des activités ludiques et une atmosphère festive inégalée.
                    </p>
                    <ul class="space-y-4 text-lg text-gray-300">
                        <li class="flex items-center">
                            <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Musique assurée par un DJ de renom.
                        </li>
                        <li class="flex items-center">
                            <svg class="w-6 h-6 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Sécurité et ambiance garanties par PICK EVENT.
                        </li>
                    </ul>
                    <a href="/infos" class="mt-8 inline-block text-red-500 hover:text-red-400 font-semibold text-lg">
                        Plus d'infos pratiques &rarr;
                    </a>
                </div>
            </div>
        </section>

    </div>

    {{-- Styles nécessaires pour les animations de bulles --}}
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite cubic-bezier(0.6, 0.01, 0.3, 0.9);
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
    </style>
@endsection
