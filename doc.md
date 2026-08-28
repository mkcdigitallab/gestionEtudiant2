# gestionEtudiant2 — Architecture & guide pour le module Inscription

Ce README complète `documentation.md` (théorie POO : héritage, classes
abstraites, interfaces...). Ici, on relie cette théorie à **ton code réel**,
pour que tu puisses construire toi-même le module « Nouvelle inscription »
en respectant les conventions déjà en place dans le projet.

---

## 1. Ce qui existe déjà — comment ça s'articule

```
Requête HTTP
     │
     ▼
public/index.php ──► déclare les routes sur un Router
     │
     ▼
Router::dispatch() ──► trouve la route, instancie le Controller, appelle l'action
     │
     ▼
Controller (src/Controller/) ──► récupère les $_GET/$_POST,
     │                            appelle un ou plusieurs Repository,
     │                            construit des objets Core (Filtre, Pagination...)
     ▼
Repository (src/Repository/) ──► construit le SQL, appelle Database::
     │
     ▼
Core/Database.php ──► exécute la requête PDO (PostgreSQL), renvoie les lignes
     │
     ▼
Controller ──► require_once la vue correspondante (src/vews/.../*.php)
     │
     ▼
Vue (HTML + PHP) ──► affiche les données reçues du Controller
```

**Ce que fait chaque couche, en une phrase :**

| Couche | Rôle | Exemple existant |
|---|---|---|
| `Router` | Associe une URL + méthode HTTP à un Controller/action | `$router->get('/inscription', ElevesETInscriptions::class, 'getInscription')` |
| `Controller` | Orchestre : lit la requête, appelle les Repository, choisit la vue | `ElevesETInscriptions::getElevesEtInscriptions()` |
| `Repository` | Construit et exécute le SQL, renvoie des données brutes ou des Entity | `EtudiantsRepository::getAll()` |
| `Core\Database` | Point d'accès unique à PDO (connexion, requêtes préparées, transactions) | `Database::executeQuery(...)` |
| `Entity` | Représente une ligne de table sous forme d'objet (getters/setters) | `Eleve`, `Responsable`, `Inscription` |
| `Core\Filtre` / `Core\Pagination` | Objets "valeur" qui transportent des critères de recherche/pagination | utilisés par `getElevesEtInscriptions()` |
| `Core\Debug` | Outils de débogage (`dd()`, `log()`, chronomètres) | à utiliser pendant le dev |
| Vue (`src/vews/...`) | Affichage HTML, reçoit des variables PHP simples | `index.html.php`, `Index.php` |

Ce découpage porte un nom : c'est une variante du patron **MVC**
(Modèle-Vue-Contrôleur), où le "Modèle" est en fait scindé en deux :
**Entity** (représente une donnée) + **Repository** (sait aller la
chercher/l'écrire en base).

---

## 2. ⚠️ Bug à corriger avant de continuer

Tes classes dans `src/Entity/` déclarent :

```php
namespace App\Entity;
```

...alors que `autoload.php` ne reconnaît que les classes commençant par
`gestionEtudiant2\` :

```php
$prefix = 'gestionEtudiant2\\';
if (!str_starts_with($class, $prefix)) {
    return; // toute classe hors "gestionEtudiant2\" est ignorée
}
```

**Conséquence concrète :** si tu écris quelque part
`use gestionEtudiant2\Entity\Eleve;` puis `new Eleve(...)`, PHP cherchera
la classe, ne la trouvera pas via l'autoload (mauvais préfixe), et plantera
avec une erreur `Class "gestionEtudiant2\Entity\Eleve" not found`.

**À toi de choisir une correction** (n'importe laquelle des deux
fonctionne, choisis celle que tu comprends le mieux) :
1. Renommer `namespace App\Entity;` en `namespace gestionEtudiant2\Entity;`
   dans les 8 fichiers de `src/Entity/` (cohérent avec le reste du projet) ;
   **ou**
2. Modifier `autoload.php` pour accepter aussi le préfixe `App\`.

*Vérifie ensuite avec un petit script de test (`php -r "require
'autoload.php'; new gestionEtudiant2\Entity\Eleve(...);"`) que la classe se
charge sans erreur avant d'aller plus loin.*

---

## 3. Où branche-t-on le module Inscription ?

Actuellement, `ElevesETInscriptions::getInscription()` fait juste :

```php
public function getInscription() {
    require_once dirname(__DIR__) . '/vews/Inscriptios/Index.php';
}
```

...et cette vue est le HTML statique d'origine (avec le `<script>` JS que
tu voulais éliminer). Il faut donc reconstruire cette vue exactement comme
tu l'as fait dans la version procédurale autonome, mais **en respectant les
couches déjà en place** au lieu d'un unique gros `index.php`.

