<?php
require_once 'config/config.php';

$pageTitle = "Page introuvable";
include 'includes/header.php';
?>

<section class="error-page" style="min-height: 60vh; display: flex; align-items: center; justify-content: center; padding: 4rem 0;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <div style="font-size: 8rem; font-weight: 900; color: var(--primary, #2563eb); margin-bottom: 2rem; line-height: 1;">
                404
            </div>
            <h1 style="font-size: 2.5rem; margin-bottom: 1rem; color: #1a1a1a;">Page introuvable</h1>
            <p style="font-size: 1.125rem; color: #6b7280; margin-bottom: 2.5rem; line-height: 1.7;">
                Il semblerait que vous ayez suivi un lien brisé ou saisi une URL qui n'existe pas sur ce site.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <?php if (isLoggedIn() && $_SESSION['user_type'] == 'admin'): ?>
                    <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-tachometer-alt"></i> Tableau de bord
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

