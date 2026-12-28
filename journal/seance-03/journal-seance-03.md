# Journal de la séance 3 : point d'entrée unique et routage

|                               |                                                 |
| ----------------------------- | ----------------------------------------------- |
| **Numéro ETU**                | ETU003378                                       |
| **Nom et prénom**             | RAZAKANDISA Sariaka Niaina                      |
| **Date**                      | 28/12/2026                                      |
| **Durée réelle**              |                                                 |
| **Dépôt public**              | https://github.com/sariakaraza/m1-pret-materiel |
| **Chemin de ce journal**      | `journal/seance-03/journal-seance-03.md`        |
| **Dernier commit**            |                                                 |
| **Système et version de PHP** | Linux, PHP 8.3.6                                |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                                            | 1   | 2   | 3   | 4   |
| ----------------------------------------------------- | --- | --- | --- | --- |
| Lire une requête HTTP (méthode, chemin)               | ☐   | ☐   | ☒   | ☐   |
| Écrire une expression régulière simple                | ☐   | ☒   | ☐   | ☐   |
| Organiser du code en plusieurs fichiers               | ☐   | ☐   | ☒   | ☐   |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒   | ☐   | ☐   | ☐   |
| Notions de sécurité d'un serveur web                  | ☐   | ☒   | ☐   | ☐   |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

  1. fonctions pour traitement sql dans le meme fichier que les pages
  2. format des card
  3. separer en fonctions ceux qui peuvent etre assembles

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | Difficulté rencontrée                                                                                         | Solution trouvée                                                                                                                          |
| ----- | ------ | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| 16:20 | 1      | - creation de public/index.php avec le contenu donne<br>- lorsqu'on visite `/` on a :<br>Méthode : GET<br>URI      : /<br>Chemin   : /<br>Requête  :<br>- lorsqu'on visite `/equipements` on a :<br>Méthode : GET<br>URI      : /equipements/<br>Chemin   : /equipements/<br>Requête  :<br>-  lorsqu'on visite `/equipements/3?q=cam` on a :<br>Méthode : GET<br>URI      : /equipements/3?q=cam<br>Chemin   : /equipements/3<br>Requête  : q=cam<br>- lorsqu'on visite `/n-importe-quoi` on a : <br>Méthode : GET<br>URI      : /n-importe-quoi<br>Chemin   : /n-importe-quoi<br>Requête  :<br>- completer srx/helpers.php et creer une fonction qui renvoie le chemin demandé sans paramètres ni barre finale<br>- configurer src/config.php et srx/db.php avec une connexion ouverte qu'une seule fois | - renvoi du chemin demandé sans paramètres ni barre finale                                                    | - on utlise parse_url( ) et rtrim()                                                                                                       |
| 18:05 | 2      | - completer src/routes.php<br>- completer router.php<br>- remplacer le contenu de public/index.php<br>- creer des actions provisoires'                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | - fonctions et notions necessaires pour completer router<br>- erreur dans config.php lors du test des actions | - utiliser fonciton de comparaison, de conversion en entier, constante http 405 et constante http 404<br>- utiliser define() et non const |
|       | 3      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |                                                                                                               |                                                                                                                                           |
|       | 4      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |                                                                                                               |                                                                                                                                           |
|       | 5      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |                                                                                                               |                                                                                                                                           |
|       | 6      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |                                                                                                               |                                                                                                                                           |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant rtrim `/equipements` et `/equipements/` ne correspondent pas exactement a la meme chaine de caracteres et apres rtrim, le chemin est identique. `public/` est passé en racine du serveur plutôt que `seance-03/` car public car on y met les fichiers directements accessibles au navigateur, comme l'index et ca sert a proteger les autres fichiers car si c'est seance-03 en serveur on pourra acceder au condiguration etc

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` dans `$action(...)` signifie faire passer des valeurs du tableau dans une fonction. On distingue 404 : page ou route non trouvee, 405 : page avec methode http non autorisee. On convertit afin de bien pouvoir traiter les parametres exemple si on va l'utiliser pour une requete sql.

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

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10mn, probleme dans les fonctions qui retournent le chemin 
- **Prompt envoyé** : "donne moi un exemple d'une fonction qui renvoie le chemin demandé sans paramètres ni barre finale tout en me l'expliquant"
- **Réponse retenue (résumé)** : 
  ```php
  function obtenirChemin() {
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    return rtrim($chemin, '/');
}
  ```

- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test
- **Apprentissage (une phrase, avec vos mots)** : parse_url() extrait le chemin sans les params et rtrim() supprime la barre finale

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 15mn, les fonctions que j'ai utilise ne correspondent pas a ce que l'on cherche
- **Prompt envoyé** : "peux tu m'expliquer les fonctions et les notions necessaires pour completer ce route ??"
- **Réponse retenue (résumé)** : 
  |Élément à compléter|Fonction ou notion recherchée|
|---|---|
|Vérifier la correspondance du motif|Fonction de comparaison par expression régulière|
|Convertir les paramètres|Fonction de conversion en entier|
|Méthode non autorisée|Constante HTTP 405|
|Page introuvable|Constante HTTP 404|
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code
- **Apprentissage (une phrase, avec vos mots)** : `preg_match()` verifie si le chemin correspond au motif de la route et recupere les valeurs capturees

### Échange n° 3

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10mn, erreur au niveau de config.php, j'ai essaye de modifier mais l'erreur est bloquee
- **Prompt envoyé** : [Mon Dec 28 19:04:32 2026] 127.0.0.1:35378 [500]: GET / - Constant expression contains invalid operations in /home/sariaka/Documents/ITU/M1/S7/Remise a niveau/m1-pret-materiel/seance-03/src/config.php on line 3. Quelle pourrait etre la raison de cette erreur ? 
- **Réponse retenue (résumé)** : 
  |Élément à compléter|Fonction ou notion recherchée|
|---|---|
|Vérifier la correspondance du motif|Fonction de comparaison par expression régulière|
|Convertir les paramètres|Fonction de conversion en entier|
|Méthode non autorisée|Constante HTTP 405|
|Page introuvable|Constante HTTP 404|
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : relecture du code
- **Apprentissage (une phrase, avec vos mots)** : `preg_match()` verifie si le chemin correspond au motif de la route et recupere les valeurs capturees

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
