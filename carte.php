<?php
/**
 * Page de carte interactive pour localiser les prestataires
 */
require_once 'config/config.php';

$pageTitle = "Carte des prestataires";
include 'includes/header.php';

$db = Database::getInstance()->getConnection();

// Récupérer les paramètres de recherche
$search = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$location = isset($_GET['location']) ? sanitize($_GET['location']) : '';
$categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : 0;
$prestataire_id = isset($_GET['prestataire_id']) ? intval($_GET['prestataire_id']) : 0;

// Récupérer toutes les catégories
$stmt = $db->query("SELECT * FROM categories WHERE statut = 'actif' ORDER BY nom");
$categories = $stmt->fetchAll();

// Coordonnées par défaut (Dakar, Sénégal)
$default_lat = 14.7167;
$default_lng = -17.4677;
$zoom_level = 12;

// Si un prestataire spécifique est demandé, récupérer ses coordonnées
$target_prestataire = null;
if ($prestataire_id > 0) {
    $prestataireStmt = $db->prepare("SELECT id, latitude, longitude, prenom, nom FROM prestataires WHERE id = ? AND latitude IS NOT NULL AND longitude IS NOT NULL");
    $prestataireStmt->execute([$prestataire_id]);
    $target_prestataire = $prestataireStmt->fetch();
    
    if ($target_prestataire) {
        $default_lat = floatval($target_prestataire['latitude']);
        $default_lng = floatval($target_prestataire['longitude']);
        $zoom_level = 15; // Zoom plus proche pour voir la localisation précise
    }
}
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="map-page">
    <div class="map-container-wrapper">
        <div class="map-controls">
            <div class="map-search-box">
                <h2><i class="fas fa-map-marked-alt"></i> Carte des prestataires</h2>
                
                <form method="GET" class="map-filter-form" id="mapFilterForm">
                    <?php if ($prestataire_id > 0): ?>
                        <input type="hidden" name="prestataire_id" value="<?php echo $prestataire_id; ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label><i class="fas fa-search"></i> Recherche</label>
                        <input type="text" name="q" class="form-control" placeholder="Service recherché..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Localisation</label>
                        <input type="text" name="location" class="form-control" placeholder="Ville, quartier..." value="<?php echo htmlspecialchars($location); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-tags"></i> Catégorie</label>
                        <select name="categorie" class="form-control">
                            <option value="">Toutes les catégories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $categorie_id == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                        <a href="carte.php" class="btn btn-secondary btn-block">
                            <i class="fas fa-redo"></i> Réinitialiser
                        </a>
                    </div>
                    
                    <div class="form-group">
                        <button type="button" class="btn btn-info btn-block" id="locateBtn">
                            <i class="fas fa-crosshairs"></i> Me localiser
                        </button>
                    </div>
                </form>
                
                <div class="map-stats" id="mapStats">
                    <p><i class="fas fa-users"></i> <span id="prestatairesCount">0</span> prestataire(s) trouvé(s)</p>
                </div>
            </div>
            
            <div class="map-prestataires-list" id="prestatairesList">
                <div class="loading">
                    <span style="margin-top: 1rem; display: block;">Chargement des prestataires...</span>
                </div>
            </div>
        </div>
        
        <div class="map-container">
            <div id="map"></div>
        </div>
    </div>
    
    <div class="services-view-toggle map-view-toggle">
        <a href="services.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>" class="view-toggle-btn">
            <i class="fas fa-list"></i> Liste
        </a>
        <a href="carte.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>" class="view-toggle-btn active">
            <i class="fas fa-map-marked-alt"></i> Carte
        </a>
    </div>
</div>

<!-- Popup template pour les marqueurs -->
<div id="markerPopupTemplate" style="display: none;">
    <div class="marker-popup">
        <div class="marker-popup-header">
            <img src="" alt="" class="marker-popup-photo" id="popupPhoto">
            <div class="marker-popup-info">
                <h3 id="popupNom"></h3>
                <p class="marker-popup-specialite" id="popupSpecialite"></p>
                <div class="marker-popup-rating">
                    <div class="stars" id="popupStars"></div>
                    <span id="popupNote"></span>
                    <span class="rating-count" id="popupAvis"></span>
                </div>
            </div>
        </div>
        <div class="marker-popup-body">
            <p class="marker-popup-description" id="popupDescription"></p>
            <div class="marker-popup-details">
                <p><i class="fas fa-map-marker-alt"></i> <span id="popupLocation"></span></p>
                <p><i class="fas fa-money-bill-wave"></i> <span id="popupPrix"></span></p>
                <p id="popupDistance" style="display: none;"><i class="fas fa-route"></i> <span></span></p>
            </div>
        </div>
        <div class="marker-popup-footer">
            <a href="#" class="btn btn-primary btn-sm" id="popupReserver">
                <i class="fas fa-calendar-check"></i> Réserver
            </a>
            <a href="#" class="btn btn-secondary btn-sm" id="popupProfil">
                <i class="fas fa-eye"></i> Voir profil
            </a>
        </div>
        <!-- Note: Ce template n'est pas utilisé, les popups sont générés dynamiquement dans createPopupContent() -->
    </div>
