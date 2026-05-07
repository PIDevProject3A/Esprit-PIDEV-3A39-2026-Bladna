# Résumé Présentation - Projet Events & Registrations

## 🎯 Vue d'ensemble

**Projet** : Système de gestion d'événements avec inscriptions, anti-fraude IA, gestion photos Cloudinary, et envoi d’emails via Azure Communication Services

---

## 1️⃣ SYSTÈME ANTI-FRAUDE (Machine Learning)

### 📍 Où ?
- **Service** : `src/Service/FraudDetectionService.php`
- **Commande** : `src/Command/FraudModelTrainCommand.php`

### 🔧 Technologies
- **Rubix ML** (Isolation Forest) - Détection anomalies
- **Règles métier** - Fallback si peu de données

### 📊 Comment ça marche ?
```
Inscription → Calcul 7 features → Vérification règles
→ Si ≥20 données → Prédiction ML → Score anomalie
→ Si suspect → Blocage utilisateur
```

### ⚠️ Règles détectées
1. **5+ inscriptions/heure** → Blocage automatique
2. **2 événements même date** → Blocage automatique
3. **Montant suspect** → Alerte (pas de blocage)

---

## 2️⃣ BLOCAGE UTILISATEUR

### 📍 Où ?
- **Entité** : `src/Entity/User.php` (+ `registrationBlocked`)
- **Migration** : `migrations/Version20260209180000.php`
- **Entité alerte** : `src/Entity/FraudAlert.php`

### 🔧 Technologies
- **Doctrine ORM** - Migration BDD
- **Symfony Security** - Vérification état utilisateur

### 📊 Comment ça marche ?
```
Détection fraude → Création FraudAlert → user.registrationBlocked = true
→ Tentative inscription → Vérification → Redirection si bloqué
```

---

## 3️⃣ NOTIFICATIONS ADMIN

### 📍 Où ?
- **Contrôleur** : `src/Controller/Admin/BlockedRegistrationsController.php`
- **Template** : `templates/admin/blocked_registrations/index.html.twig`
- **Dashboard** : `templates/Authentification/admin/dashboard.html.twig`

### 🔧 Technologies
- **Symfony Forms** - CSRF protection
- **Doctrine Query Builder** - Requêtes optimisées

### 📊 Comment ça marche ?
```
Admin dashboard → Badge "X blocked" → Liste utilisateurs bloqués
→ Bouton "Unblock" → Déblocage → Utilisateur peut s'inscrire
```

---

## 4️⃣ PHOTOS CLOUDINARY

### 📍 Où ?
- **Service** : `src/Service/CloudinaryService.php`
- **Contrôleur** : `src/Controller/Events/EventController.php`
- **Template** : `templates/event/photos.html.twig`

### 🔧 Technologies
- **Cloudinary PHP SDK** - API upload images
- **JSON Storage** - Stockage URLs dans BDD
- **Symfony Forms** - Upload fichiers multiples

### 📊 Comment ça marche ?
```
Event Manager → Edit event → Upload images → Cloudinary API
→ Retour URLs sécurisées → Stockage JSON → Affichage galerie
→ Bouton Delete → Suppression URL
```

### 🔑 Configuration
- Stockée dans `.env` / `.env.local` :
  - `CLOUDINARY_CLOUD_NAME`
  - `CLOUDINARY_API_KEY`
  - `CLOUDINARY_API_SECRET`

---

## 5️⃣ AZURE EMAIL (Azure Communication Services)

### 📍 Où ?
- **Service** : `src/Service/AzureEmailService.php`
- **Forgot Password** : `src/Controller/Authentification/ForgotPasswordController.php`
- **Commandes** :
  - `src/Command/TestAzureEmailCommand.php` → `app:test-azure-email`
  - `src/Command/EventReminderCommand.php` → `app:event-reminder`
- **Config** : `config/services.yaml` + variables `.env`

### 🔧 Technologies
- **Azure Communication Services (Email)** : API REST `/emails:send`
- **Symfony HttpClient** : appel API
- **HMAC-SHA256** : signature d’authentification

