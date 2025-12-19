<?php 

require PATH_PROJET . '/views/partials/header.php'; ?>
        <h1>Ajouter un employe</h1>
        <form action="" method="POST">
            <div>
                <label for="nom">Nom</label>
                <input type="text" name="nom" required>
            </div>
             <div>
                <label for="prenom">Prenom</label>
                <input type="text" name="prenom" required>
            </div>
            <div>
                <label for="sexe">Sexe</label>
                <select name="sexe" required>
                    <option value="">Sélectionnez le sexe</option>
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                </select>
            </div>
            <div>
                <label for="service">Service</label>
                <input type="text" name="service" required>
            </div>
            <div>
                <label for="date_embauche">Date d'embauche</label>
                <input type="date" name="date_embauche" required>
            </div>
            <div>
                <label for="salaire">Salaire</label>
                <input type="number" name="salaire" required>
            </div>
            <div>
                <button type="submit" name="envoyer">Ajouter employe</button>
            </div>               
        </form>
<?php require PATH_PROJET . '/views/partials/footer.php'; ?>