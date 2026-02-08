# Documentation des modifications – Module Events & Registrations

Ce document décrit en détail **où se trouvent** les modifications et **ce que fait chaque partie du code**, pour la soutenance / validation.

---

## 1. Liste des événements (Events List) – Recherche et filtre

### 1.1 Où se trouve le code

| Rôle | Fichier | Emplacement |
|------|---------|-------------|
| **Requêtes (recherche/filtre)** | `src/Repository/EventRepository.php` | Méthode `searchByLocationAndStatus()` |
| **Contrôleur** | `src/Controller/Events/EventController.php` | Méthode `index()` |
| **Vue (formulaire + tableau)** | `templates/event/index.html.twig` | Tout le contenu de la page |

### 1.2 Explication du code

#### EventRepository.php – Méthode `searchByLocationAndStatus()`

```php
public function searchByLocationAndStatus(?string $location = null, ?string $status = null): array
```

- **Rôle** : Retourner les événements qui correspondent au lieu et/ou au statut choisis.
- **Paramètres** :
  - `$location` : texte saisi (ex. "Sfax"). Si vide, pas de filtre sur le lieu.
  - `$status` : "Planned" ou "Completed". Si vide, pas de filtre sur le statut.
- **Logique** :
  - On crée une requête DQL avec `createQueryBuilder('e')`.
  - Si `$location` n’est pas vide : `e.location LIKE :location` (recherche partielle, ex. "Sfax" trouve "Sfax" ou "Sfax Centre").
  - Si `$status` n’est pas vide : on convertit la chaîne en enum `EventStatus` avec `EventStatus::tryFrom($status)` puis `e.status = :status`.
  - Tri : `orderBy('e.eventDate', 'DESC')`.
- **Retour** : tableau d’objets `Event`.

#### EventController.php – Méthode `index()`

- **Rôle** : Afficher la liste des événements avec recherche et filtre.
- **Étapes** :
  1. Récupération de l’utilisateur connecté et des IDs des événements auxquels il est inscrit (pour afficher "Registered" ou "Register").
  2. Lecture des paramètres GET : `location` et `status` (valeurs du formulaire de recherche).
  3. Appel à `$eventRepository->searchByLocationAndStatus($location, $status)` pour obtenir les événements filtrés.
  4. Passage à la vue : `events`, `filter_location`, `filter_status`, `user_registered_event_ids`.
- **URL** : `/event` avec éventuellement `?location=Sfax&status=Planned`.

#### templates/event/index.html.twig

- **Formulaire GET** (lignes ~20–50) :
  - Champ **Search by location** : `name="location"`, valeur pré-remplie avec `filter_location`.
  - Liste **Filter by status** : options "All statuses", "Planned", "Completed", valeur pré-remplie avec `filter_status`.
  - Bouton "Search" : envoie le formulaire en GET vers `app_event_index`, donc l’URL est mise à jour avec les paramètres.
- **Tableau** : boucle `{% for event in events %}` qui affiche ID, Name, Date, Location, Budget, Status, Actions (View, Edit, Register selon les droits).

---

## 2. Liste des inscriptions (My Registrations) – Recherche et filtre

### 2.1 Où se trouve le code

| Rôle | Fichier | Emplacement |
|------|---------|-------------|
| **Requêtes** | `src/Repository/RegistrationRepository.php` | Méthode `findByUserWithFilters()` |
| **Contrôleur** | `src/Controller/Events/RegistrationController.php` | Méthode `index()` |
| **Vue** | `templates/registration/index.html.twig` | Formulaire + tableau |

### 2.2 Explication du code

#### RegistrationRepository.php – Méthode `findByUserWithFilters()`

```php
public function findByUserWithFilters($user, ?string $eventName = null, ?string $paymentMethod = null): array
```

- **Rôle** : Retourner les inscriptions de l’utilisateur, éventuellement filtrées par nom d’événement et/ou mode de paiement.
- **Paramètres** :
  - `$user` : l’utilisateur connecté.
  - `$eventName` : texte (ex. "Clean"). Si vide, pas de filtre sur le nom.
  - `$paymentMethod` : "Credit Card" ou "Cash". Si vide, pas de filtre.
- **Logique** :
  - `innerJoin('r.event', 'e')` : on joint la table des événements pour filtrer sur le nom.
  - `where('r.user = :user')` : uniquement les inscriptions de cet utilisateur.
  - Si `$eventName` non vide : `e.name LIKE :eventName` (recherche partielle).
  - Si `$paymentMethod` non vide : conversion en enum `PaymentMethod::tryFrom($paymentMethod)` puis `r.paymentMethod = :paymentMethod`.
  - Tri : `orderBy('r.registrationDate', 'DESC')`.

