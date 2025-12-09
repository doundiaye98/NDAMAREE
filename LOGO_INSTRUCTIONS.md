# 📸 Instructions pour ajouter le logo NDAAMARÉ

## 📁 Emplacements supportés

Le système cherche automatiquement le logo dans les emplacements suivants (par ordre de priorité) :

1. **`assets/images/logo.png`** (recommandé) ⭐
2. **`assets/images/logo.jpg`**
3. **`assets/images/logo.svg`**
4. **Racine du projet** (`/logo.png`, `/logo.jpg`, etc.)
5. **Dossier uploads** (`/uploads/logo.png`)

## 📝 Formats supportés

- ✅ **PNG** (recommandé pour la transparence)
- ✅ **JPG/JPEG**
- ✅ **SVG** (vectoriel, excellent pour tous les écrans)

## 🔤 Noms de fichiers acceptés

Le système reconnaît ces noms (insensible à la casse) :
- `logo.png`
- `Logo.png`
- `LOGO.png`
- `logo.jpg`
- `ndaamaree.png`
- etc.

## 📐 Dimensions recommandées

- **Hauteur** : 40-50px (sera redimensionné automatiquement)
- **Largeur** : Proportionnelle, max 180px
- **Format** : PNG avec transparence (recommandé)
- **Résolution** : 2x pour les écrans Retina (ex: 100px de hauteur pour un affichage de 50px)

## 🚀 Comment ajouter votre logo

### Option 1 : Via le dossier assets/images (Recommandé)

1. Créez le dossier `assets/images/` s'il n'existe pas
2. Placez votre logo dans ce dossier avec le nom `logo.png` (ou `logo.jpg`)
3. Le logo apparaîtra automatiquement !

### Option 2 : À la racine du projet

1. Placez votre logo directement à la racine du projet
2. Nommez-le `logo.png` (ou `logo.jpg`)
3. Le système le détectera automatiquement

## ✨ Fonctionnalités

- ✅ Détection automatique du logo
- ✅ Fallback sur l'icône si le logo n'est pas trouvé
- ✅ Responsive (s'adapte aux petits écrans)
- ✅ Effet hover avec animation
- ✅ Ombre portée moderne
- ✅ Support de plusieurs formats

## 🎨 Styles appliqués

Le logo bénéficie automatiquement de :
- Taille adaptative (45px sur desktop, 38px sur tablette, 32px sur mobile)
- Animation au survol (scale 1.08)
- Ombre portée avec effet glow
- Border radius pour un look moderne

## 🔍 Vérification

Pour vérifier que votre logo est bien détecté :

1. Ouvrez votre site dans le navigateur
2. Regardez la barre de navigation en haut
3. Si vous voyez votre logo → ✅ C'est bon !
4. Si vous voyez l'icône de poignée de main → Le logo n'a pas été trouvé

## 📍 Emplacement actuel du code

Le logo est géré dans : `includes/header.php` (lignes 21-44)

---

**Note** : Après avoir ajouté votre logo, rafraîchissez la page (Ctrl+F5) pour voir les changements.

