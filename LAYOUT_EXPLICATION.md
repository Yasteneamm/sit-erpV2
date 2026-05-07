# Le Layout — Explication simple

---

## Pourquoi le fichier s'appelle `.blade.php` alors qu'il n'y a pas de PHP ?

Bonne question. En fait, il y a du PHP — mais il est deguise.

Quand tu ecris ca dans un fichier `.blade.php` :

```
@yield('content')
```

Laravel le transforme automatiquement en vrai PHP :

```php
<?php echo $__env->yieldContent('content'); ?>
```

Et quand tu ecris :

```
{{ csrf_token() }}
```

Laravel le transforme en :

```php
<?php echo e(csrf_token()); ?>
```

**Blade, c'est juste un raccourci pour ecrire du PHP sans ecrire du PHP.**

Au lieu de taper des `<?php ... ?>` partout (c'est moche et long), tu utilises des `@` et des `{{ }}` — c'est plus propre, plus court, et ca fait exactement la meme chose.

Le `.blade.php` dans le nom du fichier dit a Laravel : "attention, ce fichier contient des raccourcis Blade, traduis-les en vrai PHP avant de l'envoyer au navigateur".

Si tu mettais juste `.php`, Laravel ne comprendrait pas les `@yield`, les `@section`, etc.

---

## C'est quoi le fichier `layouts/app.blade.php` ?

C'est la **page de base** de ton application. Imagine une feuille de papier avec un cadre deja dessine :

```
+----------------------------------------------------------+
|  HEADER (barre du haut)                                  |
|  Logo SIT ERP  |  Recherche  |  Cloche  |  Profil        |
+-------------+--------------------------------------------+
|             |                                            |
|  SIDEBAR    |                                            |
|  (menu a    |   LE TROU                                  |
|  gauche)    |                                            |
|             |   C'est ici que chaque page                 |
|  Dashboard  |   met son propre contenu                   |
|  CRM        |                                            |
|  Stock      |                                            |
|  etc.       |                                            |
|             |                                            |
+-------------+--------------------------------------------+
```

Le header et le sidebar sont deja faits, finis, identiques sur toutes les pages.

Le trou au milieu (`@yield('content')`) — c'est la que chaque page met son contenu.

---

## Ce qu'il y a dans le fichier, morceau par morceau

### Morceau 1 : Le debut de la page HTML

```html
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIT ERP')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
```

- `@yield('title', 'SIT ERP')` → le titre de l'onglet dans le navigateur. Par defaut c'est "SIT ERP", mais chaque page peut le changer (ex: "Clients - SIT ERP")
- `@vite(...)` → ca charge le CSS (les couleurs, les tailles, le design) et le JavaScript. Sans ca, la page serait du texte noir sur fond blanc sans aucun style

### Morceau 2 : Le header (barre du haut)

```
[Logo SIT ERP]  [====Barre de recherche====]  [Cloche] | [Admin - AD]
```

- **Logo** : un carre indigo avec "SIT ERP" ecrit a cote
- **Barre de recherche** : un champ pour taper du texte (pour le moment il ne fait rien, c'est visuel)
- **Cloche** : un bouton notifications avec un petit point rouge (pour dire "tu as des notifs")
- **Profil** : le nom de l'utilisateur + ses initiales dans un cercle

### Morceau 3 : Le sidebar (menu a gauche)

C'est la colonne de gauche avec les liens de navigation. Il y a 2 groupes :

**Groupe "Navigation" :**
- Dashboard (la page d'accueil)
- Module Store
- Parametres

**Groupe "Modules Actifs" :**
- CRM (gestion des clients)
- Stock (gestion des articles)
- Interventions (maintenance, reparations)
- RH & Employes
- Finance
- Projets

En bas du sidebar, il y a une petite carte noire "Statut Systeme" avec un point vert qui dit "Tous les services actifs".

### Morceau 4 : Le trou (zone de contenu)

```blade
@yield('content')
```

C'est le coeur du systeme. Cette ligne dit : "ici, met le contenu que la page enfant va fournir".

Juste avant le trou, il y a aussi la gestion des **messages flash** — quand tu fais une action (ajouter un client, supprimer un article), un petit message vert "Succes !" ou rouge "Erreur !" s'affiche en haut.

---

## Comment une page utilise ce layout

Exemple : la page d'accueil (`welcome.blade.php`) :

```blade
@extends('layouts.app')           ← "utilise le squelette app.blade.php"

@section('title', 'Dashboard')    ← "met 'Dashboard' dans le titre de l'onglet"

@section('content')                ← "voici ce que tu mets dans le trou :"
    <h1>Coming Soon</h1>
@endsection                        ← "fin du contenu"
```

**`@extends`** = "j'utilise ce squelette"
**`@section`** = "voici ce que je mets dans le trou"
**`@yield`** = "ici se trouve le trou" (cote squelette)

C'est comme un puzzle : le squelette a un trou en forme de piece, et chaque page est une piece qui rentre dedans.

---

## Resume en une phrase

**`layouts/app.blade.php` c'est la page modele avec le header et le menu deja faits — chaque page dit juste "utilise ce modele" et remplit le milieu avec son propre contenu.**
