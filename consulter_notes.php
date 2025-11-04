<?php
include 'connect.php';
include 'menu.php';

$message = '';

// Suppression d'une note
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM note WHERE id = ?")->execute([$id]);
    $message = "<p style='color:green;'>✅ Note supprimée avec succès !</p>";
}

// Mise à jour d’une note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_note'])) {
    $note_id = $_POST['note_id'];
    $val_note = $_POST['val_note'];
    $pdo->prepare("UPDATE note SET val_note = ? WHERE id = ?")->execute([$val_note, $note_id]);
    $message = "<p style='color:green;'>✏️ Note modifiée avec succès !</p>";
}

// Variables de filtrage
$annee_id = $_POST['annee_id'] ?? '';
$classe_id = $_POST['classe_id'] ?? '';
$matiere_id = $_POST['matiere_id'] ?? '';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Consulter les notes</title>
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
    font-family: "Nunito", sans-serif;
    background: url(https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1de12dfa-1ee7-4374-999a-8a8528504d1f);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Le fond reste fixe au défilement */
    min-height: 100vh;
    padding: 20px;
}

h1 {
    text-align: center;
    color: var(--text-clr);
    font-size: 1.6rem;
    padding-bottom: 20px;
}

/* Adaptation du formulaire au style Glassmorphism */
form {
    background: rgba(200, 200, 224, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 5px;
    max-width: 800px;
    margin: 0 auto 30px auto; /* Marge en bas augmentée */
    padding: 30px 40px;
}

label {
    font-weight: 500;
    font-size: 1rem;
    color: var(--text-clr);
    display: block;
    margin-bottom: 8px;
}

select {
    width: 100%;
    background: transparent;
    color: #e0e8efb8;
    font-size: 0.9rem;
    font-weight: 500;
    outline: 2px solid #a2b7d3;
    border-radius: 4px;
    border: 0;
    padding: 10px;
    transition: all 0.2s;
}

select option {
    background: #3a2d3c; /* Fond sombre pour la lisibilité des options */
    color: var(--text-clr);
}

select:focus {
    outline: 3px dotted var(--text-clr);
}

/* Adaptation du bouton dans le formulaire */
form button {
    width: 100%;
    background: #b586b9;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 16px;
    margin-top: 20px;
    border-radius: 5px;
    border: 0;
    cursor: pointer;
    transition: all 0.4s linear;
}

form button:hover {
    background: #68496b;
}

/* Adaptation de la table au style Glassmorphism */
table {
    width: min(95%, 1200px); /* Largeur adaptative */
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0;
    background: rgba(200, 200, 224, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 5px;
    overflow: hidden;
}

th, td {
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 15px;
    text-align: center;
    vertical-align: middle;
    color: var(--text-clr);
}

th {
    background: rgba(104, 73, 107, 0.6);
    color: #fff;
    font-weight: 700;
}

tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.05);
}

tr:hover {
    background: rgba(255, 255, 255, 0.15);
}

/* Adaptation des champs de saisie numérique dans la table */
input[type="number"] {
    width: 70px;
    background: transparent;
    color: #e0e8efb8;
    text-align: center;
    outline: 2px solid #a2b7d3;
    border-radius: 4px;
    border: 0;
    padding: 8px;
    transition: all 0.2s;
}

input[type="number"]:focus {
    outline: 3px dotted var(--text-clr);
}

/* Adaptation du bouton de suppression */
a.btn-delete {
    color: white;
    background: var(--error-clr); /* Utilisation de la variable d'erreur */
    padding: 8px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

a.btn-delete:hover {
    background: #a01f3e; /* Version assombrie de la couleur d'erreur */
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
</style>
</head>
<body>

<h1>📊 Consultation des notes par matière</h1>
<div style="text-align:center;"><?= $message ?></div>

<form method="post">
    <label>Année :</label>
    <select name="annee_id" required>
        <option value="">-- Sélectionner une année --</option>
        <?php
        $annees = $pdo->query("SELECT * FROM annee ORDER BY libelle DESC");
        while ($a = $annees->fetch()) {
            $selected = ($annee_id == $a['id']) ? 'selected' : '';
            echo "<option value='{$a['id']}' $selected>{$a['libelle']}</option>";
        }
        ?>
    </select>

    <label>Classe :</label>
    <select name="classe_id" required>
        <option value="">-- Sélectionner une classe --</option>
        <?php
        $classes = $pdo->query("SELECT * FROM classe ORDER BY libelle");
        while ($c = $classes->fetch()) {
            $selected = ($classe_id == $c['id']) ? 'selected' : '';
            echo "<option value='{$c['id']}' $selected>{$c['libelle']}</option>";
        }
        ?>
    </select>

    <label>Matière :</label>
    <select name="matiere_id" required>
        <option value="">-- Sélectionner une matière --</option>
        <?php
        $matieres = $pdo->query("SELECT * FROM matiere ORDER BY libelle");
        while ($m = $matieres->fetch()) {
            $selected = ($matiere_id == $m['id']) ? 'selected' : '';
            echo "<option value='{$m['id']}' $selected>{$m['libelle']}</option>";
        }
        ?>
    </select>

    <button type="submit">🔍 Consulter</button>
</form>

<?php
if ($annee_id && $classe_id && $matiere_id) {
    $stmt = $pdo->prepare("
        SELECT n.id AS note_id, e.nom, e.prenoms, n.val_note
        FROM inscription i
        JOIN etudiant e ON i.etudiant_id = e.id
        LEFT JOIN note n ON n.inscription_id = i.id AND n.matiere_id = ?
        WHERE i.annee_id = ? AND i.classe_id = ?
        ORDER BY e.nom
    ");
    $stmt->execute([$matiere_id, $annee_id, $classe_id]);
    $etudiants = $stmt->fetchAll();

    if ($etudiants) {
        echo "<table>
                <tr>
                    <th>Nom</th>
                    <th>Prénoms</th>
                    <th>Note</th>
                    <th>Actions</th>
                </tr>";
        foreach ($etudiants as $et) {
            echo "<tr>
                    <td>{$et['nom']}</td>
                    <td>{$et['prenoms']}</td>
                    <td>
                        <form method='post' style='display:inline;'>
                            <input type='hidden' name='note_id' value='{$et['note_id']}'>
                            <input type='number' name='val_note' step='0.25' min='0' max='20' value='{$et['val_note']}' required>
                            <button type='submit' name='update_note'>💾</button>
                        </form>
                    </td>
                    <td>";
            if (!empty($et['note_id'])) {
                echo "<a href='?delete={$et['note_id']}' class='btn-delete' onclick='return confirm(\"Supprimer cette note ?\")'>🗑️ Supprimer</a>";
            } else {
                echo "<span style='color:gray;'>Aucune note</span>";
            }
            echo "</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>Aucun étudiant trouvé pour cette classe et cette année.</p>";
    }
}
?>

</body>
</html>
