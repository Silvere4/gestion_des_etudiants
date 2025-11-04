<?php
include 'connect.php';
include 'menu.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_notes'])) {
    $matiere_id = $_POST['matiere_id'];
    $annee_id = $_POST['annee_id'];
    $classe_id = $_POST['classe_id'];
    $notes = $_POST['notes']; // tableau [inscription_id => valeur de la note]

    $count = 0;
    foreach ($notes as $inscription_id => $val_note) {
        if ($val_note !== '') {
            // Vérifie si une note existe déjà
            $stmt = $pdo->prepare("SELECT id FROM note WHERE matiere_id = ? AND inscription_id = ?");
            $stmt->execute([$matiere_id, $inscription_id]);

            if ($stmt->rowCount() > 0) {
                // Mise à jour
                $pdo->prepare("UPDATE note SET val_note = ? WHERE matiere_id = ? AND inscription_id = ?")
                    ->execute([$val_note, $matiere_id, $inscription_id]);
            } else {
                // Insertion
                $pdo->prepare("INSERT INTO note (matiere_id, inscription_id, val_note) VALUES (?, ?, ?)")
                    ->execute([$matiere_id, $inscription_id, $val_note]);
            }
            $count++;
        }
    }
    $message = "<p style='color:green; text-align:center;'>💾 $count notes enregistrées/modifiées avec succès.</p>";
}

$annee_id = $_POST['annee_id'] ?? '';
$classe_id = $_POST['classe_id'] ?? '';
$matiere_id = $_POST['matiere_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer plusieurs notes</title>
    <style>
/* Importation de la police "Nunito" et définition des variables de couleur */
@import url("https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap");

:root {
  --text-clr: #e0e8ef;
  --error-clr: #b02546;
  --success-clr: #2ecc71;
  --primary-btn-bg: #b586b9;
  --primary-btn-hover-bg: #68496b;
}

/* Style de base du body */
body {
    font-family: "Nunito", sans-serif;
    background: url(https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1de12dfa-1ee7-4374-999a-8a8528504d1f);
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

h1 {
    text-align: center;
    color: var(--text-clr);
    font-size: 1.6rem;
    margin-bottom: 20px;
}

/* Adaptation du formulaire en conteneur "Glassmorphism" */
form {
    background: rgba(200, 200, 224, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 5px;
    max-width: 900px;
    margin: 20px auto;
    padding: 30px 40px;
}

/* Style des champs de saisie */
select, input[type="number"] {
    width: 100%;
    background: transparent;
    color: #e0e8efb8;
    font-size: 0.9rem;
    outline: 2px solid #a2b7d3;
    border-radius: 4px;
    border: 0;
    padding: 10px;
    transition: all 0.2s;
    margin-top: 5px;
}

select option {
    background: #3a2d3c;
    color: var(--text-clr);
}

select:focus, input[type="number"]:focus {
    outline: 3px dotted var(--text-clr);
}

/* Adaptation du bouton de soumission */
button {
    width: 100%;
    background: var(--primary-btn-bg);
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

button:hover {
    background: var(--primary-btn-hover-bg);
    transform: translateY(-2px);
}

/* Adaptation du tableau à l'intérieur du formulaire */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
    background: transparent; /* Le tableau est transparent pour laisser voir le fond du formulaire */
}

th, td {
    border: 1px solid rgba(255, 255, 255, 0.2); /* Bordures subtiles et translucides */
    padding: 12px;
    text-align: center;
    color: var(--text-clr);
    vertical-align: middle;
}

th {
    background: rgba(104, 73, 107, 0.6); /* En-tête sombre et translucide */
    color: #fff;
    font-weight: 700;
}

tr:nth-child(even) {
    background: rgba(255, 255, 255, 0.05); /* Lignes alternées très subtiles */
}

/* Le survol est important pour la lisibilité */
tr:hover {
    background: rgba(255, 255, 255, 0.15);
}

input[type="number"] {
    width: 90px; /* Légèrement plus large pour le confort */
    text-align: center;
}
</style>
</head>
<body>

<h1>🧮 Enregistrer plusieurs notes</h1>
<?= $message ?>

<form method="post">
    <label>Année :</label>
    <select name="annee_id" required>
        <option value="">-- Choisir une année --</option>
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
        <option value="">-- Choisir une classe --</option>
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
        <option value="">-- Choisir une matière --</option>
        <?php
        $matieres = $pdo->query("SELECT * FROM matiere ORDER BY libelle");
        while ($m = $matieres->fetch()) {
            $selected = ($matiere_id == $m['id']) ? 'selected' : '';
            echo "<option value='{$m['id']}' $selected>{$m['libelle']}</option>";
        }
        ?>
    </select>

    <button type="submit" name="load_students">Afficher les étudiants</button>
</form>

<?php
if ($annee_id && $classe_id && $matiere_id) {
    // Récupère tous les étudiants inscrits dans la classe et l'année
    $stmt = $pdo->prepare("
        SELECT i.id AS inscription_id, e.nom, e.prenoms, n.val_note
        FROM inscription i
        JOIN etudiant e ON i.etudiant_id = e.id
        LEFT JOIN note n ON n.inscription_id = i.id AND n.matiere_id = ?
        WHERE i.annee_id = ? AND i.classe_id = ?
        ORDER BY e.nom
    ");
    $stmt->execute([$matiere_id, $annee_id, $classe_id]);
    $etudiants = $stmt->fetchAll();

    if ($etudiants) {
        echo "<form method='post'>
                <input type='hidden' name='annee_id' value='$annee_id'>
                <input type='hidden' name='classe_id' value='$classe_id'>
                <input type='hidden' name='matiere_id' value='$matiere_id'>
                <table>
                    <tr>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Note (0 à 20)</th>
                    </tr>";
        foreach ($etudiants as $et) {
            $val = $et['val_note'] ?? '';
            echo "<tr>
                    <td>{$et['nom']}</td>
                    <td>{$et['prenoms']}</td>
                    <td><input type='number' step='0.25' min='0' max='20' name='notes[{$et['inscription_id']}]' value='$val'></td>
                  </tr>";
        }
        echo "</table>
              <button type='submit' name='save_notes'>💾 Enregistrer toutes les notes</button>
              </form>";
    } else {
        echo "<p style='text-align:center;'>Aucun étudiant inscrit dans cette classe pour cette année.</p>";
    }
}
?>

</body>
</html>
