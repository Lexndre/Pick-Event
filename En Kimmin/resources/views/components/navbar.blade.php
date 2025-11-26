<header class="bg-[#19470E] backdrop-blur-sm sticky top-0 z-50 shadow-lg border-b border-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            {{-- 1. Logo de l'événement (Vert) --}}
            <div class="flex-shrink-0">
                <a href="/" class="text-3xl font-extrabold tracking-widest text-green-400 uppercase">
                    En Kinmin
                </a>
            </div>

            {{-- 2. Liens de navigation (Vert au survol) --}}
            <nav class="hidden md:flex space-x-8">
                <a href="/" class="text-white hover:text-green-400 text-lg font-medium transition duration-150">
                    Accueil
                </a>
                <a href="/programme" class="text-white hover:text-green-400 text-lg font-medium transition duration-150">
                    Programme
                </a>
                <a href="/artistes" class="text-white hover:text-green-400 text-lg font-medium transition duration-150">
                    Artistes
                </a>
                <a href="/infos" class="text-white hover:text-green-400 text-lg font-medium transition duration-150">
                    Infos Pratiques
                </a>
            </nav>

            {{-- 3. CTA Billetterie (Rouge Vif) --}}
            <div class="flex items-center space-x-4">
                <a href="/billetterie" class="px-5 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-full transition duration-300 transform hover:scale-105 hidden sm:inline-block">
                    Billetterie
                </a>

                {{-- Bouton Hamburger --}}
                <button type="button" class="md:hidden text-white hover:text-green-400 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-green-500" aria-controls="mobile-menu" aria-expanded="false">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Menu Mobile (Masqué par défaut) --}}
    <div class="md:hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-black/90">
            <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-gray-700 hover:text-green-400">Accueil</a>
            <a href="/programme" class="block px-3 py-2 rounded-md text-base font-medium text-white hover:bg-gray-700 hover:text-green-400">Programme</a>
            <a href="/billetterie" class="block px-3 py-2 rounded-md text-base font-medium text-center bg-red-600 hover:bg-red-700 text-white mt-2">Billetterie</a>
        </div>
    </div>
</header>
