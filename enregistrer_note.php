<?php
include 'connect.php';
include 'menu.php';

$message = '';

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $annee_id = $_POST['annee_id'];
    $etudiant_id = $_POST['etudiant_id'];
    $matiere_id = $_POST['matiere_id'];
    $val_note = $_POST['val_note'];

    // Vérifier si l'étudiant a déjà une note pour cette matière et cette année
    $check = $pdo->prepare("
        SELECT n.id 
        FROM note n
        JOIN inscription i ON n.inscription_id = i.id
        WHERE i.etudiant_id = ? AND i.annee_id = ? AND n.matiere_id = ?
    ");
    $check->execute([$etudiant_id, $annee_id, $matiere_id]);

    if ($check->rowCount() > 0) {
        $message = "<p style='color:red;'>⚠️ Cet étudiant a déjà une note enregistrée pour cette matière et cette année.</p>";
    } else {
        // Récupérer l’inscription correspondante
        $stmt = $pdo->prepare("SELECT id FROM inscription WHERE etudiant_id = ? AND annee_id = ?");
        $stmt->execute([$etudiant_id, $annee_id]);
        $inscription = $stmt->fetch();

        if ($inscription) {
            // Insérer la note
            $insert = $pdo->prepare("INSERT INTO note (matiere_id, inscription_id, val_note) VALUES (?, ?, ?)");
            $insert->execute([$matiere_id, $inscription['id'], $val_note]);
            $message = "<p style='color:green;'>✅ Note enregistrée avec succès !</p>";
        } else {
            $message = "<p style='color:red;'>❌ Cet étudiant n’est pas inscrit pour l’année choisie.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer une note</title>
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
    font-family: "Nunito", sans-serif; /* Remplacement de "Poppins" */
    background: url(https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1de12dfa-1ee7-4374-999a-8a8528504d1f);
    background-size: cover;
    background-repeat: no-repeat;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Conteneur principal pour centrer le formulaire */
.form-container {
    width: min(500px, 95%);
}

h1 {
    text-align: center;
    color: var(--text-clr); /* Utilisation de la couleur de texte du modèle */
    font-size: 1.6rem;
    margin-bottom: 20px;
}

/* Adaptation du formulaire au style Glassmorphism */
form {
    background: rgba(200, 200, 224, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 5px;
    padding: 30px 40px;
}

label {
    display: block;
    margin-top: 15px;
    font-size: 1rem;
    font-weight: 500;
    color: var(--text-clr);
    margin-bottom: 8px;
}

select, input[type="number"] {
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
    background: #3a2d3c; /* Fond sombre pour les options pour la lisibilité */
    color: var(--text-clr);
}

select:focus, input[type="number"]:focus {
    outline: 3px dotted var(--text-clr);
}

/* Adaptation du bouton */
button {
    width: 100%;
    background: #b586b9;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-align: center;
    text-transform: uppercase;
    padding: 16px;
    margin-top: 20px;
    border-radius: 5px;
    border: 0;
    cursor: pointer;
    transition: all 0.4s linear;
}

button:hover {
    background: #68496b;
}

/* Adaptation des messages */
.message {
    text-align: center;
    margin-bottom: 15px;
    font-weight: 600;
    color: var(--text-clr);
}

/* Ajout de styles pour les messages de succès/erreur pour plus de cohérence */
.message.success {
    color: var(--success-clr);
}

.message.error {
    color: var(--error-clr);
}
</style>
</head>
<body>

<h1>🧾 Enregistrer une note</h1>
<div class="message"><?= $message ?></div>

<form method="post">
    <!-- Sélection de l'année -->
    <label>Année académique :</label>
    <select name="annee_id" id="annee" required onchange="this.form.submit()">
        <option value="">-- Choisir une année --</option>
        <?php
        $annees = $pdo->query("SELECT * FROM annee ORDER BY libelle DESC");
        $annee_selectionnee = $_POST['annee_id'] ?? '';
        while ($a = $annees->fetch()) {
            $selected = ($a['id'] == $annee_selectionnee) ? 'selected' : '';
            echo "<option value='{$a['id']}' $selected>{$a['libelle']}</option>";
        }
        ?>
    </select>

    <!-- Sélection de l'étudiant -->
    <label>Étudiant :</label>
    <select name="etudiant_id" required>
        <option value="">-- Choisir un étudiant inscrit --</option>
        <?php
        if (!empty($annee_selectionnee)) {
            $stmt = $pdo->prepare("
                SELECT e.id, e.nom, e.prenoms 
                FROM inscription i 
                JOIN etudiant e ON i.etudiant_id = e.id 
                WHERE i.annee_id = ?
                ORDER BY e.nom
            ");
            $stmt->execute([$annee_selectionnee]);
            while ($e = $stmt->fetch()) {
                echo "<option value='{$e['id']}'>{$e['nom']} {$e['prenoms']}</option>";
            }
        }
        ?>
    </select>

    <!-- Sélection de la matière -->
    <label>Matière :</label>
    <select name="matiere_id" required>
        <option value="">-- Choisir une matière --</option>
        <?php
        $matieres = $pdo->query("SELECT * FROM matiere ORDER BY libelle");
        while ($m = $matieres->fetch()) {
            echo "<option value='{$m['id']}'>{$m['libelle']}</option>";
        }
        ?>
    </select>

    <!-- Sélection de la note -->
    <label>Note :</label>
    <select name="val_note" required>
        <option value="">-- Choisir une note --</option>
        <?php
        for ($i = 0; $i <= 20; $i += 0.25) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>

    <button type="submit">💾 Enregistrer</button>
</form>

</body>
</html>
