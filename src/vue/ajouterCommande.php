<?php
/** @var \PDOStatement|false $requeteClients */
assert(isset($requeteClients), 'La variable $requeteClients doit être définie.');
assert($requeteClients instanceof \PDOStatement || $requeteClients === false, 'La variable $requeteClients doit être une instance de PDOStatement ou false.');
?>

<?php $titreOnglet = 'Ajouter une commande'; ?>
<?php ob_start(); ?>

<h1 class="text-center"><?php echo $titreOnglet; ?></h1>

<div class="col-sm-10 col-md-8 col-lg-6 mx-auto">
    <?php afficherErreurSession(); ?>
    
    <form id="formConnexion" method="post" action="index.php?action=ajouterCommande" novalidate  class="row g-3 needs-validation">
        <div class="col-md-4">
            <label for="clientId" class="form-label">Client&nbsp;:</label>
            <select name="clientId" id="clientId" required class="form-select">
                <option value="" disabled selected>Choisissez un client</option>
                <?php while ($client = $requeteClients->fetch()) { ?>
                    <option value="<?php echo $client['id']; ?>">
                        <?php echo htmlspecialchars($client['nom']); ?>
                    </option>
                <?php } ?>
            </select>
            <div class="invalid-feedback">
                Veuillez choisir un client.
            </div>
        </div>

        <div class="col-md-8">
            <label for="titre" class="form-label">Titre de la commande&nbsp;:</label>
            <input type="text" class="form-control" id="titre" placeholder="Titre de la commande" name="titre" required minlength="3" maxlength="255">
            <div class="invalid-feedback">
                Le titre est requis et doit contenir 3 à 255 caractères.
            </div>
        </div>

        <div class="col-12">
            <label for="description" class="form-label">Description de la commande&nbsp;:</label>
            <textarea class="form-control" id="description" placeholder="Description de la commande" name="description" required maxlength="65535"></textarea>
            <div class="invalid-feedback">
                La description est requise et ne doit pas excéder 65535 caractères.
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter la commande</button>
    </form>
</div>

<?php $contenu = ob_get_clean(); ?>
<?php require 'vue/gabarit.php'; ?>