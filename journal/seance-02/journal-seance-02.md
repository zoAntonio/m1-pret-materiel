# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** | RANDRIANANDRIANINA Zo Heriniaina Antonio |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2h40min |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 7c4dc88 |
| **Système et version de PHP** | Windows - PHP 8.2 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | x | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | x | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | x |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 39 min (durée) | 1 | J'ai lu les instructions, la démarche et le guide de l'IA, ainsi que la documentation de la préparation PHP, pour avoir des indices sur quoi compléter. J'ai rempli `schema.sql`, `db.php` et `init.php`, puis lancé `php init.php`. | Le driver: je l'écrivais comme un DSN avec host et nom de base. Le fetch: `COUNT(*)` ne donnait pas la bonne valeur, il renvoyait un tableau. | Pour le driver, j'ai consulté le modèle du TP pour savoir quel type de driver utiliser. Pour le fetch, j'ai demandé à l'IA de m'aider à comprendre ce qui était renvoyé et quelle solution choisir. |
| 12 min (durée) | 2 | J'ai complété `liste.php`: `query` pour récupérer les équipements, `fetchAll` pour avoir toutes les lignes, `foreach` pour lire les résultats du tableau, et `e()` pour afficher les valeurs. | `fetch()` ne renvoyait qu'une seule ligne, donc le `foreach` ne lisait pas le bon tableau et des erreurs apparaissaient. | J'ai collé les erreurs à l'IA, qui m'a indiqué la ligne fautive et la cause. J'ai ensuite corrigé en utilisant `fetchAll()`. |
| 50 min (durée) | 3 | J'ai commencé `formulaire.php` moi-même, avec les indices de l'IA: test de la méthode POST (`$_SERVER['REQUEST_METHOD']`), tableau `$erreurs`, lecture des champs avec `trim()` et `?? ''`, validation du nom, de l'e-mail (`filter_var`) et des dates, puis une première version de la transaction et de la redirection. Mon temps étant écoulé, l'IA a écrit la version complète: validations séparées, vérification de la disponibilité par requête préparée, transaction (prêt + état « Prêté »), redirection vers `liste.php`, affichage des erreurs, valeurs conservées avec `e()`, présélection `?equipement=N`. | Confusion entre `query()` et `prepare()` + `execute()` (méthode de lecture chaînée au mauvais endroit); noms de colonnes de `prets` devinés au lieu de lire `schema.sql` (`nom`, `designation` n'existent pas); casse de `'Disponible'` dans le `WHERE`. | J'ai relu `schema.sql` pour les colonnes, puis j'ai demandé à l'IA de faire la version complète. Elle a aussi testé avec `curl`; je dois refaire les tests dans le navigateur. |
| 20 min (durée) | 4 | J'ai écrit `detail.php` moi-même en m'inspirant des codes précédents. Quand des erreurs apparaissaient, j'ai demandé à l'IA (Claude) de m'expliquer le problème. | Les différences entre `query()` et `prepare()`, et les types de retour des méthodes, que je ne connaissais pas. | J'ai compris les erreurs avec l'explication de l'IA et corrigé requête par requête. À la fin, la correction du bouton a été faite directement par l'IA. |
| 15 min (durée) | 5 | J'ai copié l'en-tête et les dépendances du pied de page depuis le HTML des pages vers `inc/header.php` et `inc/footer.php`, puis je les ai inclus petit à petit dans chaque page. Le titre est défini dans chaque page; l'`include` lit simplement la variable. | L'insertion des `include`: la variable du titre n'arrivait pas dans le fichier inclus. | Pour transmettre la variable à la page incluse, il faut la déclarer avant l'`include`: j'ai déplacé la déclaration au-dessus. |
| 13 min (durée) | 6 | J'ai fait l'expérience A (injection SQL avec `' OR '1'='1` sur la recherche, puis correction par requête préparée) et l'expérience B (faille XSS avec `<script>alert('XSS')</script>` comme nom d'emprunteur, puis correction avec `e()`). Détails dans la section 4. | (non précisé) | (non précisé) |
| 20 min (durée) | 7 | Défi D: tableau de bord sur `index.php`, une requête `GROUP BY etat` avec `COUNT(*)`, une carte par état. | `fetch()` au lieu de `fetchAll()` (même erreur qu'en partie 2); `</div>` en trop. | Remplacé par `fetchAll()`, structure HTML corrigée. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Le premier lancement initialise et crée le fichier sqlite s'il n'existe pas. Le second ne crée plus le fichier: il supprime les tables déjà présentes (les tables existent déjà, donc elles sont détruites) puis les réécrit, ce qui réinitialise les données. `PDO::ERRMODE_EXCEPTION` joue le rôle de celui qui capture les erreurs et donne l'information de ce qui ne fonctionne pas correctement. Il aide beaucoup à identifier les erreurs. On ne versionne pas le fichier sqlite parce que c'est une base de données: on doit simplement la lire et l'écrire via le programme, et pas la versionner comme un fichier normal.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a pas de différence: `<?= ?>` n'est qu'une écriture raccourcie de `echo`; comme ça, pas de guillemets et pas de concaténation.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après un enregistrement réussi, le serveur redirige vers `liste.php`. Le navigateur affiche donc une page obtenue en GET, et F5 recharge simplement la liste: le formulaire n'est pas renvoyé et aucun prêt n'est créé en double. Sans redirection, la page affichée serait le résultat du POST; F5 renverrait les mêmes données (le navigateur demande de confirmer le renvoi du formulaire). Dans mon code, le second envoi serait refusé car l'équipement est déjà « Prêté » (vérification de disponibilité); sans cette vérification, le prêt serait enregistré une deuxième fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Les lignes identiques étaient l'en-tête, le HTML des dépendances (les feuilles de style, etc.) et le pied de page (nombre exact de lignes non précisé). `include` peut reprendre les variables de la page qui l'inclut: il permet donc d'être lu à l'endroit de cette page. `require` est comme une boîte à outils: la page ne s'affiche pas là, mais on peut utiliser les fonctions qui s'y trouvent. Dans le partage de variables entre fichiers, il y a plusieurs choses fragiles, par exemple la possibilité d'injection malveillante.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non, une requête préparée ne suffit pas. Elle protège contre l'injection SQL: les valeurs sont envoyées séparément de la requête, donc `' OR '1'='1` est traité comme du texte et jamais comme du SQL. Elle ne protège pas contre le XSS, car le texte stocké en base reste tel quel et devient dangereux quand on l'affiche en HTML.
>
> Les deux protections ne sont pas interchangeables, car elles protègent deux endroits différents:
> - La requête préparée protège la **frontière entre le PHP et la base de données**. Elle empêche une entrée de modifier la requête SQL.
> - L'échappement HTML (`htmlspecialchars` dans `e()`) protège la **frontière entre le PHP et le navigateur**. Il transforme `<` en `&lt;`, donc le navigateur affiche le texte au lieu de l'exécuter.
>
> Avec une requête préparée seule, le nom `<script>…` est enregistré proprement mais s'exécute à l'affichage. Il faut donc les deux: requête préparée à l'entrée de la base, échappement à l'affichage.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | (testé avec `curl` par l'IA, pas encore dans le navigateur) 4 erreurs affichées: nom, e-mail, date de sortie, date de retour. | Oui |
| E-mail invalide | (testé avec `curl` par l'IA) message « L'e-mail n'est pas valide. »; nom, e-mail, dates et remarques restent dans les champs; `<b>` saisi dans les remarques affiché échappé. | Oui |
| Retour antérieur à la sortie | (testé avec `curl` par l'IA) message « Le retour prévu ne peut pas être antérieur à la date de sortie. » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | (testé avec `curl` par l'IA) redirection 302 vers `liste.php`, prêt ajouté en base, équipement passé à « Prêté », retiré de la liste déroulante. Dans le navigateur, j'ai vérifié que la redirection après un prêt fonctionne. | Oui |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql_execute = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : `Caméra`. La requête est `... LIKE '%Caméra%' ...` et seul l'équipement correspondant s'affiche.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : tous les équipements s'affichent, y compris ceux qui ne correspondent pas.
  - Explication : le `'` saisi ferme la chaîne SQL, puis `OR '1'='1` ajoute une condition toujours vraie. Le `WHERE` laisse alors passer toutes les lignes. L'utilisateur a modifié la structure de la requête, pas seulement la valeur recherchée.
- **Correction appliquée** (copiez la ligne de code) : `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'); $stmt->execute(['%' . $q . '%']);`
- **Résultat après correction** : la même recherche ne renvoie aucun équipement. Le texte `' OR '1'='1` est cherché comme une désignation, et aucune ne le contient.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : dans `detail.php`, `<?= $pret['emprunteur'] ?>` à la place de `<?= e($pret['emprunteur']) ?>`. Dans mon code, c'est `afficher_emprunteur()` qui renvoie la valeur brute quand `FAILLES_ACTIVES` est vrai.
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : à l'ouverture de la page de l'équipement, une boîte d'alerte « XSS » s'affiche. Le nom n'apparaît pas dans l'historique.
- **Explication** : sans échappement, le navigateur lit `<script>` comme une vraie balise HTML et exécute le code. Un attaquant pourrait voler des cookies, rediriger l'utilisateur ou modifier la page, et le code s'exécute chez chaque visiteur de la page.
- **Correction appliquée et résultat** : remettre `e()`, donc `<?= e($pret['emprunteur']) ?>`. Au rechargement, la page affiche le texte `<script>alert('XSS')</script>` tel quel dans l'historique, sans alerte. En source, on voit `&lt;script&gt;…`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) : 17 min. J'ai lu les instructions, la démarche et la documentation de la préparation PHP pour avoir des indices.
- **Prompt envoyé** : « J'ai rempli le schema.sql, mais pour db.php je ne sais pas quoi mettre. » Puis la même démarche pour `init.php`, et les messages d'erreur collés au fur et à mesure.
- **Réponse retenue** (résumé) : le DSN SQLite contient seulement le nom du driver, `:` et le fichier (pas de host ni de nom de base, contrairement à MySQL); `FETCH_ASSOC` donne les lignes avec les noms de colonnes; `ERRMODE_EXCEPTION` signale les erreurs; `exec` pour écrire, `query` pour lire; une méthode de lecture qui renvoie directement une valeur pour `COUNT(*)`.
- **Réponse rejetée ou modifiée**, avec la raison : (non précisé)
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : exécution de `php init.php` et lecture des messages d'erreur; relecture du modèle du TP.
- **Apprentissage** (une phrase, avec vos mots) : il y a `FETCH_ASSOC` pour récupérer les données (forme des lignes lues); `ERRMODE_EXCEPTION` prend en compte les problèmes de la connexion avant de poursuivre; pour le driver de SQLite, on ne met ni host ni nom de base, contrairement aux DSN d'autres bases.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1 (guidé)
- **Essai seul avant le prompt** : 11 min.
- **Prompt envoyé** : les messages d'erreur de `liste.php` collés tels quels (« Trying to access array offset on value of type int », « Cannot access offset of type string on string »).
- **Réponse retenue** : la ligne fautive est la ligne 5, `fetch()` ne lit qu'une ligne alors que le `foreach` attend toutes les lignes; il faut une autre méthode de l'objet résultat qui les renvoie toutes.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : correction en `fetchAll()`, puis relecture du code.
- **Apprentissage** : `fetch()` lit une seule ligne, `fetchAll()` lit toutes les lignes; sur un tableau d'une seule ligne, le `foreach` parcourt les colonnes et non les lignes.

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2 (semi-guidé). Réponse directe demandée, sans passer par les méthodes: j'ai demandé à l'IA d'écrire `formulaire.php` en entier parce que mon temps était écoulé.
- **Essai seul avant le prompt** : 10 minutes puis plusieurs allers-retours d'indices (squelette POST, tableau d'erreurs, validations, transaction). Mon dernier code avait encore des erreurs (colonnes inexistantes dans le `INSERT`, requête de disponibilité mal écrite).
- **Prompt envoyé** : « Cette fois mon temps est écoulé, il faut que tu remplisses toutes les conditions de cette partie. Fais-le et explique-moi ensuite ce que tu as fait. Fais aussi les tests et dis-moi les résultats. »
- **Réponse retenue** : `formulaire.php` complet réécrit par l'IA, tests faits par l'IA avec `curl` (à refaire moi-même dans le navigateur).
- **Réponse rejetée ou modifiée** : (à compléter)
- **Vérification effectuée** : (à compléter, tests dans le navigateur)
- **Apprentissage** : (à compléter avec mes mots)

### Échange n° 4

- **Partie / niveau** : partie 4, niveau 2 (semi-guidé). Indices pendant la partie; à la fin, correction directe demandée par moi (« Corrige moi ce qui ne va pas maintenant »), une fois que le code fonctionnait, pour avoir un code propre à reprendre plus tard.
- **Essai seul avant le prompt** : 19 minutes. Mon code ne fonctionnait pas: une erreur s'affichait et je devais la comprendre.
- **Prompt envoyé** : l'erreur « Warning: Trying to access array offset on value of type bool » collée telle quelle (lignes 53 et 56 de `detail.php`); la question de savoir si ma façon de désactiver le bouton était correcte; la demande de relecture de mon code corrigé; puis « Corrige moi ce qui ne va pas maintenant ».
- **Réponse retenue** : `query()` ne prend pas de paramètre `?`, il faut `prepare()` puis `execute()`; le test 404 doit venir avant tout accès à `$equipement[...]` et couvrir `false` et `null`; le bouton « Emprunter » doit être un `<a>` placé dans un `if` pour disparaître, pas un `disabled`; affichage « rendu le … » ou « en cours » selon `date_retour_effective`. La dernière correction (bouton dans un `if`, date de retour) a été écrite directement par l'IA.
- **Réponse rejetée ou modifiée** : (à compléter)
- **Vérification effectuée** : navigateur (j'ai testé la redirection après un prêt, qui fonctionne parce que j'ai modifié celle du formulaire); l'IA a aussi testé avec `curl` (`?id=999` et `?id=abc` donnent 404, équipement prêté sans bouton, « en cours » pour un prêt non rendu).
- **Apprentissage** : je commence à savoir quoi utiliser pour les requêtes et les méthodes de base. Certaines fonctions demandent quand même de consulter l'IA pour comprendre les erreurs et les problèmes du code.

### Échange n° 5

- **Partie / niveau** : partie 5, niveau 2 (semi-guidé).
- **Essai seul avant le prompt** : (non précisé)
- **Prompt envoyé** : « Comment je peux faire pour les titres ? » puis « Comment je passe la variable ».
- **Réponse retenue** : pour transmettre la variable à la page incluse, il faut la déclarer bien avant l'`include`.
- **Réponse rejetée ou modifiée** : (non précisé)
- **Vérification effectuée** : navigateur.
- **Apprentissage** : la variable doit être déclarée avant l'`include` pour que le fichier inclus puisse la lire.

### Échange n° 6

- **Partie / niveau** : partie 7, niveau 3 (défi D).
- **Essai seul avant le prompt** : 15 min. J'ai écrit la requête et le code de `index.php` moi-même, puis une erreur est apparue et j'ai demandé à l'IA.
- **Prompt envoyé** : mon plan (« trouver la requête, savoir quel composant j'utilise »), puis l'erreur « Cannot access offset of type string on string » (`index.php`, ligne 26), puis « Le défi est-il terminé ? », puis la question sur la limite de l'état vide.
- **Réponse retenue** : `GROUP BY` + `COUNT(*)` avec un exemple sur un autre cas; l'erreur vient de `fetch()` (une seule ligne) à remplacer par `fetchAll()`; retirer `designation` du `SELECT`, donner l'alias `nb`, équilibrer les `</div>`. Pour l'état vide, trois variantes comparées (PHP, SQL avec `LEFT JOIN`, limite assumée).
- **Réponse rejetée ou modifiée** : variante PHP pour l'état vide non retenue, je garde la limite. J'ai gardé les explications sur `GROUP BY`, `fetchAll()`, l'alias `nb`, la suppression de `designation` et le `</div>` en trop.
- **Vérification effectuée** : navigateur (rechargement de la page après correction); l'IA a lancé `php index.php` (3 cartes: Disponible 1, En panne 1, Prêté 2; 12 `<div` pour 12 `</div>`).
- **Apprentissage** : `GROUP BY` regroupe les lignes qui ont la même valeur et `COUNT(*)` compte chaque groupe; une requête de lecture de plusieurs lignes se lit avec `fetchAll()`, comme en partie 2; un `GROUP BY` ne renvoie que les valeurs présentes, donc un état à 0 n'apparaît pas.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PDOException: SQLSTATE[HY000] [14] unable to open database file` (`inc/db.php`, ligne 6) | J'avais mis dans le DSN des morceaux de syntaxe MySQL (`host=localhost;dbname=...`), puis un bout de chemin (`/../schema.sql`) collé devant `DB_FILE`. SQLite a reçu un chemin de fichier qui n'existe pas. | J'ai retiré ce qui était en trop: le DSN ne contient que le nom du driver, `:`, puis `DB_FILE`. | Pour SQLite, la base est un fichier: pas de host ni de nom de base. Partir du modèle du TP. |
| `PDOException: could not find driver` (`inc/db.php`, ligne 6) | J'avais écrit `pdo_sqlite` (nom de l'extension) au lieu du nom du driver dans le DSN. | J'ai corrigé le nom du driver. | Le nom du driver dans un DSN est sans préfixe `pdo_`; vérifier avec le modèle du TP. |
| `Error: Undefined constant PDO::ERRORMODE_EXCEPTION` (`inc/db.php`, ligne 7) | Faute d'orthographe dans le nom de la constante. | J'ai corrigé en `PDO::ERRMODE_EXCEPTION`. | Recopier le nom de la constante depuis la documentation PHP plutôt que de l'écrire de mémoire. |
| `Warning: Array to string conversion` (`init.php`, ligne 12), puis « Base créée : Array équipements » | La méthode de lecture renvoyait la ligne entière sous forme de tableau, alors qu'on attendait un nombre. | J'ai utilisé la méthode qui renvoie directement une valeur (la première colonne de la première ligne). | Se demander ce que renvoie la méthode (tableau ou valeur) avant de l'afficher; au besoin, regarder avec `var_dump`. |
| `Warning: Trying to access array offset on value of type int` (`liste.php`, lignes 56, 57, 58), puis `Fatal error: Uncaught TypeError: Cannot access offset of type string on string` (`liste.php`, ligne 56) | `fetch()` ne renvoyait qu'une seule ligne, donc le `foreach` parcourait ses colonnes: `$eq` valait un entier puis une chaîne, pas une ligne. | J'ai remplacé `fetch()` par `fetchAll()` à la ligne 5. | Se demander combien de lignes la méthode renvoie (une ou toutes) avant de la parcourir avec un `foreach`. |
| `Warning: Trying to access array offset on value of type bool` (`detail.php`, lignes 53 et 56) | Ma requête avait une méthode de lecture qui ne renvoyait pas la ligne attendue (j'ai utilisé `fetchColumn` alors qu'il fallait une méthode qui renvoie des lignes), donc la variable n'était pas un tableau et le code ne pouvait pas lire ses valeurs. La requête était aussi écrite avec `query()` alors qu'elle contenait un `?`. | J'ai utilisé `prepare()` puis `execute()`, avec la méthode de lecture adaptée. | Avant d'utiliser le résultat d'une requête, se demander ce que renvoie la méthode (une valeur, une ligne ou toutes les lignes). Tester l'existence avant de lire les clés. |
| Bouton « Emprunter » qui ne disparaît pas ni ne mène au formulaire (`detail.php`, ligne 72, `<button href="...">`) | J'ai cru qu'en changeant en `button` le problème disparaîtrait. Mais un `button` doit être de type `submit` et dépendre d'un formulaire. | J'ai remis un `<a>` dans un `if` (l'équipement doit être « Disponible »), plus simple que de modifier le formulaire. | Pour qu'un élément n'apparaisse pas, utiliser une condition `if`, pas `disabled`. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord sur `index.php`.
- **Démarche suivie** : une seule requête de regroupement, `SELECT COUNT(*) as nb, etat FROM equipements GROUP BY etat ORDER BY etat`, lue avec `fetchAll()`, puis une carte Bootstrap par état avec `foreach`. Corrections faites: `fetch()` remplacé par `fetchAll()` (erreur « Cannot access offset of type string on string », ligne 26), colonne `designation` inutile retirée du `SELECT`, alias `nb` à la place de `COUNT(*)`, `</div>` en trop retiré. Défi terminé en 20 minutes, dont 15 minutes seul avant le premier prompt.
- **Résultat** (captures dans `journal/seance-02/captures/`) : la page affiche une carte par état présent dans la base. Capture: (à compléter).
- **Limites constatées** : un état qui n'a aucun équipement (par exemple « En panne » à 0) n'a pas de ligne dans le `GROUP BY`, donc aucune carte n'est affichée. Je laisse cette limite telle quelle. Variante possible, non retenue: initialiser les trois états à 0 en PHP avant d'écraser avec les résultats.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> - GET pour lire et chercher : liste des équipements, et recherche dans la page liste.
> - POST pour créer, modifier, supprimer.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour la protection contre les injections SQL, il est préférable de faire des requêtes préparées.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> C'est encoder et faciliter la transformation en HTML de la variable (avec leur type).

**4. Pourquoi rediriger après un POST réussi ?**

> Il faut rediriger après la réussite d'un POST pour éviter qu'il refasse une autre entrée de données.

**5. Différence entre `include` et `require`**

> On utilise `require` pour ce dont on ne peut pas se passer et `include` pour ce qui est secondaire.
>
> - `include` : simple avertissement (warning), et la page continue de s'exécuter.
> - `require` : erreur fatale, et le script s'arrête.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> La logique métier et tout le cerveau de la page se trouvent dans une seule page, ce qui n'est pas facile à maintenir.
>
> Les données à afficher sont visibles par les balises PHP, ce qui n'est pas facile à repérer une fois que plusieurs variables sont utilisées.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre requête préparée et échappement HTML. La première protège la frontière PHP/base de données (injection SQL), le second celle PHP/navigateur (XSS), et les deux sont nécessaires. Je l'ai vu en vrai avec les expériences A et B. Aussi `GROUP BY` + `COUNT(*)` avec `fetchAll()`, grâce au défi D.
- **Une notion encore floue** : le rôle exact de `htmlspecialchars` (ma réponse d'auto-évaluation était imprécise: il transforme `<`, `>`, `&`, `"`, `'` en entités HTML, ce n'est pas un encodage du type de la variable), et pourquoi une requête préparée est plus sûre qu'une concaténation (j'ai donné la règle, pas l'explication). Aussi la différence entre `query()` et `prepare()` + `execute()`, qui m'a fait faire la même erreur plusieurs fois (parties 2, 4 et 7: `fetch()` au lieu de `fetchAll()`).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : (à compléter)
- **Part du travail assistée par l'IA** (estimation en %) : (à compléter). Repères: partie 3 (`formulaire.php`) écrite en entier par l'IA; partie 4, correction finale du bouton par l'IA; parties 1, 2, 5, 6 et 7 écrites par moi, avec des explications d'erreurs de l'IA.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Du SQL au milieu du HTML, dans chaque page (`liste.php`, `detail.php`, `formulaire.php`, `index.php`).
  2. `detail.php` n'utilise pas `inc/header.php` ni `inc/footer.php`: son HTML est dupliqué. Le titre passe aussi par une variable déclarée avant l'`include`, ce qui est fragile.
  3. Les états (`'Disponible'`, `'Prêté'`, `'En panne'`) sont écrits en clair à plusieurs endroits (schéma, formulaire, détail), et le drapeau `FAILLES_ACTIVES` mélange code sûr et code vulnérable dans les mêmes fichiers.
- **Question à poser en début de séance 3** : comment séparer le SQL du HTML (une couche d'accès aux données) sans tout réécrire?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | x | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
