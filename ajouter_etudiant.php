<?php
include 'connect.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenoms = trim($_POST['prenoms']);
    $sexe = $_POST['sexe'];
    $date_naissance = $_POST['date_naissance'];
    $lieu_naissance = trim($_POST['lieu_naissance']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);

    // 📸 Gestion de la photo
    $photo = 'default.png'; // Valeur par défaut
    if (!empty($_FILES['photo']['name'])) {
        $dossier = 'uploads/photos/';
        $nomFichier = time() . '_' . basename($_FILES['photo']['name']);
        $cheminDestination = $dossier . $nomFichier;

        // Vérifie que le dossier existe
        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $cheminDestination)) {
            $photo = $nomFichier;
        } else {
            $message = "<p style='color:red;'>Erreur lors du téléchargement de la photo.</p>";
        }
    }

    // Enregistrement dans la base
    $sql = "INSERT INTO etudiant (nom, prenoms, sexe, date_naissance, lieu_naissance, telephone, adresse, photo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $prenoms, $sexe, $date_naissance, $lieu_naissance, $telephone, $adresse, $photo]);
    $message = "<p style='color:green;'>Étudiant ajouté avec succès !</p>";
}
?>
<?php include 'menu.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Étudiant</title>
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
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover { background: darkgreen; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Ajouter un étudiant</h1>
    <?php echo $message; ?>
    <!-- ✅ enctype obligatoire pour upload -->
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenoms" placeholder="Prénoms" required>
        <select name="sexe" required>
            <option value="">-- Sexe --</option>
            <option value="M">Masculin</option>
            <option value="F">Féminin</option>
        </select>
        <input type="date" name="date_naissance" required>
        <input type="text" name="lieu_naissance" placeholder="Lieu de naissance" required>
        <input type="tel" name="telephone" placeholder="Téléphone" required pattern="[0-9]{8,8}" title="Entrez uniquement des chiffres (au moins 8)">
        <textarea name="adresse" placeholder="Adresse"></textarea>
        <label for="photo">Photo :</label>
        <input type="file" id="photo" name="photo" accept="image/*">
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
