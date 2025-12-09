# 💳 Système de Paiement NDAAMARÉ - Sénégal

## 📋 Méthodes de Paiement Disponibles

Le système de paiement NDAAMARÉ supporte les méthodes de paiement les plus populaires au Sénégal :

### 1. **Orange Money** 🟠
- Paiement via le service Orange Money
- Code USSD : `#144#4*1*NUMERO*MONTANT#`
- Très populaire au Sénégal

### 2. **Free Money** (Tigo Cash) 🟢
- Paiement via Free Money
- Code USSD : `*144#`
- Alternative populaire à Orange Money

### 3. **Wave** 🌊
- Paiement via l'application Wave
- Application mobile très utilisée au Sénégal
- Transfert d'argent rapide et sécurisé

### 4. **Carte Bancaire** 💳
- Paiement par carte bancaire
- Support des cartes locales sénégalaises
- Paiement sécurisé

### 5. **Espèces** 💵
- Paiement en espèces directement au prestataire
- Paiement lors de la réalisation du service
- Confirmation par le prestataire

## 🚀 Installation

### Étape 1 : Mettre à jour la base de données

Exécutez le script SQL pour mettre à jour la table `paiements` :

```bash
# Option 1 : Via phpMyAdmin
# Importez le fichier database/update_paiements_senegal.sql

# Option 2 : Via ligne de commande
php update_paiements_database.php
```

### Étape 2 : Vérifier les fichiers

Assurez-vous que les fichiers suivants sont présents :
- `client/paiement.php` - Page de sélection du mode de paiement
- `client/confirmer-paiement.php` - Traitement du paiement
- `client/instructions-paiement.php` - Instructions de paiement
- `client/valider-paiement.php` - Validation du paiement

## 📱 Flux de Paiement

1. **Création de la demande** → Le client crée une demande de service
2. **Sélection du paiement** → Redirection automatique vers la page de paiement
3. **Choix de la méthode** → Le client choisit sa méthode de paiement préférée
4. **Instructions** → Affichage des instructions spécifiques à la méthode
5. **Confirmation** → Le client confirme avoir effectué le paiement
6. **Validation** → Le paiement est enregistré (pour espèces, confirmation par le prestataire)

## 🎨 Interface Utilisateur

### Page de Sélection du Paiement
- Cartes visuelles pour chaque méthode de paiement
- Design moderne et responsive
- Couleurs distinctes pour chaque méthode
- Informations supplémentaires selon la méthode choisie

### Page d'Instructions
- Instructions étape par étape
- Référence de transaction unique
- Résumé de la demande
- Bouton de confirmation

## 🔧 Personnalisation

### Ajouter une nouvelle méthode de paiement

1. Modifier `database/update_paiements_senegal.sql` :
```sql
ALTER TABLE paiements 
MODIFY COLUMN methode_paiement ENUM(
    'espece', 
    'orange_money', 
    'free_money', 
    'wave', 
    'carte_bancaire',
    'votre_nouvelle_methode'  -- Ajoutez ici
) DEFAULT 'espece';
```

2. Ajouter dans `client/paiement.php` :
```php
'votre_nouvelle_methode' => [
    'nom' => 'Nom de la méthode',
    'icone' => 'fas fa-icon',
    'couleur' => '#couleur',
    'description' => 'Description',
    'instructions' => 'Instructions'
]
```

3. Ajouter dans `client/instructions-paiement.php` :
```php
'votre_nouvelle_methode' => [
    'titre' => 'Titre',
    'etapes' => ['Étape 1', 'Étape 2', ...],
    'numero' => 'Numéro',
    'couleur' => '#couleur'
]
```

## 🔐 Sécurité

- Validation des données côté serveur
- Référence de transaction unique
- Vérification de l'appartenance du paiement au client
- Protection contre les paiements multiples

## 📊 Statuts de Paiement

- **en_attente** : Paiement en attente de confirmation
- **paye** : Paiement confirmé
- **rembourse** : Paiement remboursé
- **annule** : Paiement annulé

## 🔄 Intégration API (Futur)

Pour une intégration complète avec les services de paiement, vous devrez :

1. **Orange Money API** : Intégrer l'API Orange Money pour vérification automatique
2. **Free Money API** : Intégrer l'API Free Money
3. **Wave API** : Intégrer l'API Wave
4. **Passerelle de paiement** : Intégrer une passerelle pour les cartes bancaires

## 📝 Notes

- Les paiements en espèces nécessitent une confirmation manuelle par le prestataire
- Pour les autres méthodes, une vérification automatique peut être ajoutée via les APIs
- Chaque paiement génère une référence unique (format: NDA000001timestamp)

## 🆘 Support

Pour toute question ou problème, contactez le support technique.

---

**Réalisé par S2NTech** 🚀

