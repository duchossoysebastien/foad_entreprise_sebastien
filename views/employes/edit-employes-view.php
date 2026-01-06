<h1>Modifier l'employé</h1>

<form action="<?= URL_BASE ?>/employes.php?page=edit&id=<?= $employe['id_employe'] ?>" method="POST">
    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($employe['nom']) ?>" required><br><br>

    <label for="prenom">Prénom :</label><br>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($employe['prenom']) ?>" required><br><br>

    <label>Sexe :</label><br>
    <input type="radio" name="sexe" value="M" id="homme" <?= $employe['sexe'] === 'M' ? 'checked' : '' ?> required>
    <label for="homme">Homme</label>
    <input type="radio" name="sexe" value="F" id="femme" <?= $employe['sexe'] === 'F' ? 'checked' : '' ?> required>
    <label for="femme">Femme</label><br><br>

    <label for="service">Service :</label><br>
    <input type="text" id="service" name="service" value="<?= htmlspecialchars($employe['service']) ?>" required><br><br>

    <label for="date_embauche">Date d'embauche :</label><br>
    <input type="date" id="date_embauche" name="date_embauche" value="<?= $employe['date_embauche'] ?>" required><br><br>

    <label for="salaire">Salaire :</label><br>
    <input type="number" id="salaire" name="salaire" step="0.01" value="<?= $employe['salaire'] ?>" required><br><br>

    <button type="submit" name="envoyer">Mettre à jour</button>
</form>

<br>
<a href="<?= WEB_ROOT ?>/employes/edit.php?id=<?= $employe['id_employe'] ?>">Éditer</a>


