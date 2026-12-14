<?php
require_once 'modele/modeleCommandes.php';
require_once 'modele/modeleFichiersCommandes.php';

function afficherPageCommande()
{
    bloquerSiNonConnecte();

    if (!isset($_GET['id'])) {
        retournerMessageErreurSession(['ID de commande manquant.'], 'afficherPageCommandes');
    }

    $requeteCommande = ModeleCommandes::obtenirCommande($_GET['id']);
    $commande = $requeteCommande->fetch();

    if ($_SESSION['utilisateur']['id'] !== $commande['clients_utilisateurs_id'] && $_SESSION['utilisateur']['id'] !== $commande['vendeurs_utilisateurs_id']) {
        retournerMessageErreurSession(['Seul le client et le vendeur concernés peuvent accéder à la commande'], 'afficherPageCommandes');
    }
    if (!$commande) {
        retournerMessageErreurSession(['Commande non trouvée.'], 'afficherPageCommandes');
    }

    $requeteFichiers = ModeleFichiersCommandes::obtenirFichiersDUneCommande($_GET['id']);

    require 'vue/commande.php';
}

function afficherPageCommandes()
{
    bloquerSiNonConnecte();

    $requeteCommandes = ModeleCommandes::obtenirCommandesDUnUtilisateur($_SESSION['utilisateur']['id']);

    require 'vue/commandes.php';
}

function afficherPageAjouterCommande()
{
    bloquerSiNonConnecte();

    // Juste les vendeurs peuvent ajouter des commandes
    if ($_SESSION['utilisateur']['roles_utilisateurs_id'] == 1) {
        retournerMessageErreurSession(
            ['Seuls les vendeurs peuvent ajouter des commandes.'],
            'afficherPageCommandes'
        );
    }

    // Obtenir la liste des clients pour le formulaire
    $requeteClients = ModeleUtilisateurs::obtenirUtilisateursParRole('client');

    require 'vue/ajouterCommande.php';
}

function validerDonneesAjouterCommande()
{
    $erreurs = [];

    if (empty($_POST['clientId'])) {
        $erreurs[] = "Veuillez choisir un client.";
    }
    if (empty($_POST['titre']) || mb_strlen($_POST['titre']) < 3 || mb_strlen($_POST['titre']) > 255) {
        $erreurs[] = "Le titre est requis et doit contenir 3 à 255 caractères.";
    }
    if (empty($_POST['description']) || mb_strlen($_POST['description']) > 65535) {
        $erreurs[] = "La description est requise et ne doit pas excéder 65535 caractères.";
    }

    return $erreurs;
}

function ajouterCommande()
{
    $erreurs = validerDonneesAjouterCommande();
    if (!empty($erreurs)) {
        retournerMessageErreurSession($erreurs, 'afficherPageAjouterCommande');
    }
    $id = ModeleCommandes::ajouterCommande($_POST['titre'], $_POST['description'], $_SESSION['utilisateur']['id'], $_POST['clientId']); // Remplacez par l'id réel de la commande ajoutée après l'insertion dans la base de données
    // Rediriger vers la page de la commande ajoutée
    header("Location: index.php?action=afficherPageCommande&id=$id");
}

function televerserFichiersCommande()
{
    bloquerSiNonConnecte();

    $erreurs = validerDonneesTeleversees();

    if (!empty($erreurs)) {
        retournerMessageErreurSession($erreurs, 'afficherPageCommande&id=' . $_GET['id']);
    }

    $connexion = BD::ObtenirConnexion();

    try {
        $connexion->beginTransaction();
        $fichiersTeleverses = obtenirFichiersTeleverses('fichiers');
        $fichiersEnregistres = enregistrerFichiers($fichiersTeleverses, 'televersements/');
        foreach ($fichiersEnregistres as $fichier) {
            ModeleFichiersCommandes::ajouterUnFichier($fichier['nomOriginal'], $fichier['chemin'], $_GET['id']);
        }
        $connexion->commit();
        header('Location: index.php?action=afficherPageCommande&id=' . $_GET['id']);
    } catch (Exception $e) {
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        // Supprimer les fichiers déjà enregistrés
        foreach ($fichiersEnregistres ?? [] as $fichierEnregistre) {
            if (is_file($fichierEnregistre['chemin'])) {
                unlink($fichierEnregistre['chemin']);
            }
        }
        retournerMessageErreurSession(
            ['Une erreur est survenue lors de l\'ajout du fichier.'],
            'afficherPageCommande&id=' . $_GET['id']
        );
    }
}

function televerserFichiersCommandeAJAX()
{
    bloquerSiNonConnecteAJAX();

    $erreurs = validerDonneesTeleversees();

    if (!empty($erreurs)) {
        retournerMessageErreurAJAX($erreurs);
    }

    $connexion = BD::ObtenirConnexion();

    try {
        $connexion->beginTransaction();
        $fichiersTeleverses = obtenirFichiersTeleverses('fichiers');
        $fichiersEnregistres = enregistrerFichiers($fichiersTeleverses, 'televersements/');
        foreach ($fichiersEnregistres as $fichier) {
            ModeleFichiersCommandes::ajouterUnFichier($fichier['nomOriginal'], $fichier['chemin'], $_GET['id']);
        }
        $connexion->commit();
    } catch (Exception $e) {
        if ($connexion->inTransaction()) {
            $connexion->rollBack();
        }
        // Supprimer les fichiers déjà enregistrés
        foreach ($fichiersEnregistres ?? [] as $fichierEnregistre) {
            if (is_file($fichierEnregistre['chemin'])) {
                unlink($fichierEnregistre['chemin']);
            }
        }
        retournerMessageErreurAJAX(['Une erreur est survenue lors de l\'ajout du fichier.']);
    }

    $requeteFichiers = ModeleFichiersCommandes::obtenirFichiersDUneCommande($_GET['id']);
    $commande = ['id' => $_GET['id']];

    require_once 'vue/fichiersTeleverses.php';
}

function validerDonneesTeleversees()
{
    $erreurs = [];

    $fichiersTeleverses = obtenirFichiersTeleverses('fichiers');
    if (empty($fichiersTeleverses)) {
        $erreurs[] = "Aucun fichier n'a été téléversé.";
    }
    else {
        foreach ($fichiersTeleverses as $fichier) {
            $resultatValidation = validerFichierTeleverse($fichier, [
                'tailleMax' => 3 * 1024 * 1024,
                'extensionsAutorisees' => ['png', 'jpg', 'jpeg', 'pdf', 'docx', 'txt'],
                'mimeTypesAutorisees' => ['image/png', 'image/jpeg', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain']
            ]);

            if (!$resultatValidation['estValide']) {
                $erreurs = [...$erreurs, ...$resultatValidation['erreurs']];
            }
        }
    }

    return $erreurs;
}
