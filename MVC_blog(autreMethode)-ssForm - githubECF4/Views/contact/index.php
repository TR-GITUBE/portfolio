<?php
// Titre de la page, récupéré par le gabarit Views/base.php pour la balise <title>
$title = "Mon portfolio - contact";
?>

<h2>Contact</h2>

<!-- Message de confirmation affiché après un envoi réussi du formulaire -->
<?php if (!empty($success)) : ?>
    <div class="alert alert-success" role="alert">
        <?= $success ?>
    </div>
<?php endif; ?>

<!-- Message d'erreur affiché si le formulaire est incomplet ou invalide -->
<?php if (!empty($erreur)) : ?>
    <div class="alert alert-danger" role="alert">
        <?= $erreur ?>
    </div>
<?php endif; ?>

<div class="row">
    <!-- ============================================================= -->
    <!-- Bloc de coordonnées : contenu personnalisé de la page contact -->
    <!-- (à adapter avec vos propres informations)                     -->
    <!-- ============================================================= -->
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-body">
                <h3 class="card-title">Rudy T.</h3>
                <p class="card-text">Développeur web — portfolio personnel.</p>

                <!-- Coordonnées -->
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-envelope"></i>
                        <!-- Adresse email de contact (remplacez par la vôtre) -->
                        <a href="mailto:rudy.t@exemple.fr">rudy.t@exemple.fr</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone"></i>
                        <!-- Téléphone (remplacez par le vôtre) -->
                        06 12 34 56 78
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <!-- Localisation (remplacez par la vôtre) -->
                        France
                    </li>
                </ul>

                <!-- Liens vers les réseaux professionnels (remplacez les href="#") -->
                <a href="#" class="me-3" aria-label="Profil LinkedIn"><i class="fab fa-linkedin fa-lg"></i> LinkedIn</a>
                <a href="#" aria-label="Profil GitHub"><i class="fab fa-github fa-lg"></i> GitHub</a>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- Formulaire de contact                                          -->
    <!-- Le formulaire renvoie les données en POST sur cette même page  -->
    <!-- (index.php?controller=contact&action=index), ce qui déclenche -->
    <!-- ContactController::index() pour traiter l'envoi.               -->
    <!-- ============================================================= -->
    <div class="col-md-7">
        <form method="post" action="index.php?controller=contact&action=index">

            <!-- Champ "nom" : la valeur saisie est réaffichée en cas d'erreur -->
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="<?= $nom ?>" required>
            </div>

            <!-- Champ "email" : type email = validation HTML5 côté navigateur -->
            <div class="mb-3">
                <label for="email" class="form-label">Adresse email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $email ?>" required>
            </div>

            <!-- Champ "sujet" du message -->
            <div class="mb-3">
                <label for="sujet" class="form-label">Sujet</label>
                <input type="text" class="form-control" id="sujet" name="sujet" value="<?= $sujet ?>" required>
            </div>

            <!-- Champ "message" : zone de texte libre -->
            <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" required><?= $message ?></textarea>
            </div>

            <!-- Bouton d'envoi du formulaire -->
            <button type="submit" class="btn btn-primary">Envoyer</button>
        </form>
    </div>
</div>
