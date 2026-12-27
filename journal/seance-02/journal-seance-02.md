# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003378                                       |
| **Nom et prénom**             | RAZAKANDISA Sariaka Niaina                      |
| **Date**                      | 23/12/2026 et 27/12/2026                        |
| **Durée réelle**              | 4h55                                            |
| **Dépôt public**              | https://github.com/sariakaraza/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`        |
| **Dernier commit**            | Séance 2 : Commit avant tag                     |
| **Système et version de PHP** | Linux, PHP 8.3.6                                |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☒   | ☐   |
| Connexion et requêtes avec PDO         | ☐   | ☒   | ☐   | ☐   |
| Requêtes préparées                     | ☐   | ☐   | ☒   | ☐   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☐   | ☒   |
| Échappement et failles XSS             | ☒   | ☐   | ☐   | ☐   |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Difficulté rencontrée                                                                                                                                     | Solution trouvée                                                                                                                                                                                                           |
| ----- | ------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 17:30 | 1      | - completer les trous pour les 3 fichiers<br>- execution du php init.php, pret.sqlite existe et n'apparait pas dans git status grace au gitignore<br>- relance du php init.php sans que .sqlite ne soit versionné                                                                                                                                                                                                                                                                                                                                                | - je ne me suis pas rappelee des ecritures de fonction pdo                                                                                                | - j'ai demande a l'IA de me donner un exemple de fonctions pour l'ecriture pdo et elle m'a expliqué les modes de pdo<br>                                                                                                   |
| 18:15 | 2      | - completer les trous pour liste.php en ajoutant les pastilles de couleur sans l'etat et un message si la liste est vide                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                           |                                                                                                                                                                                                                            |
| 18:45 | 3      | - Page formulaire.php et traite le POST<br>- Liste deroulante qui affiche les equipements disponibles depuis la base<br>- Preselectionner un equipement depuis l'id prescrit en URL<br>- Validation nom, email, dates, equipement dispo avec les messages d'alerte et valeurs conservees<br>- Effectuer 2 transactions : Insert prets et update d'equipement avec requetes preparees<br>- Redirection vers liste.php                                                                                                                                             | - difficulte dans la syntaxe de preselection<br>- je ne sais pas comment faire la verification d'un email valide<br>- Gestion de 2 transactions a la fois | - j'ai demande a l'IA un exemple de code pour preslectionner selon l'id en url<br>- documentation IA pour avoir la fonction de validation email<br>- j'ai regarde des exemples effectues dans les anciens projets realises |
| 19:15 | 4      | - detail.php recoit l'id et affichera : la référence, la désignation et l'état de l'équipement<br>- message d'erreur lorsque l'identifiant est invalide ou n'existe pas<br>- afficher l'historique des prets du plus recent en premier <br>- afficher le bouton emprunter si l'equipement est disponible <br>- redirection detail -> formulaire avec l'equipement preselectionne<br>- redirection formulaire -> detail apres pret                                                                                                                                |                                                                                                                                                           |                                                                                                                                                                                                                            |
| 22:30 | 5      | - factorisaton des pages                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                           |                                                                                                                                                                                                                            |
| 23:05 | 6      | - ajout de formulaire de recherche avec la designation par methode GET<br>- on a effectue une concatenation direct de `q`, et les resultats etaient correct<br>- quand on ajoute `' OR '1'='1` ca affiche tous les equipements<br>- on a cree une requete preparee avec prepare() et execute()<br>- on enleve la fonction e() et on enregistre un emprunteur <script>alert('XSS')</script> , et le navigateur a interprete le contenu comme du vrai code html et non un simple texte, du coup j'ai repris la fonction e() pour echapper les caracteres speciaux. | - je n'ai pas su faire la requete preparee en me basant de l'injection SQL                                                                                | - j'ai demande a l'IA de me preparer une requete preparee et en me l'expliquant, et on a utilise prepare() et execute()                                                                                                    |
| 23:55 | 7      | - ajout de la page retour.php afin de permettre d'enregistrer un retour grace a la methode post                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | - verification du format de l'enregistrement annee-mois-jour                                                                                              | - utilisation de date('Y-m-d')                                                                                                                                                                                             |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : php init.php lancé la premiere fois crée le script s'il n'existe pas et etablie la connexion puis execute le schema.sql, et affiche : Base créée : 4 équipements. Tandis que lorsqu'on lance une seconde fois, on voit dans le schema.sql drop table if exists, c'est a dire, on supprime les tables existantes puis on recree et les donnees sont de nouveau inserees donc il y a une reinitialisation. `PDO::ERRMODE_EXCEPTION` declanche le try/catch. `.sqlite` n'est pas versionne car ca contient des donnees de la base de donnees qui changent a chaque nouvelle action , c'est pourquoi on le met dans le .gitignore.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` et `<?php echo ... ?>` permettent d'afficher une valeur mais la premiere est juste une syntaxe plus courte. On met un (int) devant `$eq['id']` pour convertir en nombre entier

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : apres F5, la page de liste est rechargee. Sans redirection, ca pourrait s'enregistrer une deuxieme fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 56 lignes étaient identiques avant la factorisation.
> include : le script s'execute meme le fichier qu'on inclut est introuvable, tandis que require bloque l'execution et rend une erreur si le fichier est introuvable.
> Ce qui est fragile dans le partage de variables entre fichiers : ca peut provoquer des conflits si on utilise le meme nom de variable

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, une requete preparee ne suffit pas a elle seule a proteger une application, elle protege par exemple contre les injections et non contre les XSS. L'echappement html et la requete preparee ne sont pas interchangeables car ils ont chacun leur role : 
> requete preparee : protege les requetes sql contre les injections sql
> echappement html : protege contre les xss

---

## 3. Tests du formulaire (partie 3)

| Test                                                                             | Résultat observé                                                               | Conforme au cahier des charges ? |
| -------------------------------------------------------------------------------- | ------------------------------------------------------------------------------ | -------------------------------- |
| Formulaire vide                                                                  | messages d'alerte et pas de pret enregistre                                    | oui                              |
| E-mail invalide                                                                  | message d'alerte que l'email est invalide                                      | oui                              |
| Retour antérieur à la sortie                                                     | message d'erreur que la date de retour ne doit pas être antérieure à la sortie | oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                      | pret enregistre et etat equipement devient "Prêté"                             | oui                              |
| Actualisation (F5) après enregistrement                                          | pas d'enregistrement de 2e pret                                                | oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | refus d'enregistrement et message d'erreur                                     | oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference`
- **Recherche normale** (valeur saisie et résultat) : Valeur saisie : "Cam", Resultat : l'equipement Caméra s'est affiché
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Resultat : tout s'est affiche. Explication : ca retourne toutes les designations qui ne sont pas nulles.
- **Correction appliquée** (copiez la ligne de code) : 
  ```sql 
$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM equipements
WHERE designation LIKE :q
ORDER BY reference";
$stmt = $pdo->prepare($sql);
$stmt->execute([
'q' => '%' . $q . '%'
]);
$equipements = $stmt->fetchAll();
  ```
