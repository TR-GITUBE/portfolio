<?php

namespace App\Controllers;

use App\Core\Validator;

/**
 * Contrôleur de la page Contact .
 *
 * Il est instancié automatiquement par le routeur (Core/Router.php)
 * lorsque l'URL contient : index.php?controller=contact&action=index
 * Le routeur construit le nom de la classe à partir de $_GET['controller']
 * ("contact" -> "App\Controllers\ContactController") puis appelle
 * la méthode correspondant à $_GET['action'] (ici "index").
 */
class ContactController extends Controller
{
    /**
     * Action par défaut de la page contact.
     * Affiche la page et traite l'envoi du formulaire de contact.
     */
    public function index()
    {
        // Variables transmises à la vue contact/index.php
        $data = [
            'erreur'  => '', // message d'erreur si le formulaire est mal rempli
            'success' => '', // message de confirmation après un envoi réussi
            'nom'     => '', // on mémorise la saisie de l'utilisateur
            'email'   => '', // pour ne pas lui faire retaper son message
            'sujet'   => '', // en cas d'erreur de validation
            'message' => '',
        ];

        // On ne traite le formulaire que si des données ont été envoyées en POST
        if (!empty($_POST)) {

            // Le contrôleur parent (Controllers/Controller.php) a déjà sécurisé
            // les valeurs de $_POST (trim, stripslashes, htmlspecialchars)
            // dans la propriété $this->paramPost : on récupère ces valeurs nettoyées.
            $nom   = $this->paramPost['nom'] ?? '';
            $email = $this->paramPost['email'] ?? '';
            $sujet = $this->paramPost['sujet'] ?? '';
            $msg   = $this->paramPost['message'] ?? '';

            // Validation :
            // 1) Validator::validatePost() (du projet) vérifie que tous les champs requis sont remplis
            // 2) filter_var() vérifie en plus que l'adresse email a un format valide
            if (
                Validator::validatePost($_POST, ['nom', 'email', 'sujet', 'message'])
                && filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {

                // Point d'extension possible : enregistrement du message en base de données
                // ou envoi d'un email avec la fonction mail().
                // Pour cet ECF, on se contente d'afficher une confirmation à l'utilisateur.
                $data['success'] = 'Merci ' . $nom . ', votre message a bien été envoyé. Je vous répondrai dès que possible.';
            } else {
                // Formulaire incomplet ou email invalide : on prépare un message d'erreur
                $data['erreur'] = "Le formulaire n'a pas été correctement rempli. Vérifiez que tous les champs sont complétés et que l'adresse email est valide.";

                // On conserve la saisie pour l'afficher de nouveau dans le formulaire
                $data['nom']     = $nom;
                $data['email']   = $email;
                $data['sujet']   = $sujet;
                $data['message'] = $msg;
            }
        }

        // On affiche la vue Views/contact/index.php en lui transmettant le tableau $data
        // (la méthode render() du contrôleur parent transforme chaque clé du tableau en variable)
        $this->render('contact/index', $data);
    }
}
