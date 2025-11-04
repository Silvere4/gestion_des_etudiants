<?php
include 'connect.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];

// Récupération des statistiques
$totalEtudiants = $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn();
$totalClasses = $pdo->query("SELECT COUNT(*) FROM classe")->fetchColumn();
$totalInscriptions = $pdo->query("SELECT COUNT(*) FROM inscription")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Accueil - Tableau de Bord</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<?php include 'menu.php'; ?>
</head>
<body>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">👋 Bienvenue, <span class="text-primary"><?= htmlspecialchars($user['nom']) ?></span></h2>
        <p class="text-muted">Voici un aperçu global du complexe scolaire</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm p-4 bg-white">
                <div class="icon text-primary mb-2">👨‍🎓</div>
                <h5 class="fw-bold">Total Étudiants</h5>
                <h2 class="text-primary"><?= $totalEtudiants ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm p-4 bg-white">
                <div class="icon text-success mb-2">🏫</div>
                <h5 class="fw-bold">Total Classes</h5>
                <h2 class="text-success"><?= $totalClasses ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm p-4 bg-white">
                <div class="icon text-warning mb-2">📝</div>
                <h5 class="fw-bold">Total Inscriptions</h5>
                <h2 class="text-warning"><?= $totalInscriptions ?></h2>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="liste_etudiants.php" class="btn btn-primary btn-lg px-5">📋 Gérer les Étudiants</a>
    </div>
</div>

</body>
</html>
