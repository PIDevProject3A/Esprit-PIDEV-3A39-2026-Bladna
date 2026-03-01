# 🔌 PHPStan - Référence rapide des commandes

## Installation

```powershell
# Installer PHPStan
cd c:\projet3\Web
composer require --dev phpstan/phpstan --ignore-platform-req=ext-sodium

# Installer les extensions
composer require --dev phpstan/phpstan-symfony phpstan/phpstan-doctrine --ignore-platform-req=ext-sodium

# Vérifier l'installation
vendor/bin/phpstan --version
```

## Configuration

```yaml
# Créer / éditer phpstan.neon

parameters:
    level: 5                    # Ou 6, 7, 8
    paths:
        - src
    
    ignoreErrors:
        # - '#pattern#'        # Patterns à ignorer (optionnel)

includes:
    - vendor/phpstan/phpstan-symfony/extension.neon
    - vendor/phpstan/phpstan-doctrine/extension.neon
```

## Analyse complète

```powershell
# Analyse standard
vendor/bin/phpstan analyse

# Avec limite mémoire explicite
vendor/bin/phpstan analyse --memory-limit=512M

# Afficher tous les résultats dans un fichier
vendor/bin/phpstan analyse --memory-limit=512M > phpstan-results.txt

# Afficher juste le nombre d'erreurs
vendor/bin/phpstan analyse 2>&1 | Select-Object -Last 3
```

## Analyse ciblée

```powershell
# Contrôleurs uniquement
vendor/bin/phpstan analyse src/Controller --memory-limit=512M

# Services uniquement
vendor/bin/phpstan analyse src/Service --memory-limit=512M

# Entités uniquement
vendor/bin/phpstan analyse src/Entity --memory-limit=512M

# Repositories uniquement
vendor/bin/phpstan analyse src/Repository --memory-limit=512M

# Dossier spécifique
vendor/bin/phpstan analyse src/YourFolder --memory-limit=512M
```

## Augmenter le niveau d'analyse

```powershell
# Niveau 5 → 6
# Éditer phpstan.neon: level: 6
vendor/bin/phpstan analyse --memory-limit=512M

# Niveau 6 → 7
# Éditer phpstan.neon: level: 7
vendor/bin/phpstan analyse --memory-limit=512M

# Niveau 7 → 8 (Maximum!)
# Éditer phpstan.neon: level: 8
vendor/bin/phpstan analyse --memory-limit=512M
```

## Filtrer & Compter les erreurs

```powershell
# Compter total des erreurs
vendor/bin/phpstan analyse 2>&1 | Measure-Object -Line

# Afficher juste le résumé (dernières lignes)
vendor/bin/phpstan analyse 2>&1 | Select-Object -Last 10

# Afficher juste le header (premières lignes)
vendor/bin/phpstan analyse 2>&1 | Select-Object -First 50

# Chercher une erreur spécifique
vendor/bin/phpstan analyse 2>&1 | Select-String "WasteCollection"

# Sauvegarder dans un fichier pour analyse
vendor/bin/phpstan analyse 2>&1 | Out-File analyse-results.txt
```

## Commandes utiles

```powershell
# Vérifier les extensions installées
composer show | Select-String phpstan

# Voir la configuration utilisée
vendor/bin/phpstan analyse --debug

# Générer un cache clear
vendor/bin/phpstan analyse --clear-result-cache

# Analyser en mode verbeux
vendor/bin/phpstan analyse -vvv

# Help complet
vendor/bin/phpstan --help
```

## Ignorer des erreurs temporairement

### Méthode 1: Dans phpstan.neon
```yaml
parameters:
    ignoreErrors:
        # Ignorer getDoctrine() sur AbstractController
        - '#Call to an undefined method.*getDoctrine\(\)#'
        
        # Ignorer UserInterface method calls
        - '#Call to an undefined method.*Symfony\\Component\\Security.*#'
        
        # Ignorer une erreur spécifique par fichier
        - '#Invalid array key#'
          path: src/Service/WasteImageClassifierService.php
```

### Méthode 2: Dans le code (commentaire PHPStan)
```php
class MyService {
    public function oldMethod(): mixed {
        // @phpstan-ignore-next-line
        $result = $this->legacyCall();
        return $result;
    }
}
```

## Scripts PowerShell utiles

```powershell
# Alias pour analyse rapide
function pstan { vendor/bin/phpstan analyse --memory-limit=512M }

# Analyse avec résumé
function pstan-summary { 
    vendor/bin/phpstan analyse --memory-limit=512M 2>&1 | Select-Object -Last 15 
}

# Analyse d'une partie
function pstan-controllers { 
    vendor/bin/phpstan analyse src/Controller --memory-limit=512M 
}

function pstan-services { 
    vendor/bin/phpstan analyse src/Service --memory-limit=512M 
}
```

Ajouter à votre profil PowerShell (`$PROFILE`):
```powershell
# Ouvrir le fichier
notepad $PROFILE

# Ajouter les fonctions ci-dessus
# Sauvegarder et relancer PowerShell
```

## Exemple workflow complet

```powershell
# 1. Installer
cd c:\projet3\Web
composer require --dev phpstan/phpstan --ignore-platform-req=ext-sodium
composer require --dev phpstan/phpstan-symfony phpstan/phpstan-doctrine --ignore-platform-req=ext-sodium

# 2. Vérifier
vendor/bin/phpstan --version

# 3. Première analyse (niveau 5)
vendor/bin/phpstan analyse --memory-limit=512M

# 4. Analyser les contrôleurs
vendor/bin/phpstan analyse src/Controller --memory-limit=512M

# 5. Analyser les services
vendor/bin/phpstan analyse src/Service --memory-limit=512M

# 6. Augmenter au niveau 8 (éditer phpstan.neon level: 8)
vendor/bin/phpstan analyse --memory-limit=512M

# 7. Sauvegarder les résultats
vendor/bin/phpstan analyse 2>&1 | Out-File results-level8.txt
```

## Variables d'environnement

```powershell
# Si vous avez des variablesd'environnement à utiliser

# Option 1: CLI
vendor/bin/phpstan analyse --memory-limit=512M

# Option 2: Fichier .env
# .env

# Option 3: PowerShell
$env:PHPSTAN_LEVEL = 5
vendor/bin/phpstan analyse
```

## CI/CD Integration

```yaml
# .gitlab-ci.yml ou GitHub Actions
script:
  - composer require --dev phpstan/phpstan
  - vendor/bin/phpstan analyse --memory-limit=512M
```

## Troubleshooting

```powershell
# Erreur: Command not found
# → Vérifier que Composer est dans PATH
# → Essayer avec chemin complet: C:\projet3\Web\vendor\bin\phpstan.bat

# Erreur: PHP memory limit
# → Ajouter --memory-limit=512M (ou plus)

# Erreur: Extension manquante (sodium, mbstring, etc)
# → Ajouter --ignore-platform-req=ext-NAME à composer require

# Erreur: Configuration non trouvée
# → Vérifier phpstan.neon existe dans Web/ (la racine du projet)
```

---

**Mise à jour:** 1er Mars 2026  
**Compatibilité:** PHPStan 2.x | Symfony 7.4 | PHP 8.2+
