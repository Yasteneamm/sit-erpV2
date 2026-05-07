# Prompts Exemplaires — SIT ERP Module Gestion de Stock

> Chaque personne copie le prompt qui correspond a sa tache, remplace les `[...]` par ses propres valeurs, et le donne a l'IA (Claude, Codex, etc.).
>
> **Important :** execute les prompts dans l'ordre (Migration → Model → Controller → Vues → Routes).

---

## Informations du projet (a inclure dans chaque prompt)

Avant chaque prompt, colle ce bloc de contexte :

```
Je travaille sur un projet Laravel 12 qui se trouve dans C:\xampp\htdocs\sit-erp.
La base de donnees s'appelle "sit-erp" (MySQL, XAMPP, root, pas de mot de passe).
Le projet utilise Tailwind CSS 4 via Vite et des composants Blade anonymes.
Toutes les vues utilisent @extends('layouts.app').
Les composants reutilisables sont dans resources/views/components/ :
- <x-page-header title="..." description="..."> ... </x-page-header>
- <x-btn-primary icon="...">Texte</x-btn-primary>
- <x-btn-secondary icon="...">Texte</x-btn-secondary>
- <x-search-bar placeholder="..." />
- <x-form-input name="..." label="..." type="..." placeholder="..." required icon="..." />
- <x-form-select name="..." label="..." :options="[...]" placeholder="..." />
- <x-metric-card value="..." label="..." description="..." color="..." icon="..." :alert="false" />
- <x-status-badge status="..." />
- <x-data-table :headers="[...]"> <tr>...</tr> <x-slot:footer>...</x-slot:footer> </x-data-table>
- <x-pagination :paginator="$variable" />
```

---

---

## PROMPT 1 — Creer une Migration

```
[Coller le bloc contexte ci-dessus]

Cree moi une migration Laravel pour la table "[NOM_TABLE]".

La table contient les colonnes suivantes :

| Colonne       | Type          | Details                              |
|---------------|---------------|--------------------------------------|
| [colonne_1]   | [type]        | [details : obligatoire/optionnel, defaut, unique, FK...] |
| [colonne_2]   | [type]        | [details]                            |
| [colonne_3]   | [type]        | [details]                            |
| ...           | ...           | ...                                  |

[Si SoftDeletes] La table utilise SoftDeletes (colonne deleted_at).
[Si FK] La colonne [colonne_x] est une cle etrangere vers la table [autre_table].id avec constrained()->cascadeOnDelete() [ou nullOnDelete()].

Genere le fichier dans database/migrations/ avec la commande artisan appropriee.
Montre moi le code complet de la migration.
Apres, lance "php artisan migrate" pour creer la table.
```

**Exemple rempli (P1 - Categories) :**

```
[Bloc contexte]

Cree moi une migration Laravel pour la table "categories".

La table contient les colonnes suivantes :

| Colonne     | Type      | Details                                  |
|-------------|-----------|------------------------------------------|
| id          | bigint    | Cle primaire, auto-increment             |
| nom         | string    | Obligatoire, unique                      |
| description | text      | Optionnel (nullable)                     |

La table utilise SoftDeletes (colonne deleted_at).

Genere le fichier dans database/migrations/ avec la commande artisan appropriee.
Montre moi le code complet de la migration.
Apres, lance "php artisan migrate" pour creer la table.
```

---

---

## PROMPT 2 — Creer un Model

```
[Coller le bloc contexte ci-dessus]

Cree moi un model Laravel dans app/Models/[NomModel].php pour la table "[nom_table]".

Specs du model :
- [Utilise / N'utilise pas] SoftDeletes
- fillable : [colonne_1, colonne_2, colonne_3, ...]
- Casts : [colonne_x → type, colonne_y → type] (si applicable)
- Relations :
    - [nomRelation]() → [belongsTo/hasMany/hasOne]([AutreModel]::class)
    - [nomRelation]() → [belongsTo/hasMany/hasOne]([AutreModel]::class)

[Si evenement automatique]
Quand un [NomModel] est cree, il faut automatiquement creer un enregistrement dans la table [autre_table] avec les valeurs suivantes :
- [colonne] = [valeur]
Utilise la methode booted() avec static::created().

Montre moi le code complet du model.
```

**Exemple rempli (P2 - Produit) :**