### 📊 Comment ça marche ?
```
Forgot password → génération token + resetUrl → AzureEmailService → POST Azure /emails:send
Rappel J-1 → commande console → boucle sur inscriptions → AzureEmailService → emails envoyés
```

### 🧪 Démo (commandes)
```bash
php bin/console app:test-azure-email your_email@example.com
php bin/console app:event-reminder --date=2026-02-22
```

---

## 6️⃣ DASHBOARD ÉVÉNEMENTS

### 📍 Où ?
- **Contrôleur** : `src/Controller/Events/EventController.php` (méthode `index()`)
- **Template** : `templates/event/index.html.twig`

### 🔧 Technologies
- **Chart.js** - Graphiques JavaScript
- **Doctrine Repository** - Calcul statistiques

### 📊 Comment ça marche ?
```
Event Manager → Clic "Dashboard" → Calcul stats quotidiennes
→ Graphique : évolution places réservées vs capacité max
→ Stats : INSCRITS, PLACES TOTALES, TYPE, GROWTH
```

---

## 📋 FICHIERS CRÉÉS

### Services
- ✅ `src/Service/FraudDetectionService.php`
- ✅ `src/Service/CloudinaryService.php`
- ✅ `src/Service/AzureEmailService.php`

### Entités
- ✅ `src/Entity/FraudAlert.php`

### Contrôleurs
- ✅ `src/Controller/Admin/BlockedRegistrationsController.php`

### Commandes
- ✅ `src/Command/FraudModelTrainCommand.php`
- ✅ `src/Command/TestAzureEmailCommand.php`
- ✅ `src/Command/EventReminderCommand.php`

### Templates
- ✅ `templates/admin/blocked_registrations/index.html.twig`
- ✅ `templates/event/photos.html.twig`

### Migrations
- ✅ `migrations/Version20260209180000.php`

### Repositories
- ✅ `src/Repository/FraudAlertRepository.php`

---

## 📋 FICHIERS MODIFIÉS

### Entités
- ✏️ `src/Entity/User.php` (+ `registrationBlocked`)
- ✏️ `src/Entity/Event.php` (+ `getPhotosArray()`, `setPhotosFromArray()`)

### Contrôleurs
- ✏️ `src/Controller/Events/EventController.php` (+ photos, removePhoto, uploadEventPhotos)
- ✏️ `src/Controller/Events/RegistrationController.php` (+ vérification fraude)
- ✏️ `src/Controller/Authentification/AdminSecurityController.php` (+ compteur blocages)
- ✏️ `src/Controller/Authentification/ForgotPasswordController.php` (+ reset password + envoi Azure)

### Repositories
- ✏️ `src/Repository/RegistrationRepository.php` (+ stats utilisateur, détection même date)

### Forms
- ✏️ `src/Form/Event/EventType.php` (+ champ photoFiles)

### Templates
- ✏️ `templates/event/index.html.twig` (+ dashboard, bouton Photos)
- ✏️ `templates/event/_form.html.twig` (+ upload photos)
- ✏️ `templates/event/show.html.twig` (+ affichage photos)
- ✏️ `templates/Authentification/admin/dashboard.html.twig` (+ carte blocages)

### Config
- ✏️ `config/services.yaml` (+ config CloudinaryService, FraudDetectionService, AzureEmailService)
- ✏️ `.env` (+ variables Cloudinary + Azure Communication Services)

---

## 🎨 DIAGRAMME DE FLUX

### Inscription avec Anti-Fraude
```
User → Nouvelle inscription
  ↓
Vérification isRegistrationBlocked() ?
  ↓ NON
Calcul features (montant, stats utilisateur, etc.)
  ↓
Vérification règles métier :
  - 5+ inscriptions/heure ? → BLOCAGE
  - 2 événements même date ? → BLOCAGE
  ↓
Si ≥20 inscriptions en BDD :
  → Prédiction ML (Isolation Forest)
  → Score anomalie > seuil ? → Alerte
  ↓
Si suspect → Création FraudAlert + Blocage utilisateur
  ↓
Sinon → Inscription validée
```

