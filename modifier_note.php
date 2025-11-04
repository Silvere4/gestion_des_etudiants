<?php
include 'connect.php';
include 'menu.php';

// Récupère l'ID de la note à modifier
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT n.*, m.libelle AS matiere, e.nom, e.prenoms, a.libelle AS annee, c.libelle AS classe
    FROM note n
    JOIN matiere m ON n.matiere_id = m.id
    JOIN inscription i ON n.inscription_id = i.id
    JOIN etudiant e ON i.etudiant_id = e.id
    JOIN annee a ON i.annee_id = a.id
    JOIN classe c ON i.classe_id = c.id
    WHERE n.id = ?
");
$stmt->execute([$id]);
$note = $stmt->fetch();

if (!$note) {
    header("Location: consulter_notes.php");
    exit;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $val_note = $_POST['val_note'];

    // Validation
    if ($val_note < 0 || $val_note > 20) {
        $message = "<p style='color:red; text-align:center;'>⚠️ La note doit être comprise entre 0 et 20.</p>";
    } else {
        $update = $pdo->prepare("UPDATE note SET val_note = ? WHERE id = ?");
        $update->execute([$val_note, $id]);
        header("Location: consulter_notes.php?msg=updated");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une note</title>
    <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        form {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            display: block;
            margin: 20px auto 0;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .info {
            background: #e9ecef;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
        .info span {
            display: block;
        }
    </style>
</head>
<body>

<h1>📝 Modifier la note</h1>

<?= $message ?>

<form method="post">
    <div class="info">
        <span><strong>Année :</strong> <?= htmlspecialchars($note['annee']) ?></span>
        <span><strong>Classe :</strong> <?= htmlspecialchars($note['classe']) ?></span>
        <span><strong>Matière :</strong> <?= htmlspecialchars($note['matiere']) ?></span>
        <span><strong>Étudiant :</strong> <?= htmlspecialchars($note['nom'] . ' ' . $note['prenoms']) ?></span>
    </div>

    <label for="val_note">Note (0 à 20) :</label>
    <input type="number" step="0.25" min="0" max="20" name="val_note" id="val_note" value="<?= htmlspecialchars($note['val_note']) ?>" required>

    <button type="submit">💾 Enregistrer la modification</button>
</form>

</body>
</html>
