# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** | RANDRIANANDRIANINA Zo Heriniaina Antonio  |
| **Date** | 23/12/2026 |
| **Durée réelle** |  |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | x | ☐ | ☐ |
| Écrire une expression régulière simple | x | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | x | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | x | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 29 min (durée) | 1 | J'ai mis le code du TP dans `public/index.php`, puis j'ai mis `parse_url` et `rtrim` dans `chemin_courant()` en m'inspirant du code donné. Pour la config, j'ai déclaré les constantes dans `config.php`; pour `connecter()`, j'ai mis une condition pour savoir si la connexion existait déjà. | Trouver la différence entre `trim` et `rtrim`. L'utilisation de `static` aussi. | J'ai demandé à l'IA quelle était la différence et ce qui impactait ce changement. |
| 17 min (durée) | 2 | J'ai complété `routes.php` et `router.php` sans faute. Ensuite `public/index.php` (2.3) a été corrigé avec l'IA, hors méthode. | Sur les actions, je ne savais pas quoi mettre ni quelle était la situation attendue. L'erreur `Call to undefined function action_accueil()` s'affichait. | À compléter (les actions provisoires et `erreur()` ne sont pas encore écrites). |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> - Ce qui change selon l'adresse visitée: la barre qui se trouve devant la requête, et le lien induit donc en erreur.
> - Sans `rtrim`, le chemin vaut `/equipements/` dans un cas et `/equipements` dans l'autre. Ce sont deux chaînes différentes, et une route écrite pour `/equipements` ne correspond pas à `/equipements/`, qui donnerait un 404.
> - Avec `rtrim($chemin, '/')`, les deux adresses donnent `/equipements` et vont à la même route. Le cas `/` est traité à part pour ne pas devenir une chaîne vide.
> - Pourquoi `public/` est la racine du serveur: le serveur n'expose que ce qui se trouve dans sa racine. Avec `public/`, seul `public/index.php` est accessible depuis le navigateur; le code (`src/`), les gabarits (`templates/`), la configuration et la base (`data/`) restent hors de cette racine, donc personne ne peut les lire en tapant leur adresse. Avec `seance-03/` comme racine, `/src/db.php` ou `/data/pret.sqlite` seraient accessibles. (Formulation écrite par l'IA à ma demande, hors méthode.)

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse (éléments fournis par l'IA, à reformuler avec mes mots):
> - **Opérateur `...`:** c'est l'opérateur de décompression (*spread*). Il prend un tableau et passe chaque élément comme un argument séparé: `$action(...[12, 3])` revient à `$action(12, 3)`. Comme le nombre de paramètres varie selon la route (0, 1, 2 ou plus), une seule ligne suffit pour toutes les actions.
> - **404 et 405:** un 404 veut dire que l'adresse n'existe pas du tout (aucune route ne correspond au chemin). Un 405 veut dire que l'adresse existe, mais pas avec cette méthode HTTP (par exemple un `GET` sur une route `POST`). Dans le code, `$chemin_connu` passe à `true` dès qu'un motif correspond au chemin; si aucune méthode ne correspond, on répond 405, et si aucun motif n'a correspondu, 404. Le client sait ainsi quoi corriger, et cela aide au débogage.
> - **Conversion en entiers:** `preg_match` renvoie toujours des chaînes (`"12"`). `array_map('intval', ...)` les convertit une seule fois, dans le routeur, donc les actions reçoivent directement des `int` et n'ont pas à refaire la conversion. Le motif de la route filtre le format, et `intval` garantit le type avant le code métier (requêtes SQL, par exemple).

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
> - Un seul fichier PHP est accessible directement: `public/index.php`. Tout le reste (`src/`, `templates/`, `init.php`, `data/`) est hors de la racine du serveur. `/index.php` répond d'ailleurs 404 par le routeur.
> - Ce que chaque ancienne page contenait et qui est maintenant écrit une seule fois:
>   - la connexion à la base (`require` de `inc/db.php` et `connecter()` appelé dans chaque page) est désormais dans `src/db.php`;
>   - la fonction `e()` et l'affichage de l'emprunteur sont dans `src/helpers.php`;
>   - l'en-tête HTML (`<head>`, Bootstrap, CSS), la barre de navigation et le pied de page, recopiés dans `detail.php` à la main et dans `inc/header.php` et `inc/footer.php` pour les autres pages, sont dans `templates/layout.php`;
>   - le script du thème clair/sombre est aussi dans `layout.php`;
>   - le contrôle de la méthode (`$_SERVER['REQUEST_METHOD'] === 'POST'`) et la lecture de `$_GET['id']` sont faits par le routeur, qui passe `id` en paramètre aux actions;
>   - les liens en `.php` sont remplacés par `url()`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1 (guidé). Une première partie de l'échange suit la méthode (indices, relecture); à la fin, j'ai demandé la correction directe, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : 17 min.
- **Prompt envoyé** : « Comment je peux faire ceci : Dans src/config.php, déclarez les constantes RACINE, DB_FILE et NOM_APPLICATION. Déplacez la connexion PDO [...] une seule fois par requête [...] ». Puis « Verifie moi si la partie 1 est correcte ou pas ? », « j'ai corriger donc maintenant c'est bon ? », et « Bon hors de notre methode quelles sont les choses que l'on doit corriger et corrige le moi et donne moi les reponses ». Avant, j'avais aussi demandé pourquoi la page d'index n'était pas la bonne malgré `php -S localhost:8000 -t public`.
- **Réponse retenue (résumé)** : deux serveurs PHP tournaient sur le port 8000 (l'ancien sans `-t public`), l'IA a arrêté l'ancien à ma demande; `rtrim` à la place de `trim` dans `chemin_courant()`; `connecter()` avec `static $pdo = null;` et un `if ($pdo === null)` qui contient aussi `setAttribute` et `PRAGMA` (la forme `static $pdo = new PDO(...)` demande PHP 8.3, j'ai PHP 8.2.12); `require_once` pour `config.php` à la place de `include`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune réponse rejetée. J'ai appliqué les corrections demandées (`rtrim`, `static` avec condition) et j'ai demandé à l'IA la version finale de `connecter()` et `require_once`, parce que la forme `static $pdo = new PDO(...)` ne marche pas avec ma version de PHP (8.2.12).
- **Vérification effectuée (documentation, test, relecture du code)** : tests lancés par l'IA en ligne de commande: `chemin_courant()` sur `/`, `/equipements`, `/equipements/`, `/equipements/3?q=x`; `var_dump(connecter() === connecter())` donne `true`. De mon côté: relecture de mon code après les remarques de l'IA, et vérification dans le navigateur après avoir lancé `php -S localhost:8000 -t public` (c'est là que j'ai vu que l'ancien serveur affichait encore l'ancien `index.php`).
- **Apprentissage (une phrase, avec vos mots)** : j'ai compris la différence entre `rtrim` et `trim`.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1 (guidé). Une partie de l'échange suit la méthode (indices); pour le 2.3, j'ai demandé la correction directe, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : (à compléter). La partie a pris 17 min en tout.
- **Prompt envoyé** : « Voici mon erreur et je ne comprends pas du tout ce qui cloche » (le texte de l'erreur n'était pas dans le message), puis « Pour la partie 2.3, aide-moi à le faire (on va corriger ça sans suivre les règles) ».
- **Réponse retenue (résumé)** : l'erreur `undefined function` vient de ce que `src/actions.php` n'est pas inclus et ne définit aucune fonction, et de ce que `erreur()` n'existe pas; `routes.php` et `router.php` étaient corrects; `public/index.php` réécrit avec cinq `require_once` et `$routes = require ...`, sans le double chargement de `routes.php`.
- **Réponse rejetée ou modifiée, avec la raison** : (à compléter)
- **Vérification effectuée (documentation, test, relecture du code)** : tests lancés par l'IA avec `curl` sur `/`, `/equipements`, `/equipements/3`, `/equipements/abc`: l'erreur est maintenant seulement l'absence des actions. Mes propres vérifications: (à compléter)
- **Apprentissage (une phrase, avec vos mots)** : (à compléter)

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2 (semi-guidé). Réponse directe demandée, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : (à compléter)
- **Prompt envoyé** : le cahier des charges de la partie 3 collé tel quel, avec la demande de faire la partie.
- **Réponse retenue (résumé)** : l'IA a écrit `src/helpers.php`, `src/actions.php`, `templates/layout.php` et les gabarits (`accueil`, `liste`, `detail`, `formulaire`, `erreur`); elle a supprimé `liste.php`, `detail.php`, `formulaire.php`, `index.php` et `inc/`, déplacé `css/` dans `public/css/`, et mis à jour `init.php`.
- **Réponse rejetée ou modifiée, avec la raison** : (à compléter)
- **Vérification effectuée (documentation, test, relecture du code)** : tests `curl` par l'IA sur toutes les routes: `/` 200, `/equipements` 200, `/equipements/1` 200, `/equipements/999` 404, `/prets/3/retour` en GET 405, `/index.php` 404, POST invalide ré-affiche les erreurs, POST valide redirige vers `/equipements/1`, retour d'un prêt en POST redirige, second retour 409. Mes propres vérifications: (à compléter)
- **Apprentissage (une phrase, avec vos mots)** : (à compléter)

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught Error: Call to undefined function action_accueil()` (`src/router.php`, ligne 17); idem avec `action_liste()`, `action_detail()`, et `erreur()` à la ligne 24 | `src/actions.php` n'était pas inclus par `public/index.php` et ne contenait aucune fonction (un `echo` isolé); `erreur()` n'existe pas encore. | `public/index.php` réécrit avec `require_once` de `actions.php`; il reste à écrire les six actions provisoires et `erreur()`. | Inclure tous les fichiers de `src/` dans le point d'entrée, et vérifier que chaque fonction appelée par une route existe. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