</div>

<script>
let map;
let markers = [];
let userMarker = null;
let userLocation = null;

// Initialiser la carte
function initMap() {
    // Vérifier que le conteneur existe
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        console.error('Le conteneur de la carte n\'existe pas');
        return;
    }
    
    // Vérifier que Leaflet est chargé
    if (typeof L === 'undefined') {
        console.error('Leaflet n\'est pas chargé');
        setTimeout(initMap, 100);
        return;
    }
    
    // Créer la carte centrée sur la position par défaut
    try {
        map = L.map('map', {
            zoomControl: true,
            attributionControl: true
        }).setView([<?php echo $default_lat; ?>, <?php echo $default_lng; ?>], <?php echo $zoom_level; ?>);
        
        console.log('Carte créée avec succès');
        
        // Ajouter les tuiles OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Forcer le redimensionnement de la carte après un court délai
        setTimeout(function() {
            if (map) {
                map.invalidateSize();
                console.log('Carte redimensionnée');
            }
        }, 500);
        
        // Forcer à nouveau après le chargement complet
        window.addEventListener('load', function() {
            setTimeout(function() {
                if (map) {
                    map.invalidateSize();
                    console.log('Carte redimensionnée après chargement');
                }
            }, 200);
        });
    } catch (error) {
        console.error('Erreur lors de la création de la carte:', error);
    }
    
    // Charger les prestataires
    loadPrestataires();
    
    // Écouter les changements de formulaire
    document.getElementById('mapFilterForm').addEventListener('submit', function(e) {
        e.preventDefault();
        loadPrestataires();
    });
    
    // Bouton de localisation
    document.getElementById('locateBtn').addEventListener('click', function() {
        locateUser();
    });
    
    // Si un prestataire spécifique est demandé, le mettre en évidence après le chargement
    <?php if ($target_prestataire): ?>
    setTimeout(function() {
        highlightPrestataire(<?php echo $target_prestataire['id']; ?>);
    }, 1000);
    <?php endif; ?>
}