```
[Bloc contexte]

Cree moi un model Laravel dans app/Models/Produit.php pour la table "produits".

Specs du model :
- Utilise SoftDeletes
- fillable : reference, designation, prix_unitaire, unite_mesure, seuil_alerte, categorie_id
- Casts : prix_unitaire → decimal:2
- Relations :
    - categorie() → belongsTo(Categorie::class)
    - stock() → hasOne(Stock::class)
    - mouvements() → hasMany(MouvementStock::class)

Quand un Produit est cree, il faut automatiquement creer un enregistrement dans la table stocks avec :
- quantite_disponible = 0
- derniere_maj = now()
Utilise la methode booted() avec static::created().

Montre moi le code complet du model.
```

---

---

## PROMPT 3 — Creer un Controller CRUD

```
[Coller le bloc contexte ci-dessus]

Cree moi un controller Laravel dans app/Http/Controllers/[NomController].php
pour gerer le CRUD de l'entite [NomEntite] (table [nom_table]).

Le controller doit avoir ces methodes :
- index()    → liste tous les [entites] [avec les relations : relation1, relation2]
- create()   → affiche le formulaire de creation [passer $variables au formulaire si besoin]
- store()    → enregistre un nouveau [entite] en BDD
- show($id)  → affiche le detail d'un [entite] [avec les relations : relation1, relation2]
- edit($id)  → affiche le formulaire de modification
- update($id)→ met a jour le [entite] en BDD
- destroy($id)→ supprime le [entite] (soft delete)

[Si methode supplementaire]
- [nomMethode]($id) → [description de ce que fait la methode]

Regles de validation pour store() et update() :
- [champ_1] : [regles, ex: required|string|max:100|unique:nom_table]
- [champ_2] : [regles, ex: nullable|email|max:255]
- [champ_3] : [regles, ex: required|exists:autre_table,id]

[Si logique metier speciale]
La methode [nomMethode]() doit :
1. [etape 1]
2. [etape 2]
3. [etape 3]

Chaque methode redirige vers la bonne vue :
- index → return view('[dossier].index', compact('[entites]'))
- create → return view('[dossier].create')
- store → redirect()->route('[dossier].index')->with('success', '...')
- show → return view('[dossier].show', compact('[entite]'))
- edit → return view('[dossier].edit', compact('[entite]'))
- update → redirect()->route('[dossier].index')->with('success', '...')
- destroy → redirect()->route('[dossier].index')->with('success', '...')

Montre moi le code complet du controller.
```

**Exemple rempli (P1 - CategorieController) :**

```
[Bloc contexte]

Cree moi un controller Laravel dans app/Http/Controllers/CategorieController.php
pour gerer le CRUD de l'entite Categorie (table categories).

Le controller doit avoir ces methodes :
- index()     → liste toutes les categories
- create()    → affiche le formulaire de creation
- store()     → enregistre une nouvelle categorie en BDD
- show($id)   → affiche le detail d'une categorie avec ses produits (relation produits)
- edit($id)   → affiche le formulaire de modification
- update($id) → met a jour la categorie en BDD
- destroy($id)→ supprime la categorie (soft delete)

Regles de validation pour store() et update() :
- nom : required|string|max:100|unique:categories,nom
- description : nullable|string

Chaque methode redirige vers la bonne vue :
- index → return view('categories.index', compact('categories'))
- create → return view('categories.create')
- store → redirect()->route('categories.index')->with('success', 'Categorie creee')
- show → return view('categories.show', compact('categorie'))
- edit → return view('categories.edit', compact('categorie'))
- update → redirect()->route('categories.index')->with('success', 'Categorie modifiee')
- destroy → redirect()->route('categories.index')->with('success', 'Categorie supprimee')

Montre moi le code complet du controller.
```

---

---

## PROMPT 4 — Creer les Vues Blade (les 4 pages)