#### RegistrationController.php – Méthode `index()`

- Récupère les paramètres GET `name` et `payment_method`.
- Appelle `findByUserWithFilters($user, $eventName, $paymentMethod)`.
- Passe à la vue : `registrations`, `filter_name`, `filter_payment_method`.

#### templates/registration/index.html.twig

- Formulaire GET avec **Search by event name** (`name="name"`) et **Filter by payment method** (Credit Card, Cash).
- Tableau des inscriptions : Event, Registration Date, Amount, Payment Method, Actions.

---

## 3. Entité Registration – Champs pour le paiement par carte

### 3.1 Fichier

`src/Entity/Registration.php`

### 3.2 Champs ajoutés (lignes ~35–50)

- **cardholderName** (nullable) : nom du titulaire de la carte (optionnel dans l’affichage actuel).
- **billingCountry**, **billingLine1**, **billingLine2**, **billingCity** (nullables) : adresse de facturation (optionnelle).
- **billingPostalCode** (nullable) : code postal – **utilisé** dans le formulaire Credit Card et en base.

Ces champs sont en base dans la table `registrations` (migration `Version20260208170000`). Seul `billingPostalCode` est affiché et enregistré dans le formulaire actuel (card number, expiry, CVC ne sont pas stockés pour la sécurité).

---

## 4. Enum PaymentMethod – Modes de paiement

### 4.1 Fichier

`src/Enum/PaymentMethod.php`

### 4.2 Code

```php
enum PaymentMethod: string
{
    case CREDIT_CARD = 'Credit Card';
    case CASH = 'Cash';
}
```

- **Rôle** : Définir les deux seuls modes de paiement possibles (PayPal a été supprimé).
- En base, la colonne `payment_method` contient la chaîne `"Credit Card"` ou `"Cash"`.
- Les migrations `Version20260208160000` et `Version20260208180000` ont remplacé les anciennes valeurs "Stripe" et "PayPal" par "Credit Card" ou "Cash" pour rester cohérent avec l’enum.

---

## 5. Formulaire d’inscription (RegistrationType) – Champs carte

### 5.1 Fichier

`src/Form/RegistrationType.php`

### 5.2 Champs du formulaire

- **amount** : montant en TND (MoneyType).
- **paymentMethod** : liste déroulante (EnumType) avec Credit Card et Cash.
- **billingPostalCode** : code postal, lié à l’entité (`mapped` par défaut).
- **cardNumber**, **cardExpiry**, **cardCvc** : champs **non mappés** (`'mapped' => false`) : ils sont affichés et envoyés mais **pas enregistrés en base** (sécurité, pas de stockage des données carte sensibles).

Tous les libellés et placeholders sont en anglais (Amount, Payment Method, Postal code, Card number, Expiry date, CVC).

---

## 6. Contrôleur d’inscription – Validation et enregistrement

### 6.1 Fichier

`src/Controller/Events/RegistrationController.php`

### 6.2 Méthode `new()` – Logique principale

1. **Vérifications** : utilisateur connecté, pas déjà inscrit à l’événement.
2. **Création** du formulaire à partir de l’entité `Registration` et de `RegistrationType`.
3. **À la soumission** (`$form->isSubmitted() && $form->isValid()`) :
   - **Si le mode de paiement est Credit Card** :
     - Récupération des valeurs : `cardNumber`, `cardExpiry`, `cardCvc` (depuis le formulaire), `billingPostalCode` (depuis l’entité).
     - Si l’un de ces champs est vide après `trim()`, on affiche un message flash d’erreur ("You must fill in all fields: card number, MM/AA, CVC and postal code.") et on réaffiche le formulaire **sans** enregistrer.
   - **Sinon** (ou si tous les champs carte sont remplis) : on enregistre la registration en base, message de succès, redirection vers la liste des inscriptions.

Cette partie assure la **validation côté serveur** : même si le JavaScript est désactivé, un envoi avec champs carte vides ne crée pas d’inscription.

---

## 7. Vue d’inscription (new.html.twig) – Formulaire carte et validation JS

### 7.1 Fichier

`templates/registration/new.html.twig`

### 7.2 Structure de la page

- **Bloc d’erreur** (lignes ~63–66) : `<div id="card-fields-error">` avec le message "You must fill in all fields...". Par défaut il a la classe `d-none` (caché). Il est affiché par le JavaScript si l’utilisateur envoie le formulaire avec Credit Card et des champs vides.
- **Champs communs** : Amount (TND), Payment Method (liste déroulante).
- **Bloc Credit Card** (lignes ~99–131) : `<div id="credit-card-block" class="d-none">`. Contient :
  - Titre "Checkout".
  - Une ligne de champs : Card number (avec préfixe VISA), MM/AA, CVC, Postal code.
  - Section "We accept" avec les logos des cartes (images dans `public/images/cards/` : visa.png, american-express.png, discover.png, mastercard.png). Si une image ne charge pas, un badge texte s’affiche à la place (`onerror`).
