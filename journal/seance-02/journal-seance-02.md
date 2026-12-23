# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003378                                       |
| **Nom et prénom**             | RAZAKANDISA Sariaka Niaina                      |
| **Date**                      |                                                 |
| **Durée réelle**              |                                                 |
| **Dépôt public**              | https://github.com/sariakaraza/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md`        |
| **Dernier commit**            |                                                 |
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

| Heure | Partie | Actions réalisées                                                                                                                                                                                                 | Difficulté rencontrée                                      | Solution trouvée                                                                                                         |
| ----- | ------ | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------ |
| 17:30 | 1      | - completer les trous pour les 3 fichiers<br>- execution du php init.php, pret.sqlite existe et n'apparait pas dans git status grace au gitignore<br>- relance du php init.php sans que .sqlite ne soit versionné | - je ne me suis pas rappelee des ecritures de fonction pdo | - j'ai demande a l'IA de me donner un exemple de fonctions pour l'ecriture pdo et elle m'a expliqué les modes de pdo<br> |
| 18:15 | 2      | - completer les trous pour liste.php en ajoutant les pastilles de couleur sans l'etat et un message si la liste est vide                                                                                          |                                                            |                                                                                                                          |
|       | 3      |                                                                                                                                                                                                                   |                                                            |                                                                                                                          |
|       | 4      |                                                                                                                                                                                                                   |                                                            |                                                                                                                          |
|       | 5      |                                                                                                                                                                                                                   |                                                            |                                                                                                                          |
|       | 6      |                                                                                                                                                                                                                   |                                                            |                                                                                                                          |
|       | 7      |                                                                                                                                                                                                                   |                                                            |                                                                                                                          |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : php init.php lancé la premiere fois crée le script s'il n'existe pas et etablie la connexion puis execute le schema.sql, et affiche : Base créée : 4 équipements. Tandis que lorsqu'on lance une seconde fois, on voit dans le schema.sql drop table if exists, c'est a dire, on supprime les tables existantes puis on recree et les donnees sont de nouveau inserees donc il y a une reinitialisation. `PDO::ERRMODE_EXCEPTION` declanche le try/catch. `.sqlite` n'est pas versionne car ca contient des donnees de la base de donnees qui changent a chaque nouvelle action , c'est pourquoi on le met dans le .gitignore.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` et `<?php echo ... ?>` permettent d'afficher une valeur mais la premiere est juste une syntaxe plus courte. On met un (int) devant `$eq['id']` pour convertir en nombre entier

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

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10min. J'ai oublié comment écrire une fonction de connexion pdo.
- **Prompt envoyé** : "peux-tu me montrer un exemple pour ecrire une fonction de fonction de connexion pdo"
- **Réponse retenue** (résumé) : l'IA a donné deux exemples de code et m'a explique le code fourni et j'ai trouve dedans ce qui me manquait
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code + je n'ai pas eu d'erreur dans la syntaxe et quand j'ai lance php init.php et je n'ai pas eu d'erreur sur cela
- **Apprentissage** (une phrase, avec vos mots) : le code fourni par l'IA n'est pas a copier-coller mais on doit comprendre ce qu'il donne parce que la reponse est egalement dans les exemples donnés.

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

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
