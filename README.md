# Symfony Search Forms - TP7

Projet Symfony avec formulaires de recherche d'articles utilisant MongoDB.

## Fonctionnalités

1. **Recherche par Nom** - Rechercher des articles par leur nom
2. **Recherche par Catégorie** - Filtrer les articles par catégorie
3. **Recherche par Prix** - Trouver des articles dans une plage de prix

## Prérequis

- PHP 8.1+
- Composer
- MongoDB server (local ou distant)
- Extension PHP MongoDB (`ext-mongodb`)

## Installation

### 1. Installer MongoDB

**Windows:**
- Télécharger MongoDB Community Server depuis [mongodb.com](https://www.mongodb.com/try/download/community)
- Installer et démarrer le service MongoDB

**Vérifier que MongoDB est en cours d'exécution:**
```bash
# La commande suivante devrait se connecter à MongoDB
mongosh
```

### 2. Installer l'extension PHP MongoDB

**Windows:**
- Télécharger la DLL appropriée depuis [PECL](https://pecl.php.net/package/mongodb)
- Placer `php_mongodb.dll` dans le dossier `ext` de votre installation PHP
- Ajouter `extension=mongodb` dans votre `php.ini`
- Redémarrer votre serveur web/CLI

**Vérifier l'installation:**
```bash
php -m | grep mongodb
```

### 3. Installer les dépendances Composer

```bash
cd symfony-search
composer install
```

### 4. Initialiser les données de test

```bash
php init-mongodb.php
```

Cette commande va créer:
- 3 catégories (smartphones, catégorie 2, électronique)
- 5 articles (samsung galaxy, iphox XR plus, MacBook Pro, iPad Air, AirPods Pro)

## Démarrage

### Méthode 1: Serveur PHP intégré
```bash
php -S 127.0.0.1:8000 -t public
```

### Méthode 2: Symfony CLI
```bash
symfony server:start
```

Accéder à l'application: **http://127.0.0.1:8000**

## Utilisation

### Recherche par Nom
- URL: `/`
- Entrer le nom d'un article (ex: "samsung galaxy")
- Laisser vide pour afficher tous les articles

### Recherche par Catégorie
- URL: `/art_cat/`
- Sélectionner une catégorie dans la liste déroulante
- Cliquer sur "Rechercher"

### Recherche par Prix
- URL: `/art_prix/`
- Entrer un prix minimum (ex: 1000)
- Entrer un prix maximum (ex: 4000)
- Cliquer sur "Rechercher"

## Structure du Projet

```
src/
├── Controller/
│   └── IndexController.php         # Routes de recherche
├── Document/
│   ├── Article.php                 # Model Article (MongoDB)
│   └── Category.php                # Model Category (MongoDB)
├── Entity/
│   ├── PropertySearch.php          # Entité de recherche par nom
│   ├── CategorySearch.php          # Entité de recherche par catégorie
│   └── PriceSearch.php             # Entité de recherche par prix
├── Form/
│   ├── PropertySearchType.php      # Formulaire de recherche par nom
│   ├── CategorySearchType.php      # Formulaire de recherche par catégorie
│   └── PriceSearchType.php         # Formulaire de recherche par prix
├── Repository/
│   ├── ArticleRepository.php       # Repository Article avec queries MongoDB
│   └── CategoryRepository.php      # Repository Category
└── Service/
    └── MongoDBService.php           # Service de connexion MongoDB

templates/
├── base.html.twig                   # Template de base
└── articles/
    ├── index.html.twig              # Page recherche par nom
    ├── articlesParCategorie.html.twig  # Page recherche par catégorie
    └── articlesParPrix.html.twig    # Page recherche par prix
```

## Configuration MongoDB

La configuration MongoDB se trouve dans `.env`:

```env
MONGODB_URL=mongodb://localhost:27017
MONGODB_DB=symfony_search
```

Pour utiliser une instance MongoDB distante, modifiez ces valeurs.

## Notes Techniques

- Ce projet utilise MongoDB au lieu de MySQL/PostgreSQL
- La bibliothèque `mongodb/mongodb` est utilisée directement (pas de Doctrine ODM)
- Les repositories gèrent la conversion entre documents MongoDB et objets PHP
- Bootstrap 5 est utilisé pour le design

## Dépannage

### Erreur: "Extension mongodb not found"
- Installer l'extension PHP MongoDB (voir section Installation)

### MongoDB ne se connecte pas
- Vérifier que MongoDB est démarré
- Vérifier l'URL de connexion dans `.env`

### Pages blanches
- Vérifier les logs Symfony: `var/log/dev.log`
- Activer le mode debug dans `.env`: `APP_ENV=dev`
