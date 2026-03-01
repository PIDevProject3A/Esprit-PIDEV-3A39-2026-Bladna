# 🔧 PHPStan - Corrections pratiques des erreurs courantes

## Erreur 1: `Call to an undefined method getDoctrine()`

### Le problème
Notre application utilise `getDoctrine()` à partir du conteneur, mais PHPStan ne connaît pas cette méthode magique.

### ❌ Code problématique (DashboardController.php:59)
```php
class DashboardController extends AbstractController {
    public function dashboard(): Response {
        $this->getDoctrine()->getRepository(WasteCollection::class);
        // ❌ PHPStan: method.notFound
    }
}
```

### ✅ Solution: Injection de dépendance
```php
use Doctrine\ORM\EntityManagerInterface;

class DashboardController extends AbstractController {
    public function dashboard(EntityManagerInterface $em): Response {
        $repository = $em->getRepository(WasteCollection::class);
        // ✅ PHPStan heureux!
        
        $collections = $repository->findAll();
        return $this->render('dashboard.html.twig', [
            'collections' => $collections,
        ]);
    }
}
```

**Bénéfice:** Testable, typé, et lisible.

---

## Erreur 2: Type casting mismatch (string → enum)

### Le problème
Une variable string est passée où un enum type est attendu.

### ❌ Code problématique (DashboardController.php:63)
```php
$status = 'pending'; // string du formulaire
$wc->setStatus($status);
// ❌ PHPStan: Parameter #1 $status expects CollectionStatus, string given
```

### ✅ Solution 1: Conversion enum
```php
use App\Enum\CollectionStatus;

$status = 'pending';
$wc->setStatus(CollectionStatus::from($status));
// ✅ Convertit le string en enum
```

### ✅ Solution 2: Depuis un formulaire
```php
// Dans le formulaire (FormType)
use App\Enum\CollectionStatus;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class WasteCollectionType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder, array $options) {
        $builder
            ->add('status', ChoiceType::class, [
                'choices' => CollectionStatus::getChoices(),
                'choice_value' => fn (CollectionStatus $s) => $s->value,
            ])
            // ✅ Form retourne automatiquement l'enum
        ;
    }
}
```

---

## Erreur 3: UserInterface sans méthode custom

### Le problème
UserInterface de Symfony n'a pas les méthodes `getId()`, `getFirstName()`, etc. que notre User Entity a.

### ❌ Code problématique (ApiProfileController.php:18)
```php
/** @var UserInterface $user */
$user = $this->getUser();
$userId = $user->getId();
// ❌ PHPStan: Call to undefined method getId() on UserInterface
```

### ✅ Solution: Typage explicite
```php
use App\Entity\User;

class ApiProfileController {
    public function profile(): JsonResponse {
        #[IsGranted('ROLE_USER')]
        /** @var User $user */
        $user = $this->getUser();
        
        return $this->json([
            'id' => $user->getId(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
        ]);
        // ✅ PHPStan sait que $user est User, pas UserInterface
    }
}
```

### ✅ Solution 2: Type assertion
```php
$user = $this->getUser();

if (!$user instanceof User) {
    throw $this->createAccessDeniedException();
}

// À partir d'ici, PHPStan sait que $user est User
return $this->json([
    'id' => $user->getId(),
]);
```

---

## Erreur 4: Argument type mismatch (UserInterface → User)

### Le problème
Un paramètre de méthode accepte `App\Entity\User`, mais on lui passe `UserInterface|null`.

### ❌ Code problématique (WasteCollectionController.php:60)
```php
$wc = new WasteCollection();
/** @var UserInterface $user */
$user = $this->getUser();
$wc->setCollector($user);
// ❌ setCollector() expects User|null, UserInterface|null given
```

### ✅ Solution: Typer le getter
```php
#[IsGranted('ROLE_USER')]
$user = $this->getUser();
// Après decorateur, $user est User|null plutôt que UserInterface

$wc->setCollector($user);
// ✅ Fonctionne correctement
```

Alternative plus robuste:
```php
$user = $this->getUser();

if ($user instanceof User) {
    $wc->setCollector($user);
} else {
    // Gérer le cas non-authentifié
    throw $this->createAccessDeniedException();
}
```

---

## Erreur 5: Isset sur une variable toujours définie

### Le problème
Une variable est contrôlée avec `isset()` alors qu'elle existe toujours.

### ❌ Code problématique (WasteCollectionController.php:127)
```php
$tempPath = $this->getParameter('kernel.project_dir') . '/uploads';
if (isset($tempPath)) { // ❌ $tempPath existe TOUJOURS!
    // ...
}
// PHPStan: Variable in isset() always exists and is not nullable
```

### ✅ Solution: Supprimer l'isset
```php
$tempPath = $this->getParameter('kernel.project_dir') . '/uploads';
if ($tempPath && is_dir($tempPath)) { // ✅ Vérifier existence dossier
    // ...
}
```

