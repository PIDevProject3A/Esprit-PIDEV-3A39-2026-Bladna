# Forum – Détection de spam et modération (fonctionnalité avancée)

## Vue d’ensemble

Le forum inclut une **détection de spam et d’abus** en deux parties :

1. **Règles automatiques** (toujours actives, sans clé API)
2. **Modération IA optionnelle** (OpenAI Moderation API) si une clé est configurée

---

## 1. Règles automatiques (sans IA)

- **Honeypot** : champ caché « website » dans les formulaires ; s’il est rempli, la soumission est rejetée (détection de bots).
- **Nombre de liens** : plus de 3 URLs dans un message → rejet.
- **Répétition de caractères** : ex. « aaaaaaa », « !!!!!!! » → rejet.
- **Mots interdits** : liste configurable dans `config/packages/forum.yaml` (paramètre `forum.forbidden_words`).
- **Tout en majuscules** : plus de 80 % de lettres en majuscules → rejet.

Les messages rejetés ne sont pas enregistrés ; l’utilisateur voit un message d’erreur (flash) et peut corriger.

---

## 2. Modération IA (optionnelle)

Si la variable d’environnement **`OPENAI_API_KEY`** est définie (dans `.env` ou `.env.local`), le contenu est en plus envoyé à l’**OpenAI Moderation API**.  
En cas de contenu signalé (harcèlement, haine, violence, etc.), le message est rejeté avec un message explicatif.

- Sans clé : seules les règles ci-dessus s’appliquent.
- Avec clé : règles + modération IA.

---

## 3. Configuration

### Fichiers concernés

- **`.env`** : `OPENAI_API_KEY=` (laisser vide ou remplir avec une clé OpenAI).
- **`config/packages/forum.yaml`** : paramètre `forum.forbidden_words` (liste de mots à bloquer, en minuscules).

### Exemple de mots interdits

```yaml
# config/packages/forum.yaml
parameters:
  forum.forbidden_words:
    - spam
    - casino
    - bitcoin
```

---

## 4. Où c’est utilisé

- Création de sujet (`/forum/topic/new`)
- Réponse à un sujet (`/forum/topic/{id}/reply`)
- Édition d’un sujet ou d’une réponse

Chaque soumission passe par le honeypot puis par le vérificateur de spam (règles + IA si configurée).

---

## 5. Côté technique

- **Service** : `App\Service\Forum\ForumSpamChecker`
- **Résultat** : `App\Service\Forum\ForumSpamCheckResult` (`isSpam()`, `getReasons()`)
- **Formulaires** : champ honeypot `website` (non mappé, caché en CSS) dans `ForumTopicType` et `ForumResponseType`
