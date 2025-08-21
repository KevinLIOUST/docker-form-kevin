<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation</title>

    <!-- Lien vers Bootstrap -->
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css" />

    <!-- Lien vers les icônes Bootstrap -->
    <link rel="stylesheet" href="../../node_modules/bootstrap-icons/font/bootstrap-icons.min.css">

    <!-- Lien vers le fichier pour designer le site web -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1 class="text-center mt-3">Message de confirmation envoyé à <?= $_GET[
        'email'
    ] ?></h1>
    <div class="d-flex justify-content-center">
        <button class="btn btn-submit mt-3 mb-3" type="button" onclick="window.location.href = 'formulaire.php';">Retour</button>
    </div>
</body>
</html>