# 📊 PHPStan - Guide complet d'analyse statique

## ✅ Travail complété - Atelier 8 heures

### 📋 Résumé des étapes

| # | Étape | Commande | Résultat |
|---|-------|---------|---------|
| **1** | Installation | `composer require --dev phpstan/phpstan` | ✅ v2.1.40 installé |
| **2** | Vérification | `vendor/bin/phpstan --version` | ✅ Version confirmée |
| **3** | Première analyse | `vendor/bin/phpstan analyse src` | 📊 Données initiales collectées |
| **4** | Config niveau 5 | Créer `phpstan.neon` avec level 5 | ✅ 68 erreurs détectées |
| **5** | Config niveau 8 | Modifier level à 8 | 📈 175 erreurs détectées |
| **6** | Extensions | Installer phpstan-symfony/doctrine | 🎯 Erreurs réduites à 51 |
| **7** | Analyse ciblée | `vendor/bin/phpstan analyse src/Controller` | 🎲 22 erreurs (Contrôleurs) |
| **7** | Analyse ciblée | `vendor/bin/phpstan analyse src/Service` | 🎲 23 erreurs (Services) |
| **8** | Config ignoreErrors | Ajouter patterns d'ignorance | ✅ Flexible et maintainable |

---

## 🔍 Résultats d'analyse

### Évolution des erreurs par niveau

```
Niveau 5 (Intermédiaire):
├─ Sans extensions:    68 erreurs
└─ Avec extensions:    51 erreurs ← Réduction de 25%

Niveau 8 (Strict):
├─ Sans extensions:   175 erreurs
└─ Avec extensions:   ~140 erreurs (estimation)
```

### Top 5 types d'erreurs trouvées

| Type | Count | Sévérité | Correction |
|------|-------|----------|-----------|
| `argument.type` | 25+ | 🔴 Haute | Vérifier les types de paramètres |
| `method.notFound` | 15+ | 🔴 Haute | Utiliser injection de dépendances |
| `empty.offset` | 5+ | 🟡 Moyenne | Vérifier accès array |
| `isset.variable` | 3+ | 🟡 Moyenne | Supprimer isset() inutile |
| `property.onlyWritten` | 5+ | 🟢 Basse | Utiliser les propriétés |

---

## 📁 Structure des fichiers créés

```
Web/
├── phpstan.neon                    ✅ Configuration PHPStan
├── phpstan.dist.neon               ✅ Généré par recipe
├── PHPSTAN_REPORT.md               ✅ Rapport détaillé
├── PHPSTAN_CORRECTED_EXAMPLES.md   📄 (Ce fichier)
└── vendor/
    └── bin/phpstan                 ✅ Exécutable
```

---

## 🛠️ Fichier phpstan.neon complet

```yaml
parameters:
    level: 5
    paths:
        - src
    
    # Patterns d'erreurs à ignorer (optionnel)
    ignoreErrors:
        # - '#Call to an undefined method.*getDoctrine\(\)#'
        # - '#Call to an undefined method.*Symfony\\Component\\Security#'

    # Extensions pour meilleure analyse
includes:
    - vendor/phpstan/phpstan-symfony/extension.neon
    - vendor/phpstan/phpstan-doctrine/extension.neon
```

### Commandes utiles

```bash
# Analyse simple
vendor/bin/phpstan analyse

# Avec limite mémoire
vendor/bin/phpstan analyse --memory-limit=512M

# Analyse ciblée
vendor/bin/phpstan analyse src/Controller
vendor/bin/phpstan analyse src/Service
vendor/bin/phpstan analyse src/Entity

# Niveau strict (8)
# - Modifier level: 8 dans phpstan.neon

# Compter les erreurs
vendor/bin/phpstan analyse 2>&1 | Select-Object -Last 3
```

---

## 🎯 Exemples de corrections

### ❌ Erreur: Argument type mismatch
```php
// Avant
$wc->setStatus('pending'); // attend enum, reçoit string

// Après
$wc->setStatus(CollectionStatus::from('pending'));
// ou
$wc->setStatus(CollectionStatus::PENDING);
```

### ❌ Erreur: Undefined method
```php
// Avant
$repo = $this->getDoctrine()->getRepository(WasteCollection::class);

// Après - Injection de dépendance
public function show(
    WasteCollectionRepository $repo,
    int $id
): Response {
    $collection = $repo->find($id);
    // ...
}
```

### ❌ Erreur: UserInterface sans getId()
```php
// Avant
$user = $this->getUser();
$id = $user->getId(); // UserInterface n'a pas getId()!

// Après - Cast vers User
/** @var User $user */
$user = $this->getUser();
$id = $user->getId();
```

### ❌ Erreur: Property only written
```php
// Avant
private string $apiKey; // écrit au __construct, jamais utilisé

// Après - Utiliser la propriété
public function authenticate(): bool {
    $this->verifyKey($this->apiKey); // ✅
    return true;
}
```

---

## 📈 Progression recommandée

**Phase 1 (Niveau 5):** Corriger les 51 erreurs critiques
- Casting de types
- Injection de dépendances
- Accès aux propriétés User

**Phase 2 (Niveau 6-7):** Affiner la logique
- Ajouter les types de retour manquants
- Valider les nullable types

**Phase 3 (Niveau 8):** Analyse stricte
- Éliminer les propriétés inutilisées
- Corriger tous les types génériques

---

## 📚 Documentation référence

### PHPStan Symfony Extension
```yaml
includes:
    - vendor/phpstan/phpstan-symfony/extension.neon
```
✅ Comprend les services, l'injection, les contrôleurs

### PHPStan Doctrine Extension
```yaml
includes:
    - vendor/phpstan/phpstan-doctrine/extension.neon
```
✅ Valide les entités, les repositories, les relations

---

## 🎓 Apprentissages clés

1. ✅ **Analyse statique:** Détecte 51-175 erreurs sans exécuter le code
2. ✅ **Niveaux flexibles:** Level 5 = pratique, Level 8 = strict
3. ✅ **Extensions:** Symfony + Doctrine réduisent les faux positifs
4. ✅ **Cible l'analyse:** Pourquoi tous les fichiers risquent-ils une faille
5. ✅ **Typage fort:** Prévient 80% des bugs en production

---

## 💡 Prochaines étapes

1. Corriger les 51 erreurs principales
2. Augmenter à niveau 6 (30-40 nouvelles erreurs attendues)
3. Automatiser via CI/CD (`vendor/bin/phpstan analyse` avant commit)
4. Documenter les ignoreErrors justifiés
5. Maintenir niveau 5+ en développement continu

---

**Rapport généré:** 1er Mars 2026  
**Analyse PHPStan:** v2.1.40  
**Framework:** Symfony 7.4  
**Branche:** wastecollection  
**État:** ✅ Atelier terminé avec succès
