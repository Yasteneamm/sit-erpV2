# Comment installer le projet SIT ERP sur ton PC

> Ce guide est fait pour quelqu'un qui n'a jamais fait ca. Suis les etapes dans l'ordre, une par une.

---

## Etape 0 : Ce qu'il faut avoir installe AVANT de commencer

Avant de toucher au projet, verifie que tu as ces 3 trucs sur ton PC :

### 1. XAMPP
C'est le logiciel qui fait tourner PHP et MySQL sur ton PC.
- Telecharge ici : https://www.apachefriends.org/
- Installe le normalement (suivant, suivant, terminer)
- Ouvre XAMPP et clique sur **Start** devant **Apache** et **MySQL** (les deux doivent etre en vert)

### 2. Composer
C'est le "telecharger de bibliotheques PHP". Laravel en a besoin.
- Telecharge ici : https://getcomposer.org/download/
- Installe le normalement
- Pour verifier que ca marche, ouvre un terminal et tape :
```
composer --version
```
Si ca affiche un numero de version, c'est bon.

### 3. Node.js
C'est pour le CSS (Tailwind) et le JavaScript du projet.
- Telecharge ici : https://nodejs.org/ (prend la version LTS)
- Installe le normalement
- Pour verifier :
```
node --version
npm --version
```
Si les deux affichent un numero, c'est bon.

### 4. Git
C'est pour telecharger le projet depuis GitHub.
- Telecharge ici : https://git-scm.com/
- Pour verifier :
```
git --version
```

---

## Etape 1 : Cloner le projet

Ouvre un terminal (CMD ou PowerShell) et tape :

```
cd C:\xampp\htdocs
git clone [URL_DU_REPO] sit-erp
```

> Remplace `[URL_DU_REPO]` par le lien que le chef de projet te donne (ca ressemble a `https://github.com/xxxxx/sit-erp.git`).

Ca va telecharger tout le projet dans le dossier `C:\xampp\htdocs\sit-erp`.

---

## Etape 2 : Entrer dans le dossier du projet

```
cd C:\xampp\htdocs\sit-erp
```

**IMPORTANT :** Toutes les commandes qui suivent doivent etre tapees DANS ce dossier. Ne change pas de dossier.

---

## Etape 3 : Installer les dependances PHP (Laravel)

```
composer install
```

Ca va telecharger Laravel et toutes les bibliotheques PHP dont le projet a besoin. Ca peut prendre 1-2 minutes. Attends que ca finisse completement.

> Si tu vois des erreurs en rouge, verifie que PHP est bien installe. Tape `php --version` pour verifier. Si ca ne marche pas, c'est que XAMPP n'est pas dans ton PATH. Demande de l'aide.

---

## Etape 4 : Creer le fichier .env

Le fichier `.env` c'est le fichier de configuration du projet. Il contient les infos de connexion a la base de donnees. Il n'est pas dans le git (pour des raisons de securite), donc il faut le creer a la main.

```
copy .env.example .env
```

Ca copie le modele `.env.example` vers `.env`.

---

## Etape 5 : Configurer le fichier .env

Ouvre le fichier `.env` avec un editeur de texte (VS Code, Notepad++, ou meme le Bloc-notes).

Cherche ces lignes et verifie qu'elles sont comme ca :

```
APP_NAME="SIT ERP"
APP_URL=http://localhost/sit-erp/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sit-erp
DB_USERNAME=root
DB_PASSWORD=
```

> **DB_PASSWORD=** est VIDE, c'est normal. XAMPP par defaut n'a pas de mot de passe sur MySQL.

Enregistre le fichier et ferme le.

---

## Etape 6 : Generer la cle de l'application

```
php artisan key:generate
```

Ca genere un code secret que Laravel utilise pour chiffrer les donnees. Tu verras un message `Application key set successfully`.

---

## Etape 7 : Creer la base de donnees

1. Ouvre ton navigateur et va sur : http://localhost/phpmyadmin
2. Clique sur **"Nouvelle base de donnees"** (ou **"New"** en anglais) dans le menu a gauche
3. Dans le champ "Nom de la base de donnees", tape : **sit-erp**
4. Clique sur **Creer**

C'est tout. La base est vide pour l'instant, l'etape suivante va creer les tables.

---

## Etape 8 : Creer les tables dans la base de donnees

```
php artisan migrate
```

Ca lit tous les fichiers dans `database/migrations/` et cree les tables correspondantes dans la base `sit-erp`.

Tu devrais voir quelque chose comme :

```
Migration table created successfully.
Running migrations...
  create_users_table .......................... DONE
  create_cache_table .......................... DONE
  create_modules_table ........................ DONE
  create_categories_table ..................... DONE
  create_fournisseurs_table ................... DONE
```

Si tu vois DONE a cote de chaque ligne, c'est parfait.

> **Si tu vois une erreur "Access denied" ou "Connection refused" :** verifie que MySQL est bien demarre dans XAMPP (le bouton doit etre vert) et que les infos dans `.env` sont correctes.

---

## Etape 9 : Installer les dependances JavaScript (Tailwind CSS)

```
npm install
```

Ca telecharge toutes les bibliotheques JavaScript du projet. Attends que ca finisse.

---

## Etape 10 : Compiler le CSS et le JavaScript

```
npm run build
```

Ca compile Tailwind CSS pour que le site soit joli. Sans cette etape, le site s'affiche sans style (tout blanc, texte brut, pas de couleurs).

> **Astuce :** Pendant que tu developpes, tu peux utiliser `npm run dev` a la place. Ca surveille tes fichiers et recompile automatiquement quand tu fais un changement. Mais il faut laisser le terminal ouvert.

---

## Etape 11 : Verifier que tout marche

Ouvre ton navigateur et va sur :

```
http://localhost/sit-erp/public
```

Tu devrais voir la page d'accueil "Ecosysteme Actif" avec le cercle violet SIT ERP au milieu et les modules autour.

Si tu vois ca, **BRAVO, tout est installe correctement !**

---

## Resume des commandes (copier-coller)

```
cd C:\xampp\htdocs
git clone [URL_DU_REPO] sit-erp
cd sit-erp
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate
```

---

## En cas de probleme

| Probleme | Solution |
|----------|----------|
| `composer` n'est pas reconnu | Reinstalle Composer et redemarrer le terminal |
| `npm` n'est pas reconnu | Reinstalle Node.js et redemarre le terminal |
| `php` n'est pas reconnu | Ajoute `C:\xampp\php` dans le PATH de Windows |
| Access denied pour MySQL | Verifie que MySQL est demarre dans XAMPP |
| Base de donnees introuvable | Cree la base `sit-erp` dans phpMyAdmin (etape 7) |
| Page blanche sans style | Lance `npm run build` (etape 10) |
| Erreur 500 | Verifie que `.env` existe et que la cle est generee (etapes 4-6) |
| Erreur "No application key" | Lance `php artisan key:generate` |

---

*Document SIT ERP — Guide d'installation pour l'equipe*
