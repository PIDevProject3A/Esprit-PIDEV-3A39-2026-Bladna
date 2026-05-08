# Documentation du Projet - Events & Registrations

## Table des matières
1. [Système Anti-Fraude](#système-anti-fraude)
2. [Blocage Utilisateur](#blocage-utilisateur)
3. [Notifications Admin](#notifications-admin)
4. [Intégration Cloudinary (Photos)](#intégration-cloudinary-photos)
5. [Dashboard Événements](#dashboard-événements)
6. [Azure Email Service (Azure Communication Services)](#azure-email-service-azure-communication-services)

---

## 1. Système Anti-Fraude

### 📍 Localisation
- **Service principal** : `src/Service/FraudDetectionService.php`
- **Commande d'entraînement** : `src/Command/FraudModelTrainCommand.php`
- **Contrôleur** : `src/Controller/Events/RegistrationController.php`

### 📁 Fichiers modifiés/créés

#### Créés :
1. **`src/Service/FraudDetectionService.php`** (215 lignes)
   - Service principal de détection de fraude
   - Utilise l'algorithme **Isolation Forest** (Rubix ML)
   - Implémente des règles métier en fallback

2. **`src/Command/FraudModelTrainCommand.php`** (38 lignes)
   - Commande Symfony pour entraîner le modèle ML
   - Exécution : `php bin/console app:fraud:train`

#### Modifiés :
1. **`src/Controller/Events/RegistrationController.php`**
   - Ajout de la vérification anti-fraude avant chaque inscription
   - Gestion des cas suspects avec blocage utilisateur

2. **`src/Repository/RegistrationRepository.php`**
   - Ajout de méthodes pour calculer les statistiques utilisateur
   - `getUserRegistrationStats()` : nombre d'inscriptions et montant moyen
   - `countUserRegistrationsInLastHour()` : comptage des inscriptions récentes
   - `userHasRegistrationOnSameEventDate()` : détection double inscription même jour

3. **`config/services.yaml`**
   - Configuration du service `FraudDetectionService` avec `projectDir`

### 🔧 Technologies utilisées

1. **Rubix ML** (Machine Learning)
   - Package : `rubix/ml` (composer)
   - Algorithme : **Isolation Forest** pour détecter les anomalies
   - Modèle sauvegardé : `var/fraud_model.rbx`

2. **Règles métier** (fallback si peu de données)
   - Détection : 5+ inscriptions/heure → blocage
   - Détection : 2 événements même date → blocage
   - Montants suspects : montant > 5x la moyenne utilisateur

### 📊 Fonctionnement

1. **Features calculées** (7 dimensions) :
   - Montant de l'inscription
   - Nombre total d'inscriptions utilisateur
   - Inscriptions dans la dernière heure
   - Moyenne montants utilisateur
   - Ratio montant vs moyenne utilisateur
   - Ratio montant vs moyenne événement
   - Nouvel utilisateur (booléen)

2. **Processus** :
   ```
   Nouvelle inscription → Calcul features → Vérification règles métier
   → Si assez de données (≥20) → Prédiction ML → Score anomalie
   → Si score > seuil OU règles déclenchées → Blocage utilisateur
   ```

---

## 2. Blocage Utilisateur

### 📍 Localisation
- **Entité** : `src/Entity/User.php`
- **Entité alerte** : `src/Entity/FraudAlert.php`
- **Migration** : `migrations/Version20260209180000.php`

### 📁 Fichiers modifiés/créés

#### Créés :
1. **`src/Entity/FraudAlert.php`**
   - Entité pour enregistrer les alertes de fraude
   - Champs : `user`, `reason`, `blockedAt`, `resolvedAt`
   - Table BDD : `fraud_alerts`

2. **`migrations/Version20260209180000.php`**
   - Migration Doctrine pour :
     - Ajouter colonne `registration_blocked` à `users`
     - Créer table `fraud_alerts`

#### Modifiés :
1. **`src/Entity/User.php`**
   - Ajout propriété `registrationBlocked` (booléen)
   - Méthodes : `isRegistrationBlocked()`, `setRegistrationBlocked()`

2. **`src/Controller/Events/RegistrationController.php`**
   - Vérification `isRegistrationBlocked()` au début de `new()`
   - Création `FraudAlert` quand `block_user = true`
   - Blocage automatique : `user->setRegistrationBlocked(true)`

### 🔧 Technologies utilisées

1. **Doctrine ORM**
   - Migration pour modifier le schéma BDD
   - Relations : `FraudAlert` → `User` (ManyToOne)

2. **Symfony Security**
   - Vérification de rôle et état utilisateur

### 📊 Fonctionnement

```
Détection fraude → Création FraudAlert → Blocage utilisateur
→ Tentative inscription → Vérification isRegistrationBlocked()
→ Si bloqué → Redirection avec message → Admin peut débloquer
```

---

## 3. Notifications Admin

### 📍 Localisation
- **Contrôleur admin** : `src/Controller/Admin/BlockedRegistrationsController.php`
- **Repository** : `src/Repository/FraudAlertRepository.php`
- **Dashboard** : `templates/Authentification/admin/dashboard.html.twig`

### 📁 Fichiers modifiés/créés

#### Créés :
1. **`src/Controller/Admin/BlockedRegistrationsController.php`**
   - Route : `/admin/blocked-registrations`
   - Actions :
     - `index()` : Liste des utilisateurs bloqués
     - `unblock()` : Déblocage utilisateur (POST avec CSRF)

2. **`src/Repository/FraudAlertRepository.php`**
   - Méthodes :
     - `findUnresolved()` : Alertes non résolues
     - `countUnresolved()` : Nombre d'alertes actives

3. **`templates/admin/blocked_registrations/index.html.twig`**
   - Page d'affichage des utilisateurs bloqués
   - Tableau : nom, email, raison, date de blocage
   - Bouton "Unblock" par ligne

#### Modifiés :
1. **`src/Controller/Authentification/AdminSecurityController.php`**
   - Injection `FraudAlertRepository`
   - Passage `blockedRegistrationsCount` au template dashboard

2. **`templates/Authentification/admin/dashboard.html.twig`**
   - Ajout carte "Blocked Registrations" avec badge compteur
   - Lien vers `/admin/blocked-registrations`

3. **`templates/event/index.html.twig`**
   - Bouton "Blocked Registrations" pour Event Managers

### 🔧 Technologies utilisées

1. **Symfony Forms & CSRF**
   - Protection CSRF pour l'action de déblocage
   - Token : `unblock_{alertId}`

2. **Doctrine Query Builder**
   - Requêtes optimisées avec jointures
   - Filtrage : `resolvedAt IS NULL`

### 📊 Fonctionnement

```
Admin dashboard → Badge "X blocked" → Clic → Liste blocked users
→ Bouton "Unblock" → CSRF check → setRegistrationBlocked(false)
→ setResolvedAt(now) → Redirection → Utilisateur peut s'inscrire
```

---

## 4. Intégration Cloudinary (Photos)

### 📍 Localisation
- **Service** : `src/Service/CloudinaryService.php`
- **Contrôleur** : `src/Controller/Events/EventController.php`
- **Template photos** : `templates/event/photos.html.twig`

### 📁 Fichiers modifiés/créés

#### Créés :
1. **`src/Service/CloudinaryService.php`**
   - Service d'upload vers Cloudinary
   - Méthode `upload(UploadedFile $file, string $folder)` : retourne URL sécurisée

2. **`templates/event/photos.html.twig`**
   - Page galerie photos (visualisation uniquement)
   - Grille responsive avec images cliquables
   - Bouton "Delete" pour Event Managers

#### Modifiés :
1. **`src/Entity/Event.php`**
   - Propriété `photos` (TEXT) : stockage JSON des URLs
   - Méthodes :
     - `getPhotosArray()` : décode JSON → tableau URLs
     - `setPhotosFromArray(array $urls)` : encode tableau → JSON

2. **`src/Form/Event/EventType.php`**
   - Ajout champ `photoFiles` (FileType, multiple, non mappé)
   - Accepte uniquement images (`accept="image/*"`)

3. **`src/Controller/Events/EventController.php`**
   - Injection `CloudinaryService` dans `new()` et `edit()`
   - Méthode privée `uploadEventPhotos()` : upload fichiers → URLs
   - Route `photos()` : affichage galerie
   - Route `removePhoto()` : suppression photo (POST, CSRF)

4. **`templates/event/_form.html.twig`**
   - Ajout `enctype="multipart/form-data"` pour upload fichiers
   - Section photos avec aperçu des photos existantes

5. **`templates/event/show.html.twig`**
   - Affichage photos en haut de page (tous utilisateurs)

6. **`templates/event/index.html.twig`**
   - Bouton "Photos" pour Event Managers (galerie)

7. **`config/services.yaml`**
   - Configuration `CloudinaryService` avec variables d'environnement

8. **`.env`**
   - Variables Cloudinary :
     - `CLOUDINARY_CLOUD_NAME=dr1k5lxr1`
     - `CLOUDINARY_API_KEY=498627695484462`
     - `CLOUDINARY_API_SECRET=0bLprOWB4rcwxPZqTg8J6jDjT6I`

### 🔧 Technologies utilisées

1. **Cloudinary PHP SDK**
   - Package : `cloudinary/cloudinary_php` (composer)
   - API : Upload API pour upload images
   - Configuration via variables d'environnement

2. **Symfony Forms**
   - `FileType` pour upload fichiers multiples
   - Validation : fichiers valides uniquement

3. **JSON Storage**
   - Stockage tableau URLs en JSON dans colonne TEXT
   - Encodage/décodage automatique via méthodes Entity

### 📊 Fonctionnement

```
Event Manager → Edit event → Sélection fichiers images
→ Upload Cloudinary → Retour URLs sécurisées
→ Stockage JSON dans Event.photos
→ Affichage galerie → Bouton Delete → Suppression URL du tableau
```

---

## 5. Dashboard Événements

### 📍 Localisation
- **Contrôleur** : `src/Controller/Events/EventController.php` (méthode `index()`)
- **Template** : `templates/event/index.html.twig`

### 📁 Fichiers modifiés

1. **`src/Controller/Events/EventController.php`**
   - Méthode `index()` : gestion paramètre `?selected=id`
   - Calcul données graphique (labels, données cumulatives)
   - Passage `selected_event`, `selected_chart_labels`, etc.

2. **`templates/event/index.html.twig`**
   - Bloc dashboard conditionnel (Event Managers uniquement)
   - Graphique Chart.js : évolution places réservées vs capacité
   - Boutons actions selon rôle :
     - **Event Manager** : Dashboard, Photos, View, Registrations, Edit, Delete
     - **User** : View uniquement (+ Register/Registered selon état)

### 🔧 Technologies utilisées

1. **Chart.js**
   - Bibliothèque JavaScript pour graphiques
   - CDN : `cdn.jsdelivr.net/npm/chart.js`
   - Type : Line chart (courbe d'évolution)

2. **Doctrine Repository**
   - `getDailyStatsForEvent()` : statistiques par jour
   - Calcul cumulatif côté PHP

### 📊 Fonctionnement

```
Event Manager → Clic "Dashboard" → ?selected=9
→ Calcul stats quotidiennes → Cumul inscriptions
→ Graphique : courbe places réservées + ligne capacité max
→ Affichage stats : INSCRITS, PLACES TOTALES, TYPE, GROWTH
```

---

## 6. Azure Email Service (Azure Communication Services)

### 📍 Objectif
Envoyer des emails via **Azure Communication Services (Email)** en appelant l’API REST Azure, au lieu d’utiliser `MAILER_DSN` (qui est à `null://null` dans ton projet).

Cas d’usage :
- **Forgot password** : envoi du lien de réinitialisation du mot de passe
- **Rappel événement (J-1)** : email aux utilisateurs inscrits pour les événements qui ont lieu demain
- **Commande de test** : vérifier rapidement que l’API Azure répond correctement

### 📍 Où se trouve le code ?
- **Service** : `src/Service/AzureEmailService.php`
- **Controller** : `src/Controller/Authentification/ForgotPasswordController.php`
- **Commandes** :
  - `src/Command/TestAzureEmailCommand.php` (`app:test-azure-email`)
  - `src/Command/EventReminderCommand.php` (`app:event-reminder`)
- **Injection (DI)** : `config/services.yaml`
- **Variables** : `.env` / `.env.local`

### 🔧 Configuration (variables d’environnement)
Dans `.env` tu as :
- `AZURE_COMMUNICATION_ENDPOINT`
- `AZURE_COMMUNICATION_ACCESS_KEY`
- `AZURE_COMMUNICATION_SENDER`

Et dans `config/services.yaml` :
- on injecte `$azureEndpoint` et `$azureAccessKey` dans `AzureEmailService`
- on injecte `$azureEmailSender` dans le controller et les commandes

### 🧠 Comment ça fonctionne (technique)
Le service `AzureEmailService` utilise **Symfony HttpClient** pour envoyer une requête `POST` à :
- `/emails:send?api-version=2023-03-31`

Étapes importantes dans `AzureEmailService::sendEmail()` :
1. Construire le payload JSON : sender + recipients + subject + html
2. Calculer `x-ms-content-sha256` (SHA256 du body)
3. Générer la signature **HMAC-SHA256** avec la clé Azure
4. Envoyer la requête HTTP avec les headers Azure (`Authorization`, `x-ms-date`, etc.)

### ✅ Où c’est utilisé dans l’application

#### (A) Mot de passe oublié
Fichier : `src/Controller/Authentification/ForgotPasswordController.php`
- Génère un token et une date d’expiration
- Génère une URL absolue `resetUrl`
- Appelle :
  - `AzureEmailService::sendPasswordResetEmail($to, $resetUrl, $senderAddress)`

#### (B) Rappels d’événements (J-1)
Fichier : `src/Command/EventReminderCommand.php`
- Cherche les événements de demain (ou une date donnée avec `--date=YYYY-MM-DD`)
- Pour chaque inscription, envoie :
  - `AzureEmailService::sendEventReminderEmail(...)`

### 🧪 Comment tester (pour la démo)
```bash
php bin/console app:test-azure-email your_email@example.com
php bin/console app:event-reminder --date=2026-02-22
```

### ⚠️ Remarque
Pour la soutenance, insiste sur le fait que :
- tu as isolé l’envoi email dans un **service** réutilisable (bonne architecture)
- tu as une **commande de test** pour diagnostiquer facilement les erreurs (401/404, etc.)

## Résumé des technologies utilisées

### Backend
- **Symfony 7.4** : Framework PHP
- **Doctrine ORM** : Gestion BDD (SQLite)
- **Rubix ML** : Machine Learning (Isolation Forest)
- **Cloudinary PHP SDK** : Upload images
- **Symfony HttpClient** : Appels API (Azure Email)

### Frontend
- **Twig** : Templates
- **Bootstrap 5** : UI (via CDN probablement)
- **Chart.js** : Graphiques
- **Bootstrap Icons** : Icônes

### APIs externes
- **Cloudinary** : Hébergement images
- **Stripe** : Paiements (déjà présent)
- **Azure Communication Services (Email)** : Envoi d’emails (reset password + rappels)

### Sécurité
- **CSRF Protection** : Tokens Symfony
- **Role-based Access Control** : `ROLE_ADMIN_EVENT_MANAGER`, `ROLE_USER`
- **Validation Forms** : Symfony Validator

---

## Commandes utiles

```bash
# Entraîner modèle anti-fraude
php bin/console app:fraud:train

# Exécuter migration (blocage utilisateur)
php bin/console doctrine:migrations:migrate

# Vider cache Symfony
php bin/console cache:clear
```

---

## Structure des fichiers clés

```
Web/
├── src/
│   ├── Service/
│   │   ├── FraudDetectionService.php      # Anti-fraude ML
│   │   └── CloudinaryService.php          # Upload photos
│   ├── Entity/
│   │   ├── User.php                        # + registrationBlocked
│   │   ├── Event.php                       # + getPhotosArray()
│   │   └── FraudAlert.php                 # Alertes fraude
│   ├── Controller/
│   │   ├── Events/
│   │   │   ├── EventController.php        # + photos(), removePhoto()
│   │   │   └── RegistrationController.php # + vérification fraude
│   │   └── Admin/
│   │       └── BlockedRegistrationsController.php # Gestion blocages
│   ├── Repository/
│   │   ├── FraudAlertRepository.php        # Requêtes alertes
│   │   └── RegistrationRepository.php     # + stats utilisateur
│   └── Command/
│       └── FraudModelTrainCommand.php      # Entraînement ML
├── templates/
│   ├── event/
│   │   ├── index.html.twig                 # Liste + dashboard
│   │   ├── photos.html.twig                # Galerie photos
│   │   └── _form.html.twig                 # + upload photos
│   └── admin/
│       └── blocked_registrations/
│           └── index.html.twig             # Liste utilisateurs bloqués
├── migrations/
│   └── Version20260209180000.php          # Migration blocage
└── config/
    └── services.yaml                      # Config services
```

---

## Points importants pour la présentation

1. **Machine Learning** : Utilisation de Rubix ML avec Isolation Forest pour détecter les anomalies dans les inscriptions
2. **Règles métier** : Fallback si peu de données (< 20 inscriptions)
3. **Sécurité** : CSRF, validation, contrôle d'accès par rôle
4. **API externe** : Cloudinary pour hébergement images (évite stockage local)
5. **UX** : Dashboard interactif avec graphiques, notifications admin
6. **Architecture** : Services séparés, Repository pattern, migrations Doctrine
