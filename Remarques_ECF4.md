# Remarques et points clés — projet ECF4

Compilation des points importants relevés tout au long du projet :
concepts Git, architecture MVC, sécurité et Dockerisation.
À relire avant la soutenance.

---

## 1. Git et GitHub

### Clonage et dépôts
- `git clone https://github.com/olivierCEFII/portfolio.git` télécharge une copie
  complète du dépôt (historique inclus) en local.
- Le dépôt original `olivierCEFII/portfolio` ne nous appartient pas : impossible
  d'y pousser. Le remote `origin` pointe donc vers **notre** dépôt :
  `https://github.com/TR-GITUBE/portfolio.git`.
- `git remote -v` permet de vérifier vers quel dépôt distant on pousse.

### Branches
- Une branche permet de développer une fonctionnalité (ici `page-contact`)
  **sans toucher à `main`**, la version stable. Si la page contact pose
  problème, `main` reste intacte.
- `git switch -c page-contact` crée la branche ET bascule dessus ;
  `git branch` indique la branche courante.

### Zone de staging, commit, push
- `git add` place les fichiers dans la **zone de staging** (l'index) :
  la « file d'attente » de ce que contiendra le commit.
- `git commit -m "..."` photographie l'ensemble : point de restauration
  dans l'historique. Le message doit être **descriptif** (exigence du cahier
  des charges).
- Tant que le `push` n'est pas fait, **rien n'existe sur GitHub** : le commit
  est purement local. `git status` l'indique par
  « Your branch is ahead of 'origin/page-contact' by 1 commit ».
