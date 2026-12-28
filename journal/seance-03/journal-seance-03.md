# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** | RANDRIANANDRIANINA Zo Heriniaina Antonio  |
| **Date** | 23/12/2026 |
| **Durée réelle** | au moins 2 h 04 (somme des durées notées : parties 1, 2 et 6 en entier, essais seuls pour les parties 3 à 5) |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 666c6e2 |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 |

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
| 17 min (durée) | 2 | J'ai complété `routes.php` et `router.php` sans faute. Ensuite j'ai corrigé `public/index.php` (2.3) avec l'IA, hors méthode. | Sur les actions, je ne savais pas quoi mettre ni quelle était la situation attendue. L'erreur `Call to undefined function action_accueil()` s'affichait. | J'ai réécrit `public/index.php` avec l'IA. Les actions et `erreur()` ont été écrites à la partie 3. |
| | 3 | J'ai demandé à l'IA de faire la partie 3 : elle a déplacé le code dans `actions.php` et les gabarits, et supprimé les anciennes pages. | | |
| | 4 | J'ai demandé à l'IA de lancer les tests `curl` et de remplir le tableau de la section 3. | | |
| | 5 | J'ai mis la base dans `public/` et je l'ai téléchargée depuis le navigateur. J'ai essayé les trois autres adresses : 404. | | |
| 29 min (durée) | 6 | Défi A : j'ai ajouté `construire_motif()` dans `router.php` et j'ai mis des adresses simples avec `{id}` dans `routes.php`. | Je ne savais pas où placer ma fonction ni comment fonctionnait le routage. | Je l'ai placée à côté de `repartir()` pour la retrouver facilement, à partir du brouillon de l'IA. |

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

> Réponse : Seuls les fichiers destinés au navigateur vont dans `public/` : le point d'entrée `index.php` (le seul fichier PHP) et les fichiers statiques comme le CSS. La configuration, les mots de passe, les bases de données et le code source restent hors de la racine du serveur.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat attendu | Résultat observé | Conforme à l'attendu ? |
|---|---|---|---|
| `GET /` | 200, page d'accueil | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, liste des équipements (la barre finale est retirée par `rtrim`) | 200, liste des équipements | Oui |
| `GET /equipements/3?q=x` | 200, fiche de l'équipement 3 (`?q=x` ne fait pas partie du chemin) | 200, fiche « RP-003 - Raspberry Pi 4 » | Oui |
| `GET /equipements/999` | 404 (la route correspond, mais l'équipement n'existe pas) | 404, page d'erreur | Oui |
| `GET /equipements/abc` | 404 (aucun motif ne correspond : `[0-9]+` refuse les lettres) | 404, page d'erreur | Oui |
| `POST /equipements` | 405 (le chemin existe, mais seulement en GET) | 405, page d'erreur | Oui |
| `GET /prets/3/retour` | 405 (le chemin existe, mais seulement en POST) | 405, page d'erreur | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 (conflit : le prêt est déjà rendu) | 409, page d'erreur | Oui |
| `GET /index.php` | 404 (aucune route pour `/index.php`) | 404, page d'erreur | Oui |