### 3.1 Tables à prévoir côté base de données

D'après tes Entity existantes, tu as déjà : `eleves`, `responsables`,
`classes`, `inscriptions`, `statuts`, `annees_scolaires`. Il te manque
probablement une table pour les pièces justificatives, par exemple :

```sql
CREATE TABLE justificatifs (
    id SERIAL PRIMARY KEY,
    inscription_id INT REFERENCES inscriptions(id),
    type VARCHAR(50),   -- 'extrait_naissance', 'certificat_medical', ...
    chemin_fichier TEXT,
    fourni_le TIMESTAMP DEFAULT now()
);
```

*Question à te poser : est-ce que `justificatifs` a besoin de sa propre
Entity + Repository, sur le modèle de `Classe`/`Responsable` ? (Réponse :
oui, très probablement, pour rester cohérent avec le reste du projet.)*

### 3.2 Correspondance avec le guide POO déjà fourni (`documentation.md`)

Le `documentation.md` de ton dépôt propose déjà, section 11, un exercice
guidé sur `Personne` (classe abstraite commune à `Eleve`/`Responsable`/
`Utilisateur`). Le module Inscription est l'occasion d'appliquer la **même
logique** à un second endroit du projet, sur les **étapes du formulaire**
plutôt que sur les personnes :

| Concept du cours | Application dans `Inscription` |
|---|---|
| Classe abstraite | `abstract class Etape` avec `abstract public function valider(array $donnees): array;` |
| Classes filles | `EtapeEleve`, `EtapeResponsable`, `EtapeJustificatifs`, `EtapeValidation`, chacune dans `src/Etape/` (nouveau dossier à créer, même logique que `src/Entity/`) |
| Interface | `interface Uploadable { public function traiterFichiers(array $fichiers): array; }`, implémentée uniquement par `EtapeJustificatifs` |
| Polymorphisme | Le contrôleur ne fait plus de `switch($step)` pour valider : il fait `$etapes[$step]->valider($_POST)`, quel que soit le type réel de l'étape |
| Repository | `InscriptionRepository` (déjà créé, vide) : à toi de le remplir avec les méthodes `creerEleve()`, `creerResponsable()`, `creerInscription()`, `ajouterJustificatif()` |
| Entity | Réutilise `Eleve`, `Responsable`, `Inscription` déjà existantes — pas besoin d'en recréer |

### 3.3 Plan concret, dans l'ordre

1. **Corrige le bug de namespace** (partie 2) — rien d'autre ne marchera
   sinon.
2. **Complète `InscriptionRepository.php`** (actuellement vide) avec des
   méthodes qui insèrent en base via `Database::executeInsert(...)`,
   sur le modèle de ce que fait déjà `EtudiantsRepository`.
3. **Crée `src/Etape/Etape.php`** (classe abstraite) en t'inspirant de
   l'exemple `Forme`/`Employe` du `documentation.md`, adapté à
   `valider(array $donnees): array`.
4. **Crée les 4 classes filles** dans `src/Etape/` : chacune reprend la
   logique de validation qu'on avait écrite dans `validateStep1()`/
   `validateStep2()` de la version procédurale, mais sous forme de méthode
   `valider()`.
