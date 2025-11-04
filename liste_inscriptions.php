<?php include 'connect.php'; ?>
<?php include 'menu.php'; ?>

<h1>Liste des Inscriptions</h1>

<!-- Filtres -->
<form method="get" style="margin:20px 0;">
    <select name="classe_id">
        <option value="">-- Toutes classes --</option>
        <?php
        $stmt = $pdo->query("SELECT id, libelle FROM classe");
        while ($c = $stmt->fetch()) {
            $selected = ($_GET['classe_id'] ?? '') == $c['id'] ? 'selected' : '';
            echo "<option value='{$c['id']}' $selected>{$c['libelle']}</option>";
        }
        ?>
    </select>

    <select name="annee_id">
        <option value="">-- Toutes années --</option>
        <?php
        $stmt = $pdo->query("SELECT id, libelle FROM annee");
        while ($a = $stmt->fetch()) {
            $selected = ($_GET['annee_id'] ?? '') == $a['id'] ? 'selected' : '';
            echo "<option value='{$a['id']}' $selected>{$a['libelle']}</option>";
        }
        ?>
    </select>
    <button type="submit">Filtrer</button>
</form>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr style="background:#f0f0f0;">
        <th>Étudiant</th>
        <th>Classe</th>
        <th>Année</th>
        <th>Date Inscription</th>
    </tr>
    <?php
    $sql = "SELECT e.nom, e.prenoms, c.libelle as classe, a.libelle as annee, i.date_inscription 
            FROM inscription i
            JOIN etudiant e ON i.etudiant_id = e.id
            JOIN classe c ON i.classe_id = c.id
            JOIN annee a ON i.annee_id = a.id
            WHERE 1=1";
    $params = [];

    if (!empty($_GET['classe_id'])) {
        $sql .= " AND i.classe_id = ?";
        $params[] = $_GET['classe_id'];
    }
    if (!empty($_GET['annee_id'])) {
        $sql .= " AND i.annee_id = ?";
        $params[] = $_GET['annee_id'];
    }

    $sql .= " ORDER BY a.libelle DESC, e.nom";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    while ($row = $stmt->fetch()) {
        echo "<tr>
            <td>{$row['nom']} {$row['prenoms']}</td>
            <td>{$row['classe']}</td>
            <td>{$row['annee']}</td>
            <td>" . date('d/m/Y H:i', strtotime($row['date_inscription'])) . "</td>
        </tr>";
    }
    ?>
</table>