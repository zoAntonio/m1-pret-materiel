# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** | RANDRIANANDRIANINA Zo Heriniaina Antonio |
| **Date** | 28/12/2026 |
| **Durée réelle** | 2h50 |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 6d22f3e |
| **Système et version de PHP** | Windows 11, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | x | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | x | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | J'ai complété `app/Core/Database.php` et commencé `app/Models/Equipement.php` (`trouver`, puis les autres méthodes). L'IA a corrigé et terminé `tous`, `disponibles`, `estDisponible` et `decompte` à ma demande. | `tous` levait un `TypeError` (`query()` ne prend pas de paramètres) ; `estDisponible` utilisait `$this->id` et une colonne qui n'existe pas. | Requête préparée (`prepare` puis `execute`) pour la recherche ; `estDisponible(int $id)` statique, sur l'état de l'équipement (avec l'IA). |
| | 2 | J'ai déplacé `config.php` dans `config/`, complété `app/autoload.php` et `public/index.php`, puis écrit `essai.php`. L'IA a corrigé `init.php`, le préfixe du chargeur et les `require` de `essai.php`. | `php init.php` échouait (`src/config.php` introuvable) et je ne comprenais pas comment le chargeur trouve les classes. | `init.php` charge `config/config.php` et l'autoload ; préfixe `App\` ; explication du chargeur par l'IA. |
| | 3 | J'ai commencé `Request`, `Router` et `Controller`. L'IA m'a aider à faire la partie 3 à ma demande : classes, contrôleurs, modèle `Pret`, routes, vues déplacées dans `app/Views/`, `src/` et `templates/` supprimés. | | |
| | 4 | J'ai commencé `tests/modeles.php` (fichier temporaire, connexion, `verifier`). L'IA a ensuite écrit le script à ma demande, et modifié `config/config.php` et `app/Core/Database.php`. | Ma version ouvrait une connexion à part : les modèles auraient utilisé la vraie base. | `define('DB_FILE', …)` avant la configuration (avec l'IA). |
| | 5 | J'ai demandé à l'IA de m'aider dans ma demande la règle des 14 jours et deux tests, puis lancé l'audit avec `grep`. | La commande `grep` du TP pour `$_GET` et `$_POST` ne peut rien trouver. | Guillemets simples autour du motif (avec l'IA). |
| | 6 | J'ai demandé à l'IA de me creer le validateur le défi A : `app/Core/Validateur.php`, j'ai ensuite implementé et utilisé dans `Pret::valider()`, et un test de plus. | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : Static devant une methode veut dire que la methode appartient à la classe et non à l'objet. On l'appelle sur sa classe comme Database::connexion(). 
self: sert à utiliser la classe elle-meme , et pour les elements statiques. 
this: est utiliser pour les objet pour acceder à leurs proprietes et methodes d'instance. 

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur la premiere fois qu'on utilise une classe qui n'est pas encore chargée. Si le nom du fichier ne correspond pas au nom de la classe. la fonction ne trouve pas le fichier et ne charge rien. Une erreur affiche alors class not found.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La methode erreur() est public car le routeur doit l'appeler. Si aucune route ne correspond à la demande ou qu'une requete est mauvaise , alors aucun controleur n'a ete choisi pour ça; Le routeur cree donc un controller pour pouvoir rediriger et appeler la vue() , php protege ces fonctions donc il est indispensable d'avoir un controleur pour ca. Seul les controleurs s'en servent. 

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les parties qui sont impossible à etst sont ceux du Controleurs et du routeur. Les vues aussi (HTML)

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Pour que la regle soit implementer , il a fallu modifier que Pret.php. Pour la seance 2 , il fallait modifier le formulaire.php avec le HTML et SQL , ici on ne rajoute qu'une nouvelle condition dans la fonction valider pour que tous soit fait.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 14 écrites, 14 réussies (lancé par l'IA) | Oui (au moins 8) |
| `grep -rn "Database" app/Controllers app/Views` | Rien (lancé par l'IA) | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Rien  | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Rien. Mais entre guillemets doubles la commande ne trouve jamais rien ; relancée avec des guillemets simples : rien aussi | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Mêmes codes qu'à la séance 3  | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 1 fichier pour la règle, `app/Models/Pret.php`. `tests/modeles.php` a aussi reçu deux vérifications (14 jours acceptés, 15 refusés).
- **Même modification dans la séance 2 : fichiers concernés** : 1 fichier, `seance-02/formulaire.php`, où la validation est mêlée à la lecture du formulaire, au SQL et au HTML.
- **Conclusion sur la séparation des responsabilités** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1 (guidé). 30min durée. 
- **Essai seul avant le prompt (durée, résultat)** : essai fait, 12 min : `trouver` correcte ; `tous`, `disponibles` et `estDisponible` écrites avec des erreurs, `decompte` commencée.
- **Prompt envoyé** : j'ai demandé de vérifier mes fonctions et de les corriger et me donner une explication sur les erreurs.
- **Réponse retenue (résumé)** : `tous` en requête préparée avec `LIKE` ; `estDisponible(int $id)` statique, sur l'état de l'équipement ; `decompte` avec `FETCH_KEY_PAIR` ; guillemets simples autour de `'Disponible'`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test en ligne de commande par l'IA des méthodes du modèle, résultats conformes aux données de `schema.sql`.
- **Apprentissage (une phrase, avec vos mots)** : une methode static est uiliser pour la classe. on utilise self pour ça. Et this pour les objets courant et les proprietes et methode d'instances. 

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1 (guidé). Correction faite par l'IA à ma demande
- **Essai seul avant le prompt (durée, résultat)** : essai fait 15min , durée non notée : `config.php` déplacé, chargeur et `essai.php` écrits ; `php init.php` échouait.
- **Prompt envoyé** : j'ai envoyé le message d'erreur et demandé de corriger ce que j'avais modifié, avec une note sur ce qui n'avait pas fonctionné ; puis demandé la réponse à la question sur le chargeur.
- **Réponse retenue (résumé)** : correction de `init.php`, du préfixe du chargeur et des `require` de `essai.php` ; explication du chargeur. Ma réponse à la question de la partie 2 reprend cette explication.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `php init.php` puis `php essai.php` lancés par l'IA : 4 équipements affichés.
- **Apprentissage (une phrase, avec vos mots)** : autoload nous permet d'eviter de faire des include a tous moments et de charger en une seule fois les objets que l'on utilise. Et aussi pouvoir faciliter la recherce de l'emplacement du fichier grace à son formattage. 

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2 (semi-guidé). Partie faite par l'IA à ma demande. Duree de la partie (52 min)
- **Essai seul avant le prompt (durée, résultat)** : 18 minutes
- **Prompt envoyé** : « Guide moi pour la partie 3 et donne-moi l'explication de chaque chose que l'on va faire, à chaque modification. » (avant cela : explication du cahier des charges, puis de la différence entre méthode et fonction).
- **Réponse retenue (résumé)** : `Request`, `Controller`, `Router`, les trois contrôleurs, le modèle `Pret` et la table des routes ; aides d'affichage dans `app/helpers.php` ; vues déplacées, avec `layout.php`, `accueil.php` et `liste.php` adaptées.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : par l'IA, sur des copies du projet : 18 requêtes comparées à la séance 3 (mêmes codes HTTP et redirections) et recherche de SQL, HTML et `$_GET`/`$_POST` mal placés (aucun résultat).
- **Apprentissage (une phrase, avec vos mots)** : Dans Core on a les outils de base : Request qui permet de lire ce que le visiteur envoie. Router qui permet d'aller dans l'adresse. Controller qui redirige alimente les vues et organise les erreurs. Database pour ouvrir une connexion. 
C'est dans les models qu'on mets les regles et les SQL , les Vues pour le html , et Controleurs pour lier les 2. 
Autoload , route , helpers , servent à lister les adresses , charger les classes et aider à l'affichage. 


### Échange n° 4

- **Partie / niveau** : partie 4, niveau 2 (semi-guidé). Script écrit par l'IA à ma demande. (duree : 24 min)
- **Essai seul avant le prompt (durée, résultat)** : 11 minutes : fichier temporaire, connexion PDO et fonction `verifier` commencées, sans vérification.
- **Prompt envoyé** : « Écris-moi maintenant les tests à faire pour la partie 4 car j'ai déjà écrit pendant 11 minutes le fichier temporaire la creation de la base et aussi la fonction verifier »
- **Réponse retenue (résumé)** : script avec 11 vérifications sur une base temporaire ; `DB_FILE` redéfinissable dans `config.php` ; `Database::fermer()`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : 11 `OK` et code de sortie 0, vraie base inchangée, code de sortie 1 sur une copie avec une règle cassée.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 5

- **Partie / niveau** : partie 5, niveau 2 (semi-guidé). 
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Aide moi à implémenter la partie 5. »
- **Réponse retenue (résumé)** : règle des 14 jours dans `Pret::valider()`, deux vérifications de plus, audit des dépendances.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : par l'IA : 13 `OK`, trois audits sans résultat, commande `grep` contrôlée sur `Request.php`.
- **Apprentissage (une phrase, avec vos mots)** : Grace à ce systeme de rangement , on gagne du temps à faire rajouter des modification.  

### Échange n° 6

- **Partie / niveau** : partie 6, niveau 3 (défi A). Brouillon écrit par l'IA à ma demande.
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Aide moi pour la partie 6 défi A, en m'orientant »
- **Réponse retenue (résumé)** : classe `Validateur` réutilisable ; les règles propres au prêt restent dans `Pret`.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : par l'IA : 882 combinaisons avec les mêmes messages avant et après, 14 `OK`.
- **Apprentissage (une phrase, avec vos mots)** : La reutilisation de Validateur facilite grave la lecture du code et aussi sa reutilisation. 


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `TypeError: PDO::query(): Argument #2 ($fetchMode) must be of type ?int, array given` (`app/Models/Equipement.php`, ligne 17) | J'ai passé les paramètres de la recherche à `query()`, qui ne les accepte pas. | `prepare()` puis `execute()` avec le paramètre. | Utiliser `prepare` et `execute` dès qu'une requête reçoit une valeur. |
| Aucun message (vu à la relecture) : la recherche dans `tous` ne trouvait que la désignation exacte. | J'ai comparé avec `=`. | `LIKE` avec `%` avant et après le texte cherché. | Tester avec une partie d'un mot, par exemple « rasp ». |
| Aucun message (vu à la relecture, fonction pas encore exécutée) : `estDisponible` (`app/Models/Equipement.php`). | Méthode non statique, `$this->id` qui n'existe pas et colonne `date_retour` absente de la table `prets`. | `static estDisponible(int $id)`, qui lit `equipements.etat`. | Vérifier les noms de colonnes dans `schema.sql` et exécuter chaque méthode après l'avoir écrite. |
| `Fatal error: Uncaught Error: Failed opening required 'D:\ITU\M1\projets\m1-pret-materiel\seance-04/src/config.php'` (`init.php`, ligne 2) | J'avais déplacé `config.php` dans `config/`, mais `init.php` chargeait encore l'ancien chemin. | `init.php` charge `config/config.php` et `app/autoload.php`, puis utilise `Database::connexion()`. | Après un déplacement, chercher tous les `require` qui visent l'ancien chemin. |
| Aucun message (vu à la relecture, avant exécution) : `essai.php` n'avait aucun `require`. | `use` ne charge rien : le chargeur n'était pas enregistré. | Ajout des `require` de `config/config.php` et `app/autoload.php`. | Tout script lancé directement doit charger la configuration et l'autoload. |
| Aucun message (vu à la relecture, avant exécution) : préfixe `App\Models\` dans `app/autoload.php`. | `Equipement` aurait été cherché dans `app/Equipement.php`. | Préfixe `App\`. | Le préfixe `App\` correspond au dossier `app/`, le reste du nom au chemin. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, classe de validation.
- **Démarche suivie** : brouillon généré par l'IA. Messages de `valider()` enregistrés avant la modification, puis comparés après.
- **Résultat** (captures dans `journal/seance-04/captures/`) : `App\Core\Validateur` (règles `obligatoire`, `email`, `date`) utilisé par `Pret::valider()` ; messages identiques sur 882 combinaisons, 14 tests réussis (lancés par l'IA).
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Modele : lit et ecrit les donnees , il sert à mettre en oeuvre les regles. Vue : affiche les donnees recuperer dans modele en HTML. Controleur recoit la demande et prends les data depuis le modele et choisit la vue. 

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Un modele ne connait pas le HTML ni la requete du web , une vue n'accede jamais à la base de donnees donc il est indispensable d'utiliser le model et la vue à travers un controleur. 

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le charger automatique autoload c'est PHP l'appelle quand on utilise une classe pas encore chargee , ça minimise les require un par un qui font que ralonger le code. 

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Tester un modele sans navigateur permet d'etre rapide et automatique et repetable. On y verifie directement certaines regles , sur une bdd temporaires sans toucher aux vrais donnees. 

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> La methode static on l'appelle sur la classe sans creer l'objet. (Database::connexion()); Methode d'instance : on l'appelle sur un objet et elle utilise this. ($request->chemin())

**6. Deux limites de ce MVC fait maison**

> Le routeur est ecrits à la main , c'est à nous de le corriger et de le faire evoluer. Il manque encore des protections. 

---

## 9. Bilan

- **Une notion maintenant claire** : la séparation entre modèle, vue et contrôleur. Pour ajouter la règle des 14 jours, je n'ai eu à modifier que le modèle `Pret.php` (plus les tests).
- **Une notion encore floue** : le routeur, surtout comment il transforme une adresse comme `/equipements/{id}` et choisit le bon contrôleur.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-04/app/Core/Router.php`, ligne 46 (la fonction fléchée qui construit l'expression régulière).
- **Part du travail assistée par l'IA** (estimation en %) : environ 70 %. J'ai commencé les premières parties moi-même, et l'IA a écrit une grande partie du code des parties 3 à 6.
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur (`Router.php`).
  2. Le chargeur automatique (`autoload.php`), que Composer peut fournir.
  3. La validation des formulaires (`Validateur.php`).
- **Question à poser en début de séance 5** : si une bibliothèque fait le routage et le chargement automatique, qu'est-ce qu'il nous reste à écrire nous-mêmes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | x | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
