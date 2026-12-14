<?php
/** @var array $commande */
assert(isset($commande), 'La variable $commande doit être définie.');
assert(is_array($commande), 'La variable $commande doit être un tableau.');
?>

<?php $titreOnglet = 'Commande ' . $commande['id']; ?>
<?php ob_start(); ?>

<div class="col-sm-10 col-md-8 col-lg-6 mx-auto">
    <?php afficherErreurSession(); ?>

    <div class="card">
        <!-- Remplacez l'affichage hardcodé par l'affichage dynamique de la commande  -->
        <div id="commande" class="card-body position-relative">
            <div class="position-absolute top-0 end-0 pe-2" title="Id de la commande"><?php echo $commande['id']; ?></div>
            <h2 class="card-title text-center"><?php echo $commande['titre']; ?></h2>
            <div><strong>Client&nbsp;:</strong> <?php echo $commande['client']; ?></div>
            <div><strong>Statut&nbsp;:</strong> <?php echo $commande['statut']; ?></div>
            <div><strong>Vendeur&nbsp;:</strong> <?php echo $commande['vendeur']; ?></div>
            <div><strong>Date d'ajout&nbsp;:</strong> <?php echo $commande['date_ajout']; ?></div>
            <label for="description"><strong>Description&nbsp;:</strong></label>
            <p id="description" class="card-text ms-2 mb-0"><?php echo $commande['description']; ?></p>
            <label for="fichiers"><strong>Fichiers&nbsp;:</strong></label>
            <!-- Faites la gestion de téléversement de fichiers de façon classique (formulaire) -->
            <?php if ($_SESSION['utilisateur']['roles_utilisateurs_id'] == 2) { ?>
                <form id="formulaireTeleversement" action="index.php?action=televerserFichiersCommande&id=<?php echo $commande['id']; ?>" method="post" enctype="multipart/form-data" novalidate class="mb-2 needs-validation">
                    <div class="input-group">
                        <span class="input-group-text text-bg-info">Form</span>
                        <input class="form-control flex-fill" type="file" id="fichiers" name="fichiers[]" accept=".png, .jpg, .jpeg, .pdf, .docx, .txt" multiple required>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i></button>
                        <div class="invalid-feedback">Veuillez choisir un fichier d'une taille de 3 Mo maximum.</div>
                    </div>
                </form>
                <!-- Faites la gestion de téléversement de fichiers de façon asynchrone (AJAX) -->
                <form data-id-commande="<?php echo $commande['id']; ?>" id="formulaireTeleversementAJAX" novalidate class="mb-2 needs-validation">
                    <div class="input-group">
                        <span class="input-group-text text-bg-info">AJAX</span>
                        <input class="form-control flex-fill" type="file" id="fichiersAjax" name="fichiers[]" accept=".png, .jpg, .jpeg, .pdf, .docx, .txt" multiple required>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i></button>
                        <div class="invalid-feedback">Veuillez choisir un fichier d'une taille de 3 Mo maximum.</div>
                    </div>
                </form>
                <div id="reponseAJAX"></div>
            <?php } ?>
            <!-- Affichage des fichiers téléversés sous forme de liste -->
            <ul id="fichiers">
                <?php require_once 'vue/fichiersTeleverses.php' ?>
            </ul>
        </div>
    </div>
</div>

<script src="public/js/commande.js"></script>
<link rel="stylesheet" href="public/style/commande.css">

<?php $contenu = ob_get_clean(); ?>
<?php require 'vue/gabarit.php'; ?>