Tests faits avec `curl -i` sur une copie de `seance-03/`, base recréée par `php init.php`. Dans cette base, le prêt 3 n'est pas encore rendu : un premier `POST /prets/3/retour` répond 302 (redirection vers `/equipements/2`), et le second répond 409, qui est le cas testé dans le tableau. Aucune correction du code n'a été nécessaire.

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` répond 200 et le navigateur télécharge la base de données.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois (`Requested resource was not found on this server`).
- **Explication du risque** : il faut éviter de mettre des fichiers dans `public/`. Il suffit d'écrire le nom d'un fichier dans l'URL pour l'obtenir, l'utiliser et le télécharger.
- **Règle d'architecture retenue** : Seuls les fichiers destinés au navigateur vont dans `public/` : le point d'entrée `index.php` (le seul fichier PHP) et les fichiers statiques comme le CSS. La configuration, les mots de passe, les bases de données et le code source restent hors de la racine du serveur.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1 (guidé). Une première partie de l'échange suit la méthode (indices, relecture); à la fin, j'ai demandé la correction directe, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : 17 min.
- **Prompt envoyé** : j'ai demandé comment faire la configuration et la connexion unique (1.3), puis de vérifier ma partie 1, et à la fin la correction directe hors méthode. J'avais aussi demandé pourquoi la mauvaise page d'index s'affichait.
- **Réponse retenue (résumé)** : deux serveurs PHP tournaient sur le port 8000 (l'ancien sans `-t public`), l'IA a arrêté l'ancien à ma demande; `rtrim` à la place de `trim` dans `chemin_courant()`; `connecter()` avec `static $pdo = null;` et un `if ($pdo === null)` qui contient aussi `setAttribute` et `PRAGMA` (la forme `static $pdo = new PDO(...)` demande PHP 8.3, j'ai PHP 8.2.12); `require_once` pour `config.php` à la place de `include`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune réponse rejetée. J'ai appliqué les corrections demandées (`rtrim`, `static` avec condition) et j'ai demandé à l'IA la version finale de `connecter()` et `require_once`, parce que la forme `static $pdo = new PDO(...)` ne marche pas avec ma version de PHP (8.2.12).
- **Vérification effectuée (documentation, test, relecture du code)** : tests lancés par l'IA en ligne de commande: `chemin_courant()` sur `/`, `/equipements`, `/equipements/`, `/equipements/3?q=x`; `var_dump(connecter() === connecter())` donne `true`. De mon côté: relecture de mon code après les remarques de l'IA, et vérification dans le navigateur après avoir lancé `php -S localhost:8000 -t public` (c'est là que j'ai vu que l'ancien serveur affichait encore l'ancien `index.php`).
- **Apprentissage (une phrase, avec vos mots)** : j'ai compris la différence entre `rtrim` et `trim`.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1 (guidé). Une partie de l'échange suit la méthode (indices); pour le 2.3, j'ai demandé la correction directe, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : La partie a pris 17 min en tout.
- **Prompt envoyé** : j'ai demandé de m'expliquer mon erreur, puis de m'aider à faire la partie 2.3 sans suivre les règles.
- **Réponse retenue (résumé)** : l'erreur `undefined function` vient de ce que `src/actions.php` n'est pas inclus et ne définit aucune fonction, et de ce que `erreur()` n'existe pas; `routes.php` et `router.php` étaient corrects; `public/index.php` réécrit avec cinq `require_once` et `$routes = require ...`, sans le double chargement de `routes.php`.
- **Réponse rejetée ou modifiée, avec la raison** : (à compléter)
- **Vérification effectuée (documentation, test, relecture du code)** : tests lancés par l'IA avec `curl` sur `/`, `/equipements`, `/equipements/3`, `/equipements/abc`: l'erreur est maintenant seulement l'absence des actions. Mes propres vérifications: (à compléter)
- **Apprentissage (une phrase, avec vos mots)** : Le routeur est indispensable 

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2 (semi-guidé). Réponse directe demandée, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : 23 min
- **Prompt envoyé** : j'ai donné le cahier des charges de la partie 3 et demandé de la faire.
- **Réponse retenue (résumé)** : l'IA a écrit `src/helpers.php`, `src/actions.php`, `templates/layout.php` et les gabarits (`accueil`, `liste`, `detail`, `formulaire`, `erreur`); elle a supprimé `liste.php`, `detail.php`, `formulaire.php`, `index.php` et `inc/`, déplacé `css/` dans `public/css/`, et mis à jour `init.php`.
- **Réponse rejetée ou modifiée, avec la raison** : (à compléter)
- **Vérification effectuée (documentation, test, relecture du code)** : tests `curl` par l'IA sur toutes les routes: `/` 200, `/equipements` 200, `/equipements/1` 200, `/equipements/999` 404, `/prets/3/retour` en GET 405, `/index.php` 404, POST invalide ré-affiche les erreurs, POST valide redirige vers `/equipements/1`, retour d'un prêt en POST redirige, second retour 409. Mes propres vérifications: (à compléter)
- **Apprentissage (une phrase, avec vos mots)** : (à compléter)

### Échange n° 4

- **Partie / niveau** : partie 4, niveau 2. Réponse directe demandée, hors méthode.
- **Essai seul avant le prompt (durée, résultat)** : 12min
- **Prompt envoyé** : j'ai demandé de faire la partie 4 et d'écrire les résultats attendus et observés dans le journal.
- **Réponse retenue (résumé)** : j'ai fait lancer les neuf requêtes `curl` par l'IA, qui a rempli le tableau de la section 3 (attendu, observé, conformité). Les neuf sont conformes, sans correction du code.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : tests `curl` faits par l'IA sur une copie du projet.
- **Apprentissage (une phrase, avec vos mots)** : Les codes sont nombreuses : 405 , 404 , 200 , 500. 

### Échange n° 5

- **Partie / niveau** : partie 5, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : j'ai fait l'expérience moi-même 14min : la base placée dans `public/` se télécharge depuis le navigateur, et les trois autres adresses répondent 404.
- **Prompt envoyé** : j'ai donné mes observations et mes réponses, puis demandé quelles auraient dû être les bonnes réponses.
- **Réponse retenue (résumé)** : seuls le point d'entrée et les fichiers statiques vont dans `public/`; les fichiers sensibles se protègent en les plaçant en dehors.
- **Réponse rejetée ou modifiée, avec la raison** : j'ai corrigé ma règle « un seul fichier dans `public/` », trop stricte puisque `style.css` s'y trouve aussi. Les réponses de la section 4 ont été reformulées avec l'IA à partir des miennes.
- **Vérification effectuée (documentation, test, relecture du code)** : mon test dans le navigateur; l'IA a obtenu les mêmes codes sur une copie du projet.
- **Apprentissage (une phrase, avec vos mots)** : pour protéger les fichiers, leur emplacement ne doit pas être dans `public/`, pour éviter les téléchargements imprévus.


### Échange n° 6

- **Partie / niveau** : partie 6, niveau 3 (défi A).
- **Essai seul avant le prompt (durée, résultat)** : 15 min sans IA (29 min pour le défi en tout).
- **Prompt envoyé** : j'ai donné mon plan, puis demandé de vérifier mes modifications et de me donner les bonnes réponses aux questions sur le défi.
- **Réponse retenue (résumé)** : l'IA a fourni un brouillon de `construire_motif()` et la ligne `preg_match` ; j'ai fait les modifications dans `router.php` et `routes.php`. Elle a expliqué le rôle de la fonction et le cas `{slug}`, et j'ai reformulé mes réponses à partir de ses explications.
- **Réponse rejetée ou modifiée, avec la raison** : je n'ai rien rejeté. `construire_motif()` était la fonction la plus simple pour comprendre le fonctionnement et atteindre l'objectif.
- **Vérification effectuée (documentation, test, relecture du code)** : tests `curl` lancés par l'IA sur une copie du projet. De mon côté, j'ai vérifié dans le navigateur que tout fonctionnait.
- **Apprentissage (une phrase, avec vos mots)** : `construire_motif()` transforme la route en expression régulière, elle ne convertit rien.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Fatal error: Uncaught Error: Call to undefined function action_accueil()` (`src/router.php`, ligne 17); pareil avec `action_liste()`, `action_detail()`, et `erreur()` à la ligne 24 | `src/actions.php` n'était pas inclus par `public/index.php` et ne contenait aucune fonction; `erreur()` n'existait pas. | J'ai réécrit `public/index.php` avec l'IA (`require_once` de `actions.php`); les actions et `erreur()` ont été écrites à la partie 3. | Inclure tous les fichiers de `src/` et vérifier que chaque fonction d'une route existe. |
| `Warning: preg_match(): Unknown modifier '^'` (`src/router.php`, ligne 20) ; toutes les adresses répondaient 404 (trouvé par un test de l'IA) | `routes.php` contenait encore les anciens motifs, et `construire_motif()` ajoutait un second `#^...$#` autour. | J'ai remplacé les motifs de `routes.php` par des adresses simples avec `{id}`. | Modifier les deux fichiers ensemble et tester après le changement. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, les routes à paramètres nommés.
- **Démarche suivie** : j'ai modifié `router.php` en ajoutant la fonction `construire_motif()`, et `routes.php` en mettant des routes simples à écrire. `construire_motif()` ne convertit rien et ne touche pas à la requête : elle transforme la route en expression régulière (`/equipements/{id}` devient `#^/equipements/([0-9]+)$#`). C'est `preg_match` qui compare ce motif à l'adresse demandée, et la conversion en entier se fait dans `repartir()`. J'ai repris la fonction du brouillon de l'IA, parce que c'était la plus simple pour comprendre le fonctionnement et atteindre l'objectif.
- **Résultat** (captures dans `journal/seance-03/captures/`) : les routes fonctionnent avec `{id}` (tests `curl` lancés par l'IA sur une copie : 200, 302, 404, 405 et 409 comme attendu).
- **Limites constatées** : un nom absent de `$contraintes`, comme `{slug}`, reçoit le motif `[^/]+` (un texte sans `/`). La route correspond, mais `intval` change le texte en `0` et l'action reçoit `0` au lieu du texte. On obtient donc une erreur 404 sur la fiche d'un équipement.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

*Réponses écrites avec mes mots, après une révision et une correction avec l'IA (échange n° 8) : elles ne sont donc pas « sans IA ».*

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> `index.php` dans `public/` : tout passe par là. Le code se charge et le routeur choisit l'action. En séance 2, chaque page était appelée directement et devait répéter les inclusions, la connexion et les contrôles. Maintenant c'est écrit une seule fois, et c'est réutilisable. Le dossier `public/` permet de protéger les fichiers qui n'y sont pas.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le serveur ne peut envoyer que ce qui est dans sa racine. Les autres dossiers sont en dehors, donc personne ne peut les obtenir.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `REQUEST_URI` contient le chemin et les paramètres. Grâce à `parse_url`, on peut isoler le chemin.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 veut dire qu'aucune route ne correspond à l'adresse. 405 veut dire que l'adresse existe, mais pas avec cette méthode.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` met de côté tout ce qui devrait être affiché, au lieu de l'envoyer au navigateur. `ob_get_clean()` rend ce texte sous forme de chaîne et vide le tampon. `vue()` peut ainsi fabriquer le contenu de la page, puis le placer dans le layout.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les requêtes SQL sont écrites dans les actions : la base et la logique sont mélangées, donc changer une requête oblige à modifier l'action. Les actions sont des fonctions globales : plus l'application grandit, plus elles sont difficiles à ranger.

---

## 9. Bilan

- **Une notion maintenant claire** : le point d'entrée unique et la différence entre 404 et 405. (évaluation proposée par l'IA)
- **Une notion encore floue** : la mise en tampon avec `ob_start()` et `ob_get_clean()`, et le rôle de `parse_url` par rapport à `rtrim`. (évaluation proposée par l'IA)
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 65 %
- **Trois limites de mon code actuel (pour la séance 4)** (relevées par l'IA) :
  1. Les requêtes SQL sont écrites dans les actions (`src/actions.php`), mélangées à la logique.
  2. `action_enregistrer()` fait tout à la fois : lecture du formulaire, validation, enregistrement et affichage.
  3. Les actions et les helpers sont des fonctions globales, sans organisation en objets.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | x |
| Écrire une expression régulière simple | ☐ | ☐ | x | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | x |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | x | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