// Charger les prestataires depuis l'API
function loadPrestataires() {
    const form = document.getElementById('mapFilterForm');
    const formData = new FormData(form);
    
    // Ajouter les coordonnées de l'utilisateur si disponibles
    if (userLocation) {
        formData.append('user_lat', userLocation.lat);
        formData.append('user_lng', userLocation.lng);
    }
    
    const params = new URLSearchParams(formData);
    
    // Afficher un indicateur de chargement
    document.getElementById('prestatairesList').innerHTML = '<div class="loading">Chargement...</div>';
    
    fetch(`api/get-prestataires-map.php?${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayPrestataires(data.prestataires);
                updateMap(data.prestataires);
                document.getElementById('prestatairesCount').textContent = data.count;
            } else {
                document.getElementById('prestatairesList').innerHTML = '<div class="empty-state">Aucun prestataire trouvé</div>';
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('prestatairesList').innerHTML = '<div class="error">Erreur de chargement</div>';
        });
}

// Afficher les prestataires dans la liste
function displayPrestataires(prestataires) {
    const listContainer = document.getElementById('prestatairesList');
    
    if (prestataires.length === 0) {
        listContainer.innerHTML = '<div class="empty-state"><i class="fas fa-search"></i><p>Aucun prestataire trouvé</p></div>';
        return;
    }
    
    let html = '';
    prestataires.forEach((prestataire, index) => {
        const stars = generateStars(prestataire.note_moyenne);
        const distanceText = prestataire.distance ? ` • ${prestataire.distance} km` : '';
        const avatarInitial = prestataire.nom.split(' ').map(n => n.charAt(0)).join('').substring(0, 2).toUpperCase();
        const animationDelay = index * 0.1;
        
        html += `
            <div class="prestataire-item" data-id="${prestataire.id}" data-lat="${prestataire.latitude}" data-lng="${prestataire.longitude}" style="animation: fadeInUp 0.5s ease-out ${animationDelay}s both;">
                <div class="prestataire-item-photo">
                    ${prestataire.photo ? `<img src="${prestataire.photo}" alt="${prestataire.nom}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">` : ''}
                    <div class="avatar-placeholder" style="${prestataire.photo ? 'display: none;' : 'display: flex;'}">${avatarInitial}</div>
                </div>
                <div class="prestataire-item-info">
                    <h4>${prestataire.nom}</h4>
                    <p class="specialite">${prestataire.specialite}</p>
                    <div class="rating">
                        ${stars}
                        <span>${prestataire.note_moyenne.toFixed(1)}</span>
                        <span class="count">(${prestataire.nombre_avis} avis)</span>
                    </div>
                    <p class="location"><i class="fas fa-map-marker-alt"></i> ${prestataire.ville}, ${prestataire.quartier}${distanceText}</p>
                </div>
                <div class="prestataire-item-actions">
                    <a href="client/nouvelle-demande.php?prestataire=${prestataire.id}" class="btn btn-primary btn-sm" title="Réserver">
                        <i class="fas fa-calendar-check"></i>
                    </a>
                    <a href="prestataire/profil.php?id=${prestataire.id}" class="btn btn-secondary btn-sm" title="Voir le profil">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
        `;
    });
    
    listContainer.innerHTML = html;
    
    // Ajouter les événements de clic
    listContainer.querySelectorAll('.prestataire-item').forEach(item => {
        // Empêcher la propagation du clic sur les boutons
        const buttons = item.querySelectorAll('.prestataire-item-actions a');
        buttons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
        
        // Clic sur la carte pour centrer et ouvrir le popup
        item.addEventListener('click', function(e) {
            // Ne pas déclencher si on clique sur un lien
            if (e.target.closest('a')) {
                return;
            }
            
            const lat = parseFloat(this.dataset.lat);
            const lng = parseFloat(this.dataset.lng);
            map.setView([lat, lng], 15);
            
            // Trouver et ouvrir le popup du marqueur correspondant
            markers.forEach(marker => {
                if (marker.options.prestataireId == this.dataset.id) {
                    marker.openPopup();
                }
            });
        });
    });
}

// Mettre à jour la carte avec les prestataires
function updateMap(prestataires) {
    // Supprimer les anciens marqueurs
    markers.forEach(marker => map.removeLayer(marker));
    markers = [];
    
    if (prestataires.length === 0) return;
    
    // Créer un groupe de marqueurs
    const bounds = [];
    
    prestataires.forEach(prestataire => {
        // Créer une icône personnalisée
        const icon = L.divIcon({
            className: 'custom-marker',
            html: `<div class="marker-icon">
                     <i class="fas fa-user-tie"></i>
                   </div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 40]
        });
        
        // Créer le marqueur
        const marker = L.marker([prestataire.latitude, prestataire.longitude], {
            icon: icon,
            prestataireId: prestataire.id
        }).addTo(map);
        
        // Créer le popup
        const popupContent = createPopupContent(prestataire);
        marker.bindPopup(popupContent, {
            maxWidth: 350,
            className: 'custom-popup'
        });
        
        markers.push(marker);
        bounds.push([prestataire.latitude, prestataire.longitude]);
    });
    
    // Ajuster la vue pour voir tous les marqueurs
    if (bounds.length > 0) {
        if (userLocation) {
            bounds.push([userLocation.lat, userLocation.lng]);
        }
        map.fitBounds(bounds, { padding: [50, 50] });
    }
}

// Créer le contenu du popup
function createPopupContent(prestataire) {
    const stars = generateStars(prestataire.note_moyenne);
    const distanceText = prestataire.distance ? `<p><i class="fas fa-route"></i> ${prestataire.distance} km</p>` : '';
    const photo = prestataire.photo || 'assets/images/default-avatar.png';
    
    return `
        <div class="marker-popup">
            <div class="marker-popup-header">
                <img src="${photo}" alt="${prestataire.nom}" class="marker-popup-photo">
                <div class="marker-popup-info">
                    <h3>${prestataire.nom}</h3>
                    <p class="marker-popup-specialite">${prestataire.specialite}</p>
                    <div class="marker-popup-rating">
                        ${stars}
                        <span>${prestataire.note_moyenne.toFixed(1)}</span>
                        <span class="rating-count">(${prestataire.nombre_avis} avis)</span>
                    </div>
                </div>
            </div>
            <div class="marker-popup-body">
                <p class="marker-popup-description">${prestataire.description || ''}</p>
                <div class="marker-popup-details">
                    <p><i class="fas fa-map-marker-alt"></i> ${prestataire.ville}, ${prestataire.quartier}</p>
                    <p><i class="fas fa-money-bill-wave"></i> ${formatPrice(prestataire.prix_intervention)}</p>
                    ${distanceText}
                </div>
            </div>
            <div class="marker-popup-footer">
                <a href="client/nouvelle-demande.php?prestataire=${prestataire.id}" class="btn btn-primary btn-sm">
                    <i class="fas fa-calendar-check"></i> Réserver
                </a>
                <a href="prestataire/profil.php?id=${prestataire.id}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-eye"></i> Profil
                </a>
            </div>
        </div>
    `;
}

