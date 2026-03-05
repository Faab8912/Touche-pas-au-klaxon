# Touche Pas Au Klaxon

Application MVC PHP de covoiturage interne pour entreprise multi-sites.

---

## Description

Application web permettant aux employés d'une entreprise de créer et gérer des trajets de covoiturage entre les différentes agences.

### Fonctionnalités principales

- Authentification sécurisée (login/logout)
- Création de trajets entre agences
- Modification et suppression de ses propres trajets
- Consultation des trajets disponibles
- Gestion des places disponibles
- Interface responsive avec Bootstrap
- Messages flash pour les notifications

---

## Technologies utilisées

- **Backend:** PHP 8.5.3
- **Base de données:** MySQL 9.5.0
- **Frontend:** Bootstrap 5.3, Font Awesome 6.4
- **Architecture:** MVC (Model-View-Controller)
- **Gestionnaire de dépendances:** Composer

---

## Installation

### Prérequis

- PHP >= 8.0
- MySQL >= 5.7
- Composer

### Étapes d'installation

1. **Cloner le projet**

cd ~/php-projects
git clone [url-du-repo]
cd touche-pas-au-klaxon

2. **Installer les dépendances**

composer install

3. **Créer la base de données**

mysql -u root -p

sql
CREATE DATABASE touche_pas_au_klaxon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE touche_pas_au_klaxon;

-- Créer les tables (voir database/schema.sql)

4. **Configurer la connexion**

Modifier `config/database.php` avec vos identifiants MySQL.

5. **Lancer le serveur**

php -S localhost:8000 -t public

6. **Accéder à l'application**

http://localhost:8000

---

## Structure du projet

touche-pas-au-klaxon/
├── app/
│ ├── controllers/ # Contrôleurs MVC
│ │ ├── TrajetController.php
│ │ └── AuthController.php
│ ├── models/ # Modèles de données
│ │ └── Trajet.php
│ └── views/ # Vues (templates)
│ ├── layouts/ # Header et Footer
│ ├── trajets/ # Vues des trajets
│ └── auth/ # Vue de login
├── config/ # Configuration
│ └── database.php # Connexion BDD
├── database/ # Scripts SQL
├── public/ # Point d'entrée web
│ ├── css/
│ ├── js/
│ ├── images/
│ ├── .htaccess
│ └── index.php # Point d'entrée
├── vendor/ # Dépendances Composer
├── Router.php # Routeur principal
├── composer.json # Configuration Composer
└── README.md # Documentation

---

## Comptes de test

### Compte employé

- **Email:** alexandre.martin@email.fr
- **Mot de passe:** password123

### Compte administrateur

- **Email:** admin@touche-pas-au-klaxon.fr
- **Mot de passe:** password123

---

## Utilisation

### Créer un trajet

1. Se connecter avec un compte employé
2. Cliquer sur "Créer un trajet"
3. Remplir le formulaire:
   - Agence de départ
   - Agence d'arrivée
   - Date et heure de départ
   - Date et heure d'arrivée
   - Nombre de places disponibles
4. Valider

### Modifier un trajet

- Seul le créateur du trajet ou un administrateur peut le modifier
- Cliquer sur "Modifier" depuis la page de détail
- Modifier les informations
- Enregistrer

### Supprimer un trajet

- Seul le créateur du trajet ou un administrateur peut le supprimer
- Cliquer sur "Supprimer" depuis la page de détail
- Confirmer la suppression

---

## Palette de couleurs

- **Primaire:** #0074c7
- **Secondaire:** #00497c
- **Fond clair:** #f1f8fc
- **Texte:** #384050
- **Succès:** #82b864
- **Danger:** #cd2c2e

---

## Sécurité

- Mots de passe hashés avec `password_hash()` (bcrypt)
- Protection CSRF à implémenter en production
- Validation des données côté serveur et client
- Sessions PHP sécurisées
- Requêtes préparées PDO (protection SQL injection)

---

## Améliorations futures

- Système de réservation de places
- Notifications par email
- Historique des trajets
- Export PDF des trajets
- API REST pour application mobile
- Gestion des utilisateurs par admin
- Statistiques de covoiturage.
