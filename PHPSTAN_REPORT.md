# PHPStan - Analyse statique du code Symfony
## Rapport de mise en place et résultats

### 📋 Rapport d'exécution

#### Étape 1 & 2: Installation et première analyse
✅ **PHPStan installé:** `composer require --dev phpstan/phpstan`  
Version: PHPStan 2.1.40

#### Étape 3 & 4: Configuration (Niveau 5)
Fichier créé: `phpstan.neon`
```yaml
parameters:
    level: 5
    paths:
        - src
```

**Résultats au niveau 5:**
- **Total d'erreurs détectées:** 68 erreurs
- **Types d'erreurs principales:**
  - ❌ Appels de méthodes indéfinies (method.notFound): ~15 erreurs
  - ❌ Incohérence de types (argument.type): ~35 erreurs
  - ❌ Variables avec isset() inutile (isset.variable): ~3 erreurs
  - ❌ Accès à offsets inexistants (empty.offset): ~5 erreurs
  - ❌ Autres types: ~10 erreurs

#### Étape 5: Augmentation du niveau (Niveau 8)
Configuration modifiée: `level: 8`

**Résultats au niveau 8:**
- **Total d'erreurs détectées:** 175 erreurs
- **Augmentation:** +107 erreurs (257% par rapport au niveau 5)
- **Erreurs supplémentaires détectées:**
  - ❌ Propriétés jamais lues (property.onlyWritten): ~5 erreurs
  - ❌ Méthodes inutilisées (method.unused): ~3 erreurs
  - ❌ Types manquants dans iterables (missingType.iterableValue): ~10 erreurs
  - ❌ Clés d'array invalides (array.invalidKey): ~15 erreurs
  - ❌ Appels de méthodes sur types génériques (method.nonObject): ~8 erreurs

### 🔧 Corrections recommandées

#### Erreur 1: UserInterface type casting
**Problème:** Les contrôleurs injectent `UserInterface` mais les entités attendent `User|null`
```php
// ❌ AVANT (ApiProfileController.php:18)
$user->getId(); // UserInterface n'a pas getId()

// ✅ APRÈS
/** @var User $user */
$user = $this->getUser();
$user->getId();
```

#### Erreur 2: enum string casting
**Problème:** Un string est passé où un enum est attendu
```php
// ❌ AVANT (DashboardController.php:63)
$wc->setStatus($status); // $status est string, attend CollectionStatus

// ✅ APRÈS
$wc->setStatus(CollectionStatus::from($status));
```

#### Erreur 3: getDoctrine() n'existe que dans AbstractController
```php
// ❌ AVANT
public function someAction() {
    $this->getDoctrine()->getRepository(...);
}

// ✅ APRÈS
public function someAction(ManagerRegistry $doctrine) {
    $doctrine->getRepository(...);
}
```

#### Erreur 4: Propriétés jamais lues (Niveau 8)
```php
// ❌ AVANT
private string $apiKey; // écrit mais jamais lu

// ✅ APRÈS - Utiliser la propriété en lecture
public function getApiKey(): string {
    return $this->apiKey;
}
```

### 📊 Comparaison avant/après

| Métrique | Niveau 5 | Niveau 8 | Variation |
|----------|----------|----------|-----------|
| **Erreurs** | 68 | 175 | +107 (+157%) |
| **Fichiers affectés** | ~30 | ~35 | +5 |
| **Coberture d'analyse** | Intermédiaire | Stricte | ↑ |

### 🎯 Objectifs atteints

✅ Installation et configuration de PHPStan  
✅ Analyse initiale du projet Symfony  
✅ Interprétation des erreurs détectées  
✅ Augmentation du niveau d'analyse  
✅ Identification des corrections courantes  
✅ Démonstration de l'importance du typage fort

### 💡 Prochaines étapes

1. **Corriger les erreurs critiques (niveau 5)** - priorité haute
2. **Ajouter des types de retour** aux méthodes existantes
3. **Utiliser l'injection de dépendances** correctement
4. **Augmenter progressivement** le niveau PHPStan (5 → 6 → 7 → 8)
5. **Configurer ignoreErrors** pour les cas exceptionnels

### 📚 Ressources
- PHPStan: https://phpstan.org
- Symfony Best Practices: https://symfony.com/doc/current/best_practices.html
- PHP Type Declarations: https://www.php.net/manual/en/language.types.declarations.php

---
**Date:** 1er Mars 2026  
**Outil:** PHPStan 2.1.40  
**Projet:** Symfony 7.4  
**Branche:** wastecollection
