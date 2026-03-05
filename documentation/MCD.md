# Modèle Conceptuel de Données (MCD)

## Touche Pas Au Klaxon

## Entités

### AGENCE

- id (Clé primaire)
- nom (Unique)
- created_at

### EMPLOYE

- id (Clé primaire)
- nom
- prenom
- email (Unique)
- telephone
- mot_de_passe
- role (employe/admin)
- created_at

### TRAJET

- id (Clé primaire)
- agence_depart_id (Clé étrangère → AGENCE)
- agence_arrivee_id (Clé étrangère → AGENCE)
- date_heure_depart
- date_heure_arrivee
- places_total
- places_disponibles
- employe_id (Clé étrangère → EMPLOYE)
- created_at
- updated_at

## Relations

**AGENCE → TRAJET (départ)**

- Cardinalité: 1,N
- Une agence peut être le point de départ de plusieurs trajets

**AGENCE → TRAJET (arrivée)**

- Cardinalité: 1,N
- Une agence peut être le point d'arrivée de plusieurs trajets

**EMPLOYE → TRAJET**

- Cardinalité: 1,N
- Un employé peut créer plusieurs trajets

## Contraintes d'intégrité

- agence_depart_id ≠ agence_arrivee_id
- date_heure_arrivee > date_heure_depart
- places_disponibles ≤ places_total
- places_total > 0
- places_disponibles ≥ 0

## Schéma visuel

        AGENCE
          |
          | 1,N (départ)
          |
        TRAJET ---------- 1,N ---------- AGENCE
          |                              (arrivée)
          | 1,N
          |
       EMPLOYE