- **Résultat après correction** : la recherche fonctionne normalement

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>
- **Comportement observé dans la page** : affichage de fentre d'alerte xss s'affiche
- **Explication** : le navigateur interprete la valeur saisie comme du code JS
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>`.
  Resultat : ca permet d'echapper aux caracteres speciaux

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10min. J'ai oublié comment écrire une fonction de connexion pdo.
- **Prompt envoyé** : "peux-tu me montrer un exemple pour ecrire une fonction de fonction de connexion pdo"
- **Réponse retenue** (résumé) : l'IA a donné deux exemples de code et m'a explique le code fourni et j'ai trouve dedans ce qui me manquait
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code + je n'ai pas eu d'erreur dans la syntaxe et quand j'ai lance php init.php et je n'ai pas eu d'erreur sur cela
- **Apprentissage** (une phrase, avec vos mots) : le code fourni par l'IA n'est pas a copier-coller mais on doit comprendre ce qu'il donne parce que la reponse est egalement dans les exemples donnés.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 10min. Je n'ai pas su integrer la syntaxe de preselection
- **Prompt envoyé** : "dans mon URL, par exemple j'ai : formulaire.php?equipement=3. j'ajoute : $equipementSelectionne = $_GET['equipement'] ?? null; dans le php avant le html, comment faire si dans un select , j'affiche l'equipement preselectionne?"
- **Réponse retenue** :
  ```html
  <select class="form-select" id="equipement" name="equipement">

    <option value="">-- Choisir un équipement --</option>

    <?php foreach ($equipements as $eq): ?>

        <option 
            value="<?= $eq['id'] ?>"
            <?= $equipementSelectionne == $eq['id'] ? 'selected' : '' ?>
        >
            <?= e($eq['designation']) ?>
        </option>

    <?php endforeach; ?>

