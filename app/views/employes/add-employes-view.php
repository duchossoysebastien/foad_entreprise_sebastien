<h1>Ajouter un employé</h1>

<form action="<?= URL_BASE ?>/employes.php?page=add" method="POST">
    <label for="nom">Nom :</label><br>
    <input type="text" id="nom" name="nom" required><br><br>

    <label for="prenom">Prénom :</label><br>
    <input type="text" id="prenom" name="prenom" required><br><br>

    <label>Sexe :</label><br>
    <input type="radio" name="sexe" value="M" id="homme" required>
    <label for="homme">Homme</label>
    <input type="radio" name="sexe" value="F" id="femme" required>
    <label for="femme">Femme</label><br><br>

    <label for="service">Service :</label><br>
    <input type="text" id="service" name="service" required><br><br>

    <label for="date_embauche">Date d'embauche :</label><br>
    <input type="date" id="date_embauche" name="date_embauche" required><br><br>

    <label for="salaire">Salaire :</label><br>
    <input type="number" id="salaire" name="salaire" step="0.01" required><br><br>

    <button type="submit" name="envoyer">Ajouter l'employé</button>
</form>

<br>
<a href="<?= WEB_ROOT ?>/employes/add-employes.php">Ajouter un employé</a>