// Localiser l'utilisateur
function locateUser() {
    if (!navigator.geolocation) {
        alert('La géolocalisation n\'est pas supportée par votre navigateur');
        return;
    }
    
    const btn = document.getElementById('locateBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Localisation...';
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            userLocation = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            // Supprimer l'ancien marqueur utilisateur
            if (userMarker) {
                map.removeLayer(userMarker);
            }
            
            // Ajouter un marqueur pour l'utilisateur
            const userIcon = L.divIcon({
                className: 'user-marker',
                html: `<div class="user-marker-icon"><i class="fas fa-map-marker-alt"></i></div>`,
                iconSize: [40, 40],
                iconAnchor: [20, 40]
            });
            
            userMarker = L.marker([userLocation.lat, userLocation.lng], {
                icon: userIcon
            }).addTo(map);
            
            userMarker.bindPopup('Votre position').openPopup();
            
            // Centrer la carte sur l'utilisateur
            map.setView([userLocation.lat, userLocation.lng], 14);
            
            // Recharger les prestataires avec la distance
            loadPrestataires();
            
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-crosshairs"></i> Me localiser';
        },
        function(error) {
            alert('Impossible de vous localiser. Veuillez autoriser l\'accès à votre position.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-crosshairs"></i> Me localiser';
        }
    );
}

// Générer les étoiles
function generateStars(rating) {
    let html = '';
    for (let i = 1; i <= 5; i++) {
        html += `<i class="fas fa-star ${i <= Math.round(rating) ? 'active' : ''}"></i>`;
    }
    return html;
}

// Formater le prix
function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'XOF',
        minimumFractionDigits: 0
    }).format(price);
}

// Mettre en évidence un prestataire spécifique
function highlightPrestataire(prestataireId) {
    // Attendre que les marqueurs soient chargés
    setTimeout(function() {
        // Trouver le marqueur correspondant
        markers.forEach(marker => {
            if (marker.options.prestataireId == prestataireId) {
                // Centrer la carte sur ce marqueur avec un zoom élevé
                const lat = marker.getLatLng().lat;
                const lng = marker.getLatLng().lng;
                map.setView([lat, lng], 16, {
                    animate: true,
                    duration: 1.0
                });
                
                // Ouvrir le popup après l'animation
                setTimeout(function() {
                    marker.openPopup();
                    
                    // Ajouter une animation au marqueur
                    const iconElement = marker._icon;
                    if (iconElement) {
                        iconElement.style.animation = 'bounce 0.6s ease 3';
                        iconElement.style.zIndex = '1000';
                    }
                }, 600);
                
                // Mettre en évidence dans la liste
                const listItem = document.querySelector(`.prestataire-item[data-id="${prestataireId}"]`);
                if (listItem) {
                    // Scroll vers l'élément
                    listItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    
                    // Mettre en évidence visuellement
                    listItem.style.background = 'linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%)';
                    listItem.style.borderColor = 'var(--primary-color)';
                    listItem.style.borderWidth = '3px';
                    listItem.style.boxShadow = '0 8px 30px rgba(37, 99, 235, 0.4)';
                    listItem.style.transform = 'scale(1.02)';
                    
                    // Animation de pulse
                    listItem.style.transition = 'all 0.3s ease';
                }
            }
        });
    }, 500);
}

// Animation bounce pour les marqueurs
const style = document.createElement('style');
style.textContent = `
    @keyframes bounce {
        0%, 100% { 
            transform: translateY(0) rotate(-45deg); 
        }
        50% { 
            transform: translateY(-20px) rotate(-45deg); 
        }
    }
`;
document.head.appendChild(style);

// Initialiser la carte au chargement
document.addEventListener('DOMContentLoaded', initMap);
</script>

<?php include 'includes/footer.php'; ?>

