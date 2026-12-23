# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** | RANDRIANANDRIANINA Zo Heriniaina Antonio |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |  |
| **Système et version de PHP** | |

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
| 18:08 à 18:47 | 1 | J'ai lu les instructions, la démarche et le guide de l'IA, ainsi que la documentation de la préparation PHP, pour avoir des indices sur quoi compléter. J'ai rempli `schema.sql`, `db.php` et `init.php`, puis lancé `php init.php`. | Le driver: je l'écrivais comme un DSN avec host et nom de base. Le fetch: `COUNT(*)` ne donnait pas la bonne valeur, il renvoyait un tableau. | Pour le driver, j'ai consulté le modèle du TP pour savoir quel type de driver utiliser. Pour le fetch, j'ai demandé à l'IA de m'aider à comprendre ce qui était renvoyé et quelle solution choisir. |
| 12 min (durée) | 2 | J'ai complété `liste.php`: `query` pour récupérer les équipements, `fetchAll` pour avoir toutes les lignes, `foreach` pour lire les résultats du tableau, et `e()` pour afficher les valeurs. | `fetch()` ne renvoyait qu'une seule ligne, donc le `foreach` ne lisait pas le bon tableau et des erreurs apparaissaient. | J'ai collé les erreurs à l'IA, qui m'a indiqué la ligne fautive et la cause. J'ai ensuite corrigé en utilisant `fetchAll()`. |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Le premier lancement initialise et crée le fichier sqlite s'il n'existe pas. Le second ne crée plus le fichier: il supprime les tables déjà présentes (les tables existent déjà, donc elles sont détruites) puis les réécrit, ce qui réinitialise les données. `PDO::ERRMODE_EXCEPTION` joue le rôle de celui qui capture les erreurs et donne l'information de ce qui ne fonctionne pas correctement. Il aide beaucoup à identifier les erreurs. On ne versionne pas le fichier sqlite parce que c'est une base de données: on doit simplement la lire et l'écrire via le programme, et pas la versionner comme un fichier normal.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Il n'y a pas de différence: `<?= ?>` n'est qu'une écriture raccourcie de `echo`; comme ça, pas de guillemets et pas de concaténation.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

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

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
