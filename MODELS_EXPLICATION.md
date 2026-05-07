# C'est quoi un Model ? (version bebe)

---

## Imagine un tableau Excel

Ta base de donnees, c'est comme un fichier Excel avec plusieurs feuilles :
- Une feuille "clients"
- Une feuille "contacts"
- Une feuille "articles"
- etc.

Chaque feuille a des colonnes (nom, email, telephone...) et des lignes (chaque ligne = un enregistrement).

**Un Model, c'est la telecommande de chaque feuille.**

Au lieu d'ecrire du SQL a la main comme :

```sql
SELECT * FROM clients WHERE ville = 'Alger';
```

Tu ecris en PHP :

```php
Client::where('ville', 'Alger')->get();
```

C'est plus lisible, plus sur, et Laravel s'occupe de tout le SQL derriere toi.

---

## A quoi sert chaque Model dans SIT-ERP ?

| Model | Table | Il represente quoi ? |
|-------|-------|----------------------|
| **User** | `users` | Un compte utilisateur qui peut se connecter a l'application |
| **Client** | `clients` | Une entreprise cliente de Solutions IT |
| **Contact** | `contacts` | Une personne (directeur, technicien...) dans une entreprise cliente |
| **Employee** | `employees` | Un employe de Solutions IT |
| **Article** | `articles` | Un produit ou une piece dans le catalogue/stock |
| **Module** | `modules` | Un module de l'application (CRM, Stock, Interventions...) |
| **AuditLog** | `audit_logs` | Une trace de qui a fait quoi dans l'application |

---

## Les 3 trucs importants dans un Model

### 1. `$fillable` — la liste des champs autorisees

C'est comme un videur de boite de nuit. Seuls les champs listes dans `$fillable` peuvent etre remplis quand tu crees ou modifies un enregistrement.

```php
protected $fillable = ['raison_sociale', 'ville', 'email'];
```

Si quelqu'un essaie d'injecter un champ bizarre (genre `is_admin`), Laravel le bloque. Ca s'appelle la **protection contre l'assignation de masse**.

### 2. `casts()` — la conversion automatique des types

La base de donnees stocke tout en texte ou en chiffres bruts. Les casts disent a Laravel : "quand tu lis ce champ, convertis-le en tel type PHP".

```php
protected function casts(): array
{
    return [
        'is_active' => 'boolean',       // "1" en BDD → true en PHP
        'prix_unitaire' => 'decimal:2',  // stocke comme nombre a 2 decimales
        'date_embauche' => 'date',       // string → objet Carbon (pour manipuler les dates)
        'anciennes_valeurs' => 'array',  // JSON en BDD → tableau PHP
    ];
}
```

### 3. Les Relations — les liens entre les tables

C'est le coeur du systeme. Au lieu de faire des JOIN SQL compliques, tu declares les liens une seule fois et ensuite tu navigues comme un GPS.

**hasMany** = "j'ai plusieurs..."
```php
// Dans Client.php
public function contacts()
{
    return $this->hasMany(Contact::class);
}

// Utilisation : $client->contacts  → tous les contacts de ce client
```

**belongsTo** = "j'appartiens a..."
```php
// Dans Contact.php
public function client()
{
    return $this->belongsTo(Client::class);
}

// Utilisation : $contact->client  → l'entreprise de ce contact
```

**hasOne** = "j'ai un seul..."
```php
// Dans User.php
public function employee()
{
    return $this->hasOne(Employee::class);
}

// Utilisation : $user->employee  → le profil employe de cet utilisateur
```

---

## La carte des relations de SIT-ERP

```
User
 ├── hasOne ──→ Employee      (un user a un profil employe)
 └── hasMany ─→ AuditLog      (un user a plusieurs logs)

Client
 └── hasMany ─→ Contact        (un client a plusieurs contacts)

Contact
 └── belongsTo → Client        (un contact appartient a un client)

Employee
 └── belongsTo → User          (un employe appartient a un user)

AuditLog
 └── belongsTo → User          (un log appartient a un user)

Article   → pas de relation (independant)
Module    → pas de relation (independant)
```

---

## SoftDeletes — la corbeille

Certains models utilisent `SoftDeletes`. Ca veut dire que quand tu "supprimes" un client, il n'est pas vraiment supprime de la base de donnees. Laravel ajoute juste une date dans la colonne `deleted_at`.

```php
use SoftDeletes;  // active la corbeille
```

- `$client->delete()` → met la date dans `deleted_at` (il disparait des requetes normales)
- `Client::withTrashed()->get()` → recupere tout, meme les supprimes
- `$client->restore()` → annule la suppression

**Qui utilise SoftDeletes ?** Client, Contact, Employee, Article.
**Qui ne l'utilise pas ?** User, Module, AuditLog.

---

## Ce qui se passe derriere (les technologies)

### Eloquent ORM

"ORM" veut dire **Object-Relational Mapping**. C'est la couche de Laravel qui transforme les tables SQL en objets PHP. Quand tu ecris `Client::find(1)`, Eloquent :

1. Construit la requete SQL : `SELECT * FROM clients WHERE id = 1`
2. Envoie la requete a MySQL
3. Recoit le resultat
4. Le transforme en objet PHP `Client` avec des proprietes (`$client->ville`, etc.)

Tu ne vois jamais le SQL. Eloquent le fait pour toi.

### Le pattern Active Record

Chaque model suit le pattern **Active Record** : l'objet lui-meme sait comment se sauvegarder, se mettre a jour, et se supprimer.

```php
$client = new Client();
$client->raison_sociale = 'Sonatrach';
$client->ville = 'Alger';
$client->save();  // l'objet s'enregistre lui-meme en BDD
```

### Convention over Configuration

Laravel devine tout seul les noms des tables :
- Model `Client` → table `clients`
- Model `AuditLog` → table `audit_logs`
- Model `Employee` → table `employees`

Il convertit le nom du Model (CamelCase) en nom de table (snake_case + pluriel). Tu n'as rien a configurer.

### Le Lazy Loading et Eager Loading

Quand tu fais `$client->contacts`, Laravel execute la requete SQL **a ce moment-la** (lazy loading = chargement paresseux).

Si tu veux charger les contacts en meme temps que le client (pour eviter plein de requetes) :

```php
$clients = Client::with('contacts')->get();  // eager loading = chargement anticipe
```

C'est une optimisation de performance. Au lieu de faire 1 requete par client pour ses contacts (N+1 requetes), ca fait seulement 2 requetes au total.

---

## Resume en une phrase

**Un Model = une classe PHP qui represente une table de ta base de donnees, avec ses champs autorises, ses conversions de types, et ses liens vers les autres tables.**
