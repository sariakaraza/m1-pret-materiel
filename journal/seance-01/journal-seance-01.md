# Journal de la séance 1 : HTML, CSS et Bootstrap

|                          |                                                 |
| ------------------------ | ----------------------------------------------- |
| **Numéro ETU**           | ETU003378                                       |
| **Nom et prénom**        | RAZAKANDISA Sariaka Niaina                      |
| **Date**                 | 21/12/2026                                      |
| **Durée réelle**         | 4h50                                            |
| **Dépôt public**         | https://github.com/sariakaraza/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md`        |
| **Dernier commit**       | Commit avant tag                                |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☒   | ☐   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | ☒   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☒   | ☐   | ☐   |
| Grille Bootstrap                  | ☐   | ☒   | ☐   | ☐   |
| Tests responsive                  | ☐   | ☒   | ☐   | ☐   |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                    | Difficulté rencontrée                                                                                                                                                                                                                                                                                          | Solution trouvée                                                                                                                                                                                                                                                                                                                                                      |
| ----- | ------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 20:05 | 1      | - Squelette `liste.html` complété, 3 nouveaux équipements saisis, validateur html passé                                                                                                                                                                                                                                                              | - le validateur html ne marche pas et renvoie une erreur 503                                                                                                                                                                                                                                                   | - comme le message d'erreur provient directement des serveurs du W3C, j'ai effectué un test sur un validateur en ligne conseillé par le moteur de recherche google                                                                                                                                                                                                    |
| 20:33 | 2      | - Squelette `formulaire.html` complété, ajout de mes équipements                                                                                                                                                                                                                                                                                     | - aucun                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                       |
| 21:30 | 3      | - Ajout du navbar responsive, redirigeant vers 2 liens, + bouton de repli sur mobile <br>- ajout d'un div de container<br>- lignes rayées et en survol, avec les états en couleur<br>- ajout du bouton "voir" en bleu<br>- champ pleine largeur, deux dates cote a cote<br>- bouton principal plein<br>- footer discret, centré et séparé du contenu | - mon navbar ne fonctionnait pas au début car la documentation par défaut de bootstrap dans leur page était v6<br>- je n'ai pas su comment utiliser le "md" pour mettre cote a cote<br>- j'ai utilise card comme je l'ai vu dans la documentation mais ce n'etait pas suffisant pour avoir le resultat attendu | - j'ai revérifié avec l'IA et j'ai constaté qu'il fallait utiliser la v5 étant donné que c'était celui qui était dans mon lien<br>- comme bootstrap utilise une grille de 12 colonnes, on utilise col-md-6 (50% chacun)<br>- on ajoute d'autres classes au card comme text center pour centrer, text muted pour rendre discret et border 0 et py-3 pour mieux separer |
| 23:35 | 4      | - captures des pages en mode appareil mobile et correction du debordement                                                                                                                                                                                                                                                                            | - aucun                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                       |
| 20:50 | 5      | - construction de la page detail.html                                                                                                                                                                                                                                                                                                                | - dans le card des details, les informations n'etaient pas tellement harmonieuses car la gestion des espacements n'etaient pas uniformes                                                                                                                                                                       | - ajouter la classe "mb-3" afin d'ajouter une marge en bas, card-body pour separer les card et border-top pour une bordure superieure                                                                                                                                                                                                                                 |
| 22:00 | 6      | - activer le theme sombre                                                                                                                                                                                                                                                                                                                            | - je n'ai pas trouve la documentation qui pouvait m'aider dans bootstrap afin d'ecrire ces lignes de code                                                                                                                                                                                                      | - j'ai demande a l'IA de me montrer les lignes de code JS permettant d'activer ce dark theme, tout en lui demandant d'expliquer chaque ligne generee                                                                                                                                                                                                                  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule.
> On sépare `thead` et `tbody` pour mieux organiser le code car thead contient les titres et tbody contient les informations d'un tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` comme son nom l'indique, sert à identifier un élément html, par exemple pour qu'on puisse l'utiliser dans les css; tandis que `name` sert à récupérer les données d'une formulaire. Dans php, c'est name qui nous servira.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie à 991px. table-responsive modifie le debordement du tableau mais c'est la classe du navbar-expand-lg qui commande le seuil du repli.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 14mn, il n'y avait que "Navbar" qui est ecrit et le toggle ne marchait pas, je pensais que c'etait la structure de mes divs qui etaient incorrects
- **Prompt envoyé** : "quelles peuvent etre les causes du fait que le navbar d'un bootstrap ne marche pas dans mon projet or que je prends l'exemple de la documentation"
- **Réponse retenue** (résumé) : "Incompatibilité entre les versions Bootstrap"
- **Réponse rejetée ou modifiée**, avec la raison : l'IA a proposé 6 potentiels problemes et m'a demande de lui envoyer meme mes environnements de travail. Rejetée : il suffisait seulement de verifier les versions de mes bootstrap
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : il faut verifier la compatibilite/coherence de la version que j'utilise dans mon projet et la version de la documentation que je consulte

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : 10mn, je n'ai pas trouve dans la documentation l'utilisation de md mais je ne voyais que mb, j'ai teste avec row et col et ca a marche mais je voulais quand meme voir comment faire avec le md
- **Prompt envoyé** : "dans bootstrap comment mettre deux inputs cote a cote comme avec le format ou on utilise col et row en div, mais cette fois avec md"
- **Réponse retenue** : Bootstrap utilise une grille de **12 colonnes**. `col-md-6` : occupe 6 colonnes, donc 50 % de la largeur. Les deux inputs occupent donc chacune 50 %.
- **Réponse rejetée ou modifiée** : - 
- **Vérification effectuée** : test dans le navigateur
- **Apprentissage** : bootstrap utilise 12 colonnes, pour faire les partages des grilles, on divise ces 12 colonnes grace au md

### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : 12mn, je n'ai pas réussi à rendre le footer discret, centré, séparé du contenu
- **Prompt envoyé** : "comment faire un footer discret, centré et séparé du contenu en utilisant un div card dans la balise footer"
- **Réponse retenue** : text-center centre le footer, text-muted le rend discret, py-3 ajoute un espacement au contenu et border-0 enleve la bordure ce qui le sépare bien de son contenu surtout visuellement
- **Réponse rejetée ou modifiée** : d'autres classes comme rounded-0 etait propose par l'IA. Rejetée : retirer les coins arrondis ne faisait pas partie de l'objectif de cette derniere
- **Vérification effectuée** : test dans le navigateur
- **Apprentissage** : text muted rend un texte avec une apparence legere

### Échange n° 4

- **Partie / niveau** : Partie 5, niveau 2
- **Essai seul avant le prompt** : 18mn, j'ai utilise les div pour faire des espacements dans les card, malheureusement les marges restaient quand meme petites et la vue n'etait ni uniforme ni facile a lire
- **Prompt envoyé** : "comment ameliorer cette partie le plus simplement possible en ajoutant des espacements dans le card :  
```html
<div>  
<div>  
<a class="btn btn-outline-secondary" href="liste.html">← Retour à la liste</a>  
</div>

<div class="card" style="width: 18rem;">  
<div class="card-body">  
<h5 class="card-title">VP-001 · Vidéoprojecteur  
<span class="badge text-bg-success">Disponible</span>  
</h5>  
<h6 class="card-subtitle mb-2 text-body-secondary">Salle B12 · acheté en 2023</h6>  
<a class="btn btn-primary" href="formulaire.html">Emprunter</a>  
</div>

<h6>Historique des prêts</h6>  
<ul>  
<li>Rakoto · 12/11 → 14/11 </li>  
<li>Rasoa · 03/11 → 05/11</li>  
</ul>  
</div>  
</div>
```
"
- **Réponse retenue** : utiliser principalement mb-3 pour les marges et card-body pour separer les card et border-top pour une bordure superieure
- **Réponse rejetée ou modifiée** : ajout de mb-2 dans la balise li. Rejetée : ce n'etait pas essentiel car c'est la differenciation dans les card qui etaient recherches mais l'affichage des listes etaient deja correcte
- **Vérification effectuée** : test dans le navigateur
- **Apprentissage** : m : margin, b : bottom, mb-3 : marge en bas. dans bootstrap, niveux d'espacement mb-3 = moyen