```
[Coller le bloc contexte ci-dessus]

Cree moi les 4 vues Blade pour l'entite [NomEntite] dans le dossier resources/views/[dossier]/.
Chaque vue utilise @extends('layouts.app') et les composants Blade du projet.

---

### VUE 1 : [dossier]/index.blade.php — Liste de tous les [entites]

En haut de la page :
- Utilise <x-page-header title="[Titre]" description="[Description]">
- Un bouton <x-btn-primary> "[+ Ajouter un ...]" qui redirige vers la page create

Ensuite un tableau avec <x-data-table> :
- Colonnes (headers) : [Colonne1, Colonne2, Colonne3, ..., Actions]
- Chaque ligne affiche les donnees d'un [entite] (boucle @foreach)
- La colonne Actions contient :
    - Un lien "Voir" vers la page show
    - Un lien "Modifier" vers la page edit
    - Un formulaire de suppression (method DELETE) avec un bouton "Supprimer"
- Si la liste est vide, afficher un message "Aucun [entite] enregistre"
- En footer du tableau : <x-slot:footer> avec le texte "Showing X to Y of Z items" et les boutons Prev/Next

[Si des colonnes speciales]
- La colonne "[nom]" affiche la relation : $[entite]->[relation]->[champ]
- La colonne "Statut" utilise <x-status-badge :status="$[entite]->[champ]" />

---

### VUE 2 : [dossier]/create.blade.php — Formulaire d'ajout

En haut : <x-page-header title="Nouveau [entite]">

Un formulaire (method POST, action route('[dossier].store')) avec @csrf contenant :
- <x-form-input name="[champ1]" label="[Label1]" placeholder="[placeholder]" required />
- <x-form-input name="[champ2]" label="[Label2]" placeholder="[placeholder]" />
- <x-form-select name="[champ3]" label="[Label3]" :options="$[options]" placeholder="Choisir..." />
[Lister tous les champs du formulaire]

En bas du formulaire :
- <x-btn-secondary href="{{ route('[dossier].index') }}">Annuler</x-btn-secondary>
- <x-btn-primary type="submit">Enregistrer</x-btn-primary>

---

### VUE 3 : [dossier]/edit.blade.php — Formulaire de modification

Meme structure que create.blade.php avec ces differences :
- Titre : "Modifier le [entite]"
- Formulaire en PUT : @method('PUT'), action route('[dossier].update', $[entite])
- Tous les champs sont pre-remplis avec les valeurs actuelles : value="{{ $[entite]->[champ] }}"
- Le bouton submit dit "Mettre a jour" au lieu de "Enregistrer"

---

### VUE 4 : [dossier]/show.blade.php — Detail d'un [entite]

En haut :
- Un lien "Retour a la liste" vers la page index
- <x-page-header title="[Entite] : {{ $[entite]->[champ_principal] }}">

Afficher toutes les informations :
- [Champ1] : {{ $[entite]->[champ1] }}
- [Champ2] : {{ $[entite]->[champ2] }}
[Lister tous les champs a afficher]

[Si sous-tableau de relation]
Un sous-titre "[Relations] ([nombre])" puis un <x-data-table> qui liste les elements lies.
Boucle @foreach($[entite]->[relation] as $item).

En bas :
- <x-btn-primary href="{{ route('[dossier].edit', $[entite]) }}">Modifier</x-btn-primary>
- Un formulaire DELETE pour supprimer

---

Montre moi le code complet des 4 fichiers.
Utilise les composants du projet (x-page-header, x-btn-primary, x-btn-secondary, x-data-table, x-form-input, x-form-select, x-status-badge, x-search-bar).
Le style doit correspondre exactement au prototype du projet.
```

**Exemple rempli (P1 - Categories) :**

```
[Bloc contexte]

Cree moi les 4 vues Blade pour l'entite Categorie dans le dossier resources/views/categories/.
Chaque vue utilise @extends('layouts.app') et les composants Blade du projet.

---

### VUE 1 : categories/index.blade.php

En haut :
- <x-page-header title="Categories" description="Gerer les categories de produits.">
- Un bouton <x-btn-primary> "+ Ajouter" qui redirige vers route('categories.create')

Tableau avec <x-data-table> :
- Colonnes : Nom, Description, Actions
- Boucle @foreach($categories as $categorie)
- Actions : Voir (lien show), Modifier (lien edit), Supprimer (formulaire DELETE)
- Message "Aucune categorie enregistree" si vide
- Footer avec pagination statique

---

### VUE 2 : categories/create.blade.php

- <x-page-header title="Nouvelle categorie">
- Formulaire POST vers route('categories.store') avec @csrf
- <x-form-input name="nom" label="Nom" placeholder="ex: Informatique" required />
- <x-form-input name="description" label="Description" placeholder="Description optionnelle" />
- Boutons : Annuler (vers index), Enregistrer (submit)

---

### VUE 3 : categories/edit.blade.php

- Meme formulaire que create
- Titre "Modifier la categorie"
- @method('PUT'), action route('categories.update', $categorie)
- Champs pre-remplis : value="{{ $categorie->nom }}", etc.
- Bouton "Mettre a jour"

---

### VUE 4 : categories/show.blade.php

- Lien retour vers index
- Titre "Categorie : {{ $categorie->nom }}"
- Afficher : Nom, Description, Date de creation
- Sous-tableau "Produits dans cette categorie ({{ $categorie->produits->count() }})"
  avec <x-data-table> : Reference, Designation, Stock actuel
  Boucle @foreach($categorie->produits as $produit)
- Boutons : Modifier, Supprimer

---

Montre moi le code complet des 4 fichiers.
```

---

---

## PROMPT 5 — Ajouter les Routes

