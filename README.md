# FloraDesk Admin

## Présentation du projet

FloraDesk Admin est une application web développée pour faciliter la gestion d'une pépinière.

Elle permet à la gérante et aux employés de gérer les plantes, suivre les commandes et consulter les indicateurs importants depuis une interface simple.

## Technologies utilisées

- PHP 8
- MySQL 8.4
- PDO
- HTML5 / CSS3
- Docker / Docker Compose
- Git / GitHub

## Installation

### 1. Cloner le projet

```bash
git clone https://github.com/rimesti09-pixel/floradesk-admin.git
cd floradesk-admin
```

### 2. Démarrer Docker

```bash
docker compose up -d
```

### 3. Importer la base de données

Ouvrir phpMyAdmin :

http://localhost:8080

Identifiants :
- Utilisateur : root
- Mot de passe : root

Sélectionner la base `floradesk` et importer dans l'ordre :

1. database/schema.sql
2. database/data.sql

### 4. Accéder à l'application

http://localhost:8000

## Fonctionnalités réalisées

### Gestion des plantes

- Affichage des plantes avec leurs catégories.
- Mise en évidence des stocks critiques.
- Recherche par nom.
- Filtrage par catégorie.
- Ajout d'une plante.
- Modification d'une plante.
- Suppression avec confirmation.
- Refus de suppression d'une plante déjà commandée.

### Gestion des commandes

- Liste des commandes avec les informations des clients.
- Calcul du total des commandes en SQL.
- Affichage du détail des commandes.

### Tableau de bord

- Nombre de références.
- Nombre d'unités en stock.
- Valeur du stock.
- Chiffre d'affaires des commandes livrées.
- Liste des plantes en stock critique.

## Sécurité

- Connexion à la base de données avec PDO.
- Requêtes préparées.
- Protection contre les injections SQL.
- Utilisation de htmlspecialchars() contre les attaques XSS.
- Validation des données côté serveur.
- Suppression et modification via POST.
- Utilisation des transactions pour la suppression.

## Structure du projet

```text
floradesk-admin/
├── database/
│   ├── schema.sql
│   └── data.sql
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── formulaire.php
├── src/
│   ├── categories.php
│   ├── plantes.php
│   ├── commandes.php
│   ├── dashboard.php
│   └── validation.php
├── index.php
├── ajouter.php
├── modifier.php
├── supprimer.php
├── commandes.php
├── detail_commande.php
├── dashboard.php
├── config.php
├── docker-compose.yml
└── README.md
```

## Captures d'écran

Les captures d'écran de l'application seront ajoutées dans cette section :

- Liste des plantes.
- Formulaire d'ajout.
- Recherche et filtrage.
- Liste des commandes.
- Détail d'une commande.
- Tableau de bord.
- Messages de confirmation et d'erreur.

## Auteur

Projet réalisé dans le cadre du sprint PHP à YouCode Safi.

GitHub : https://github.com/rimesti09-pixel/floradesk-admin