---

## Erreur 6: Accès à offset inexistant

### Le problème
Un array key n'existe pas dans tous les cas.

### ❌ Code problématique (RegistrationController.php:99)
```php
$recaptchaResponse = [
    'is_suspicious' => true,
    'score' => 0.8,
    'reason' => null,
];

if (empty($recaptchaResponse['block_user'])) {
    // ❌ block_user n'existe pas dans le array!
}
// PHPStan: Offset 'block_user' in empty() does not exist
```

### ✅ Solution: Vérifier la clé d'abord
```php
$recaptchaResponse = [
    'is_suspicious' => true,
    'score' => 0.8,
    'reason' => null,
];

if (($recaptchaResponse['block_user'] ?? false)) {
    // ✅ Null coalescing avec défaut false
}
```

Ou mieux, construire le array correctement:
```php
$recaptchaResponse = [
    'is_suspicious' => true,
    'score' => 0.8,
    'reason' => null,
    'block_user' => false, // ✅ Définir toutes les clés toujours
];

if (!empty($recaptchaResponse['block_user'])) {
    // ✅ Pas d'erreur PHPStan
}
```

---

## Erreur 7: Propriété jamais lue (Niveau 8)

### Le problème
Une propriété est écrite dans le constructeur mais jamais lue.

### ❌ Code problématique (WasteImageClassifierService.php:14)
```php
class WasteImageClassifierService {
    private string $apiKey;
    private string $model;
    
    public function __construct(string $apiKey, string $model) {
        $this->apiKey = $apiKey;     // ❌ Écrit mais jamais utilisé
        $this->model = $model;       // ❌ Écrit mais jamais utilisé
    }
    
    // Les propriétés ne sont jamais lues!
}
// PHPStan: Property is never read, only written
```

### ✅ Solution: Utiliser les propriétés
```php
class WasteImageClassifierService {
    private string $apiKey;
    private string $model;
    
    public function __construct(string $apiKey, string $model) {
        $this->apiKey = $apiKey;
        $this->model = $model;
    }
    
    public function classifyImage(string $image): WasteType {
        // ✅ Utiliser $this->apiKey et $this->model
        $result = $this->callApi($image, $this->apiKey, $this->model);
        return $result;
    }
    
    private function callApi(string $image, string $key, string $model): WasteType {
        // Implementation
    }
}
```

---

## Erreur 8: Type manquant dans iterable

### Le problème
Un array est retourné sans spécifier son type de valeur.

### ❌ Code problématique (WasteImageClassifierService.php:62)
```php
public function mapLabelToWasteType() {
    // ❌ Pas de type de retour spécifié
    return [
        'plastic' => WasteType::PLASTIC,
        'metal' => WasteType::METAL,
    ];
}
// PHPStan: Return type has no value type specified in iterable type array
```

### ✅ Solution: Typer correctement
```php
/**
 * @return array<string, WasteType>
 */
public function mapLabelToWasteType(): array {
    return [
        'plastic' => WasteType::PLASTIC,
        'metal' => WasteType::METAL,
        'glass' => WasteType::GLASS,
    ];
}
// ✅ PHPStan sait exactement ce que contient l'array
```

---

## Résumé des 8 erreurs courantes

| # | Erreur | Cause | Correction |
|---|--------|-------|-----------|
| 1 | `getDoctrine()` undefined | Méthode magique | Injection de dépendance |
| 2 | Enum string mismatch | Conversion manquante | `Enum::from()` |
| 3 | UserInterface missing method | Type imprécis | `/** @var User */` |
| 4 | UserInterface → User mismatch | Héritage d'interface | Type assertion `instanceof` |
| 5 | Isset sur variable toujours définie | Logique inutile | Supprimer isset() |
| 6 | Array offset inexistant | Clé manquante | Null coalescing `??` |
| 7 | Propriété jamais lue | Logique incomplète | Utiliser la propriété |
| 8 | Type manquant iterable | Documentation absente | Type hint `array<K, V>` |

---

## 🎯 Checklist pour corriger votre code

- [ ] Utiliser l'injection de dépendance au lieu de `getDoctrine()`
- [ ] Typer toutes les propriétés avec `/** @var ClassName */`
- [ ] Utiliser `/** @return type[] */` pour les arrays
- [ ] Remplacer `isset()` par des vérifications nullsafes `??`
- [ ] Ajouter des type hints à tous les paramètres de méthode
- [ ] Ajouter un `:` return type à toutes les méthodes
- [ ] Utiliser `instanceof` pour vérifier les types
- [ ] Utiliser `array<K, V>` plutôt que `array`

---

**Créé:** 1er Mars 2026  
**For:** Symfony 7.4 + PHPStan 2.1.40  
**Branche:** wastecollection