### Gestion Photos
```
Event Manager → Edit event
  ↓
Sélection fichiers images
  ↓
Upload CloudinaryService
  ↓
Cloudinary API → Retour URLs sécurisées
  ↓
Stockage JSON dans Event.photos
  ↓
Affichage galerie (tous utilisateurs)
  ↓
Bouton Delete (Event Manager uniquement)
  ↓
Suppression URL du tableau → Sauvegarde
```

---

## 🔐 SÉCURITÉ

1. **CSRF Protection** : Tous les formulaires POST
2. **Role-based Access** : `ROLE_ADMIN_EVENT_MANAGER` vs `ROLE_USER`
3. **Validation** : Symfony Validator sur tous les formulaires
4. **Tokens** : Uniques par action (`unblock_{alertId}`, `delete_event_{id}`)

---

## 📊 STATISTIQUES

- **Services créés** : 2 (FraudDetectionService, CloudinaryService)
- **Entités créées** : 1 (FraudAlert)
- **Contrôleurs créés** : 1 (BlockedRegistrationsController)
- **Templates créés** : 2 (blocked_registrations/index, event/photos)
- **Migrations** : 1 (Version20260209180000)
- **Lignes de code ajoutées** : ~800+

---

## 🎓 POINTS CLÉS POUR LA PRÉSENTATION

### 1. Machine Learning
- **Algorithme** : Isolation Forest (non supervisé)
- **Features** : 7 dimensions (montant, stats utilisateur, etc.)
- **Seuil** : Score anomalie > 0.5
- **Fallback** : Règles métier si < 20 données

### 2. Architecture
- **Services** : Logique métier séparée
- **Repository Pattern** : Accès données centralisé
- **Migrations** : Versioning schéma BDD

### 3. APIs Externes
- **Cloudinary** : Hébergement images (évite stockage local)
- **Stripe** : Paiements (déjà présent)

### 4. UX/UI
- **Dashboard interactif** : Graphiques Chart.js
- **Notifications** : Badges compteurs admin
- **Galerie photos** : Grille responsive

---

## 💡 QUESTIONS POSSIBLES DU PROF

### Q: Pourquoi Isolation Forest ?
**R:** Algorithme non supervisé, efficace pour détecter anomalies sans données labellées. Rapide et adapté aux petits datasets.

### Q: Pourquoi Cloudinary au lieu de stockage local ?
**R:** 
- Pas de gestion serveur (CDN automatique)
- Optimisation images automatique
- URLs sécurisées HTTPS
- Scalabilité

### Q: Comment fonctionne le blocage utilisateur ?
**R:** 
- Flag booléen `registrationBlocked` dans User
- Vérification au début de chaque tentative d'inscription
- Admin peut débloquer via interface dédiée
- Historique conservé dans `FraudAlert`

### Q: Pourquoi JSON pour stocker les photos ?
**R:** 
- Flexible (nombre variable de photos)
- Pas besoin de table séparée
- Simple à encoder/décoder
- Colonne TEXT suffit

### Q: Comment tester le système anti-fraude ?
**R:** 
- Créer 5+ inscriptions rapidement → Blocage automatique
- S'inscrire à 2 événements même date → Blocage
- Commande `php bin/console app:fraud:train` pour entraîner le modèle

---

## 🚀 DÉMONSTRATION

### Scénario 1 : Détection fraude
1. Se connecter en tant qu'utilisateur
2. S'inscrire à 5 événements rapidement (< 1h)
3. Tentative 6ème inscription → Message "Too many registrations"
4. Compte bloqué automatiquement

### Scénario 2 : Déblocage admin
1. Se connecter en tant qu'admin
2. Dashboard → Badge "X blocked"
3. Clic → Liste utilisateurs bloqués
4. Bouton "Unblock" → Utilisateur débloqué

### Scénario 3 : Upload photos
1. Event Manager → Edit event
2. Section "Photos" → Sélection fichiers
3. Upload → Photos affichées dans galerie
4. Bouton "Delete" → Suppression photo

---

## 📝 COMMANDES UTILES

```bash
# Entraîner modèle ML
php bin/console app:fraud:train

# Exécuter migration
php bin/console doctrine:migrations:migrate

# Vider cache
php bin/console cache:clear

# Voir routes
php bin/console debug:router | grep event
php bin/console debug:router | grep admin
```

---

**Bon courage pour la présentation ! 🎉**