</select>
  ```
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : relecture du code
- **Apprentissage** : j'ai demande l'IA l'explication de cette syntaxe car je n'ai pas reussi a le visualiser : 
```html
<option 
            value="<?= $eq['id'] ?>"
            <?= $equipementSelectionne == $eq['id'] ? 'selected' : '' ?>
        >
```

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 10min. Je ne sais pas comment faire la verification d'un email valide et j'ai tout simplement utilise une verification ou le champ doit etre obligatoire.
- **Prompt envoyé** : "quelle est la fonction en php qui permet de verifier un email valide"
- **Réponse retenue** (résumé) :La fonction PHP qui permet de valider une adresse e-mail est **`filter_var()`** avec le filtre **`FILTER_VALIDATE_EMAIL`**.
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : filter_var applique un filtre a une valeur et filter_validate_email verifie le format email

### Échange n° 4

- **Partie / niveau** : partie 6, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 11min. Je n'ai pas su faire la requete preparee en se basant de l'injection sql.
- **Prompt envoyé** : "$q = $_GET['q'] ?? '';  
$sql = "SELECT * FROM equipements  
WHERE designation LIKE '%' OR '1'='1%'  
ORDER BY reference";  
$equipements = $pdo->**query**($sql)->**fetchAll**();
comment transformer ceci en requete preparee, et explique le moi"
- **Réponse retenue** (résumé) 
```php
$q = $_GET['q'] ?? '';

$sql = "SELECT * FROM equipements
        WHERE designation LIKE :q
        ORDER BY reference";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'q' => '%' . $q . '%'
]);

$equipements = $stmt->fetchAll();
```
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code et test dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : on utilise les requetes preparees surtout quand les donnees proviennent de l'utilisateur et qu'on doit faire appel a une requete SQL

### Échange n° 5

- **Partie / niveau** : partie 7, niveau 3
- **Essai seul avant le prompt** (durée, résultat) : 10min. Je veux verifier comment garder l'enregistrement sql au format annee-mois-jour
- **Prompt envoyé** : "comment garder le format date annee-mois-jour lors d'un enregistrement en sqlite sur php?"
- **Réponse retenue** (résumé) : `$date = date('Y-m-d');`
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation php
- **Apprentissage** (une phrase, avec vos mots) : pour garder un format annee-mois-jour pour sqlite sur php on utilise date('Y-m-d')

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** :
  - creer retour.php
  - ajout d'un bouton "Enregistrer le retour" dans historique des prets (en cours)
  - envoi de l'id du pret vers retour.php grace a une requete POST
  - enregistrer la date retour et updater l'etat de l'equipement a "Disponible"
- **Résultat** (captures dans `journal/seance-02/captures/`) : bouton-enregistrer-retour.png, resultat-apres-enregistrement.png
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET : on envoie dans l'URL et on recupere ce que l'on voit. POST : si on veut que la variable passee ne soit pas visible par les utilisateurs par exemple sur l'URL navigateur. 
> Usage GET : $equipement_id = $GET['id'] ?? null; Recuperation de l'id de l'equipement utilise dans detail.php
> Usage POST : <form action="retour.php" method="POST" class="d-inline">; Pour envoyer l'id pour l'enregistrement du retour.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requete preparee parce que ca protege contre les injections sql

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars protege contre les caracteres speciaux ,les XSS et previlige l'echappement

**4. Pourquoi rediriger après un POST réussi ?**

> on redirige apres un POST reussi, parce qu'il faut qu'on visualise quels sont ses valeurs vraiment enregistres mais aussi pour eviter que la page renvoie une nouvelle fois le form et fait 2 enregistrements

**5. Différence entre `include` et `require`**

> include : le script s'execute meme le fichier qu'on inclut est introuvable, tandis que require bloque l'execution et rend une erreur si le fichier est introuvable.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> on doit separer les fonctions dans d'autres fichiers, la page pour l'interface de l'html ne doit pas etre melange avec la page des requetes sql parce que chacun a ses roles et on doit structure selon chaque besoin.

---

## 9. Bilan

- **Une notion maintenant claire** : Connexion et requêtes avec PDO
- **Une notion encore floue** : Injections 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 25%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. fonctions pour traitement sql dans le meme fichier que les pages
  2. format des card
  3. separer en fonctions ceux qui peuvent etre assembles
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
