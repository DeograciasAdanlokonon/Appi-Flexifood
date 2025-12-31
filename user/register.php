<?php 
  session_start();

  $errorMessage = $_SESSION['errorMessage'] ?? null;
  unset($_SESSION['errorMessage']);
?>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Flexifood Éco</title>

    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="shortcut icon" href="assets/image/favicon.ico" type="image/x-icon">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to bottom right, #eef1fb, #eef1fb);
            min-height: 100vh;
        }
        .auth-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .auth-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .auth-input:focus {
            border-color: #22C55E;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
        }
        .auth-button {
            background: linear-gradient(to right, #22C55E, #22C55E);
        }
        .auth-button:hover {
            background: linear-gradient(to right, #22C55E, #22C55E);
        }
        .logo-glow {
            animation: glow 2s ease-in-out infinite alternate;
        }
        @keyframes glow {
            from {
                box-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
            }
            to {
                box-shadow: 0 0 20px rgba(99, 102, 241, 0.8);
            }
        }

        .role-option {
            position: relative;
            transition: all 0.3s ease;
        }

        .role-option input[type="radio"]:checked + label {
            border-color: #6366f1;
            background-color: rgba(99, 102, 241, 0.2);
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
        }

        .role-option input[type="radio"]:checked + label i.fa-check-circle {
            opacity: 1;
        }

        .role-option label:hover {
            background-color: rgba(75, 85, 99, 0.5);
            transform: scale(1.02);
        }

        .role-option .role-icon {
            transition: color 0.3s ease;
        }

        .role-option:hover .role-icon {
            color: #818cf8;
        }

        .role-option input[type="radio"]:checked + label .role-icon {
            color: #6366f1;
        }
    </style>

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
</head>

<body class="text-white">

  <div class="mb-8"></div>

  <!-- title and logo  -->
  <div class="sm:mx-auto sm:w-full sm:max-w-md">
      <div class="w-16 h-16 mx-auto flex items-center justify-center text-2xl ">
          <a href="index.php" class="items-center">
              <img src="assets/image/logo.png" alt="Logo Flexifood">
          </a>
      </div>
      <h2 class="text-center text-slate-950 text-3xl font-extrabold">
          Bienvenue sur Flexifood Éco
      </h2>
      <p class="mt-2 text-center text-sm text-gray-400">
          Connectez-vous pour accéder à votre espace
      </p>
  </div>

  <!-- Main content  -->
  <div class="min-h-screen mx-auto p-6 flex flex-col justify-center sm:px-6 lg:px-8">
    
    <!-- Error Message Displaying  -->
    <?php if (!empty($errorMessage)): ?>
      <div class="max-w-2xl mx-auto mt-4">
        <div class="relative mb-3 rounded-lg px-4 py-3 text-sm font-medium text-white bg-red-500">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
      </div>
    <?php endif; ?>

      <!-- Register Form  -->
      <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md bg-white shadow-xl rounded-3xl">
          <div class="auth-container py-8 px-4 sm:px-10">

              <!-- Title section -->
              <div class="text-center">
                  <h2 class="text-2xl font-mono font-semibold text-green-500 mb-2">Découvrez Flexifood Éco</h2>
                  <p class="text-sm text-slate-950 mb-3">
                      Créez votre compte pour accéder à votre Tableau de bord
                  </p>
              </div>

              <form method="POST" action="action_register.php" class="space-y-6">
                  <div>
                      <label for="username" class="block text-sm font-medium text-slate-950">
                          Nom d'utilisateur
                      </label>
                      <div class="mt-1 relative rounded-lg shadow-sm">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <i class="fas fa-user text-gray-500"></i>
                          </div>
                          <input type="text" name="username" id="username" class="auth-input block w-full pl-10 pr-3 py-2 text-gray-900 rounded-lg focus:outline-none sm:text-sm" placeholder="Choisissez un nom d'utilisateur" required="">
                      </div>
                  </div>

                  <div>
                      <label for="email" class="block text-sm font-medium text-slate-950">
                          Email
                      </label>
                      <div class="mt-1 relative rounded-lg shadow-sm">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <i class="fas fa-envelope text-gray-500"></i>
                          </div>
                          <input type="email" name="email" id="email" class="auth-input block w-full pl-10 pr-3 py-2 text-gray-900 rounded-lg focus:outline-none sm:text-sm" placeholder="Votre adresse email professionnelle" required="">
                      </div>
                  </div>

                  <div>
                      <label for="password" class="block text-sm font-medium text-slate-950">
                          Mot de passe
                      </label>
                      <div class="mt-1 relative rounded-lg shadow-sm">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <i class="fas fa-lock text-gray-500"></i>
                          </div>
                          <input type="password" name="password" id="password" class="auth-input block w-full pl-10 pr-10 py-2 text-gray-900 rounded-lg focus:outline-none sm:text-sm" placeholder="Choisissez un mot de passe sécurisé" required="">
                          
                          <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                              <i id="togglePassword" class="fas text-gray-500 cursor-pointer hover:text-gray-400 fa-eye" onclick="togglePassword('password', 'togglePassword')"></i>
                          </div>
                      </div>
                      <div class="mt-1 text-xs text-gray-400">
                          Le mot de passe doit contenir au moins 8 caractères, incluant une majuscule, une minuscule, un chiffre et un caractère spécial.
                      </div>
                  </div>

                  <div>
                      <label for="confirm_password" class="block text-sm font-medium text-slate-950">
                          Confirmation du mot de passe
                      </label>
                      <div class="mt-1 relative rounded-lg shadow-sm">
                          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              <i class="fas fa-lock text-gray-500"></i>
                          </div>
                          <input type="password" name="confirm_password" id="password_confirm" class="auth-input block w-full pl-10 pr-10 py-2 text-gray-900 rounded-lg focus:outline-none sm:text-sm" placeholder="Choisissez un mot de passe sécurisé" required="">
                          
                          <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                              <i id="togglePasswordConfirm" class="fas fa-eye text-gray-500 cursor-pointer hover:text-gray-400" onclick="togglePassword('password_confirm', 'togglePasswordConfirm')"></i>
                          </div>
                      </div>
                  </div>

                  <div class="flex items-center space-x-2 mt-2">
                      <input id="terms" name="terms" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-700 rounded bg-gray-800" required>
                      <label for="agree_terms" class="text-sm text-slate-950">
                          J'accepte les <a href="https://flexifood.fr/on-parle-de-nous/" target="_blank" class="text-green-500 hover:text-sky-400">conditions d'utilisation</a> et la <a href="https://flexifood.fr/on-parle-de-nous/" target="_blank" class="text-green-500 hover:text-sky-400">politique de confidentialité</a>
                      </label>
                  </div>

                  <div>
                      <button type="submit" class="auth-button w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white focus:outline-none transition-all duration-200 transform hover:scale-[1.02]">
                          S'inscrire
                      </button>
                  </div>
              </form>

              <p class="mt-6 text-center text-sm text-gray-400">
                  Déjà inscrit ?
                  <a href="login.php" class="font-medium text-green-500 hover:text-sky-400 transition-colors duration-200">
                      Connectez-vous ici
                  </a>
              </p>

          </div>
      </div>
  </div>

  <div class="mt-8"></div>


  <script>
    function showNotification(message, type) {
        const backgroundColor = type === 'error' ? '#EF4444' : type === 'success' ? '#10B981' : '#6366F1';
        if (typeof Toastify === 'function') {
            Toastify({
                text: message,
                duration: 5000,
                gravity: "top",
                position: "right",
                backgroundColor,
                stopOnFocus: true,
                className: "rounded-lg",
            }).showToast();
        }
    }

    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const toggleIcon = document.getElementById(iconId);
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
  </script>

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