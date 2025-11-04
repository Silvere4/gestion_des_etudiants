<?php
include 'connect.php';
$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM etudiant WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: liste_etudiants.php?msg=supprime");
exit;
?>