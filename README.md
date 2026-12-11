# Portfolio — ECF4

Portfolio développé en PHP (architecture MVC sans framework), dans le cadre de l'ECF4.

Dépôt original : https://github.com/olivierCEFII/portfolio.git

## Contexte du projet

L'objectif de cet ECF est de :

1. Cloner un dépôt GitHub et créer une branche `page-contact` ;
2. Ajouter une nouvelle fonctionnalité : une **page contact** avec contenu personnalisé ;
3. Documenter et commenter les modifications ;
4. Pousser le travail sur un dépôt GitHub distant ;
5. **Dockeriser** l'application (Dockerfile + docker-compose.yml) et publier l'image sur Docker Hub.

## Modifications apportées (branche `page-contact`)

| Fichier | Type | Description |
|---|---|---|
| `Controllers/ContactController.php` | Ajout | Contrôleur de la page contact : affiche la vue et traite le formulaire (validation des champs et de l'email, nettoyage des saisies, messages de confirmation/erreur) |
| `Views/contact/index.php` | Ajout | Vue de la page contact : coordonnées personnalisées + formulaire (nom, email, sujet, message) |
| `Views/base.php` | Modification | Ajout du lien « Contact » dans la barre de navigation |
| `README.md` | Ajout | Documentation des modifications et du déploiement |

## Fonctionnement de la page contact (architecture MVC)

1. L'utilisateur clique sur « Contact » dans le menu, ce qui appelle l'URL
   `index.php?controller=contact&action=index`.
2. Le routeur (`Core/Router.php`) lit les paramètres `controller` et `action`,
   en déduit la classe `App\Controllers\ContactController` et appelle sa méthode `index()`.
3. Le contrôleur sécurise les données reçues en POST (via le contrôleur parent),
   valide les champs avec `Core/Validator` et `filter_var()`, puis appelle
   `$this->render('contact/index', $data)`.
4. La vue `Views/contact/index.php` est insérée dans le gabarit `Views/base.php`.

> Remarque sécurité : les saisies sont protégées contre les injections XSS
> (`htmlspecialchars` appliqué par le contrôleur parent), et le formulaire est
> validé côté serveur (champs requis + format email).

## Lancer l'application en local

```bash
# à la racine du dossier de l'application, avec le serveur intégré de PHP :
php -S localhost:8000 -t public
```

L'application nécessite PHP 8+ avec l'extension `pdo_mysql` et un serveur MySQL
hébergeant la base `coursportfolio` (voir `Core/DbConnect.php`).

## Dockerisation

(Sera complétée à l'étape dockerisation du projet : Dockerfile, docker-compose.yml
et publication de l'image sur Docker Hub.)

