<?php
/**
 * Script de test pour vérifier la détection du logo
 */
require_once 'config/config.php';

$logo = getLogoUrl();

echo "<h2>Test de détection du logo</h2>";
echo "<p><strong>Logo trouvé :</strong> " . ($logo['exists'] ? 'OUI ✅' : 'NON ❌') . "</p>";

if ($logo['exists']) {
    echo "<p><strong>URL du logo :</strong> " . htmlspecialchars($logo['url']) . "</p>";
    echo "<p><strong>Affichage :</strong></p>";
    echo "<img src='" . htmlspecialchars($logo['url']) . "' alt='Logo' style='max-width: 200px; border: 2px solid #ccc; padding: 10px;'>";
} else {
    echo "<p><strong>Recherche dans :</strong></p>";
    $root_dir = dirname(__DIR__);
    $locations = [
        $root_dir . '/assets/images/',
        $root_dir . '/',
        $root_dir . '/uploads/',
        $root_dir . '/images/'
    ];
    
    echo "<ul>";
    foreach ($locations as $location) {
        $exists = is_dir($location) ? '✅' : '❌';
        echo "<li>$location $exists</li>";
        if (is_dir($location)) {
            $files = scandir($location);
            foreach ($files as $file) {
                if ($file != '.' && $file != '..') {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'svg', 'gif', 'webp'])) {
                        echo "<li style='margin-left: 20px;'>📄 $file</li>";
                    }
                }
            }
        }
    }
    echo "</ul>";
}

