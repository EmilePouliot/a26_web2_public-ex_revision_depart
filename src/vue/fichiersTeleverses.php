<?php
assert(isset($requeteFichiers), 'La variable $requeteFichiers doit être définie.');
assert($requeteFichiers instanceof \PDOStatement || $requeteFichiers === false, 'La variable $requeteFichiers doit être une instance de PDOStatement ou false.');
assert(isset($commande), 'La variable $commande doit être définie.');
?>

<?php while ($fichier = $requeteFichiers->fetch()) { ?>
    <li><a href="index.php?action=telecharger&idFichier=<?php echo $fichier['id']; ?>&idCommande=<?php echo $commande['id']; ?>"><?php echo $fichier['nom_fichier']; ?></a></li>
<?php } ?>