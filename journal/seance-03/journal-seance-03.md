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
| | 2 | | | |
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

> Réponse :

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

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

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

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