5. **Ajoute une route POST** dans `public/index.php` :
   ```php
   $router->post('/inscription', ElevesETInscriptions::class, 'postInscription');
   ```
   *(Le `Router` gère déjà `post()` — regarde `Core/Router.php`, la
   méthode existe mais n'est utilisée par aucune route pour l'instant.)*
6. **Écris `postInscription()`** dans le Controller : il lit `$_SESSION`
   et `$_POST`, instancie `$etapes[$step]`, appelle `->valider()`, et
   selon le résultat avance l'étape ou redirige avec les erreurs — même
   logique que ton `index.php` procédural, mais en délégant la validation
   à l'objet `Etape` au lieu de fonctions globales.
7. **Découpe la vue** `Index.php` en un fichier par étape dans
   `src/vews/Inscriptios/`, comme tu l'avais fait avec `step1.php`...
   `step4.php`, en retirant tout le `<script>`.
8. **Supprime le JS** de la vue (le `<script>` en bas du fichier) : la
   navigation passe maintenant entièrement par les vraies routes GET/POST
   du `Router`.

---

## 4. Où mettre les nouveaux dossiers/fichiers

Respecte l'arborescence déjà en place :

```
src/
├── Config/
├── Controller/
│   └── ElevesETInscriptions.php     (existant : à compléter, pas à remplacer)
├── Core/
│   ├── Database.php
│   ├── Router.php
│   └── ...
├── Entity/
│   ├── Eleve.php                    (existant, réutilisé tel quel)
│   ├── Responsable.php              (existant, réutilisé tel quel)
│   ├── Inscription.php              (existant, réutilisé tel quel)
│   └── Justificatif.php             (à créer, même style que les autres Entity)
├── Etape/                           (nouveau dossier, à créer)
│   ├── Etape.php                    (abstract class)
│   ├── EtapeEleve.php
│   ├── EtapeResponsable.php
│   ├── EtapeJustificatifs.php
│   └── EtapeValidation.php
├── Repository/
│   ├── EtudiantsRepository.php      (existant, réutilisé tel quel)
│   └── InscriptionRepository.php    (existant mais vide : à remplir)
└── vews/
    └── Inscriptios/
        ├── step1.php   (remplace le contenu statique d'Index.php)
        ├── step2.php
        ├── step3.php
        ├── step4.php
        └── success.php
```

**Rappel important sur l'autoload** : chaque nouvelle classe doit être
placée à un chemin qui correspond exactement à son namespace. Si tu crées
`src/Etape/Etape.php`, son namespace doit être
`namespace gestionEtudiant2\Etape;` pour que `autoload.php` la retrouve
automatiquement (relis la partie 2).

---

## 5. Checklist avant de considérer le module terminé

- [ ] Le bug de namespace `App\Entity` vs `gestionEtudiant2\` est corrigé,
      et un test rapide confirme que `new Eleve(...)` fonctionne via
      l'autoload.
- [ ] `Etape` est bien `abstract` et ne peut pas être instanciée
      directement (essaie `new Etape()` exprès pour voir l'erreur, puis
      retire l'essai).
- [ ] Le Controller n'a plus aucun `if`/`switch` sur le numéro d'étape
      pour la validation — uniquement `$etapes[$step]->valider(...)`.
- [ ] `InscriptionRepository` utilise `Database::executeInsert()` /
      `executeQuery()` comme le fait déjà `EtudiantsRepository`, pas de
      nouvelle façon de faire du SQL.
- [ ] Plus aucune balise `<script>` dans les vues du module Inscription.
- [ ] Tu peux expliquer, avec ton propre code `Etape`, la différence
      entre la classe abstraite et l'interface `Uploadable`.

---

## 6. Pour la théorie

Tout le rappel de cours (encapsulation, héritage, `abstract`, interfaces,
polymorphisme, traits, `static`, erreurs fréquentes, glossaire) est déjà
dans `documentation.md` à la racine du projet — ce README ne le répète
pas, il indique seulement **où** appliquer chaque notion dans le code que
tu es en train d'écrire.