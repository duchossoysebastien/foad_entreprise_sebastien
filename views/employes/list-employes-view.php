<h2>Liste des employés</h2>

<p><a href="index.php?page=list-employes">lister les employés</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Sexe</th>
            <th>Service</th>
            <th>Date Embauche</th>
            <th>Salaire</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employes as $employe) : ?>
            <tr>
                <td><?= htmlspecialchars($employe['id_employes']) ?></td>
                <td><?= htmlspecialchars($employe['nom']) ?></td>
                <td><?= htmlspecialchars($employe['prenom']) ?></td>
                <td><?= htmlspecialchars($employe['sexe']) ?></td>
                <td><?= htmlspecialchars($employe['service']) ?></td>
                <td><?= htmlspecialchars($employe['date_embauche']) ?></td>
                <td><?= htmlspecialchars($employe['salaire']) ?> €</td>
                <td>
    <a href="index.php?page=edit-employes&id=<?= $employe['id_employes'] ?>">Éditer</a> |
    <a href="index.php?page=del-employes&id=<?= $employe['id_employes'] ?>"
       onclick="return confirm('Confirmer la suppression ?')">
        Supprimer
    </a>
</td>

            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