```
[Coller le bloc contexte ci-dessus]

Ajoute les routes suivantes dans le fichier routes/web.php de mon projet Laravel.

Routes a ajouter :
- Route::resource('[prefixe]', [NomController]::class);
[Si route supplementaire]
- Route::post('[prefixe]/{[param]}/[action]', [[NomController]::class, '[methode]'])->name('[prefixe].[action]');

N'oublie pas d'ajouter le use en haut du fichier :
use App\Http\Controllers\[NomController];

Montre moi le fichier routes/web.php complet apres modification.
```

**Exemple rempli (P3 - Bons d'entree) :**

```
[Bloc contexte]

Ajoute les routes suivantes dans le fichier routes/web.php de mon projet Laravel.

Routes a ajouter :
- Route::resource('bon-entrees', BonEntreeController::class);
- Route::post('bon-entrees/{bon_entree}/valider', [BonEntreeController::class, 'valider'])->name('bon-entrees.valider');

N'oublie pas d'ajouter le use en haut du fichier :
use App\Http\Controllers\BonEntreeController;

Montre moi le fichier routes/web.php complet apres modification.
```

---

---

## Recap par personne — Quels prompts utiliser

| Personne | Prompt 1 (Migration) | Prompt 2 (Model) | Prompt 3 (Controller) | Prompt 4 (Vues) | Prompt 5 (Routes) |
|----------|---------------------|-------------------|----------------------|-----------------|-------------------|
| **P1** | categories, fournisseurs | Categorie, Fournisseur | CategorieController, FournisseurController | categories/, fournisseurs/ | categories, fournisseurs |
| **P2** | produits, stocks | Produit, Stock | ProduitController | produits/ | produits |
| **P3** | bon_entrees, ligne_bon_entrees | BonEntree, LigneBonEntree | BonEntreeController | bon-entrees/ | bon-entrees + valider |
| **P4** | bon_sorties, ligne_bon_sorties | BonSortie, LigneBonSortie | BonSortieController | bon-sorties/ | bon-sorties + valider |
| **P5** | mouvement_stocks | MouvementStock | MouvementStockController, DashboardController | mouvements/, dashboard/ | mouvements, dashboard |

---

## Ordre d'execution

```
P1 et P2 commencent EN PREMIER (leurs tables n'ont pas de dependances)
    → Prompt 1 (migrations) → php artisan migrate
    → Prompt 2 (models)
    → Prompt 3 (controllers)
    → Prompt 4 (vues)
    → Prompt 5 (routes)

P5 peut commencer la migration + model en meme temps que P1/P2

P3 et P4 attendent que P1 et P2 aient fini leurs migrations
    → Meme ordre de prompts

P5 fait le dashboard + vues mouvements en dernier
```

---

## Arborescence finale attendue

```
sit-erp/
├── app/
│   ├── Http/Controllers/
│   │   ├── CategorieController.php         ← P1
│   │   ├── FournisseurController.php       ← P1
│   │   ├── ProduitController.php           ← P2
│   │   ├── BonEntreeController.php         ← P3
│   │   ├── BonSortieController.php         ← P4
│   │   ├── MouvementStockController.php    ← P5
│   │   └── DashboardController.php         ← P5
│   └── Models/
│       ├── Categorie.php                   ← P1
│       ├── Fournisseur.php                 ← P1
│       ├── Produit.php                     ← P2
│       ├── Stock.php                       ← P2
│       ├── BonEntree.php                   ← P3
│       ├── LigneBonEntree.php              ← P3
│       ├── BonSortie.php                   ← P4
│       ├── LigneBonSortie.php              ← P4
│       └── MouvementStock.php              ← P5
├── database/migrations/
│   ├── create_categories_table.php         ← P1
│   ├── create_fournisseurs_table.php       ← P1
│   ├── create_produits_table.php           ← P2
│   ├── create_stocks_table.php             ← P2
│   ├── create_bon_entrees_table.php        ← P3
│   ├── create_ligne_bon_entrees_table.php  ← P3
│   ├── create_bon_sorties_table.php        ← P4
│   ├── create_ligne_bon_sorties_table.php  ← P4
│   └── create_mouvement_stocks_table.php   ← P5
├── resources/views/
│   ├── categories/                         ← P1
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── fournisseurs/                       ← P1
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── produits/                           ← P2
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── bon-entrees/                        ← P3
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── bon-sorties/                        ← P4
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── mouvements/                         ← P5
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   └── dashboard/                          ← P5
│       └── index.blade.php
└── routes/
    └── web.php                             ← Tout le monde ajoute ses routes ici
```
