# 📱 Configuration des Réseaux Sociaux

## ✅ Fonctionnalités implémentées

Les liens vers Facebook, Instagram et WhatsApp sont maintenant **fonctionnels** et configurés dans le système.

## 🔧 Configuration

### 1. Modifier les URLs dans `config/config.php`

Ouvrez le fichier `config/config.php` et modifiez les constantes suivantes :

```php
// Configuration des réseaux sociaux
define('FACEBOOK_URL', 'https://www.facebook.com/votre-page'); // Votre page Facebook
define('INSTAGRAM_URL', 'https://www.instagram.com/votre-compte'); // Votre compte Instagram
define('WHATSAPP_NUMBER', '221771234567'); // Votre numéro WhatsApp (sans le +)
define('WHATSAPP_MESSAGE', 'Bonjour, je souhaite en savoir plus sur NDAAMARÉ'); // Message par défaut
```

### 2. Format du numéro WhatsApp

Le numéro WhatsApp doit être au format international **sans le +** :
- ✅ Correct : `221771234567`
- ❌ Incorrect : `+221771234567` ou `221 77 123 45 67`

### 3. Exemple de configuration

```php
define('FACEBOOK_URL', 'https://www.facebook.com/ndaamaree.senegal');
define('INSTAGRAM_URL', 'https://www.instagram.com/ndaamaree_senegal');
define('WHATSAPP_NUMBER', '221771234567');
define('WHATSAPP_MESSAGE', 'Bonjour, je souhaite en savoir plus sur NDAAMARÉ');
```

## 📍 Emplacements des liens

Les liens sociaux apparaissent dans :

1. **Footer** (bas de page) :
   - Icônes cliquables pour Facebook, Instagram et WhatsApp
   - Section "Contact" avec lien WhatsApp

2. **Page d'accueil** :
   - Section "Support WhatsApp" dans les fonctionnalités

## 🎨 Styles appliqués

- **Taille** : 45px × 45px
- **Effet hover** : Animation avec couleur spécifique à chaque réseau
- **Couleurs** :
  - Facebook : Bleu (#1877F2)
  - Instagram : Dégradé rose/violet
  - WhatsApp : Vert (#25D366)

## 🔗 Fonctionnement

### Facebook & Instagram
- Ouvrent la page/compte dans un nouvel onglet
- Utilisent `target="_blank"` pour une nouvelle fenêtre
- Sécurisés avec `rel="noopener noreferrer"`

### WhatsApp
- Génère un lien `wa.me` avec message pré-rempli
- Fonctionne sur mobile (ouvre l'app) et desktop (ouvre WhatsApp Web)
- Message personnalisable via `WHATSAPP_MESSAGE`

## 📱 Test

Pour tester les liens :

1. **Facebook** : Cliquez sur l'icône Facebook → doit ouvrir votre page
2. **Instagram** : Cliquez sur l'icône Instagram → doit ouvrir votre compte
3. **WhatsApp** : Cliquez sur l'icône WhatsApp → doit ouvrir WhatsApp avec le message pré-rempli

## ⚠️ Notes importantes

- Les URLs par défaut pointent vers des pages d'exemple
- **Vous devez modifier** les URLs dans `config/config.php` avec vos vraies pages/comptes
- Le numéro WhatsApp doit être valide et actif
- Les liens fonctionnent sur mobile et desktop

## 🚀 Prochaines étapes

1. Créez vos pages Facebook et Instagram
2. Configurez les URLs dans `config/config.php`
3. Testez chaque lien pour vérifier qu'ils fonctionnent
4. Personnalisez le message WhatsApp si nécessaire

---

**Note** : Après modification de `config/config.php`, rafraîchissez votre navigateur (Ctrl+F5) pour voir les changements.

