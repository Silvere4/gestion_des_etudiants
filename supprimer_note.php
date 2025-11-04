<?php
include 'connect.php';

// Récupération de l'ID de la note
$id = $_GET['id'] ?? 0;

// Vérifie si la note existe
$stmt = $pdo->prepare("
    SELECT n.id, n.val_note, e.nom, e.prenoms, m.libelle AS matiere
    FROM note n
    JOIN inscription i ON n.inscription_id = i.id
    JOIN etudiant e ON i.etudiant_id = e.id
    JOIN matiere m ON n.matiere_id = m.id
    WHERE n.id = ?
");
$stmt->execute([$id]);
$note = $stmt->fetch();

if (!$note) {
    header("Location: consulter_notes.php?msg=notfound");
    exit;
}

// Si confirmation envoyée
if (isset($_POST['confirmer'])) {
    $delete = $pdo->prepare("DELETE FROM note WHERE id = ?");
    $delete->execute([$id]);
    header("Location: consulter_notes.php?msg=supprimee");
    exit;
}

// Si annulation
if (isset($_POST['annuler'])) {
    header("Location: consulter_notes.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Supprimer une note</title>
<style>
    body {
        font-family: "Poppins", Arial, sans-serif;
        background: #f8f9fa;
        margin: 0;
        padding: 40px;
    }
    .container {
        max-width: 500px;
        margin: auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        text-align: center;
    }
    h1 {
        color: #dc3545;
        margin-bottom: 20px;
    }
    .info {
        background: #f1f1f1;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
    }
    button {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        color: white;
        cursor: pointer;
        margin: 10px;
    }
    .btn-supprimer {
        background: #dc3545;
    }
    .btn-annuler {
        background: #6c757d;
    }
    button:hover {
        opacity: 0.9;
    }
</style>
</head>
<body>

<div class="container">
    <h1>⚠️ Confirmation de suppression</h1>

    <div class="info">
        <p><strong>Étudiant :</strong> <?= htmlspecialchars($note['nom'] . ' ' . $note['prenoms']) ?></p>
        <p><strong>Matière :</strong> <?= htmlspecialchars($note['matiere']) ?></p>
        <p><strong>Note :</strong> <?= htmlspecialchars($note['val_note']) ?></p>
    </div>

    <p>Voulez-vous vraiment supprimer cette note ? Cette action est <strong>irréversible</strong>.</p>

    <form method="post">
        <button type="submit" name="confirmer" class="btn-supprimer">🗑️ Supprimer</button>
        <button type="submit" name="annuler" class="btn-annuler">❌ Annuler</button>
    </form>
</div>

</body>
</html>