- **Bouton de soumission** : texte dynamique ("Confirm Registration" ou "Payment success" selon le mode de paiement), géré en JavaScript.

### 7.3 Script JavaScript (lignes ~158–198)

- **Au chargement** : on récupère le formulaire, la liste "Payment Method", le bloc `#credit-card-block`, le bouton et le texte du bouton, le div d’erreur.
- **Fonction `toggle()`** :
  - Si "Credit Card" est sélectionné : on affiche le bloc (`d-none` retiré), on met le bouton en vert et le texte "Payment success".
  - Sinon : on cache le bloc, bouton normal avec "Confirm Registration", on cache le message d’erreur.
- **À chaque changement** du select Payment Method, on appelle `toggle()`.
- **À la soumission du formulaire** (`form.addEventListener('submit', ...)`) :
  - Si le mode est "Credit Card", on lit les 4 champs (cardNumber, cardExpiry, cardCvc, billingPostalCode).
  - Si l’un est vide après `trim()` : `ev.preventDefault()` pour bloquer l’envoi, on affiche `#card-fields-error`, on scroll vers le message.
  - Sinon on laisse le formulaire s’envoyer.

C’est la **validation côté client** : l’utilisateur voit tout de suite qu’il doit remplir les champs avant de pouvoir soumettre.

---

## 8. Migrations (base de données)

Toutes dans `migrations/` :

| Fichier | Rôle |
|---------|------|
| `Version20260208120000.php` | Suppression de la colonne `payment_receipt` de la table `registrations`. |
| `Version20260208140000.php` | Ajout des colonnes Stripe (`stripe_session_id`, `payment_status`) – ensuite retirées. |
| `Version20260208150000.php` | Suppression des colonnes Stripe. |
| `Version20260208160000.php` | Remplacement en base de la valeur "Stripe" par "Credit Card" dans `registrations`. |
| `Version20260208170000.php` | Ajout des colonnes pour la carte / facturation : `cardholder_name`, `billing_country`, `billing_line1`, `billing_line2`, `billing_postal_code`, `billing_city`. |
| `Version20260208180000.php` | Remplacement de "PayPal" par "Cash" dans `registrations` et `payment_system`. |

---

## 9. Récapitulatif des fichiers modifiés / utilisés

| Fichier | Rôle dans les modifications |
|---------|------------------------------|
| `src/Repository/EventRepository.php` | Recherche événements par lieu et statut. |
| `src/Repository/RegistrationRepository.php` | Recherche inscriptions par nom d’événement et mode de paiement. |
| `src/Controller/Events/EventController.php` | Liste des événements avec paramètres de recherche/filtre. |
| `src/Controller/Events/RegistrationController.php` | Liste des inscriptions + formulaire d’inscription + validation carte côté serveur. |
| `src/Entity/Registration.php` | Champs billing/cardholder + relation Event/User. |
| `src/Enum/PaymentMethod.php` | Valeurs Credit Card et Cash. |
| `src/Form/RegistrationType.php` | Champs du formulaire (montant, mode de paiement, carte, code postal). |
| `templates/event/index.html.twig` | Page Events List avec recherche par lieu et filtre par statut. |
| `templates/registration/index.html.twig` | Page My Registrations avec recherche par nom et filtre par mode de paiement. |
| `templates/registration/new.html.twig` | Formulaire d’inscription avec bloc Credit Card et validation JavaScript. |
| `public/images/cards/` | Dossier pour les logos des cartes (visa.png, american-express.png, discover.png, mastercard.png). |

---

## 10. Flux utilisateur résumé

1. **Events** : l’utilisateur peut chercher par lieu (ex. Sfax) et filtrer par statut (Planned / Completed). Les paramètres passent en GET, le repository filtre les événements, la vue affiche le tableau.
2. **My Registrations** : même principe avec recherche par nom d’événement et filtre par mode de paiement (Credit Card / Cash).
3. **Inscription à un événement** : formulaire avec montant et mode de paiement. Si "Credit Card" est choisi, un bloc apparaît avec numéro de carte, MM/AA, CVC, code postal. Le bouton devient "Payment success". Si l’utilisateur envoie sans tout remplir, un message s’affiche (JS) ou un flash message (PHP) et l’inscription n’est pas créée. Si tout est valide, l’inscription est enregistrée (sans stocker le numéro de carte ni le CVC).

Tu peux utiliser ce document pour expliquer à l’oral où sont les modifications et à quoi sert chaque partie du code pendant ta validation.
