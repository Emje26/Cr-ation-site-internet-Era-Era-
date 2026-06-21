# Era Era — Site e-commerce (MVC PHP)

Site commercial **Era Era** construit sur une architecture **MVC en PHP pur**
(sans framework lourd), pensé pour être **transférable vers WooCommerce / WordPress**
si besoin : même langage (PHP), même type de base (MySQL/MariaDB), et un schéma de
données qui reprend le vocabulaire WooCommerce (produits, catégories, commandes, SKU…).

## Pourquoi PHP ?

WordPress et WooCommerce sont écrits en PHP. Choisir PHP ici permet de réutiliser
directement la logique métier, le schéma de base de données et les modèles lors d'une
éventuelle migration, sans réécriture dans un autre langage.

## Architecture

```
.
├── public/                 # Racine web (seul dossier exposé)
│   ├── index.php           # Front controller (point d'entrée unique)
│   ├── .htaccess           # Réécriture d'URL vers index.php
│   ├── css/style.css       # Styles
│   └── js/app.js           # JS léger
├── app/
│   ├── Core/               # Noyau du framework
│   │   ├── App.php         # Bootstrap + config
│   │   ├── Router.php      # Routeur (routes dynamiques {id})
│   │   ├── Controller.php  # Contrôleur de base (rendu des vues)
│   │   ├── Model.php       # Modèle de base (CRUD via PDO)
│   │   ├── Database.php    # Connexion PDO (singleton)
│   │   └── helpers.php     # Fonctions utilitaires (e(), url(), price()…)
│   ├── Controllers/        # HomeController, ProductController, CartController
│   ├── Models/             # Product, Category
│   └── Views/              # Templates (layouts, home, products, cart, errors)
├── config/config.php       # Configuration (surchargée par variables d'env)
├── routes/web.php          # Définition des routes
├── database/
│   ├── schema.sql          # Création des tables (MySQL)
│   └── seed.sql            # Données de démonstration
└── composer.json           # Autoload PSR-4 + script de lancement
```

Le flux **MVC** : `public/index.php` → `Router` → `Controller` → `Model` (données)
→ `View` (rendu HTML dans le layout).

## Installation

### 1. Base de données (optionnelle pour tester l'affichage)

```bash
mysql -u root -p -e "CREATE DATABASE eraera CHARACTER SET utf8mb4;"
mysql -u root -p eraera < database/schema.sql
mysql -u root -p eraera < database/seed.sql
```

### 2. Configuration

```bash
cp .env.example .env   # puis adaptez les identifiants MySQL
```

> Sans variables d'environnement, les valeurs par défaut de `config/config.php`
> sont utilisées. Le site s'affiche même sans base configurée (les listes de
> produits sont simplement vides).

### 3. Lancement en local

```bash
php -S localhost:8000 -t public
# ou : composer serve
```

Puis ouvrez http://localhost:8000

## Routes principales

| Méthode | URL                    | Action                          |
|---------|------------------------|---------------------------------|
| GET     | `/`                    | Page d'accueil + produits phares |
| GET     | `/produits`            | Catalogue (filtre `?categorie=`) |
| GET     | `/produits/{id}`       | Fiche produit                   |
| GET     | `/panier`              | Panier                          |
| POST    | `/panier/ajouter`      | Ajouter au panier               |
| POST    | `/panier/supprimer`    | Retirer du panier               |
| GET/POST| `/contact`             | Formulaire de contact           |

## Migration vers WooCommerce

Le schéma `database/schema.sql` utilise les notions WooCommerce (produit, catégorie,
SKU, prix, statut `publish`, commandes). Pour migrer :

1. Installer WordPress + WooCommerce sur le même serveur PHP/MySQL.
2. Importer les produits via un mapping des tables `ee_products` → produits WooCommerce
   (CSV d'import WooCommerce ou script).
3. Réutiliser le thème/CSS (`public/css/style.css`) comme base graphique.
```
