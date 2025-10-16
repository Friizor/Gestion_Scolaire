<?php
require_once 'connect.php';

/* $launchDate = new DateTime('2025-11-01 00:00:00');
$currentDate = new DateTime();

if ($currentDate < $launchDate) {
    header('Location: countdown.html');
    exit();
} */

// Handle admin login
/* $loginError = '';
if ($_POST && isset($_POST['admin_password'])) {
    $inputPassword = $_POST['admin_password'];
    
    // Get admin password from database
    $sql = "SELECT adminPassword FROM admin WHERE id = 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $storedHash = $row['adminPassword'];
        
        // Verify password
        if (password_verify($inputPassword, $storedHash)) {
            // Password correct - redirect to admin dashboard
            header('Location: index.php');
            exit();
        } else {
            $loginError = 'Mot de passe incorrect.';
        }
    } else {
        $loginError = 'Erreur de connexion à la base de données.';
    }
}*/
?> 
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Scolarité - Tableau de bord</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e293b',
                        secondary: '#06b6d4'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'roboto': ['Roboto', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 font-poppins min-h-screen">
    <header class="bg-primary shadow-lg sticky top-0 z-50">
        <div class="w-full px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="text-2xl font-bold text-white">
                        <span class="w-8 h-8 flex items-center justify-center"><i
                                class="ri-graduation-cap-fill text-secondary"></i></span>
                    </div>
                    <h1 class="text-xl font-semibold text-white">Gestion Scolarité</h1>
                </div>
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#"
                        class="text-white hover:text-secondary transition-colors duration-300 border-b-2 border-secondary pb-1">Tableau
                        de bord</a>
                    <a href="enseignants.html"
                        class="text-gray-300 hover:text-secondary transition-colors duration-300">Enseignants</a>
                    <a href="#" class="text-gray-300 hover:text-secondary transition-colors duration-300">Étudiants</a>
                    <a href="#" class="text-gray-300 hover:text-secondary transition-colors duration-300">Salles</a>
                    <a href="#" class="text-gray-300 hover:text-secondary transition-colors duration-300">Branches</a>
                </nav>
                <button class="md:hidden text-white w-8 h-8 flex items-center justify-center" id="mobileMenuBtn">
                    <i class="ri-menu-line"></i>
                </button>
            </div>
        </div>
        <div class="md:hidden hidden bg-primary border-t border-slate-700" id="mobileMenu">
            <div class="px-6 py-4 space-y-3">
                <a href="#" class="block text-white hover:text-secondary transition-colors">Tableau de bord</a>
                <a href="https://readdy.ai/home/14e90b69-6801-40c2-bf84-16eedf54120a/d5202888-81c5-4403-853e-b0c2a2196e74"
                    data-readdy="true"
                    class="block text-gray-300 hover:text-secondary transition-colors">Enseignants</a>
                <a href="" class="block text-gray-300 hover:text-secondary transition-colors">Étudiants</a>
                <a href="#" class="block text-gray-300 hover:text-secondary transition-colors">Salles</a>
                <a href="#" class="block text-gray-300 hover:text-secondary transition-colors">Branches</a>
            </div>
        </div>
    </header>
    <main class="w-full">
        <section class="bg-gradient-to-r from-primary to-secondary text-white py-16">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center">
                    <h2 class="text-4xl font-bold mb-4">Tableau de bord - Gestion Scolarité</h2>
                    <p class="text-xl text-gray-100 max-w-3xl mx-auto">
                        Gérez efficacement votre établissement scolaire avec notre interface moderne et intuitive.
                        Suivez les statistiques, administrez les enseignants, étudiants et salles en temps réel.
                    </p>
                </div>
            </div>
        </section>
        
        <!-- Admin Login Section -->
        <!-- <section class="py-8 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6">
                <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold text-center mb-4">Connexion Administrateur</h3>
                    <?php if ($loginError): ?>
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <?php echo htmlspecialchars($loginError); ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Mot de passe administrateur
                            </label>
                            <input type="password" 
                                   id="admin_password" 
                                   name="admin_password" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-secondary focus:border-transparent"
                                   placeholder="Entrez le mot de passe"
                                   required>
                        </div>
                        <button type="submit" 
                                class="w-full bg-secondary text-white py-2 px-4 rounded-md hover:bg-secondary/90 transition-colors duration-200">
                            Se connecter
                        </button>
                    </form>
                </div>
            </div>
        </section> -->
        
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div
                        class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 p-6 border-l-4 border-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Étudiants inscrits</p>
                                <p class="text-3xl font-bold text-primary mt-2">1,247</p>
                                <p class="text-green-600 text-sm mt-1">+12% ce mois</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center bg-blue-100 rounded-lg">
                                <i class="ri-user-3-fill text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 p-6 border-l-4 border-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Enseignants actifs</p>
                                <p class="text-3xl font-bold text-primary mt-2">89</p>
                                <p class="text-green-600 text-sm mt-1">+3 nouveaux</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center bg-green-100 rounded-lg">
                                <i class="ri-user-star-fill text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 p-6 border-l-4 border-purple-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Salles (Classes)</p>
                                <p class="text-3xl font-bold text-primary mt-2">24</p>
                                <p class="text-gray-500 text-sm mt-1">Toutes occupées</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center bg-purple-100 rounded-lg">
                                <i class="ri-building-2-fill text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-1 p-6 border-l-4 border-orange-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Branches (Filières)</p>
                                <p class="text-3xl font-bold text-primary mt-2">8</p>
                                <p class="text-gray-500 text-sm mt-1">Actives</p>
                            </div>
                            <div class="w-12 h-12 flex items-center justify-center bg-orange-100 rounded-lg">
                                <i class="ri-book-2-fill text-orange-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-8">
            <div class="max-w-7xl mx-auto px-6">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-xl font-semibold text-primary mb-6">Actions rapides</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <button
                            class="bg-secondary hover:bg-cyan-600 text-white px-6 py-3 !rounded-button font-medium transition-colors duration-300 whitespace-nowrap flex items-center justify-center space-x-2">
                            <span class="w-5 h-5 flex items-center justify-center"><i
                                    class="ri-user-add-line"></i></span>
                            <span>Nouvel Étudiant</span>
                        </button>
                        <button
                            class="bg-secondary hover:bg-cyan-600 text-white px-6 py-3 !rounded-button font-medium transition-colors duration-300 whitespace-nowrap flex items-center justify-center space-x-2">
                            <span class="w-5 h-5 flex items-center justify-center"><i
                                    class="ri-user-star-line"></i></span>
                            <span>Nouvel Enseignant</span>
                        </button>
                        <button
                            class="bg-secondary hover:bg-cyan-600 text-white px-6 py-3 !rounded-button font-medium transition-colors duration-300 whitespace-nowrap flex items-center justify-center space-x-2">
                            <span class="w-5 h-5 flex items-center justify-center"><i
                                    class="ri-building-line"></i></span>
                            <span>Nouvelle Salle</span>
                        </button>
                        <button
                            class="bg-secondary hover:bg-cyan-600 text-white px-6 py-3 !rounded-button font-medium transition-colors duration-300 whitespace-nowrap flex items-center justify-center space-x-2">
                            <span class="w-5 h-5 flex items-center justify-center"><i class="ri-book-line"></i></span>
                            <span>Nouvelle Branche</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-semibold text-primary mb-6 flex items-center space-x-2">
                            <span class="w-6 h-6 flex items-center justify-center"><i
                                    class="ri-user-3-line text-secondary"></i></span>
                            <span>Derniers étudiants inscrits</span>
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                <div
                                    class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    AM
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Amina Benali</p>
                                    <p class="text-sm text-gray-600">Informatique - Matricule: INF2024001</p>
                                </div>
                                <span class="text-xs text-gray-500">Aujourd'hui</span>
                            </div>
                            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                <div
                                    class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    KM
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Karim Moussaoui</p>
                                    <p class="text-sm text-gray-600">Comptabilité - Matricule: CPT2024015</p>
                                </div>
                                <span class="text-xs text-gray-500">Hier</span>
                            </div>
                            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                <div
                                    class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    SF
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Sarah Farouk</p>
                                    <p class="text-sm text-gray-600">Réseaux - Matricule: RES2024008</p>
                                </div>
                                <span class="text-xs text-gray-500">2 jours</span>
                            </div>
                            <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                <div
                                    class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    YH
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Youssef Hamdi</p>
                                    <p class="text-sm text-gray-600">Marketing - Matricule: MKT2024012</p>
                                </div>
                                <span class="text-xs text-gray-500">3 jours</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-semibold text-primary mb-6 flex items-center space-x-2">
                            <span class="w-6 h-6 flex items-center justify-center"><i
                                    class="ri-time-line text-secondary"></i></span>
                            <span>Activités récentes</span>
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Nouvel enseignant ajouté</p>
                                    <p class="text-xs text-gray-600">Dr. Fatima Zahra - Professeure de Mathématiques</p>
                                    <p class="text-xs text-gray-500 mt-1">Il y a 2 heures</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Salle mise à jour</p>
                                    <p class="text-xs text-gray-600">Salle A-205 - Capacité augmentée à 35 étudiants</p>
                                    <p class="text-xs text-gray-500 mt-1">Il y a 4 heures</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Nouvelle branche créée</p>
                                    <p class="text-xs text-gray-600">Intelligence Artificielle - Responsable: M. Ahmed
                                        Benali</p>
                                    <p class="text-xs text-gray-500 mt-1">Hier à 14:30</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-2 h-2 bg-orange-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Rapport généré</p>
                                    <p class="text-xs text-gray-600">Statistiques mensuelles - Octobre 2024</p>
                                    <p class="text-xs text-gray-500 mt-1">Hier à 09:15</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Maintenance système</p>
                                    <p class="text-xs text-gray-600">Mise à jour de sécurité effectuée avec succès</p>
                                    <p class="text-xs text-gray-500 mt-1">Il y a 2 jours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer class="bg-primary text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-8 flex items-center justify-center"><i
                                class="ri-graduation-cap-fill text-secondary text-xl"></i></span>
                        <h3 class="text-lg font-semibold">Gestion Scolarité</h3>
                    </div>
                    <p class="text-gray-300 font-roboto text-sm leading-relaxed">
                        Solution complète pour la gestion des établissements scolaires.
                        Interface moderne, fonctionnalités avancées et facilité d'utilisation.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Application locale</h4>
                    <div class="space-y-2 text-sm font-roboto">
                        <p class="text-gray-300">Système de gestion scolaire</p>
                        <p class="text-gray-300">Version locale - Usage interne</p>
                        <p class="text-gray-300">Base de données: schoolmnaginwwwg</p>
                    </div>
                </div>
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <span class="w-8 h-8 flex items-center justify-center"><i
                                class="ri-code-s-slash-line text-secondary text-xl"></i></span>
                        <h4 class="font-semibold">Développeur</h4>
                    </div>
                    <div class="space-y-2 text-sm font-roboto">
                        <p class="text-gray-300">Développé par Friizor - ZAIDI Mohamed</p>
                        <p class="flex items-center space-x-2 text-gray-300">
                            <span class="w-4 h-4 flex items-center justify-center"><i class="ri-mail-line"></i></span>
                            <a href="mailto:moahmedzaidi768@gmail.com" class="hover:text-secondary transition-colors">
                                <span>moahmedzaidi768@gmail.com</span>
                            </a>
                        </p>
                        <p class="flex items-center space-x-2 text-gray-300">
                            <span class="w-4 h-4 flex items-center justify-center"><i class="ri-phone-line"></i></span>
                            <span>+212 551 762 190</span>
                        </p>
                        <p class="flex items-center space-x-2 text-gray-300">
                            <span class="w-4 h-4 flex items-center justify-center"><i class="ri-global-line"></i></span>
                            <a href="http://www.friizor.com" target="_blank" rel="noopener noreferrer" class="hover:text-secondary transition-colors">
                                <span>www.friizor.com</span>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-700 mt-8 pt-8 text-center">
                <div class="space-y-2">
                    <p class="text-gray-400 text-sm font-roboto">
                        © 2025 Gestion Scolarité - Application locale
                    </p>
                    <p class="text-gray-500 text-xs font-roboto">
                        Développé par Friizor - ZAIDI Mohamed - Version locale pour usage interne
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <script id="mobileMenuToggle">
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        });
    </script>
    <script id="cardHoverEffects">
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.hover\\:-translate-y-1');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>

</html>