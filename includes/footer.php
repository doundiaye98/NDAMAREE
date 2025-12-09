    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <?php 
                    $logo = getLogoUrl();
                    ?>
                    <?php if ($logo['exists']): ?>
                        <img src="<?php echo $logo['url']; ?>" alt="NDAAMARÉ Logo" class="footer-logo">
                    <?php else: ?>
                        <h3><i class="fas fa-handshake"></i> NDAAMARÉ</h3>
                    <?php endif; ?>
                    <p>La plateforme qui connecte les clients aux meilleurs prestataires de services au Sénégal.</p>
                    <div class="social-links">
                        <?php if (defined('FACEBOOK_URL') && FACEBOOK_URL != 'https://www.facebook.com/ndaamaree'): ?>
                            <a href="<?php echo FACEBOOK_URL; ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="Suivez-nous sur Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                        <?php else: ?>
                            <a href="https://www.facebook.com/ndaamaree" target="_blank" rel="noopener noreferrer" class="social-link" title="Suivez-nous sur Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if (defined('INSTAGRAM_URL') && INSTAGRAM_URL != 'https://www.instagram.com/ndaamaree'): ?>
                            <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="Suivez-nous sur Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php else: ?>
                            <a href="https://www.instagram.com/ndaamaree" target="_blank" rel="noopener noreferrer" class="social-link" title="Suivez-nous sur Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" rel="noopener noreferrer" class="social-link" title="Contactez-nous sur WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/index.php">Accueil</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/services.php">Services</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/register.php">Devenir prestataire</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <?php 
                        $whatsapp_number = defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '221771234567';
                        $whatsapp_display = '+' . substr($whatsapp_number, 0, 3) . ' ' . substr($whatsapp_number, 3, 2) . ' ' . substr($whatsapp_number, 5, 3) . ' ' . substr($whatsapp_number, 8, 2) . ' ' . substr($whatsapp_number, 10);
                        ?>
                        <li><i class="fas fa-phone"></i> <?php echo $whatsapp_display; ?></li>
                        <li><i class="fas fa-envelope"></i> <?php echo SITE_EMAIL; ?></li>
                        <li>
                            <a href="<?php echo getWhatsAppUrl(); ?>" target="_blank" rel="noopener noreferrer" style="color: inherit; text-decoration: none;">
                                <i class="fab fa-whatsapp"></i> WhatsApp: <?php echo $whatsapp_display; ?>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Services populaires</h4>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/services.php?categorie=1">Plomberie</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/services.php?categorie=2">Électricité</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/services.php?categorie=3">Menuiserie</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/services.php?categorie=4">Peinture</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> NDAAMARÉ. Tous droits réservés.</p>
                <p>Réalisé par <strong>S2NTech</strong></p>
            </div>
        </div>
    </footer>

    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>

