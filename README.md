# NDAAMARÉ - Plateforme de Services à Domicile

Plateforme web et mobile qui met en relation des clients avec des prestataires de services certifiés au Sénégal.

## 🚀 Fonctionnalités

### Pour les Clients
- Recherche de prestataires par catégorie et localisation
- Filtrage par note, prix et disponibilité
- Création de demandes de service
- Suivi des demandes en temps réel
- Notation et avis sur les prestataires
- Support WhatsApp

### Pour les Prestataires
- Inscription et certification
- Gestion des demandes
- Suivi des revenus
- Abonnement mensuel
- Mise en avant payante
- Statistiques de performance

### Pour les Administrateurs
- Gestion des certifications
- Suivi des demandes
- Gestion des catégories
- Statistiques globales
- Gestion des paiements

## 📋 Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Apache avec mod_rewrite activé
- Extension PDO MySQL activée

## 🛠️ Installation

1. **Cloner ou télécharger le projet**
   ```bash
   cd C:\wamp\www\NDAMAREE
   ```

2. **Créer la base de données**
   - Ouvrir phpMyAdmin
   - Importer le fichier `database/schema.sql`
   - Ou exécuter le script SQL manuellement

3. **Configurer la base de données**
   - Éditer `config/database.php`
   - Modifier les constantes DB_HOST, DB_NAME, DB_USER, DB_PASS si nécessaire

4. **Configurer l'URL du site**
   - Éditer `config/config.php`
   - Modifier la constante SITE_URL selon votre configuration

5. **Créer le dossier uploads**
   ```bash
   mkdir uploads
   chmod 755 uploads
   ```

6. **Accéder à l'application**
   - Ouvrir votre navigateur
   - Aller à `http://localhost/NDAMAREE`

## 🔐 Comptes par défaut

### Administrateur
- Email: `admin@ndaamaree.sn`
- Mot de passe: `admin123`

⚠️ **Important**: Changez le mot de passe après la première connexion !

## 📁 Structure du projet

```
NDAMAREE/
├── admin/              # Interface d'administration
├── api/                # API endpoints
├── assets/             # CSS, JS, images
│   ├── css/
│   └── js/
├── client/             # Interface client
├── config/             # Configuration
├── database/           # Scripts SQL
├── includes/           # Header, footer
├── prestataire/        # Interface prestataire
├── uploads/            # Fichiers uploadés
├── index.php           # Page d'accueil
├── login.php           # Connexion
├── register.php        # Inscription
└── services.php        # Recherche de services
```

## 🎨 Technologies utilisées

- **Backend**: PHP 7.4+
- **Base de données**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Icons**: Font Awesome 6.4
- **Fonts**: Google Fonts (Poppins)

## 💰 Modèle économique

- **Commission**: 10% sur chaque service
- **Abonnement mensuel**: 2000 FCFA pour les prestataires
- **Mise en avant**: Tarif variable selon la catégorie

## 📱 Responsive Design

L'application est entièrement responsive et fonctionne sur :
- Desktop
- Tablette
- Mobile

## 🔒 Sécurité

- Protection contre les injections SQL (PDO Prepared Statements)
- Protection XSS (htmlspecialchars)
- Hachage des mots de passe (password_hash)
- Validation des données
- Protection des fichiers sensibles (.htaccess)

## 📝 Notes importantes

1. Le dossier `uploads/` doit être accessible en écriture
2. Configurez correctement les permissions Apache
3. Activez les erreurs PHP en développement, désactivez-les en production
4. Changez les mots de passe par défaut
5. Configurez un certificat SSL pour la production

## 🌐 Déploiement

### ⚠️ Important : Netlify ne supporte pas PHP

Netlify est une plateforme pour sites statiques (HTML, CSS, JS). **Il ne peut pas exécuter PHP directement**.

### Options de déploiement pour PHP :

#### 1. **Heroku** (Recommandé pour débuter)
- Utilise le buildpack PHP
- Configuration simple
- Plan gratuit disponible
- [Guide de déploiement Heroku](https://devcenter.heroku.com/articles/getting-started-with-php)

#### 2. **Railway**
- Support PHP natif
- Interface moderne
- Configuration simple
- [Site Railway](https://railway.app/)

#### 3. **VPS/Cloud (AWS, DigitalOcean, OVH, etc.)**
- Contrôle total
- Apache/Nginx + PHP + MySQL
- Plus de configuration mais plus de contrôle

#### 4. **Serveur partagé PHP**
- Hébergement PHP classique
- cPanel, Plesk, etc.
- Facile à configurer

### Configuration pour Netlify (Frontend uniquement)

Si vous souhaitez utiliser Netlify uniquement pour le frontend statique :
- Les fichiers `netlify.toml` et `_redirects` sont fournis
- Vous devrez déployer le backend PHP sur un autre service
- Utiliser des API calls vers votre backend PHP

### Variables d'environnement

Pour la production, configurez ces variables :
- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`
- `SITE_URL`

## 🚧 Fonctionnalités à venir

- [ ] Application mobile native
- [ ] Intégration WhatsApp API
- [ ] Paiement en ligne
- [ ] Notifications push
- [ ] Géolocalisation GPS
- [ ] Chat en temps réel
- [ ] Système de parrainage

## 📞 Support

Pour toute question ou problème :
- Email: contact@ndaamaree.sn
- WhatsApp: +221 XX XXX XX XX

## 📄 Licence

Tous droits réservés © 2024 NDAAMARÉ

