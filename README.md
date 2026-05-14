# FODE-RDC — Site Officiel

Site web officiel du **Front Opérationnel des Défenseurs des Écosystèmes Écologiques (FODE)**, une ONG environnementale basée à Goma, en République Démocratique du Congo.

## Mission

Lutter contre la déforestation, promouvoir le reboisement, protéger les écosystèmes de la région des Virunga et soutenir le développement durable des communautés locales autour du Parc National des Virunga.

## Technologies

- **Backend :** PHP (natif, sans framework)
- **Base de données :** MySQL via PDO
- **Frontend :** HTML5, CSS3, JavaScript vanilla
- **Bibliothèques :** jQuery 1.12, OwlCarousel 2, Ionicons 7.1 (CDN)
- **Serveur :** Apache / XAMPP

## Structure du projet

```
fode_rdc/
├── index.php                 # Accueil
├── login.php                 # Connexion admin
├── inscription.php           # Inscription admin
├── contact.php               # Page contact
├── blog.php                  # Blog (toutes catégories)
├── blog_details.php          # Détail d'un article
├── blog_detailsc.php         # Détail (charbonniers)
├── blog_detailsp.php         # Détail (planteurs)
├── evenement.php             # Événements
├── planteures.php            # Planteurs
├── charbonnier.php           # Charbonniers
├── videos.php                # Galerie vidéo
├── Qui Sommes-nous.php       # À propos
├── abonnement-fode.php       # Abonnement newsletter
├── admin/                    # Panneau d'administration
│   ├── index.php             # Tableau de bord
│   ├── edition.php           # Gestion des articles (CRUD)
│   ├── message.php           # Messagerie
│   ├── abonnes.php           # Gestion des abonnés
│   ├── membres.php           # Gestion des administrateurs
│   ├── social.php            # Liens sociaux et contacts
│   ├── gallery.php           # Galerie photo
│   ├── videos.php            # Gestion vidéos
│   └── assets/               # CSS, JS, images
└── pageHost/                 # Ressources partagées
    ├── db.php                # Connexion base de données
    ├── images/               # Images téléversées
    ├── gallery/              # Images de la galerie
    └── videos/               # Vidéos téléversées
```

## Installation

1. Cloner le dépôt dans le répertoire `htdocs` de XAMPP.
2. Créer une base de données MySQL nommée `foderdc`.
3. Configurer les identifiants de connexion dans `pageHost/db.php`.
4. Accéder au site via `http://localhost/fode_rdc`.

## Administration

- Accès : `login.php`
- Création de compte : `inscription.php` (code secret requis)
- Le panneau d'administration permet de gérer les articles, abonnés, messages, membres, liens sociaux, galerie photos et vidéos.

## Licence

Voir le fichier `LICENSE.txt`.