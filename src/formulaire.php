<?php
var_dump($_POST);

// On lance uniquement quand il y a un formulaire validé via la méthode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // On crée un tableau vide car pas d'erreurs
    $errors = [];

    // Regex : ^[a-zA-Zàé\-]+$ pour vérifier les noms des gens dans le formulaire

    $regNom = '/^[a-zA-Zàèé\-]+$/';

    if (isset($_POST['nom'])) {
        // On va vérifier si c'est vide
        if (empty($_POST['nom'])) {
            // je crée une erreur dans mon tableau
            $errors['nom'] = 'Nom obligatoire';
        } elseif (!preg_match($regNom, $_POST['nom'])) {
            $errors['nom'] = 'Caractère(s) nom autorisé(s)';
        }
    }

    if (isset($_POST['prenom'])) {
        // On va vérifier si c'est vide
        if (empty($_POST['prenom'])) {
            // je crée une erreur dans mon tableau
            $errors['prenom'] = 'Prénom obligatoire';
        } elseif (!preg_match($regNom, $_POST['prenom'])) {
            $errors['prenom'] = 'Caractère(s) nom autorisé(s)';
        }
    }

    if (isset($_POST['email'])) {
        // On va vérifier si c'est vide
        if (empty($_POST['email'])) {
            // je crée une erreur dans mon tableau
            $errors['email'] = 'Mail obligatoire';
        } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Mail non valide';
        }
    }

    if (isset($_POST['genre'])) {
        // On va vérifier si c'est vide
        if (empty($_POST['genre'])) {
            // je crée une erreur dans mon tableau
            $errors['genre'] = 'Genre obligatoire';
        }
    }

    if (empty($errors)) {
        header('Location: confirmation.php');
    }
    var_dump($errors);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- Lien vers Bootstrap -->
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css" />

    <!-- Lien vers les icônes Bootstrap -->
    <link rel="stylesheet" href="../../node_modules/bootstrap-icons/font/bootstrap-icons.min.css">

    <!-- Lien vers le fichier pour designer le site web -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="d-flex justify-content-center">
        <h1><b>Formulaire d'inscription</b></h1>
    </div>

    <div class="mt-3">
        <form class="div-formulaire rounded-4" action="" method="POST" novalidate>
            <div class="d-flex justify-content-left">
                <label class="ms-5 mt-3 mb-3 text-center" for="nom">Nom <span class="text-danger">*</span><span class="text-danger"><?= isset(
                    $errors['nom']
                )
                    ? $errors['nom']
                    : '' ?></span></label>
            </div>
            <div>
                <input class="taille-input-form" id="nom" type="text" name="nom" placeholder="Nom" value="<?= $_POST[
                    'nom'
                ] ?? '' ?>" required>
            </div>
            <div class="d-flex justify-content-left">
                <label class="ms-5 mt-3 mb-3 text-center" for="prenom">Prénom <span class="text-danger">*</span><span class="text-danger"><?= isset(
                    $errors['prenom']
                )
                    ? $errors['prenom']
                    : '' ?></span></label>
            </div>
            <div>
                <input class="taille-input-form" id="prenom" type="text" name="prenom" placeholder="Prénom" value="<?= $_POST[
                    'prenom'
                ] ?? '' ?>" required>
            </div>
            <div class="d-flex justify-content-left">
                <label class="ms-5 mt-3 mb-3 text-center" for="email">Email <span class="text-danger">*</span><span class="text-danger"><?= isset(
                    $errors['email']
                )
                    ? $errors['email']
                    : '' ?></span></label>
            </div>
            <div>
                <input class="taille-input-form" id="email" type="text" name="email" placeholder="email" value="<?= $_POST[
                    'email'
                ] ?? '' ?>" required>
            </div>
            <div class="d-flex justify-content-left">
                <label class="mx-5 mt-3 mb-3 text-center" for="genre">Genre <span class="text-danger">*</span><span class="text-danger"><?= isset(
                    $errors['genre']
                )
                    ? $errors['genre']
                    : '' ?></span></label>
            </div>
            <div class="d-flex justify-content-center taille-input-form">
                <input class="mx-3" type="radio" id="homme" name="genre" value="<?= $_POST[
                    'genre'
                ] = 'Homme' ?? '' ?>" required>
                <label for="html">Homme</label>
            </div>
            <div class="d-flex justify-content-center taille-input-form">
                <input class="mx-3" type="radio" id="femme" name="genre" value="<?= $_POST[
                    'genre'
                ] = 'Femme' ?? '' ?>" required>
                <label for="css">Femme</label>
            </div>
            <div class="d-flex justify-content-center taille-input-form mb-3">
                <input class="mx-3" type="radio" id="autre" name="genre" value="<?= $_POST[
                    'genre'
                ] = 'Autre' ?? '' ?>" required>
                <label for="javascript">Autre</label>
            </div>
            <div class="d-flex justify-content-left mb-3">
                <label class="ms-5" for="selectPays">Choix du pays <span class="text-danger">*</span></label>
            </div>
            <div>
                <select class="taille-input-form" name="selectPays" id="selectPays" value="Choisir un Pays" required>
                    <option selected disabled>Choisir un Pays</option>
                    <option value="<?= $_POST['selectPays'] =
                        'France' ?>">France</option>
                    <option value="<?= $_POST['selectPays'] =
                        'Japon' ?>">Japon</option>
                    <option value="<?= $_POST['selectPays'] =
                        'Corée du Sud' ?>">Corée du Sud</option>
                </select>
            </div>
            <div class="d-flex justify-content-left mb-3 mt-3">
                <label class="ms-5" for="message">Message <span class="text-danger">*</span></label>
            </div>
            <div>
                <textarea id="message" name="message" rows="10" cols="56" placeholder="Ecrire votre message..."></textarea>
            </div>
            <div class="mt-3">
                <input type="checkbox" id="cgu" name="cgu" value="cgu" required>
                <label class="ms-2" for="cgu">J'accepte les conditions générales d'utilisation<span class="text-danger">*</span></label>
            </div>
            <div>
                <!-- <button class="btn btn-submit mt-3 mb-3" type="button">S'inscrire</button> -->
                <input class="btn btn-submit mt-3 mb-3" class type="submit" value="S'inscrire">
            </div>
        </form>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>