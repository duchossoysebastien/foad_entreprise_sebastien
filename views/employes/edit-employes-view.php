<?php 
$titleTaxis = "Edition d'un employe";
require PATH_PROJET . '/views/partials/header.php'; ?>
        <h1>Editer un employe</h1>
        <form action="?id=<?= $employe['id_employes']; ?>" method="POST">
            <div>
                <label for="nom">Nom</label>
                <input type="text" name="nom" value="<?= $employe['nom']; ?>"  required>
            </div>
             <div>
                <label for="prenom">Prenom</label>
                <input type="text" name="prenom" value="<?= $employe['prenom']; ?>" required>
            </div>
            <div>
                <label for="sexe">Sexe</label>
                <select name="sexe" required>
                    <option value="">Sélectionnez le sexe</option>
                    <option value="M" <?= $employe['sexe'] === 'M' ? 'selected' : '' ?>>Masculin</option>
                    <option value="F" <?= $employe['sexe'] === 'F' ? 'selected' : '' ?>>Féminin</option>
                </select>
            </div>
            <div>
                <label for="service">Service</label>
                <input type="text" name="service" value="<?= $employe['service']; ?>" required>
            </div>
            <div>
                <label for="date_embauche">Date d'embauche</label>
                <input type="date" name="date_embauche" value="<?= $employe['date_embauche']; ?>" required>
            </div>
            <div>
                <label for="salaire">Salaire</label>
                <input type="number" name="salaire" value="<?= $employe['salaire']; ?>" required>
            </div>
            <div>
                <button type="submit" name="envoyer">Editer employe</button>
            </div>               
        </form>
<?php require PATH_PROJET . '/views/partials/footer.php'; ?>