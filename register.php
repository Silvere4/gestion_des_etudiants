<?php
include 'connect.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $message = "<div class='alert alert-danger'>⚠️ Cet e-mail est déjà utilisé.</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $email, $password]);
        $message = "<div class='alert alert-success'>✅ Compte créé avec succès. <a href='login.php'>Connectez-vous</a></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - Gestion Scolaire</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Importation de la police "Nunito" comme dans le modèle de référence */
@import url("https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap");

/* Définition des variables de couleur comme dans le modèle */
:root {
  --text-clr: #e0e8ef;
  --error-clr: #b02546;
  --success-clr: #2ecc71;
}

/* Reset de base et police par défaut */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Nunito", sans-serif;
}

/* Adaptation du body */
body {
    /* Utilisation de l'image de fond et des propriétés du modèle */
    background: url(https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1de12dfa-1ee7-4374-999a-8a8528504d1f);
    background-size: cover;
    background-repeat: no-repeat;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Adaptation de la classe .card en utilisant le style de la balise <section> du modèle */
.card {
    background: rgba(200, 200, 224, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 5px; /* Harmonisation du border-radius avec le modèle */
    overflow: hidden; /* Ajouté pour une meilleure finition des bords */
}

/* Adaptation du bouton .btn-primary en utilisant le style du bouton du modèle */
.btn-primary {
    width: 100%; /* S'assure que le bouton prend toute la largeur si nécessaire */
    background: #b586b9;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-align: center;
    text-transform: uppercase;
    padding: 16px;
    margin-top: 10px; /* Marge ajoutée pour l'espacement */
    border-radius: 5px;
    border: 0;
    cursor: pointer;
    transition: all 0.4s linear;
}

.btn-primary:hover {
    background: #68496b;
}
</style>
</head>
<body>
<div class="card p-4" style="width: 380px;">
    <h3 class="text-center mb-4 text-primary">Créer un compte</h3>
    <?= $message ?>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="nom" class="form-control" placeholder="Nom complet" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Adresse e-mail" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
    </form>
    <p class="text-center mt-3">Déjà un compte ? <a href="login.php">Se connecter</a></p>
</div>
</body>
</html>