### Échange n° 5

- **Partie / niveau** : Partie 6, niveau 3
- **Essai seul avant le prompt** : 10mn, j'ai regarde la documentation bootstrap pour activer le dark theme mais je n'ai pas trouve ce dont j'avais besoin donc je n'ai pas réussi à basculer le theme
- **Prompt envoyé** : "en se basant de bootstrap v5, peux tu me montrer via environ 10 lignes de codes, tout en m'expliquant le fonctionnement de chaque ligne, comment activer `data-bs-theme="dark"` avec un bouton de bascule en JavaScript"
- **Réponse retenue** : 
```html
<button id="themeBtn" class="btn btn-dark">Mode Sombre</button>

<script>
    const btn = document.getElementById('themeBtn');

    btn.addEventListener('click', function() {
        const html = document.documentElement;
        const theme = html.getAttribute('data-bs-theme');
        const newTheme = theme === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', newTheme);
        btn.textContent = newTheme === 'dark' ? 'Mode clair' : 'Mode sombre';
    });
</script>
```
- **Réponse rejetée ou modifiée** : -
- **Vérification effectuée** : test dans le navigateur et relecture du code genere par l'IA
- **Apprentissage** : l'IA est un outil qui nous aide a coder mais ne doit pas remplacer notre reflexion, lorsqu'on demande on doit comprendre ce qu'il nous rend
*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** :
	- J'ai regarde la documentation bootstrap pour activer le dark theme mais je n'ai pas trouve ce dont j'avais besoin donc j'ai fait appel a l'IA
	- J'ajoute data-bs-theme="light" dans l'en-tete html afin de mettre le theme en clair par defaut
	- J'ai envoye le prompt suivant a l'IA : "en se basant de bootstrap v5, peux tu me montrer via environ 10 lignes de codes, tout en m'expliquant le fonctionnement de chaque ligne, comment activer `data-bs-theme="dark"` avec un bouton de bascule en JavaScript"
	- L'IA m'a rendu un code, j'ai lu les explications puis j'ai rajoute dans mon code
	- J'ai fait le test dans le navigateur
- **Résultat** (captures dans `journal/seance-01/captures/`) : dark-theme.png
- **Limites constatées** :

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

> - `header` : en-tête de la page ou d'une section (titre, navigation)
> - `nav` : barre de navigation
> - `footer` : pieds de page
> - `main` : contenu

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pour que label soit associe au champ de saisie, par exemple si on un champ email on sait que c'est associe au label email

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> a 500px il occupe plus de largeur et a 900px moins de largeur

**4. Différence entre `container` et `container-fluid`**

> container fluid prend toute la place de la largeur mais container seul depend du max definie par bootstrap

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> c'est style.css qui est prioritaire a bootstrap

**6. Intérêt et coût d'un framework CSS**

> un framework css : reutilisable sauf si on veut quelque chose de specifique 

---

## 7. Bilan

- **Une notion maintenant claire** : Structure d'une page HTML
- **Une notion encore floue** : Grille Bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : formulaire.html, ligne 14
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Question à poser en début de séance 2** : Comment mieux maitriser les mesures des grilles de bootstrap ?

### Niveau perçu après la séance

| Compétence                        | 1   | 2   | 3   | 4   |
| --------------------------------- | --- | --- | --- | --- |
| Structure d'une page HTML         | ☐   | ☐   | ☐   | ☒   |
| Formulaire HTML                   | ☐   | ☐   | ☐   | ☒   |
| CSS (sélecteurs, boîte, priorité) | ☐   | ☐   | ☒   | ☐   |
| Grille Bootstrap                  | ☐   | ☐   | ☒   | ☐   |
| Tests responsive                  | ☐   | ☐   | ☒   | ☐   |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
