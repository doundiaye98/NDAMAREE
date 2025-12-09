<?php
/**
 * Page pour générer et afficher le QR code de l'application
 */
require_once 'config/config.php';

$pageTitle = "QR Code - Accès rapide";
include 'includes/header.php';

// URL de l'application
$app_url = SITE_URL . '/index.php';

// Générer le QR code en utilisant une API en ligne (solution simple sans dépendances)
$qr_size = 300;
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=" . $qr_size . "x" . $qr_size . "&data=" . urlencode($app_url);
?>

<div class="qrcode-container">
    <div class="container">
        <div class="qrcode-box">
            <div class="qrcode-header">
                <h1><i class="fas fa-qrcode"></i> Accès rapide via QR Code</h1>
                <p>Scannez ce code pour accéder rapidement à NDAAMARÉ</p>
            </div>
            
            <div class="qrcode-content">
                <div class="qrcode-image-wrapper">
                    <img src="<?php echo $qr_url; ?>" alt="QR Code NDAAMARÉ" class="qrcode-image" id="qrCodeImage">
                    <div class="qrcode-overlay">
                        <div class="qrcode-logo">
                            <?php 
                            $logo = getLogoUrl();
                            if ($logo['exists']): 
                            ?>
                                <img src="<?php echo $logo['url']; ?>" alt="NDAAMARÉ Logo" class="qr-logo-img">
                            <?php else: ?>
                                <i class="fas fa-handshake"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="qrcode-info">
                    <h3>Comment utiliser ?</h3>
                    <ol class="qrcode-steps">
                        <li>
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <strong>Ouvrez l'appareil photo</strong> de votre téléphone
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-crosshairs"></i>
                            <div>
                                <strong>Pointez vers le QR code</strong> ci-dessus
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-hand-pointer"></i>
                            <div>
                                <strong>Appuyez sur la notification</strong> qui apparaît
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Accédez directement</strong> à NDAAMARÉ !
                            </div>
                        </li>
                    </ol>
                    
                    <div class="qrcode-url">
                        <p><strong>Ou copiez ce lien :</strong></p>
                        <div class="url-copy-box">
                            <input type="text" value="<?php echo htmlspecialchars($app_url); ?>" id="urlInput" readonly>
                            <button onclick="copyUrl()" class="btn btn-primary" id="copyBtn">
                                <i class="fas fa-copy"></i> Copier
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="qrcode-actions">
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour à l'accueil
                </a>
                <button onclick="downloadQRCode()" class="btn btn-primary">
                    <i class="fas fa-download"></i> Télécharger le QR Code
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function copyUrl() {
    const input = document.getElementById('urlInput');
    input.select();
    input.setSelectionRange(0, 99999); // Pour mobile
    
    try {
        document.execCommand('copy');
        const btn = document.getElementById('copyBtn');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copié !';
        btn.style.background = '#10b981';
        
        setTimeout(() => {
            btn.innerHTML = originalText;
            btn.style.background = '';
        }, 2000);
    } catch (err) {
        alert('Impossible de copier. Veuillez copier manuellement.');
    }
}

function downloadQRCode() {
    const img = document.getElementById('qrCodeImage');
    const link = document.createElement('a');
    link.href = img.src;
    link.download = 'ndaamaree-qrcode.png';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<?php include 'includes/footer.php'; ?>

