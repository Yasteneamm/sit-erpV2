# SIT-ERP — Schéma des Migrations

Documentation complète de toutes les tables de la base de données du projet SIT-ERP.

---

## 1. Table `users` (modification)

> Gère les comptes utilisateurs de l'application. La table est créée par Laravel/Jetstream, cette migration ajoute uniquement le champ de désactivation.

| Colonne          | Type         | Obligatoire | Remarque                          |
|------------------|--------------|-------------|-----------------------------------|
| id               | bigint (PK)  | oui         | Auto-incrémenté                   |
| name             | string       | oui         | Nom de l'utilisateur              |
| email            | string       | oui         | Unique                            |
| email_verified_at| timestamp    | non         | Date de vérification email        |
| password         | string       | oui         | Mot de passe hashé                |
| **is_active**    | **boolean**  | **oui**     | **Ajouté — défaut : true**        |
| remember_token   | string       | non         | Token de session persistante      |
| created_at       | timestamp    | non         | Automatique                       |
| updated_at       | timestamp    | non         | Automatique                       |

**Relations :** Aucune clé étrangère sortante.

---

## 2. Table `clients`

> Stocke les entreprises clientes de Solutions IT Algérie. Chaque client représente une société avec laquelle l'entreprise travaille.

| Colonne         | Type         | Obligatoire | Remarque                          |
|-----------------|--------------|-------------|-----------------------------------|
| id              | bigint (PK)  | oui         | Auto-incrémenté                   |
| raison_sociale  | string       | oui         | Nom officiel de l'entreprise      |
| secteur         | string       | non         | Secteur d'activité                |
| ville           | string       | oui         | Ville du client                   |
| adresse         | string       | non         | Adresse complète                  |
| telephone       | string       | non         | Numéro de téléphone               |
| email           | string       | non         | Email de contact                  |
| created_at      | timestamp    | non         | Automatique                       |
| updated_at      | timestamp    | non         | Automatique                       |
| deleted_at      | timestamp    | non         | Suppression douce (SoftDeletes)   |

**Relations :** Aucune clé étrangère sortante. Référencée par `contacts.client_id`.

---

## 3. Table `contacts`

> Stocke les personnes de contact au sein de chaque entreprise cliente. Un client peut avoir plusieurs contacts (directeur, technicien, comptable, etc.).

| Colonne    | Type         | Obligatoire | Remarque                          |
|------------|--------------|-------------|-----------------------------------|
| id         | bigint (PK)  | oui         | Auto-incrémenté                   |
| client_id  | bigint (FK)  | oui         | Référence vers `clients.id`       |
| nom        | string       | oui         | Nom du contact                    |
| prenom     | string       | non         | Prénom du contact                 |
| poste      | string       | non         | Poste occupé dans l'entreprise    |
| telephone  | string       | non         | Numéro de téléphone               |
| email      | string       | non         | Email du contact                  |
| created_at | timestamp    | non         | Automatique                       |
| updated_at | timestamp    | non         | Automatique                       |
| deleted_at | timestamp    | non         | Suppression douce (SoftDeletes)   |

**Relations :** `client_id` → `clients.id` (CASCADE on delete)

---

## 4. Table `employees`

> Représente les employés de Solutions IT Algérie. Un employé peut être lié à un compte utilisateur pour accéder à l'application, ou exister sans compte.

| Colonne       | Type         | Obligatoire | Remarque                          |
|---------------|--------------|-------------|-----------------------------------|
| id            | bigint (PK)  | oui         | Auto-incrémenté                   |
| user_id       | bigint (FK)  | non         | Référence vers `users.id`         |
| nom           | string       | oui         | Nom de l'employé                  |
| prenom        | string       | oui         | Prénom de l'employé               |
| poste         | string       | non         | Poste occupé                      |
| departement   | string       | non         | Département (technique, commercial…) |
| telephone     | string       | non         | Numéro de téléphone               |
| date_embauche | date         | non         | Date d'entrée dans l'entreprise   |
| created_at    | timestamp    | non         | Automatique                       |
| updated_at    | timestamp    | non         | Automatique                       |
| deleted_at    | timestamp    | non         | Suppression douce (SoftDeletes)   |

**Relations :** `user_id` → `users.id` (CASCADE on delete, nullable)

---

## 5. Table `articles`

> Catalogue des produits, pièces et équipements gérés par l'entreprise. Utilisée pour le suivi du stock et la facturation.

