Studx/
│
├── assets/                     # Fichiers statiques
│   ├── css/                    # Feuilles de styles CSS
│   │   ├── main.css            # Styles principaux
│   │   ├── responsive.css      # Styles pour la responsivité
│   │   
│   ├── js/                     # Scripts JavaScript
│   │   ├── main.js             # Script principal
│   │   └── bootstrap.min.js    # Bootstrap JS
│   ├── images/                 # Images utilisées sur le site
│   └── fonts/                  # Polices personnalisées
│
├── includes/                   # Fichiers PHP réutilisables
│   ├── header.php              # En-tête HTML commun
│   ├── footer.php              # Pied de page commun
│   ├── navbar.php              # Barre de navigation
│   ├── db.php                  # Connexion à la base de données
│   └── functions.php           # Fonctions PHP globales
│
├── pages/                      # Pages principales du site
│   ├── index.php               # Page d'accueil
│   ├── profile.php             # Page de profil utilisateur
│   ├── series.php              # Liste des séries
│   ├── movies.php              # Liste des films
│   ├── podcasts.php            # Liste des podcasts
│   ├── details.php             # Détails du contenu (films, séries, podcasts)
│   ├── account.php             # Gestion du compte utilisateur
│   ├── support.php             # Page de support
│   └── contact.php             # Page de contact
│
├── uploads/                    # Dossiers pour les fichiers uploadés (images, etc.)
│   └── media/                  # Images et fichiers médias uploadés
│
├── config/                     # Fichiers de configuration
│   ├── constants.php           # Définitions des constantes globales
│   └── routes.php              # Déclaration des routes (si besoin)
│
├── .htaccess                   # Fichier de configuration Apache
├── composer.json               # Dépendances PHP via Composer
├── README.md                   # Documentation du projet
└── index.php                   # Point d'entrée principal


##Description des fichiers
    #Frontend
        assets/css/ :
            Contient les fichiers CSS pour le design et la mise en page.
        assets/js/ :
            Gère l'interactivité, comme la recherche dynamique et les animations.
        assets/images/ :
            Stocke les images statiques utilisées sur le site (logos, placeholders).
        assets/fonts/ :
            Fournit des polices personnalisées.

    #Includes
        header.php et footer.php :
            Fragments réutilisables pour l'en-tête et le pied de page.
        navbar.php :
            Barre de navigation utilisée sur toutes les pages.
        db.php :
            Gestion de la connexion à la base de données MySQL.
        functions.php :
            Regroupe des fonctions PHP utilisées dans différentes pages (authentification, validation des formulaires, etc.).

    #Pages
    Chaque page gère une fonctionnalité principale :
        index.php :
            Affiche la page d'accueil avec des sections comme "Populaire", "Nouveautés" et "Recommandés".
        login.php et register.php :
            Permettent la connexion et l'inscription des utilisateurs.
        profile.php :
            Affiche les informations utilisateur et permet de gérer les profils multiples (comme sur Netflix).
        series.php, movies.php, podcasts.php :
            Listent les séries, films et podcasts avec des filtres et options de recherche.
        details.php :
            Affiche les détails d'un contenu spécifique, avec le bouton "Regarder maintenant" ou "Écouter maintenant".
        account.php :
            Permet la gestion des abonnements et des informations personnelles.
        support.php et contact.php :
            Proposent une assistance (FAQ, formulaire de contact, etc.).

    #Backend
        db.php :
            Contient les paramètres de connexion à la base de données et initialise les requêtes SQL.
        functions.php :
            Implémente les fonctionnalités backend, comme :
                Vérification des identifiants utilisateur.
                Gestion des favoris, des likes et des profils.


##Exemple de workflow des fichiers
#Connexion d'un utilisateur :

Page : login.php
    Processus :
        Inclut header.php et db.php.
        Envoie les identifiants via POST.
        Vérifie les informations dans la table users de la base de données.
        Redirige vers index.php si succès, ou affiche une erreur.
        Ajout d'un film aux favoris :

Page : details.php
    Processus :
        Inclut db.php et functions.php.
        Enregistre l'action dans la table favorites.
        Affichage des séries :

Page : series.php
    Processus :
        Interroge la table media pour récupérer tous les contenus avec category_id correspondant à "séries".

