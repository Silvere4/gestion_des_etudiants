<?php
// Démarre la session si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirige vers la page de connexion si l'utilisateur n'est pas connecté
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Récupère les informations de l'utilisateur
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<!-- Indispensable pour un design responsive correct sur mobile -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu - Gestion Scolaire</title>

<!-- === CODE CSS INTÉGRÉ === -->
<style>
    /* ---------------------------------------------------- */
    /* --- STYLES COMPLETS "GLASSMORPHISM" SANS BOOTSTRAP --- */
    /* ---------------------------------------------------- */

    /* -- 1. CONFIGURATION DE BASE (POLICE & VARIABLES) -- */
    @import url("https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700;800;900&display=swap");

    :root {
      --text-clr: #e0e8ef;
      --error-clr: #b02546;
      --primary-btn-bg: #b586b9;
      --primary-btn-hover-bg: #68496b;
    }

    /* -- 2. STYLES GLOBAUX -- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
        font-family: "Nunito", sans-serif;
        background: url(https://github.com/ecemgo/mini-samples-great-tricks/assets/13468728/1de12dfa-1ee7-4374-999a-8a8528504d1f);
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        min-height: 100vh;
        color: var(--text-clr);
    }

    .page-content {
        padding: 20px;
        padding-top: 120px; /* Espace pour la barre de nav fixe */
        text-align: center;
    }
    
    .page-content h1 {
        font-size: 1.8rem;
    }

    /* -- 3. BARRE DE NAVIGATION PERSONNALISÉE -- */
    .main-nav {
        /* Style Glassmorphism */
        background: rgba(200, 200, 224, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        
        /* Positionnement */
        position: fixed;
        top: 20px;
        left: 20px;
        right: 20px;
        border-radius: 5px;
        z-index: 1000;

        /* Layout Flexbox */
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
    }

    .nav-brand {
        color: var(--text-clr);
        font-weight: 700;
        font-size: 1.3rem;
        text-decoration: none;
    }

    .nav-content {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
    }

    .nav-links a {
        color: var(--text-clr);
        text-decoration: none;
        font-weight: 600;
        position: relative;
        padding: 5px 0;
        transition: color 0.3s ease;
    }

    .nav-links a:hover {
        color: #fff;
    }

    /* Ligne animée sous les liens */
    .nav-links a::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0;
        height: 2px;
        background-color: var(--text-clr);
        transition: width 0.3s ease;
    }

    .nav-links a:hover::after {
        width: 100%;
        background-color: #fff;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-name {
        font-weight: 500;
    }

    .btn-logout {
        background: var(--error-clr);
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background: #a01f3e;
        transform: translateY(-2px);
    }

    /* -- 4. SYSTÈME DE MENU MOBILE (SANS JAVASCRIPT) -- */
    .menu-toggle-checkbox {
        display: none; /* On cache la checkbox */
    }

    .menu-toggle-label {
        display: none; /* Caché par défaut, visible sur mobile */
        cursor: pointer;
        width: 30px;
        height: 25px;
        position: relative;
    }

    /* Style des 3 barres du hamburger */
    .menu-toggle-label span,
    .menu-toggle-label span::before,
    .menu-toggle-label span::after {
        display: block;
        background: var(--text-clr);
        width: 100%;
        height: 3px;
        border-radius: 2px;
        position: absolute;
        transition: all 0.3s ease;
    }

    .menu-toggle-label span::before {
        content: '';
        top: -8px;
    }

    .menu-toggle-label span::after {
        content: '';
        top: 8px;
    }

    /* -- 5. RESPONSIVE (MEDIA QUERIES) -- */
    @media (max-width: 1024px) {
        .main-nav {
            flex-wrap: wrap; /* Permet aux éléments de passer à la ligne */
        }

        .menu-toggle-label {
            display: block; /* Affiche le bouton hamburger */
        }

        .nav-content {
            /* Par défaut, le contenu est caché et prend toute la largeur */
            display: none;
            flex-direction: column;
            width: 100%;
            align-items: flex-start;
            padding-top: 20px;
            gap: 0;
        }

        /* Quand la checkbox est cochée, on affiche le contenu */
        .menu-toggle-checkbox:checked ~ .nav-content {
            display: flex;
        }
        
        .nav-links {
            flex-direction: column;
            width: 100%;
            gap: 15px;
            margin-bottom: 20px;
        }

        .user-info {
            flex-direction: column;
            align-items: flex-start;
            width: 100%;
            gap: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 20px;
        }

        /* Animation du hamburger en croix */
        .menu-toggle-checkbox:checked + .menu-toggle-label span {
            background: transparent; /* La barre du milieu disparaît */
        }
        .menu-toggle-checkbox:checked + .menu-toggle-label span::before {
            transform: rotate(45deg);
            top: 0;
        }
        .menu-toggle-checkbox:checked + .menu-toggle-label span::after {
            transform: rotate(-45deg);
            top: 0;
        }
    }
</style>
</head>
<body>

<!-- Barre de navigation personnalisée sans Bootstrap -->
<nav class="main-nav">
    <a href="accueil.php" class="nav-brand">🎓 Gestion Scolaire</a>

    <!-- Checkbox cachée pour gérer l'état du menu mobile -->
    <input type="checkbox" id="menu-toggle" class="menu-toggle-checkbox">
    <!-- Le "bouton" hamburger qui est le label de la checkbox -->
    <label for="menu-toggle" class="menu-toggle-label">
        <span></span> <!-- Les 3 barres du hamburger -->
    </label>

    <!-- Conteneur pour les liens et les infos utilisateur -->
    <div class="nav-content">
        <ul class="nav-links">
            <li><a href="accueil.php">🏠 Accueil</a></li>
            <li><a href="ajouter_etudiant.php">➕ Ajouter Étudiant</a></li>
            <li><a href="liste_etudiants.php">👨‍🎓 Liste Étudiants</a></li>
            <li><a href="inscrire_etudiant.php">📝 Inscrire</a></li>
            <li><a href="liste_inscriptions.php">📋 Inscriptions</a></li>
            <li><a href="enregistrer_note.php">🧾 Noter</a></li>
                       <li><a href=" enregistrer_plusieurs_notes.php
">🧾 Noter plusieurs notes</a></li>
            <li><a href="consulter_notes.php">📊 Notes</a></li>
        </ul>

        <div class="user-info">
            <span class="user-name">
              👋 Bonjour, <?= htmlspecialchars($user['nom']); ?>
            </span>
            <a href="logout.php" class="btn-logout">🚪 Déconnexion</a>
        </div>
    </div>
</nav>

<!-- Le reste de votre contenu de page irait ici -->
<main class="page-content">
    <h1></h1>
    <!-- Votre contenu (formulaires, tableaux, etc.) ira ici -->
</main>

</body>
</html>