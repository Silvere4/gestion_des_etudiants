<?php include 'connect.php'; $message = ''; ?>
<?php
if ($_POST) {
    $etudiant_id = $_POST['etudiant_id'];
    $classe_id = $_POST['classe_id'];
    $annee_id = $_POST['annee_id'];

    // Vérifier si déjà inscrit cette année
    $check = $pdo->prepare("SELECT * FROM inscription WHERE etudiant_id = ? AND annee_id = ?");
    $check->execute([$etudiant_id, $annee_id]);
    if ($check->rowCount() > 0) {
    $message = "<div class='message error'>Cet étudiant est déjà inscrit pour cette année !</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO inscription (etudiant_id, classe_id, annee_id) VALUES (?, ?, ?)");
        $stmt->execute([$etudiant_id, $classe_id, $annee_id]);
        $message = "<div class='message success'>Inscription réussie !</div>";

    }
}
?>
<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Inscrire un étudiant</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Inscrire un étudiant</h1>
    <?php echo $message; ?>
    <form method="post">
        <select name="etudiant_id" required>
            <option value="">-- Choisir étudiant --</option>
            <?php
            $stmt = $pdo->query("SELECT id, nom, prenoms FROM etudiant ORDER BY nom");
            while ($e = $stmt->fetch()) {
                echo "<option value='{$e['id']}'>{$e['nom']} {$e['prenoms']}</option>";
            }
            ?>
        </select><br>

        <select name="classe_id" required>
            <option value="">-- Choisir classe --</option>
            <?php
            $stmt = $pdo->query("SELECT id, libelle FROM classe");
            while ($c = $stmt->fetch()) {
                echo "<option value='{$c['id']}'>{$c['libelle']}</option>";
            }
            ?>
        </select><br>

        <select name="annee_id" required>
            <option value="">-- Choisir année --</option>
            <?php
            $stmt = $pdo->query("SELECT id, libelle FROM annee");
            while ($a = $stmt->fetch()) {
                echo "<option value='{$a['id']}'>{$a['libelle']}</option>";
            }
            ?>
        </select><br>

        <button type="submit">Inscrire</button>
    </form>
</body>
</html>