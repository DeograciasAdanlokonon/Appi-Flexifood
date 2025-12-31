<html lang="fr">
  <head>
    <meta charset="UTF-8">
    <!-- Basic SEO -->
    <title>Flexifood Éco — Votre espace dédié à l'impact positif</title>
    <meta name="description" content="Flexifood Eco : Votre espace dédié à l'impact positif." />
    <link rel="canonical" href="https://appi.flexifood.fr/" />

    <!-- Viewport (if not present) -->
    <meta name="viewport" content="width=device-width,initial-scale=1" />

    <!-- Alternate language (if French only) -->
    <link rel="alternate" hreflang="fr" href="https://appi.flexifood.fr/" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/image/favicon.ico" type="image/x-icon">
  </head>
  <body class="bg-gray-100">
    <!-- Nav bar section  -->
    <?php include 'header.php' ?>
    
    <!-- Loader -->
    <div class="loader fixed inset-0 z-50 flex items-center justify-center bg-white" style="opacity: 0; display: none;">
        <div class="loader-content">
            <span class="text-4xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-sky-500 to-sky-400">
                Flexifood Éco
            </span>
        </div>
    </div>

    <!-- Cursor personnalisé -->
    <div class="cursor-dot" style="translate: none; rotate: none; scale: none; transform: translate(-50%, -50%) translate(115px, 204px);"></div>
    <div class="cursor-outline" style="translate: none; rotate: none; scale: none; transform: translate(-50%, -50%) translate(115px, 204px);"></div>

    <!-- Section Fonctionnalités avec cartes interactives -->
    <section class="py-24 bg-gradient-to-b from-white to-gray-50 mobile-hero-fix">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center mb-20">
                <h2 class="text-4xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-green-400">
                    Une solution complète pour votre impact positif
                </h2>
                <p class="text-xl text-gray-600">
                    FlexiFood Éco est une plateforme spécialement conçue pour optimiser l’impact écologique de FlexiFood : tout est centré sur des gestes simples du quotidien et sur des choix responsables.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Carte 1 : Analyse des appels d'offres -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-300 hover:shadow-2xl transform hover:-translate-y-2 group">
                    <div class="p-8">
                        <div class="w-14 h-14 rounded-lg bg-green-100 flex items-center justify-center mb-6 text-green-500 text-2xl group-hover:bg-green-500 group-hover:text-white transition-all duration-300">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-800">Mes succès</h3>
                        <p class="text-gray-600 mb-6">
                            Suivez vos progrès et débloquez des badges : Éco-Ambassadeur, Zéro Déchet, Solidaire… Chaque box rapportée vous rapproche d’un nouveau niveau.
                        </p>
                    </div>
                </div>

                <!-- Carte 2 : Analyse des appels d'offres -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-300 hover:shadow-2xl transform hover:-translate-y-2 group">
                    <div class="p-8">
                        <div class="w-14 h-14 rounded-lg bg-green-100 flex items-center justify-center mb-6 text-green-600 text-2xl group-hover:bg-green-600 group-hover:text-white transition-all duration-300">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-green-500">Impact Flexi</h3>
                        <p class="text-gray-600 mb-6">
                            Transformez votre engagement en un jeu responsable : objectifs, défis, récompenses… À vous de jouer !au.
                        </p>
                    </div>
                </div>

                <!-- Carte 3 : Analyse des appels d'offres -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden transition-all duration-300 hover:shadow-2xl transform hover:-translate-y-2 group">
                    <div class="p-8">
                        <div class="w-14 h-14 rounded-lg bg-green-100 flex items-center justify-center mb-6 text-green-600 text-2xl group-hover:bg-green-600 group-hover:text-white transition-all duration-300">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-green-500">Impact Environnemental</h3>
                        <p class="text-gray-600 mb-6">
                            Réduisez les déchets grâce au réemploi des box et limitez les émissions de CO₂ avec des circuits courts et une logistique optimisée localement.
                        </p>
                    </div>
                </div>

               
            </div>
        </div>
    </section>

    <!-- section buttons  -->
    <section id="fonctionnalites" class="py-8 px-8 bg-gradient-to-b from-white to-gray-50 mx-auto text-center mobile-hero-fix">
        <div class="flex flex-col sm:flex-row justify-center gap-12 mb-10">
            <a href="login.php" class="bg-gradient-to-r from-green-600 to-green-500 group-hover:opacity-100 px-10 py-6 rounded-2xl text-white text-lg font-medium shadow-md transition">
                Accéder à mon Dashboard
            </a>
            <a href="" class="bg-gradient-to-r from-green-600 to-green-500 group-hover:opacity-100 px-10 py-6 rounded-2xl text-white text-lg font-medium shadow-md transition">
                Démarrez Coaching IA
            </a>
        </div>
    </section>

    <!-- Section comment ça fonctionne  -->
    <section class="py-16 px-16 max-w-7xl mx-auto text-center ">
    
        <!-- Title -->
        <h2 class="text-4xl font-bold mb-12 bg-clip-text text-transparent bg-gradient-to-r from-gray-800 to-gray-900">
        Comment ça marche ?
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Column 1 -->
            <div class="text-center">
            <h4 class="text-xl text-green-500 font-semibold mb-3">
                Pour vous
            </h4>
            <p class="text-gray-600 leading-relaxed">
                Un tableau de bord simple et clair pour suivre toutes vos actions
                éco-responsables, accompagné de conseils personnalisés.
            </p>
            </div>

            <!-- Column 2 -->
            <div class="text-center">
            <h4 class="text-xl text-green-500 font-semibold mb-3">
                Pour la planète
            </h4>
            <p class="text-gray-600 leading-relaxed">
                Moins de déchets grâce au réemploi des box. Moins de CO₂ avec des
                circuits courts et préserver la planète.
            </p>
            </div>

            <!-- Column 3 -->
            <div class="text-centert">
            <h4 class="text-xl text-green-500 font-semibold mb-3">
                Pour le territoire
            </h4>
            <p class="text-gray-600 leading-relaxed">
                Un soutien direct aux producteurs locaux et aux partenaires de proximité.
                Votre engagement citoyen crée de la valeur ici, sur votre territoire.
            </p>
            </div>
        </div>
        
    </section>

   <!-- Section pourquoi  -->
    <section class="text-center bg-gradient-to-b from-white to-gray-50">

        <div class="py-16 px-16 max-w-7xl mx-auto ">
            <!-- Title -->
        <h2 class="text-4xl font-bold mb-12 bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-green-400">
        Pourquoi utiliser FlexiFood Éco ?
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Column 1 -->
            <div class="text-center">
            <h4 class="text-xl text-green-500 font-semibold mb-3">
                Pour vous
            </h4>
            <p class="text-gray-600 leading-relaxed">
                Un tableau de bord clair pour suivre vos actions éco-responsables et constater vos progrès au quotidien.
            </p>
            </div>

            <!-- Column 2 -->
            <div class="text-center">
            <h4 class="text-xl text-green-500 font-semibold mb-3">
                Pour la planète
            </h4>
            <p class="text-gray-600 leading-relaxed">
                Réduisez vos déchets grâce au réemploi des box, limitez votre empreinte carbone et bénéficiez des conseils personnalisés du Coach Flexi.
            </p>
            </div>

            <!-- Column 3 -->
            <div class="text-centert">
                <h4 class="text-xl text-green-500 font-semibold mb-3">
                    Pour le territoire
                </h4>
                <p class="text-gray-600 leading-relaxed">
                    Accédez à votre espace personnalisé et devenez acteur de la transition écologique dans votre ville.
                </p>
            </div>
            </div>
        </div>
    
    </section>

    <!-- Section Témoignages -->
    <section class="py-24 bg-gradient-to-b from-white to-gray-50 relative overflow-hidden mobile-hero-fix">
        <!-- Formes décoratives -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-64 h-64 bg-gradient-to-br from-indigo-100 to-indigo-50 rounded-full opacity-50 blur-3xl transform -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-gradient-to-tr from-green-100 to-green-50 rounded-full opacity-50 blur-3xl transform translate-y-1/2"></div>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl mx-auto text-center mb-16">
                <h2 class="text-4xl font-bold mb-6 bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-green-400">
                    Ce que nos clients disent
                </h2>
                <p class="text-xl text-gray-600">
                    Découvrez les retours d'expérience de nos utilisateurs
                </p>
            </div>

            <!-- Slider des témoignages -->
            <div class="testimonials-slider relative">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Témoignage 1 -->
                    <div class="testimonial-card bg-white rounded-2xl p-8 shadow-lg transform hover:-translate-y-1 transition-all duration-300" style="opacity: 0; transform: translateY(20px); transition: 0.6s;">
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-600 to-green-400 flex items-center justify-center text-white font-bold text-xl">
                                    D
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Daniel M.</h4>
                                    <p class="text-sm text-gray-600">Environementaliste</p>
                                </div>
                            </div>
                            <div class="flex mb-4">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-600 italic">
                                "Flexifood Eco a révolutionné notre façon de traiter l'écosystème. Le gain de temps est considérable et la précision de l'analyse nous permet d'être plus efficaces."
                            </p>
                        </div>
                    </div>

                    <!-- Témoignage 2 -->
                    <div class="testimonial-card bg-white rounded-2xl p-8 shadow-lg transform hover:-translate-y-1 transition-all duration-300" style="opacity: 0; transform: translateY(20px); transition: 0.6s;">
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-green-400 flex items-center justify-center text-white font-bold text-xl">
                                    C
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Clothilde S.</h4>
                                    <p class="text-sm text-gray-600">Étudiante en Réseaux électrique</p>
                                </div>
                            </div>
                            <div class="flex mb-4">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-600 italic">
                                "Le système est vraiment impressionnant dans son analyse. Il repère des détails que nous aurions pu manquer. Un outil indispensable !"
                            </p>
                        </div>
                    </div>

                    <!-- Témoignage 3 -->
                    <div class="testimonial-card bg-white rounded-2xl p-8 shadow-lg transform hover:-translate-y-1 transition-all duration-300" style="opacity: 0; transform: translateY(20px); transition: 0.6s;">
                        <div class="mb-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-600 to-green-400 flex items-center justify-center text-white font-bold text-xl">
                                    P
                                </div>
                                <div class="ml-4">
                                    <h4 class="text-lg font-semibold text-gray-900">Pierre R.</h4>
                                    <p class="text-sm text-gray-600">Chef de projet</p>
                                </div>
                            </div>
                            <div class="flex mb-4">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-600 italic">
                                "L'interface est très intuitive. Nous avons pu suivre nos commande en moins d'une heure."
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Styles et animations -->
    <style>
        /* subtle outline style to match "outlined-gray" requirement */
        .outlined-gray:focus {
        outline: 2px solid rgba(156, 163, 175, 0.35); /* gray-400 at low opacity */
        outline-offset: 2px;
        }
        .animate-gradient-slow {
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .cursor-dot,
        .cursor-outline {
            pointer-events: none;
            position: fixed;
            top: 0;
            left: 0;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            z-index: 9999;
            transition: opacity .3s ease-in-out,
                        transform .3s ease-in-out;
        }

        .cursor-dot {
            width: 8px;
            height: 8px;
            background-color: #6366f1;
        }

        .cursor-outline {
            width: 40px;
            height: 40px;
            border: 2px solid rgba(99, 102, 241, 0.5);
        }

        .card-3d {
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .bg-pattern {
            background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }

        .stat-card {
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .language-dropdown {
                right: -10px;
            }

            /* Animation des liens du menu mobile */
            .mobile-nav-link {
                position: relative;
                display: inline-block;
            }

            .mobile-nav-link::after {
                content: '';
                position: absolute;
                width: 0;
                height: 2px;
                bottom: -4px;
                left: 0;
                background: linear-gradient(to right, #6366f1, #a855f7);
                transition: width 0.3s ease;
            }

            .mobile-nav-link:hover::after {
                width: 100%;
            }
        }

        /* Styles pour les formes flottantes */
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.3;
            animation: float 20s infinite;
        }

        .shape-1 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(99,102,241,0.4) 0%, rgba(168,85,247,0.2) 100%);
            top: 10%;
            left: 5%;
            animation-delay: -2s;
        }

        .shape-2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(168,85,247,0.3) 0%, rgba(236,72,153,0.1) 100%);
            top: 40%;
            right: 10%;
            animation-delay: -5s;
        }

        .shape-3 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(236,72,153,0.3) 0%, rgba(99,102,241,0.1) 100%);
            bottom: 15%;
            left: 15%;
            animation-delay: -8s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(2%, 2%) rotate(5deg);
            }
            50% {
                transform: translate(-1%, 4%) rotate(-5deg);
            }
            75% {
                transform: translate(-3%, -2%) rotate(2deg);
            }
        }

        .bg-grid-pattern {
            background-image:
                linear-gradient(to right, rgba(99,102,241,0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(99,102,241,0.1) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        @keyframes scroll-bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(6px); }
        }

        .animate-scroll-bounce {
            animation: scroll-bounce 2s infinite;
        }

        /* Nouvelles animations pour les fonctionnalités */
        .feature-card {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        .feature-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .feature-card:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animation des statistiques */
        .stat-item {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        .stat-item:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stat-item:nth-child(3) {
            animation-delay: 0.4s;
        }

        /* Animation des logos clients */
        .reveal-logos {
            animation: fadeIn 1s ease forwards;
            animation-delay: 1.5s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Styles pour la section tarification */
        .pricing-toggle button span {
            transform: translateX(0);
        }

        .pricing-toggle.active button span {
            transform: translateX(32px);
        }

        .pricing-card {
            transition: all 0.3s ease;
        }

        /* Styles pour la FAQ */
        .faq-item button svg {
            transition: transform 0.3s ease;
        }

        .faq-item.active button svg {
            transform: rotate(180deg);
        }

        .faq-answer {
            transition: all 0.3s ease;
        }

        /* Styles pour les témoignages */
        .testimonial-card {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        .testimonial-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .testimonial-card:nth-child(3) {
            animation-delay: 0.4s;
        }

        /* Animation du footer */
        footer .grid > div {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        footer .grid > div:nth-child(2) {
            animation-delay: 0.2s;
        }

        footer .grid > div:nth-child(3) {
            animation-delay: 0.4s;
        }

        footer .grid > div:nth-child(4) {
            animation-delay: 0.6s;
        }

        /* Effet de survol sur les liens du footer */
        footer a {
            position: relative;
            display: inline-block;
        }

        footer a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: -2px;
            left: 0;
            background: linear-gradient(to right, #6366f1, #a855f7);
            transition: width 0.3s ease;
        }

        footer a:hover::after {
            width: 100%;
        }

        /* Animation des formes décoratives du footer */
        footer .absolute {
            animation: pulse 10s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1) translate(-50%, -50%);
                opacity: 0.1;
            }
            50% {
                transform: scale(1.1) translate(-45%, -45%);
                opacity: 0.15;
            }
        }
    </style>

    <!-- Scripts pour les animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialisation des animations GSAP
            gsap.registerPlugin(ScrollTrigger);

            // Animation du loader
            gsap.to('.loader', {
                opacity: 0,
                duration: 1,
                delay: 0.5,
                onComplete: () => {
                    document.querySelector('.loader').style.display = 'none';
                    // Animations d'entrée
                    gsap.to('.reveal-content', { opacity: 1, y: 0, duration: 1 });
                    gsap.to('.reveal-text', { opacity: 1, y: 0, duration: 1, delay: 0.3 });
                    gsap.to('.reveal-buttons', { opacity: 1, y: 0, duration: 1, delay: 0.6 });
                    gsap.to('.reveal-scroll', { opacity: 1, y: 0, duration: 1, delay: 0.9 });
                }
            });

            // Animations au scroll
            gsap.utils.toArray('.reveal-title').forEach(title => {
                gsap.from(title, {
                    scrollTrigger: {
                        trigger: title,
                        start: 'top 80%',
                        toggleActions: 'play none none reverse'
                    },
                    opacity: 0,
                    y: 50,
                    duration: 1
                });
            });

            // Animation des cartes
            gsap.utils.toArray('.card-3d').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const xRotation = ((y - rect.height / 2) / rect.height) * 20;
                    const yRotation = ((x - rect.width / 2) / rect.width) * 20;

                    gsap.to(card, {
                        rotationX: xRotation,
                        rotationY: yRotation,
                        duration: 0.5,
                        ease: 'power2.out'
                    });
                });

                card.addEventListener('mouseleave', () => {
                    gsap.to(card, {
                        rotationX: 0,
                        rotationY: 0,
                        duration: 0.5,
                        ease: 'power2.out'
                    });
                });
            });

            // Curseur personnalisé
            const cursor = document.querySelector('.cursor-dot');
            const cursorOutline = document.querySelector('.cursor-outline');

            document.addEventListener('mousemove', (e) => {
                gsap.to(cursor, {
                    x: e.clientX,
                    y: e.clientY,
                    duration: 0.1
                });
                gsap.to(cursorOutline, {
                    x: e.clientX,
                    y: e.clientY,
                    duration: 0.5
                });
            });

            // Initialisation des particules
            particlesJS('particles-js', {
                particles: {
                    number: { value: 0 },
                    color: { value: '#6366f1' },
                    shape: { type: 'circle' },
                    opacity: { value: 0 },
                    size: { value: 3 },
                    move: {
                        enable: true,
                        speed: 2,
                        direction: 'none',
                        random: true,
                        straight: false,
                        out_mode: 'out',
                        bounce: false
                    }
                },
                interactivity: {
                    detect_on: 'canvas',
                    events: {
                        onhover: { enable: true, mode: 'repulse' },
                        onclick: { enable: true, mode: 'push' },
                        resize: true
                    }
                }
            });

            // Animation des compteurs
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;

                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = Math.ceil(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };

                ScrollTrigger.create({
                    trigger: counter,
                    start: 'top 80%',
                    onEnter: () => updateCounter()
                });
            });

            // Gestion du sélecteur de langue
            const languageButton = document.getElementById('language-button');
            const languageDropdown = document.querySelector('.language-dropdown');
            const languageArrow = document.querySelector('.language-arrow');
            let languageMenuOpen = false;

            languageButton.addEventListener('click', (e) => {
                e.stopPropagation();
                languageMenuOpen = !languageMenuOpen;

                if (languageMenuOpen) {
                    languageDropdown.style.transform = 'scale(1)';
                    languageArrow.style.transform = 'rotate(180deg)';
                } else {
                    languageDropdown.style.transform = 'scale(0)';
                    languageArrow.style.transform = 'rotate(0)';
                }
            });

            // Fermer le menu de langue en cliquant ailleurs
            document.addEventListener('click', () => {
                if (languageMenuOpen) {
                    languageDropdown.style.transform = 'scale(0)';
                    languageArrow.style.transform = 'rotate(0)';
                    languageMenuOpen = false;
                }
            });

            // Empêcher la fermeture lors du clic sur le menu lui-même
            languageDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });

            // Animation du badge
            gsap.to('.reveal-badge', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 0.5,
                ease: 'power3.out'
            });

            // Animation du titre split
            gsap.to('.reveal-title-1', {
                opacity: 1,
                y: 0,
                duration: 1.2,
                delay: 0.7,
                ease: 'power4.out'
            });

            gsap.to('.reveal-title-2', {
                opacity: 1,
                y: 0,
                duration: 1.2,
                delay: 0.9,
                ease: 'power4.out'
            });

            // Animation du texte
            gsap.to('.reveal-text', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 1.1,
                ease: 'power3.out'
            });

            // Animation des boutons
            gsap.to('.reveal-buttons', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 1.3,
                ease: 'power3.out'
            });

            // Animation de l'indicateur de défilement
            gsap.to('.reveal-scroll', {
                opacity: 1,
                y: 0,
                duration: 1,
                delay: 2,
                ease: 'power2.out'
            });

            // Effet parallaxe sur les formes flottantes
            document.addEventListener('mousemove', (e) => {
                const shapes = document.querySelectorAll('.floating-shape');
                const mouseX = e.clientX / window.innerWidth - 0.5;
                const mouseY = e.clientY / window.innerHeight - 0.5;

                shapes.forEach((shape, index) => {
                    const factor = (index + 1) * 20;
                    gsap.to(shape, {
                        x: mouseX * factor,
                        y: mouseY * factor,
                        duration: 1,
                        ease: 'power2.out'
                    });
                });
            });

            // Animation des fonctionnalités au scroll
            const features = document.querySelectorAll('.feature-item');

            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            features.forEach(feature => {
                feature.style.opacity = '0';
                feature.style.transform = 'translateY(20px)';
                feature.style.transition = 'all 0.6s ease';
                observer.observe(feature);
            });

            // Toggle Mensuel/Annuel
            const pricingToggle = document.querySelector('.pricing-toggle button');
            const monthlyPrices = document.querySelectorAll('.monthly-price');
            let isAnnual = false;

            pricingToggle?.addEventListener('click', () => {
                isAnnual = !isAnnual;
                pricingToggle.closest('.pricing-toggle').classList.toggle('active');

                monthlyPrices.forEach(price => {
                    const monthlyPrice = parseInt(price.textContent);
                    if (isAnnual) {
                        price.textContent = `${Math.round(monthlyPrice * 0.8)}€`;
                    } else {
                        price.textContent = `${monthlyPrice}€`;
                    }
                });
            });

            // FAQ Accordéon
            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
                const button = item.querySelector('button');
                const answer = item.querySelector('.faq-answer');

                button?.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');

                    // Fermer tous les autres items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active');
                            otherItem.querySelector('.faq-answer').style.maxHeight = '0';
                            otherItem.querySelector('.faq-answer').classList.add('hidden');
                        }
                    });

                    // Toggle l'item actuel
                    item.classList.toggle('active');
                    if (!isActive) {
                        answer.classList.remove('hidden');
                        answer.style.maxHeight = `${answer.scrollHeight}px`;
                    } else {
                        answer.style.maxHeight = '0';
                        setTimeout(() => {
                            answer.classList.add('hidden');
                        }, 300);
                    }
                });
            });

            // Animation des témoignages au scroll
            const testimonials = document.querySelectorAll('.testimonial-card');

            const testimonialObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px'
            });

            testimonials.forEach(testimonial => {
                testimonial.style.opacity = '0';
                testimonial.style.transform = 'translateY(20px)';
                testimonial.style.transition = 'all 0.6s ease';
                testimonialObserver.observe(testimonial);
            });

            // Animation du footer au scroll
            const footerSections = document.querySelectorAll('footer .grid > div');

            const footerObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px'
            });

            footerSections.forEach(section => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'all 0.6s ease';
                footerObserver.observe(section);
            });
        });
    </script>

    <!-- Footer -->
    <?php include 'footer.php' ?>

    <script>
        // Toggle mobile menu
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('translate-x-0');
            document.getElementById('mobile-menu').classList.toggle('translate-x-full');
        });

        document.querySelector('.mobile-close-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.add('translate-x-full');
            document.getElementById('mobile-menu').classList.remove('translate-x-0');
        });

        // Language dropdown toggle
        document.getElementById('language-button').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('.language-dropdown').classList.toggle('scale-0');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.querySelector('.language-dropdown');
            if (!e.target.closest('.language-selector')) {
                dropdown.classList.add('scale-0');
            }
        });

        // Smooth scroll and close mobile menu
        document.querySelectorAll('.mobile-nav-link').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');

                if (targetId.startsWith('#')) {
                    e.preventDefault();
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        targetElement.scrollIntoView({ behavior: 'smooth' });
                    }
                }

                // Toujours fermer le menu sur mobile
                if (window.innerWidth < 768) {
                    document.getElementById('mobile-menu').classList.add('translate-x-full');
                    document.getElementById('mobile-menu').classList.remove('translate-x-0');
                }
            });
        });
    </script>

</body>
</html>