<!-- Navbar moderne et interactive -->
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" id="main-navbar">
    <div class="backdrop-blur-lg bg-white/90 shadow-lg transition-all duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <!-- Logo et nom -->
                <a href="https://appi.flexifood.fr/" class="flex items-center space-x-2 group">
                    <div class="w-9 h-9 md:w-10 md:h-10 flex items-center justify-center text-white font-bold text-lg md:text-xl transform transition-all duration-300 group-hover:scale-105 group-hover:rotate-3">
                        <img src="assets/image/logo.png" alt="Logo Flexifood">
                    </div>
                    <span class="text-lg md:text-xl font-bold bg-clip-text  bg-gradient-to-r text-green-500 sm:inline-block">Flexifood Éco</span>
                </a>

                <!-- Navigation principale - Desktop -->
                <div class="hidden md:flex items-center space-x-8" id="nav-menu">
                    <a href="/" class="nav-link relative text-gray-700 hover:text-green-500 transition-colors duration-300 font-medium">
                        Accueil
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-indigo-600 transform scale-x-0 transition-transform origin-left hover:scale-x-100"></span>
                    </a>
                    <a href="#fonctionnalites" class="nav-link relative text-gray-700 hover:text-green-500 transition-colors duration-300 font-medium">
                        Tableau de bord
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-indigo-600 transform scale-x-0 transition-transform origin-left hover:scale-x-100"></span>
                    </a>
                    <a href="#fonctionnalites" class="nav-link relative text-gray-700 hover:text-green-500 transition-colors duration-300 font-medium">
                        Coach IA
                        <span class="absolute bottom-0 left-0 w-full h-0.5 bg-indigo-600 transform scale-x-0 transition-transform origin-left hover:scale-x-100"></span>
                    </a>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center space-x-3 md:space-x-4" id="nav-actions">
                    <!-- Sélecteur de langue -->
                    <div class="relative language-selector">
                        <button class="flex items-center space-x-1 text-gray-700 hover:text-green-500 transition-colors duration-300" id="language-button">
                            <span class="hidden sm:inline-block">FR</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute right-0 mt-2 w-36 bg-white rounded-lg shadow-lg py-2 transform origin-top transition-transform duration-200 z-50 language-dropdown scale-0" style="transform: scale(0);">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-sky-500 transition-colors duration-200 flex items-center space-x-2">
                                <span class="w-5 h-5 rounded-full flex items-center justify-center bg-indigo-100 text-green-500 font-medium text-xs">FR</span>
                                <span>Français</span>
                            </a>
                            
                        </div>
                    </div>

                    <a href="login.php" class="hidden sm:inline-flex items-center text-green-500 hover:text-green-700 transition-colors duration-300 font-medium">
                        Se connecter
                    </a>

                    <!-- Bouton menu mobile -->
                    <button class="md:hidden flex items-center focus:outline-none" id="mobile-menu-button" aria-label="Menu">
                        <span class="w-7 h-6 flex flex-col justify-between items-center">
                            <span class="w-full h-0.5 bg-green-600 transform transition-all duration-300 hamburger-line"></span>
                            <span class="w-full h-0.5 bg-green-600 transform transition-all duration-300 hamburger-line"></span>
                            <span class="w-full h-0.5 bg-green-600 transform transition-all duration-300 hamburger-line"></span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu mobile avec design amélioré -->
    <div class="md:hidden fixed inset-0 bg-gradient-to-b from-green-600 via-green-500 to-green-400/95 backdrop-blur-md transform transition-transform duration-300 ease-in-out z-40 mobile-menu translate-x-full" id="mobile-menu">
        <div class="h-full flex flex-col">
            <!-- Bouton fermeture -->
            <div class="flex justify-end p-4">
                
                <button class="mobile-close-button focus:outline-none" aria-label="Fermer le menu">
                    <svg class="w-6 h-6 text-white hover:text-gray-200 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Liens du menu -->
            <div class="flex-1 flex flex-col justify-center items-center space-y-8 px-4">
                <a href="/" class="mobile-nav-link text-2xl text-white hover:text-yellow-300 transition-colors duration-300 font-semibold tracking-wide">Accueil</a>
                <a href="#fonctionnalites" class="mobile-nav-link text-2xl text-white hover:text-yellow-300 transition-colors duration-300 font-semibold tracking-wide">Tableau de bord</a>
                <a href="#fonctionnalites" class="mobile-nav-link text-2xl text-white hover:text-yellow-300 transition-colors duration-300 font-semibold tracking-wide">Coach IA</a>
                <a href="login.php" class="mobile-nav-link text-2xl text-white hover:text-yellow-300 transition-colors duration-300 font-semibold tracking-wide">Se connecter</a>
            </div>

            <!-- Footer optionnel du menu -->
            <div class="p-4 text-center text-white/80 text-sm border-t border-white/20">
                © 2026 Flexifood. Tous droits réservés.
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section avec effet de parallaxe et morphing -->
<div class="relative min-h-screen flex items-center justify-center overflow-hidden py-28 mobile-hero-fix bg-gradient-to-b from-gray-50 to-white">
    <!-- Fond animé avec motif de grille -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-grid-pattern opacity-[0.03]"></div>
        <div id="particles-js" class="absolute inset-0 opacity-20"><canvas class="particles-js-canvas-el" width="1351" height="856" style="width: 100%; height: 100%;"></canvas></div>
        <div class="absolute inset-0 bg-gradient-to-tr from-green-100/10 via-emerald-300/10 to-teal-300/10 animate-gradient-slow"></div>
    </div>
    

    <!-- Contenu principal avec effet de révélation -->
    <div class="container relative mx-auto px-6 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Contenu textuel -->
            <div class="relative z-10 text-left reveal-content space-y-8 max-w-xl mx-auto lg:mx-0" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">

                <!-- Titre principal avec animation de split -->
                <h1 class="text-5xl sm:text-6xl font-black text-gray-800 mb-8 leading-tight tracking-tight split-text-hero">
                    <span class="block reveal-title-1 opacity-0 transform -translate-y-8" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                        Votre espace
                        <span class="relative inline-block">
                            <span class="bg-clip-text text-transparent bg-gradient-to-r from-green-400 to-green-500 hover:scale-105 transition-transform duration-300">
                                d'impact positif
                            </span>
                            <svg class="absolute -bottom-2 left-0 w-full h-2 text-indigo-600/20" viewBox="0 0 100 10" preserveAspectRatio="none">
                                <path d="M0,5 Q25,0 50,5 T100,5" stroke="currentColor" stroke-width="2" fill="none"></path>
                            </svg>
                        </span>
                    </span>
                    <span class="block reveal-title-2 opacity-0 transform translate-y-8 text-3xl sm:text-4xl mt-4" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                        avec l'intelligence artificielle
                    </span>
                </h1>

                <!-- Sous-titre avec effet de fondu -->
                <p class="text-xl text-gray-500 mb-10 leading-relaxed reveal-text opacity-0" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                    Savourez l’avenir, sans compromis. Nos repas sont frais, équilibrés et personnalisés, servis dans des box réutilisableset traçables grâce à un  code intelligent..
                </p>

                <!-- Boutons d'action avec effets hover -->
                <div class="flex flex-col sm:flex-row gap-6 items-start reveal-buttons opacity-0" style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                    <a href="#" class="group relative inline-flex items-center px-8 py-4 text-lg font-medium rounded-xl text-white overflow-hidden w-full sm:w-auto justify-center">
                        <span class="absolute inset-0 bg-gradient-to-r from-green-500 to-green-400 transform transition-all duration-300 group-hover:scale-105"></span>
                        <span class="absolute inset-0 bg-gradient-to-r from-green-400 to-green-500 opacity-0 group-hover:opacity-100 transform transition-all duration-300"></span>
                        <span class="relative flex items-center">
                            Démarrez Coaching
                            <svg class="ml-2 w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                            </svg>
                        </span>
                    </a>
                </div>

                <!-- Statistiques avec animation -->
                
            </div>

            <!-- Image du robot IA -->
            <div class="lg:flex justify-center items-center relative">
                <div class="absolute inset-0 bg-gradient-to-tr from-indigo-600/20 to-purple-600/20 rounded-full filter blur-3xl opacity-30 animate-pulse-slow"></div>
                <div class="relative z-10 transform hover:scale-105 transition-transform duration-500 drop-shadow-2xl">
                    <img src="assets/image/ia-assistant.png" alt="Assistant pour les appels d'offres" class="rounded-2xl max-w-md w-full mx-auto">
                </div>
            </div>
        </div>
    </div>
</div>