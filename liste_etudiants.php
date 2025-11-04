<?php include 'connect.php'; include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Étudiants</title>
    <style>
/* Importation de la police "Nunito" et définition des variables de couleur */
@import url("https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap");

:root {
  --text-clr: #e0e8ef;
  --error-clr: #b02546;
  --success-clr: #2ecc71;
}

/* Reset de base et style du body */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
    font-family: "Nunito", sans-serif; /* Remplacement de "Poppins" par "Nunito" */
    background: url(https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1de12dfa-1ee7-4374-999a-8a8528504d1f);
    background-size: cover;
    background-repeat: no-repeat;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    flex-direction: column; /* Permet d'aligner le contenu */
    align-items: center;
}

h1 {
    text-align: center;
    color: var(--text-clr); /* Utilisation de la couleur de texte du modèle */
    font-size: 1.6rem;
    padding-bottom: 20px;
}

/* Adaptation de la table au style Glassmorphism */
table {
    width: min(95%, 1200px); /* Largeur adaptative */
    border-collapse: separate; /* Nécessaire pour les border-radius sur les tables */
    border-spacing: 0;
    margin-top: 20px;
    background: rgba(200, 200, 224, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 5px; /* Harmonisation du border-radius */
    overflow: hidden; /* Important pour que les coins arrondis s'appliquent aux cellules */
}

th, td {
    border: 1px solid rgba(255, 255, 255, 0.2); /* Bordure plus subtile et translucide */
    padding: 15px; /* Augmentation du padding pour un meilleur espacement */
    text-align: center;
    vertical-align: middle;
    color: var(--text-clr);
}

th {
    background: rgba(104, 73, 107, 0.6); /* Fond d'en-tête sombre et translucide */
    color: #fff; /* Texte blanc pour contraster */
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 700;
}

/* Lignes alternées avec un fond translucide */
tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.05);
}

/* Effet de survol sur les lignes */
tr:hover {
    background: rgba(255, 255, 255, 0.15);
}

/* Adaptation des boutons */
.btn {
    padding: 8px 12px;
    margin: 2px;
    text-decoration: none;
    color: white;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-block;
}

.add { background: var(--success-clr); }
.edit { background: #f39c12; color: #fff; } /* Orange avec texte blanc pour la lisibilité */
.delete { background: var(--error-clr); }

.btn:hover {
    transform: translateY(-2px); /* Effet de soulèvement au survol */
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Adaptation de la photo */
img.photo {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid rgba(255, 255, 255, 0.5); /* Bordure blanche translucide */
    transition: transform 0.3s;
}

img.photo:hover {
    transform: scale(1.1);
}
</style>
</head>
<body>
    <h1>Liste des Étudiants</h1>
<a href="ajouter_etudiant.php" class="btn add">+ Ajouter un étudiant</a>
<table>
    <tr>
        <th>Nom</th>
        <th>Prénoms</th>
        <th>Sexe</th>
        <th>Date Naissance</th>
        <th>Téléphone</th>
        <th>Photo</th>
        <th>Actions</th>
    </tr>
    <?php
    $stmt = $pdo->query("SELECT * FROM etudiant ORDER BY nom");
    while ($row = $stmt->fetch()) {
        // Vérifie si l'étudiant a une photo enregistrée, sinon affiche une photo par défaut
        $photoPath = !empty($row['photo']) ? "uploads/photos/{$row['photo']}" : "uploads/photos/default.png";

        echo "<tr>
            <td>{$row['nom']}</td>
            <td>{$row['prenoms']}</td>
            <td>{$row['sexe']}</td>
            <td>" . date('d/m/Y', strtotime($row['date_naissance'])) . "</td>
            <td>{$row['telephone']}</td>
            <td><img src='{$photoPath}' alt='Photo' class='photo'></td>
            <td>
                <a href='modifier_etudiant.php?id={$row['id']}' class='btn edit'>Modifier</a>
                <a href='supprimer_etudiant.php?id={$row['id']}' class='btn delete' onclick='return confirm(\"Supprimer cet étudiant ?\")'>Supprimer</a>
            </td>
        </tr>";
    }
    ?>
</table>

</body>
</html>
