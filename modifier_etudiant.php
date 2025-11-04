<?php
include 'connect.php';
$id = $_GET['id'] ?? 0;
$message = '';

// Récupération de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header("Location: liste_etudiants.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenoms = trim($_POST['prenoms']);
    $sexe = $_POST['sexe'];
    $date_naissance = $_POST['date_naissance'];
    $lieu_naissance = trim($_POST['lieu_naissance']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);

    // 📸 Gestion de la photo
    $photo = $etudiant['photo']; // On garde l'ancienne par défaut
    if (!empty($_FILES['photo']['name'])) {
        $dossier = 'uploads/photos/';
        $nomFichier = time() . '_' . basename($_FILES['photo']['name']);
        $cheminDestination = $dossier . $nomFichier;

        // Vérifie que le dossier existe
        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $cheminDestination)) {
            // Supprimer l’ancienne photo si elle n’est pas "default.png"
            if (!empty($etudiant['photo']) && $etudiant['photo'] !== 'default.png' && file_exists($dossier . $etudiant['photo'])) {
                unlink($dossier . $etudiant['photo']);
            }
            $photo = $nomFichier;
        } else {
            $message = "<p style='color:red;'>Erreur lors du téléchargement de la nouvelle photo.</p>";
        }
    }

    // 🔄 Mise à jour dans la base
    $sql = "UPDATE etudiant 
            SET nom=?, prenoms=?, sexe=?, date_naissance=?, lieu_naissance=?, telephone=?, adresse=?, photo=? 
            WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenoms, $sexe, $date_naissance, $lieu_naissance, $telephone, $adresse, $photo, $id]);
    
    header("Location: liste_etudiants.php?msg=modifie");
    exit;
}
?>
<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Étudiant</title>
    <style>
        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        input, select, textarea {
            margin: 5px 0;
            padding: 8px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: #0056b3; }
        .photo-actuelle {
            text-align: center;
            margin-bottom: 15px;
        }
        img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #007bff;
        }
    </style>
</head>
<body>
    <h1 style="text-align:center;">Modifier l'étudiant</h1>
    <?= $message ?>
    <form method="post" enctype="multipart/form-data">
        <div class="photo-actuelle">
            <p>Photo actuelle :</p>
            <?php
                $photoPath = !empty($etudiant['photo']) ? "uploads/photos/{$etudiant['photo']}" : "uploads/photos/default.png";
                echo "<img src='$photoPath' alt='Photo'>";
            ?>
        </div>

        <label>Changer la photo :</label>
        <input type="file" name="photo" accept="image/*"><br>

        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>
        <input type="text" name="prenoms" value="<?= htmlspecialchars($etudiant['prenoms']) ?>" required>
        <select name="sexe" required>
            <option value="M" <?= $etudiant['sexe']=='M'?'selected':'' ?>>Masculin</option>
            <option value="F" <?= $etudiant['sexe']=='F'?'selected':'' ?>>Féminin</option>
        </select>
        <input type="date" name="date_naissance" value="<?= $etudiant['date_naissance'] ?>" required>
        <input type="text" name="lieu_naissance" value="<?= htmlspecialchars($etudiant['lieu_naissance']) ?>" required>
        <input type="tel" name="telephone" value="<?= htmlspecialchars($etudiant['telephone']) ?>" pattern="[0-9]{8,}" title="Entrez uniquement des chiffres (au moins 8)">
        <textarea name="adresse"><?= htmlspecialchars($etudiant['adresse']) ?></textarea>
        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
