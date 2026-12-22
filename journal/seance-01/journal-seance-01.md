# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 2772 |
| **Nom et prénom** |RANDRIANANDRIANINA Zo Heriniaina Antonio |
| **Date** | 21/12/2026 |
| **Durée réelle** | 2h25 |
| **Dépôt public** | https://github.com/zoAntonio/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 14195c5 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | x | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | x | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 28 min | 1 | Création de `liste.html` (en-tête, navigation, tableau des équipements, pied de page). Tentative de validation sur validator.w3.org | Oubli de la balise qui doit précéder les liens `a` (la navigation). Oubli de la déclaration de l'encodage UTF-8. Le validateur W3C est indisponible (erreur 503 Service Unavailable) | Consultation de l'IA |
| 5 min | 2 | Création de `formulaire.html`: copie de l'en-tête, de la navigation et du pied de page depuis `liste.html`, puis ajout du formulaire dans la balise `main` | `input` de type email: j'avais écrit `mail` au lieu de `email`, et la validation ne fonctionnait pas au test (faute de frappe ou vieille habitude) | Relecture de la section sur le type email grâce au test natif du navigateur, qui m'a montré le problème |
| 36 min | 3 | Recherche dans la documentation Bootstrap, guidée par l'IA. Utilisation des classes et des `div` trouvés dans la doc. Choix de ceux qui correspondaient le mieux à la description du cahier des charges. Vérification des changements directement dans le navigateur | La partie avec la double colonne du formulaire, qui m'a fait le plus peiner | J'ai demandé à l'IA dans quelle partie de la doc trouver les colonnes: elle m'a indiqué la section « Grid ». J'y ai tout de suite vu les changements à faire |
| 15 min | 4 | Dans `liste.html` et `formulaire.html`: ajout de la marque `navbar-brand` et du bouton `navbar-toggler` (avant, le menu ne pouvait pas s'ouvrir sur mobile). Seuil de repli modifié: `navbar-expand-lg` est devenu `navbar-expand-md` | La recherche de la bonne classe: je ne connaissais pas les largeurs de référence 360 px, 768 px et 1280 px, donc je ne savais pas quoi chercher | J'ai demandé à l'IA de résoudre le problème et de m'expliquer pourquoi elle avait utilisé ces classes |
| 15 min | 5 | Création de `detail.html`: copie de l'en-tête et du pied de page des autres pages, ajout du `main` seulement dans cette page. Création de la carte (card) après avoir consulté Components > Card dans la doc Bootstrap, grâce à un indice de l'IA | La colonne: le texte collait au titre de la carte (`card-title`) | Recherche dans la doc: j'ai vu que `text-end` et `text-center` existaient et j'ai corrigé facilement |
| 25 min | 6 | Défi A (thème sombre): recherche du mode sombre dans la doc Bootstrap, copie de ce qu'il fallait. Script JavaScript de bascule demandé à l'IA | Je ne savais pas écrire le script JavaScript | J'ai demandé à l'IA, qui m'a expliqué comment devrait fonctionner la petite page |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La balise `meta viewport` aide à adapter les pages à tous les modèles d'écran.
> On sépare `thead` et `tbody` car `thead` contient l'en-tête du tableau et `tbody` son contenu. Cela permet de distinguer les sections du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à identifier l'`input`, pour le CSS, Bootstrap ou JavaScript plus tard. Il est normalement rattaché au `label` qui peut l'identifier.
> `name` sert surtout à envoyer les données du formulaire: il permet de récupérer les informations côté serveur. Le `name` sera utilisé plus tard dans PHP pour transmettre les données.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie sous 768 px, car la classe a été changée en `navbar-expand-md` et non `navbar-expand-lg`.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (HTML), `liste.html`
- **Essai seul avant le prompt** (durée, résultat) : 12 minutes. J'ai seulement mis « UTF » pour l'encodage, et rien pour la balise de navigation.
- **Prompt envoyé** : « Expliquer une balise, une erreur, un attribut. Explique-moi, quelle est donc la balise `nav` et `<meta charset="UTF-8">` ? » (je ne savais pas quoi mettre pour ces deux éléments)
- **Réponse retenue** (résumé) : `nav` est la balise qui regroupe les liens de navigation. `<meta charset="UTF-8">` déclare l'encodage des caractères de la page (UTF-8, encodage universel, pour afficher correctement les accents).
- **Réponse rejetée ou modifiée**, avec la raison : rien.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : le validateur W3C était en panne (503), donc je me suis rabattu sur l'IA. Pas d'autre vérification pour l'instant.
- **Apprentissage** (une phrase, avec vos mots) : toujours mettre les balises `meta` dans le `head`, avant le `body`. `charset` sert à l'encodage universel.

### Échange n° 2

- **Partie / niveau** : Partie 3 (Bootstrap), niveau 2 semi-guidé. IA utilisée: Claude
- **Essai seul avant le prompt** : 17 minutes. Résultat catastrophique: presque rien n'avait changé.
- **Prompt envoyé** : « On passe en mode semi-guidé pour la partie 3: relire votre code, proposer des pistes, expliquer la documentation. » Puis j'ai demandé dans quelle partie de la doc Bootstrap trouver les colonnes.
- **Réponse retenue** : la section « Grid » de la doc pour les colonnes. J'ai retenu `text-center`, l'importance de la classe `container`, les différentes classes pour les tableaux, et les classes de boutons (`primary`, `danger`...).
- **Réponse rejetée ou modifiée** : rien.
- **Vérification effectuée** : je regarde l'effet voulu dans la doc Bootstrap, puis j'ajoute la classe dans mon fichier et je vérifie dans le navigateur. Seules les classes que j'ai testées sont vérifiées; les autres ne l'ont pas été.
- **Apprentissage** : il est important d'utiliser la classe `container` dans la balise `main`, car elle permet de bien encadrer le contenu de la page. Utiliser `row` et les classes `col` pour la grille est primordial pour faire des colonnes.

### Échange n° 3

- **Partie / niveau** : Partie 4 (navigation Bootstrap), niveau 2 semi-guidé. IA utilisée: Claude
- **Essai seul avant le prompt** : 5 minutes (moins que les 10 minutes demandées). Je bloquais sur les tailles d'écran.
- **Prompt envoyé** : « Corrige-moi et rajoute-moi les classes manquantes qui ne correspondent pas à notre cahier des charges. Et explique-moi pourquoi on choisit ces classes et leur utilité. »
- **Réponse retenue** : on utilise `navbar-expand-md` et non `navbar-expand-lg` pour que la navigation se replie sous 768 px. Ajout de `navbar-brand` et de `navbar-toggler`.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : il faut ajouter d'autres classes pour tous les types d'écran, car une seule classe générale ne peut pas tout changer. La connaissance des classes d'espacement comme `mb` et des points de rupture comme `md` est donc primordiale.

### Échange n° 4

- **Partie / niveau** : Partie 5 (page détail, carte Bootstrap), niveau 2 semi-guidé. IA utilisée: Claude
- **Essai seul avant le prompt** :
- **Prompt envoyé** : j'ai demandé à l'IA de me dire quoi regarder dans la doc pour créer la carte.
- **Réponse retenue** : un indice d'orientation: lister les blocs de la maquette de haut en bas avec la balise sémantique qui convient, puis identifier le composant Bootstrap qui correspond au cadre (VP-001, pastille, salle, bouton): getbootstrap.com > Components > Card.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 5

- **Partie / niveau** : Partie 6, défi A (thème sombre), niveau 3. IA utilisée: Claude
- **Essai seul avant le prompt** : 17 minutes.
- **Prompt envoyé** : « Avec un bouton de bascule en JavaScript (une dizaine de lignes). Donne-moi ce script. »
- **Réponse retenue** : un script d'une dizaine de lignes: il lit le thème enregistré dans `localStorage` (par défaut `light`), l'applique avec `data-bs-theme` sur l'élément racine, puis inverse `dark` et `light` au clic sur le bouton `theme-toggle` en enregistrant le choix. Il était proposé dans un fichier `js/theme.js`.
- **Réponse rejetée ou modifiée** : j'ai rejeté les importations inutiles et gardé la version la plus simple possible. J'ai laissé le script dans `liste.html` au lieu d'utiliser un fichier séparé.
- **Vérification effectuée** : test dans le navigateur: le bouton fonctionne sur la page liste.
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Des classes Bootstrap prises dans la documentation n'avaient pas le même effet dans le navigateur | J'avais utilisé la documentation de la version 6 de Bootstrap, alors que le projet charge la version 5.3 (Bootstrap 5.3.3 via CDN) | J'ai relu le fichier `.md` du TP, vu que la version demandée était la 5.3, et repris les classes dans la documentation de la 5.3 | À compléter |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A (thème sombre)
- **Démarche suivie** : chercher d'abord dans la documentation, puis mettre en place les composants à utiliser. Script de bascule demandé à l'IA; j'ai rejeté les importations inutiles et gardé la version la plus simple possible.
- **Résultat** (captures dans `journal/seance-01/captures/`) : le bouton « Changer le thème » bascule le thème sur la page liste. Le thème ne bascule pas encore sur toutes les pages.
- **Limites constatées** : le script est dans `liste.html` seulement. Il faudrait le mettre dans un fichier séparé que toutes les pages chargent.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` pour les en-têtes, `nav` pour la navigation, `footer` pour les pieds de page, `main` pour le contenu de la page, `table` pour les tableaux.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Parce que lorsqu'on clique sur le `label`, on est tout de suite réorienté dans l'`input`.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Je ne sais pas.
>
> *Correction après relecture avec l'IA :* la règle `col-md` s'applique à partir de 768 px. Donc `col-md-6` veut dire que la colonne occupe 6/12 de la ligne.

**4. Différence entre `container` et `container-fluid`**

> `container-fluid` met le contenu en ordre en bas et non linéaire.
>
> *Correction après relecture avec l'IA :* `container` a une largeur maximale et un contenu centré. `container-fluid` occupe 100 % de la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> `style.css`, car Bootstrap privilégie les spécificités dans les CSS avant de chercher dans le sien.

**6. Intérêt et coût d'un framework CSS**

> Un framework CSS permet de mieux gérer des CSS spéciales, compilées pour chaque type d'écran, ce qui est très utile pour l'expérience utilisateur. Le moindre changement d'une variable peut engendrer plusieurs changements, ce qui fait sa force et aussi sa faiblesse. La compilation prend un peu plus de temps, et les noms des classes aussi.
>
> *Correction après relecture avec l'IA :* intérêt: gain de temps. Coût: poids du fichier lourd, personnalisation parfois difficile.

---

## 7. Bilan

- **Une notion maintenant claire** : les classes Bootstrap.
- **Une notion encore floue** : l'utilisation de `sm`, `md` et `lg` selon les largeurs en px.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : le JavaScript du mode sombre dans `liste.html` (lignes 78 à 89).
- **Part du travail assistée par l'IA** (estimation en %) : 45 %
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | x | ☐ | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | x | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
