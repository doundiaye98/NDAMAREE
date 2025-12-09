<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>NDAAMARÉ - Services à domicile</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/modern-responsive.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/modern-design.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
                    <?php 
                    $logo = getLogoUrl();
                    ?>
                    <?php if ($logo['exists']): ?>
                        <img src="<?php echo $logo['url']; ?>" alt="NDAAMARÉ Logo" class="logo-img">
                    <?php else: ?>
                        <i class="fas fa-handshake"></i>
                    <?php endif; ?>
                    <span>NDAAMARÉ</span>
                </a>
                
                <div class="nav-menu" id="navMenu">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="nav-link">Accueil</a>
                    <a href="<?php echo SITE_URL; ?>/services.php" class="nav-link">Services</a>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if ($_SESSION['user_type'] == 'client'): ?>
                            <a href="<?php echo SITE_URL; ?>/client/dashboard.php" class="nav-link">Mon espace</a>
                            <a href="<?php echo SITE_URL; ?>/client/mes-demandes.php" class="nav-link">Mes demandes</a>
                        <?php elseif ($_SESSION['user_type'] == 'prestataire'): ?>
                            <a href="<?php echo SITE_URL; ?>/prestataire/dashboard.php" class="nav-link">Mon espace</a>
                            <a href="<?php echo SITE_URL; ?>/prestataire/mes-demandes.php" class="nav-link">Demandes</a>
                        <?php elseif ($_SESSION['user_type'] == 'admin'): ?>
                            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="nav-link">Administration</a>
                        <?php endif; ?>
                        <a href="<?php echo SITE_URL; ?>/logout.php" class="nav-link btn-logout">Déconnexion</a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/login.php" class="nav-link">Connexion</a>
                        <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary">S'inscrire</a>
                    <?php endif; ?>
                </div>
                
                <button class="nav-toggle" id="navToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

