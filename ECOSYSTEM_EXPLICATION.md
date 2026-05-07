# La page d'accueil "Ecosysteme Actif" — Explication simple

---

## C'est quoi cette page ?

Quand tu ouvres SIT ERP (la page `/`), au lieu de voir "Coming Soon", tu vois maintenant un **dessin interactif** qui ressemble a ca :

```
                    [CRM]
                   /
          [Projets]----\
            /           \
           /     +---------+
          /      |  SIT    |
   [Finance]-----|  ERP    |------[Stock]
          \      |         |
           \     +---------+
            \           /
        [RH & Emp]----/
                   \
              [Interventions]
```

C'est comme une **toile d'araignee** :
- Au **milieu** : un gros cercle violet avec "SIT ERP" ecrit dedans — c'est le coeur du systeme
- **Autour** : 6 petites cartes (CRM, Stock, Interventions, RH, Finance, Projets) — ce sont les modules
- **Des fils** relient chaque module au cercle central — pour montrer que tout est connecte

Et le tout **bouge doucement**, comme si les modules flottaient dans l'eau. C'est juste un effet visuel, ca ne change rien au fonctionnement.

---

## Quel fichier a ete modifie ?

Un seul fichier :

```
resources/views/welcome.blade.php
```

C'est la page qui s'affiche quand tu vas sur `http://localhost/sit-erp/public/`

Avant il y avait juste "Coming Soon". Maintenant il y a le dessin des modules.

---

## Qu'est-ce qu'il y a dans le fichier, morceau par morceau ?

### Morceau 1 : La liste des modules

Tout en haut du fichier, il y a une liste en PHP :

```php
$modules = [
    ['name' => 'CRM',          'category' => 'Croissance', ...],
    ['name' => 'Stock',         'category' => 'Operations', ...],
    ['name' => 'Interventions', 'category' => 'Operations', ...],
    ['name' => 'RH & Employes', 'category' => 'Core',       ...],
    ['name' => 'Finance',       'category' => 'Core',       ...],
    ['name' => 'Projets',       'category' => 'Operations', ...],
];
```

C'est comme une **liste de courses** — on dit au code : "voila les 6 modules que je veux afficher". Chaque module a :
- Un **nom** (ce qui s'affiche sur la carte)
- Une **categorie** (le petit texte en gris en dessous)
- Un **lien** (pour plus tard, quand on cliquera dessus pour aller au module)
- Une **icone** (le petit dessin dans le carre violet)

### Morceau 2 : Le calcul des positions

Le code doit placer les 6 modules **en cercle** autour du centre. C'est comme placer les heures sur une horloge :

```
Imagine une horloge :
- CRM est a midi (en haut)
- Stock est a 2h
- Interventions est a 4h
- RH est a 6h (en bas)
- Finance est a 8h
- Projets est a 10h
```

Le code utilise des maths (cosinus et sinus — oui, les trucs du lycee) pour calculer exactement ou mettre chaque module. Tu n'as pas besoin de comprendre les maths, juste de savoir que **ca place les modules en rond automatiquement**.

Si tu ajoutes un 7eme module, il recalcule tout seul pour que les 7 soient bien espaces.

### Morceau 3 : Les lignes de connexion

Les fils qui relient les modules au centre sont dessines avec du **SVG** (un format de dessin vectoriel, comme quand tu dessines des formes dans PowerPoint).

Chaque ligne est une **courbe** (pas une ligne droite) — ca donne un effet plus joli et organique, comme des branches d'arbre.

La couleur des lignes est `#e2e8f0` — un gris tres leger, presque invisible. C'est voulu : on veut juste voir la connexion sans que ca gache le design.

### Morceau 4 : Le cercle central

C'est un simple cercle de 128 pixels :
- Couleur : violet (`#4f46e5` — le meme violet que partout dans SIT ERP)
- Bordure : blanche, 4 pixels (pour le faire ressortir du fond)
- Ombre : une ombre violette douce en dessous (pour l'effet 3D)
- Texte : "Root" en petit, puis "SIT ERP" en gros

Il fait un **effet de respiration** — il grossit tres legerement puis revient a sa taille normale, en boucle. C'est subtil, tu le remarques a peine, mais ca donne de la vie.

### Morceau 5 : L'animation de flottement

Chaque carte de module **monte et descend doucement**, comme un bateau sur une mer calme.

Il y a 3 "recettes" de mouvement differentes :
- La recette 0 : monte de 10px, va a droite de 5px
- La recette 1 : descend de 8px, va a gauche de 6px
- La recette 2 : monte de 7px, va a gauche de 5px

Chaque module utilise une des 3 recettes, avec une vitesse differente (entre 4 et 6 secondes pour un cycle complet). Ca evite que tout le monde bouge de la meme facon en meme temps — sinon ca ferait robotique.

---

## Comment ajouter un nouveau module ?

Ouvre le fichier `welcome.blade.php`, et dans la liste `$modules` tout en haut, ajoute une ligne :

```php
['name' => 'Mon Module', 'category' => 'Core', 'href' => '#', 'icon' => '<path .../>'],
```

C'est tout. Le cercle se recalcule automatiquement, une nouvelle ligne se dessine, et le module apparait avec son animation.

Pour trouver l'icone SVG, va sur https://heroicons.com, choisis une icone, copie le `<path>` qui est dedans.

---

## Resume en une phrase

**La page d'accueil montre un joli dessin interactif avec les 6 modules de SIT ERP disposes en cercle autour d'un hub central, relies par des fils, et qui flottent doucement — le tout sans aucun JavaScript, juste du CSS.**

---

*Document SIT ERP — Page Ecosysteme Actif*
