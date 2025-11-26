<footer class="bg-black text-white mt-12 pt-10 pb-6 border-t border-gray-800">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 border-b border-gray-700 pb-10 mb-8">

            {{-- Colonne 1 : À Propos / Nom de l'événement --}}
            <div>
                <h3 class="text-2xl font-extrabold tracking-widest text-green-500 uppercase mb-4">
                    En Kinmin
                </h3>
                <p class="text-gray-400 text-sm">
                    La 1ère édition du Night Show de Cocody Angré. Venez faire la fête de 19h à l'aube le 24 décembre 2025.
                </p>
                <div class="mt-4">
                    <p class="text-gray-400 text-sm">
                        Cocody Angré, Abidjan
                    </p>
                </div>
            </div>

            {{-- Colonne 2 : Navigation Rapide --}}
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Navigation</h4>
                <ul class="space-y-2">
                    <li><a href="/" class="text-gray-400 hover:text-green-500 transition duration-150">Accueil</a></li>
                    <li><a href="/programme" class="text-gray-400 hover:text-green-500 transition duration-150">Programme</a></li>
                    <li><a href="/infos" class="text-gray-400 hover:text-green-500 transition duration-150">Infos Pratiques</a></li>
                </ul>
            </div>

            {{-- Colonne 3 : Aide & Contact --}}
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Contact</h4>
                <ul class="space-y-2">
                    <li class="text-gray-400">Infoline :</li>
                    <li><a href="tel:+2250748895454" class="text-gray-400 hover:text-green-500 transition duration-150">+225 07 48 89 54 54</a></li>
                    <li><a href="tel:+2250779325835" class="text-gray-400 hover:text-green-500 transition duration-150">+225 07 79 32 58 35</a></li>
                </ul>
            </div>

            {{-- Colonne 4 : Légal & Réseaux Sociaux --}}
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Suivez-nous</h4>
                <ul class="space-y-2 mb-6">
                    <li><a href="/mentions-legales" class="text-gray-400 hover:text-green-500 transition duration-150">Mentions Légales</a></li>
                </ul>

                {{-- Icônes de Réseaux Sociaux (SVG non inclus ici pour la concision) --}}
                <div class="flex space-x-4 mt-4">
                    <a href="#" target="_blank" class="text-gray-400 hover:text-green-500 transition duration-150" aria-label="Instagram">
                        [Icône Instagram]
                    </a>
                    <a href="#" target="_blank" class="text-gray-400 hover:text-green-500 transition duration-150" aria-label="Facebook">
                        [Icône Facebook]
                    </a>
                </div>
            </div>

        </div>

        {{-- Section Copyright --}}
        <div class="text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} En Kinmin - PICK EVENT. Tous droits réservés.
        </div>

    </div>
</footer>
