# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** | RANDRIANANDRIANINA Zo Heriniaina Antonio |
| **Date** | 29/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Installer une dépendance avec Composer | ☐ | ☐ | ☐ | x |
| Charger ses classes avec Composer (PSR-4) | ☐ | x | ☐ | ☐ |
| Déclarer des routes avec un micro-framework | ☐ | x | ☐ | ☐ |
| Lire la requête et produire la réponse avec Flight | x | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | x | ☐ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main notés à la fin de la séance 4.

1.
2.
3.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18h10 | 1 (17 min) | Section `autoload` PSR-4 dans `composer.json`, `composer dump-autoload`, suppression de `app/autoload.php`, inclusion de `vendor/autoload.php` dans `public/index.php`, `init.php` et `tests/modeles.php`, ajout de `vendor/` au `.gitignore` | Clé vide et virgule en trop dans `composer.json` ; mauvais chemin vers `vendor/autoload.php` dans `public/index.php` et `init.php` | Clé `psr-4` et virgule retirée ; chemin remplacé par `__DIR__ . '/../vendor/autoload.php'` dans `index.php` et `__DIR__ . '/vendor/autoload.php'` dans `init.php` |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : Le composer.lock contient la version exacte de chaque paquet installé avec les endroits où les telecharger. C'est grace à lui qu'on peut savoir la version qu'accepte notre systeme. C'est pour que tout le monde aussi installe la meme version. La difference entre composer install et composer update , composer install installe les versions notees dans le lock. Composer update cherche les versions les plus recentes permises par composer.json. 

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : Flight. Avec int $id , le message obtenu est ypeError: Demo::voir(): Argument #1 ($n) must be of type int, string given, called. Une URL est du texte donc Flight transmet "2" et non 2. 

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Résultats des tests

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `php tests/modeles.php` (nombre de vérifications réussies) | 14 vérifications réussies après la partie 1 | Oui |
| `GET /` | 200, page d’accueil | Oui |
| `GET /equipements` | 200, liste | Oui |
| `GET /equipements/2` | 200, détail | Oui |
| `GET /equipements/abc` | 404, page d’erreur | Oui |
| Code HTTP d’une redirection, comparé à la séance 4 | 303 avec Flight ; 302 à la séance 4 (`header('Location: …')`) | Différent |
| Recherche de `$_GET`, `$_POST`, `$_SERVER` dans les contrôleurs | Aucune occurrence | Oui |

---

## 4. Comparaison et lecture du code (parties 4 et 5)

### Tableau de comparaison

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` | Faite par Flight ; chemin lu avec `Flight::request()->url` pour le menu | 11 |
| Correspondance des routes | Table de routes et boucle `Router::repartir()` | `Flight::route()` | 25 |
| Paramètres d'URL | `construire_motif()` et conversion par `intval` | `@id:[0-9]+` ; paramètre reçu en `string`, converti avec `(int)` | 13 |
| Lecture de GET et POST | `Request::get()`, `post()` et `nettoyer()` | `Flight::request()->query` et `->data` ; nettoyage gardé dans `texte()` | 10 |
| Rendu des vues | `Controller::vue()` avec `ob_start()` et `require` | `Flight::render()` appelé deux fois dans `afficher()` | 5 |
| Réponses 404 et 405 | Fin de `repartir()` et `Controller::erreur()` | 404 par `Flight::map('notFound')` et `erreur()` ; 405 géré par Flight | 5 |
| Redirection | `Controller::rediriger()` avec `header()` (302) | `Flight::redirect()` (303) | 5 |
| Chargement des classes | `app/autoload.php` avec `spl_autoload_register` | PSR-4 de Composer, déclaré dans `composer.json` | 11 |

**Conclusion** (fonctions prises en charge par le micro-framework, éléments restant à votre charge) :

### Expérience de la partie 5

- **Comment Flight transforme `@id:[0-9]+` en expression régulière** (fichier, ligne) :
- **Code observé pour `GET /prets/3/retour`, et endroit du code source qui le décide** :
- **Code HTTP par défaut d'une redirection, et endroit du code source** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : j'ai commencé à 18h10 , 17 min 
- **Prompt envoyé** : « Que devrais je mettre ici. » 
- **Réponse retenue (résumé)** : la clé est `psr-4` et la virgule finale est à retirer ; `composer.lock` fige les versions exactes et se versionne pour installer les mêmes partout ; `install` suit le lock, `update` cherche des versions plus récentes et le réécrit. L'IA a aussi signalé le mauvais chemin vers `vendor/autoload.php`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Re-ecrit le chemin pour mener vers le vendor. 
- **Apprentissage (une phrase, avec vos mots)** : composer install permet d'installer la bonne version qui est partager. composer update mets à jour notre composer selon la version dans composer lock. et aussi la limite afficher dans composer.json

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1 (guidé) ; 
- **Essai seul avant le prompt (durée, résultat)** : 18h43 (16 min)  
- **Prompt envoyé** : « Aide moi à faire fonctionner le code que j'ai mis en place.  »
- **Réponse retenue (résumé)** : l'IA a écrit le code : les six routes Flight et `notFound` dans `config/routes.php`, les contrôleurs sans héritage, les fonctions `texte`, `afficher` et `erreur` dans `helpers.php`, suppression de `Router.php`, `Request.php` et `Controller.php`, remplacement de `Flight::run()` par `Flight::start()`. Une partie de la partie 3 est donc aussi faite par l'IA.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : par l'IA, requêtes `curl` sur une copie du projet et `php tests/modeles.php`
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Fatal error: Uncaught Error: Failed opening required 'D:\ITU\M1\projets\m1-pret-materiel\seance-05\config/../../vendor/autoload.php' (include_path='C:\xampp\php\PEAR') in D:\ITU\M1\projets\m1-pret-materiel\seance-05\public\index.php:3` | `RACINE` désigne déjà `seance-05/`, donc `RACINE . '/../vendor'` remonte un niveau trop haut | `require __DIR__ . '/../vendor/autoload.php';` | Vérifier de quel dossier part le chemin ; tester l'application, pas seulement `tests/modeles.php` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Décrivez l'apport de Composer à un projet PHP.**

> 

**2. Pourquoi ne versionne-t-on pas `vendor/` mais on versionne `composer.lock` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Quel comportement de Flight a différé de votre routeur de la séance 4 ?**

> 

**5. Citez deux éléments que Flight ne fournit pas et que votre application doit toujours écrire.**

> 

**6. Citez une raison d'utiliser un micro-framework et une raison de s'en passer.**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 6** :
- **Installation de Docker** (`docker --version`, `docker run hello-world` ; en cas de problème : message exact, système et version) :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Installer une dépendance avec Composer | ☐ | ☐ | ☐ | ☐ |
| Charger ses classes avec Composer (PSR-4) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec un micro-framework | ☐ | ☐ | ☐ | ☐ |
| Lire la requête et produire la réponse avec Flight | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Chargement des classes par Composer (PSR-4), plus de chargeur maison
- [ ] Les six routes fonctionnent avec Flight
- [ ] Aucun accès direct à `$_GET`, `$_POST`, `$_SERVER` dans les contrôleurs
- [ ] Modèles de la séance 4 inchangés, tests réussis
- [ ] Tableau de comparaison complété
- [ ] Expérience de la partie 5 décrite dans le journal
- [ ] Journal rempli : étapes, journal IA, erreurs, tests, auto-évaluation
- [ ] Journal poussé dans `journal/seance-05/` du dépôt public, numéro ETU renseigné
- [ ] Tag `seance-05` créé et poussé