- `git push origin page-contact` envoie la branche vers le dépôt distant ;
  la première fois, Windows (Gestionnaire d'identités) demande l'authentification.
- `git push -u origin page-contact` : le `-u` lie la branche locale à la
  distante (« upstream ») ; ensuite `git push` suffit.

### Revenir en arrière (avant push)
- `git reset HEAD~1` supprime le dernier commit et vide le staging,
  **sans toucher aux fichiers sur le disque**. C'est la commande
  « revenir en arrière avant le push ».
- Un commit poussé ne s'annule pas avec reset : il faudrait `git revert`.

### Supprimer la branche distante
- `git push origin --delete page-contact` supprime la branche **sur GitHub
  uniquement** ; la branche locale et les fichiers restent intacts.
- Syntaxe historique équivalente : `git push origin :page-contact`.
- Impossible si la branche est la branche **par défaut** du dépôt (GitHub refuse).
- Après suppression, `git fetch --prune` nettoie les références obsolètes.
- Pour mettre à jour une branche distante, inutile de la supprimer :
  re-committer puis `git push` suffit (le push met à jour la version distante).

### Bonne pratique documentation
- Le `README.md` évolue **avec** le projet : chaque commit reflète un état
  réel. La section Dockerisation n'a été complétée qu'au moment de créer
  les fichiers Docker.

---

## 2. Architecture MVC et page contact

### Le routage dynamique (clé de la fonctionnalité)
- URL : `index.php?controller=contact&action=index`
- Le routeur (`Core/Router.php`) construit le nom de la classe à partir de
  $_GET : « contact » → `App\Controllers\ContactController`, puis appelle
  la méthode correspondant à l'action (« index »).
- Aucune configuration n'a été nécessaire : ajouter un contrôleur suffit.
- Le contrôleur appelle `$this->render('contact/index', $data)` :
  la vue `Views/contact/index.php` est insérée dans le gabarit `Views/base.php`
  (`render()` transforme chaque clé du tableau `$data` en variable via `extract`).

### Validation
- Réutilisation de la classe `Validator` **existante** du projet
  (`Validator::validatePost()`) plutôt que de réécrire une validation :
  cohérence avec le code existant.
- `filter_var($email, FILTER_VALIDATE_EMAIL)` vérifie en plus le format de
  l'email.

### Sécurité (compétence évaluée)
- Anti-XSS : les saisies passent par `trim`, `stripslashes` et
  `htmlspecialchars` dans le contrôleur parent (`Controller.php`).
- Validation **côté serveur** des champs requis (le `required` HTML5 n'est
  qu'un confort utilisateur, pas une sécurité).
- Le formulaire réaffiche la saisie en cas d'erreur (confort utilisateur).

---

## 3. Dockerisation

### Concepts de base
- `Dockerfile` = la **recette** ; l'**image** = le plat préparé (figé,
  réutilisable, partageable) ; le **conteneur** = le plat qui tourne.
  Une image peut lancer plusieurs conteneurs.
- `docker-compose.yml` orchestre **plusieurs services** ensemble
  (ici `web` + `db`) : construction, ports, variables d'environnement,
  volumes, ordre de démarrage.
- `docker compose up --build` construit puis lance ;
  `docker ps` liste les conteneurs actifs ; `docker compose logs db`
  affiche les logs du service ; `docker compose down` arrête et supprime.

### Piège n°1 : le nom de dossier avec espaces
- `COPY source dest` découpe les arguments **sur les espaces** : impossible
  avec un dossier nommé `MVC_blog(autreMethode)-ssForm - githubECF4`.
- Erreur obtenue : `unexpected end of statement while looking for
  matching double-quote`.
- Solution : la **forme JSON** `COPY ["source", "destination"]`,
  seule forme qui gère les chemins avec espaces.

### Piège n°2 : « localhost » ne marche pas entre conteneurs
- PHP et MySQL tournent dans **deux conteneurs séparés** : dans le conteneur
  web, « localhost » désigne le conteneur web lui-même.
- Le réseau interne Docker fournit un **DNS** : le service s'appelle `db`,
  donc `DB_HOST=db`.
- Conséquence dans le code : `Core/DbConnect.php` lit les paramètres dans
  les variables d'environnement (`DB_HOST`, `DB_USER`...) avec repli sur
  les constantes par défaut (`localhost`) pour garder le fonctionnement
  local hors Docker.

### Piège n°3 : la casse des noms de fichiers (Windows vs Linux)
- Erreur en conteneur : `Class "\App\Controllers\homeController" not found`.
- Cause : la valeur par défaut du contrôleur dans `Core/Router.php` était
  `'home'` (sans `ucfirst`). Sous Windows (insensible à la casse), l'autoloader
  trouve quand même `HomeController.php` ; sous Linux (conteneur Docker),
  `homeController.php` n'existe pas → erreur fatale.
- Correctif : `'Home'` avec majuscule par défaut.
- Leçon : **un code qui marche sous Windows peut casser en conteneur Linux**
  dès qu'il dépend de la casse des noms de fichiers. La dockerisation révèle
  ce type de bug avant la mise en production.

### Piège n°4 : classe instanciée sans import
- Erreur en conteneur : `Class "App\Controllers\Creation" not found`
  (dans `Controllers/HomeController.php`).
- Cause : bug du projet original — `$creation = new Creation();` instancie
  `Creation` sans `use App\Entities\Creation;`, et la variable n'est
  utilisée nulle part. Erreur fatale sur la page d'accueil dans tous les
  environnements.
- Correctif : suppression de la ligne inutile.

### Autres points importants
- **Ports** : `"8080:80"` = port de l'hôte : port du conteneur. Le site est
  visible sur http://localhost:8080.
- **Volume nommé** (`db_data:/var/lib/mysql`) : sans lui, les données MySQL
  seraient perdues à chaque `docker compose down`. Le volume détache les
  données du cycle de vie du conteneur.
- **init.sql** monté dans `/docker-entrypoint-initdb.d/` : exécuté
  automatiquement au **premier** démarrage de MySQL (création de la table
  `creation`, le dépôt original n'avait pas de schéma de base).
- `depends_on` impose l'ordre de démarrage (`db` avant `web`) mais **garantit
  pas** que MySQL accepte les connexions quand `web` démarre ; pour un
  contrôle réel, il faudrait un `healthcheck`.
- **Racine du site** : Apache ne sert que `public/`
  (`APACHE_DOCUMENT_ROOT=/var/www/html/public`) : contrôleurs, modèles et
  autoloader ne sont pas accessibles depuis le web — sécurité.
- **`.dockerignore`** : exclut `.git` du contexte de construction (image
  plus légère, pas d'historique exposé).
- **Image de base versionnée** (`php:8.2-apache`, `mysql:8.0`) : builds
  reproductibles, pas de surprise avec un tag « latest » qui évolue.

---

## 4. Tests réalisés

- **Page contact (hors Docker)** : serveur intégré PHP (`php -S localhost:8021 -t public`)
  - affichage de la page : menu + formulaire présents ;
  - envoi valide (POST) : message de confirmation (alerte verte) ;
  - email invalide : message d'erreur (alerte rouge), saisie conservée.
- **Construction de l'image** : `docker compose build` aboutit après
  passage du `COPY` en forme JSON.