| Colonne        | Type           | Obligatoire | Remarque                          |
|----------------|----------------|-------------|-----------------------------------|
| id             | bigint (PK)    | oui         | Auto-incrémenté                   |
| reference      | string         | oui         | Unique — code de référence        |
| designation    | string         | oui         | Nom/description de l'article      |
| categorie      | string         | non         | Catégorie de l'article            |
| unite          | string         | oui         | Défaut : 'unité'                  |
| prix_unitaire  | decimal(10,2)  | oui         | Défaut : 0.00                     |
| stock_actuel   | integer        | oui         | Défaut : 0                        |
| seuil_minimum  | integer        | oui         | Défaut : 5 — alerte stock bas     |
| created_at     | timestamp      | non         | Automatique                       |
| updated_at     | timestamp      | non         | Automatique                       |
| deleted_at     | timestamp      | non         | Suppression douce (SoftDeletes)   |

**Relations :** Aucune clé étrangère.

---

## 6. Table `modules`

> Définit les modules fonctionnels de l'application (CRM, Stock, Interventions…). Permet d'activer/désactiver des sections et de contrôler l'ordre d'affichage dans la sidebar.

| Colonne     | Type         | Obligatoire | Remarque                          |
|-------------|--------------|-------------|-----------------------------------|
| id          | bigint (PK)  | oui         | Auto-incrémenté                   |
| nom         | string       | oui         | Unique — nom du module            |
| slug        | string       | oui         | Unique — identifiant URL          |
| description | text         | non         | Description du module             |
| is_active   | boolean      | oui         | Défaut : true                     |
| ordre       | integer      | oui         | Défaut : 0 — ordre dans la sidebar|
| created_at  | timestamp    | non         | Automatique                       |
| updated_at  | timestamp    | non         | Automatique                       |

**Relations :** Aucune clé étrangère. Pas de SoftDeletes.

---

## 7. Table `audit_logs`

> Journal de traçabilité de toutes les actions effectuées dans l'application. Enregistre qui a fait quoi, quand, et les valeurs avant/après modification. Indispensable pour la conformité et le débogage.

| Colonne            | Type         | Obligatoire | Remarque                          |
|--------------------|--------------|-------------|-----------------------------------|
| id                 | bigint (PK)  | oui         | Auto-incrémenté                   |
| user_id            | bigint (FK)  | non         | Référence vers `users.id`         |
| action             | string       | oui         | Ex : 'created', 'updated', 'deleted' |
| model_type         | string       | non         | Ex : 'App\Models\Client'          |
| model_id           | bigint       | non         | ID de l'enregistrement concerné   |
| anciennes_valeurs  | json         | non         | Valeurs avant modification        |
| nouvelles_valeurs  | json         | non         | Valeurs après modification        |
| ip_address         | string       | non         | Adresse IP de l'utilisateur       |
| user_agent         | string       | non         | Navigateur/agent de l'utilisateur |
| created_at         | timestamp    | non         | Automatique                       |
| updated_at         | timestamp    | non         | Automatique                       |

**Relations :** `user_id` → `users.id` (CASCADE on delete, nullable). Pas de SoftDeletes.

---

## 8. Table `notifications`

> Table standard de Laravel pour les notifications (email, base de données, etc.). Créée uniquement si elle n'existe pas déjà (Jetstream peut la créer). Utilisée pour envoyer des alertes aux utilisateurs du CRM.

| Colonne          | Type         | Obligatoire | Remarque                          |
|------------------|--------------|-------------|-----------------------------------|
| id               | uuid (PK)    | oui         | Identifiant unique UUID           |
| type             | string       | oui         | Classe de notification            |
| notifiable_type  | string       | oui         | Type du modèle notifiable         |
| notifiable_id    | bigint       | oui         | ID du modèle notifiable           |
| data             | text         | oui         | Contenu de la notification (JSON) |
| read_at          | timestamp    | non         | Date de lecture                   |
| created_at       | timestamp    | non         | Date de création                  |

**Relations :** Relation polymorphe via `notifiable_type` + `notifiable_id`. Pas de SoftDeletes.

---

## Résumé des relations

```
users ──────────── 1:N ──────────── employees (user_id)
users ──────────── 1:N ──────────── audit_logs (user_id)
clients ────────── 1:N ──────────── contacts (client_id)
users ──────────── 1:N ──────────── notifications (notifiable polymorphe)
```
