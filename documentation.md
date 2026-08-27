# Programmation Orientée Objet en PHP — Documentation complète

## Sommaire

1. [Rappel : les bases de l'OOP](#1-rappel--les-bases-de-loop)
2. [Encapsulation](#2-encapsulation)
3. [Héritage](#3-héritage)
4. [Classes abstraites](#4-classes-abstraites)
5. [Interfaces](#5-interfaces)
6. [Classes abstraites vs Interfaces : bien choisir](#6-classes-abstraites-vs-interfaces--bien-choisir)
7. [Polymorphisme](#7-polymorphisme)
8. [Traits](#8-traits)
9. [Autres notions utiles](#9-autres-notions-utiles)
10. [Erreurs fréquentes](#10-erreurs-fréquentes)
11. [Exercice guidé (sans correction)](#11-exercice-guidé-sans-correction)
12. [Glossaire rapide](#12-glossaire-rapide)

---

## 1. Rappel : les bases de l'OOP

La Programmation Orientée Objet (POO) organise le code autour d'**objets**, qui sont des instances de **classes**. Une classe est un "plan de construction" ; un objet est la "chose construite" à partir de ce plan.

```php
class Voiture
{
    public string $marque;

    public function rouler(): void
    {
        echo "{$this->marque} roule.";
    }
}

$maVoiture = new Voiture();       // instanciation
$maVoiture->marque = "Toyota";
$maVoiture->rouler();             // "Toyota roule."
```

Les 4 grands piliers de la POO sont :

| Pilier | En une phrase |
|---|---|
| **Encapsulation** | Cacher les détails internes, exposer seulement ce qui est nécessaire. |
| **Héritage** | Réutiliser du code en dérivant une classe d'une autre. |
| **Abstraction** | Définir un modèle général sans détailler l'implémentation. |
| **Polymorphisme** | Un même appel de méthode se comporte différemment selon l'objet réel. |

Ce document détaille chacun, avec l'héritage, l'abstraction (classes abstraites) et les interfaces en priorité, comme demandé par ton professeur.

---

## 2. Encapsulation

L'encapsulation consiste à **protéger l'état interne d'un objet** en contrôlant l'accès à ses propriétés via des modificateurs de visibilité.

### Les 3 niveaux de visibilité

| Modificateur | Accessible depuis... |
|---|---|
| `public` | N'importe où (à l'intérieur ou à l'extérieur de la classe) |
| `protected` | La classe elle-même **et** ses classes filles (héritage) |
| `private` | La classe elle-même **uniquement** (pas même les classes filles) |

```php
class CompteBancaire
{
    private float $solde = 0;   // inaccessible depuis l'extérieur

    public function deposer(float $montant): void
    {
        if ($montant > 0) {
            $this->solde += $montant;
        }
    }

    public function getSolde(): float   // "getter" : accès contrôlé en lecture
    {
        return $this->solde;
    }
}

$compte = new CompteBancaire();
$compte->deposer(100);
echo $compte->getSolde();     // 100
// $compte->solde = 999999;   // ERREUR : propriété privée inaccessible
```

**Pourquoi c'est important** : sans encapsulation, n'importe quel code pourrait modifier `$solde` directement et casser la cohérence de l'objet (ex : mettre un solde négatif sans passer par une règle métier).

---

## 3. Héritage

L'héritage permet à une classe (dite **classe fille** ou **classe dérivée**) de récupérer les propriétés et méthodes d'une autre classe (dite **classe mère**, **classe parente** ou **superclasse**), grâce au mot-clé `extends`.

### Syntaxe de base

```php
class Animal
{
    protected string $nom;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    public function manger(): string
    {
        return "{$this->nom} mange.";
    }
}

class Chien extends Animal
{
    public function aboyer(): string
    {
        return "{$this->nom} aboie !";
    }
}

$rex = new Chien("Rex");
echo $rex->manger();   // hérité de Animal → "Rex mange."
echo $rex->aboyer();   // propre à Chien  → "Rex aboie !"
```

### Le mot-clé `parent::`

Il permet à une classe fille d'appeler explicitement une méthode (souvent le constructeur) de sa classe parente, au lieu de tout réécrire.

```php
class Chat extends Animal
{
    private string $couleur;

    public function __construct(string $nom, string $couleur)
    {
        parent::__construct($nom);   // réutilise le constructeur d'Animal
        $this->couleur = $couleur;
    }
}
```

### Redéfinir une méthode (`override`)

Une classe fille peut réécrire (redéfinir) une méthode héritée pour changer son comportement :

```php
class Poisson extends Animal
{
    public function manger(): string
    {
        return "{$this->nom} mange des algues.";   // comportement différent
    }
}
```

### `final` : interdire l'héritage ou la redéfinition

- `final class MaClasse {}` → personne ne peut hériter de cette classe.
- `final public function maMethode() {}` → personne ne peut redéfinir cette méthode dans une classe fille.

### Points importants sur l'héritage en PHP

- Une classe ne peut hériter **que d'une seule** classe (pas d'héritage multiple direct en PHP, contrairement au C++).
- Tout ce qui est `public` ou `protected` dans la classe mère est accessible dans la classe fille. Ce qui est `private` ne l'est **pas**.
- Le mot-clé `self::` fait référence à la classe où le code est écrit ; `static::` (liaison statique tardive) fait référence à la classe réellement instanciée. C'est une nuance avancée mais bonne à connaître.

---

## 4. Classes abstraites

Une **classe abstraite** est une classe qui sert uniquement de **modèle** pour d'autres classes. Elle ne peut **jamais être instanciée directement**.

```php
abstract class Forme
{
    abstract public function calculerAire(): float;   // méthode abstraite : pas de corps, juste la signature

    public function decrire(): string                 // méthode concrète : déjà implémentée
    {
        return "Cette forme a une aire de " . $this->calculerAire();
    }
}
```

### Règles à retenir

1. On déclare une classe abstraite avec le mot-clé `abstract` avant `class`.
2. `new Forme()` provoquerait une **erreur fatale** : impossible d'instancier une classe abstraite.
3. Une classe abstraite peut contenir :
   - des **méthodes abstraites** (juste la signature, sans code — obligatoires à implémenter dans les filles) ;
   - des **méthodes concrètes** (avec du code, héritées telles quelles ou redéfinissables) ;
   - des **propriétés** (contrairement aux interfaces, voir plus bas).
4. **Toute classe qui hérite d'une classe abstraite doit implémenter toutes ses méthodes abstraites**, sinon elle doit elle-même être déclarée `abstract`.

### Exemple complet

```php
abstract class Forme
{
    protected string $nom;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    abstract public function calculerAire(): float;

    public function afficher(): string
    {
        return "{$this->nom} : aire = " . $this->calculerAire();
    }
}

class Rectangle extends Forme
{
    public function __construct(
        private float $largeur,
        private float $hauteur
    ) {
        parent::__construct("Rectangle");
    }

    public function calculerAire(): float
    {
        return $this->largeur * $this->hauteur;
    }
}

class Cercle extends Forme
{
    public function __construct(private float $rayon)
    {
        parent::__construct("Cercle");
    }

    public function calculerAire(): float
    {
        return M_PI * $this->rayon ** 2;
    }
}

$formes = [
    new Rectangle(4, 5),
    new Cercle(3),
];

foreach ($formes as $forme) {
    echo $forme->afficher() . "\n";
}
```

### Pourquoi utiliser une classe abstraite ?

- Pour **forcer** toutes les classes filles à implémenter certaines méthodes (garantie de cohérence).
- Pour **factoriser** du code commun (méthodes concrètes) tout en laissant une partie spécifique à chaque sous-classe.
- Pour exprimer une relation de type **"est un/une"** (`Rectangle` *est une* `Forme`).

---

## 5. Interfaces

Une **interface** définit un **contrat** : une liste de méthodes qu'une classe s'engage à implémenter, **sans donner aucune implémentation**.

```php
interface Volant
{
    public function voler(): string;
}
```

### Implémenter une interface

On utilise le mot-clé `implements` (pas `extends`) :

```php
class Oiseau implements Volant
{
    public function voler(): string
    {
        return "L'oiseau vole en battant des ailes.";
    }
}

class Avion implements Volant
{
    public function voler(): string
    {
        return "L'avion vole grâce à ses réacteurs.";
    }
}
```

### Une classe peut implémenter plusieurs interfaces

C'est la grande différence avec l'héritage (limité à une seule classe parente) :

```php
interface Nageur
{
    public function nager(): string;
}

class Canard implements Volant, Nageur
{
    public function voler(): string
    {
        return "Le canard vole un peu.";
    }

    public function nager(): string
    {
        return "Le canard nage bien.";
    }
}
```

### Règles à retenir

1. Toutes les méthodes d'une interface sont **implicitement publiques** et **sans corps** (pas de code, juste la signature) — sauf constantes, qui sont autorisées.
2. Une interface **ne peut pas contenir de propriétés** (contrairement à une classe abstraite).
3. Une classe qui `implements` une interface **doit** implémenter **toutes** ses méthodes, sinon erreur fatale.
4. Une interface peut hériter d'une ou plusieurs autres interfaces avec `extends` :

```php
interface Vehicule
{
    public function demarrer(): void;
}

interface VehiculeElectrique extends Vehicule
{
    public function recharger(): void;
}
```

5. On peut vérifier si un objet respecte une interface avec `instanceof` :

```php
if ($canard instanceof Volant) {
    echo $canard->voler();
}
```

### À quoi ça sert concrètement ?

Les interfaces permettent d'écrire du code qui **dépend d'un contrat, pas d'une classe précise**. Exemple typique en base de données :

```php
interface RepositoryInterface
{
    public function getAll(): array;
    public function find(int $id): ?object;
}

class EtudiantRepository implements RepositoryInterface
{
    public function getAll(): array { /* ... */ }
    public function find(int $id): ?object { /* ... */ }
}

class ProfesseurRepository implements RepositoryInterface
{
    public function getAll(): array { /* ... */ }
    public function find(int $id): ?object { /* ... */ }
}
```

Une fonction qui attend un `RepositoryInterface` en paramètre peut alors accepter **n'importe quelle classe qui respecte ce contrat**, sans se soucier de laquelle exactement :

```php
function afficherTout(RepositoryInterface $repo): void
{
    foreach ($repo->getAll() as $item) {
        // ...
    }
}
```

---

## 6. Classes abstraites vs Interfaces : bien choisir

| Critère | Classe abstraite | Interface |
|---|---|---|
| Mot-clé | `abstract class` + `extends` | `interface` + `implements` |
| Instanciable directement | ❌ Non | ❌ Non |
| Peut contenir des méthodes avec du code | ✅ Oui | ⚠️ Non (sauf constantes ; PHP 8+ n'autorise toujours pas de corps de méthode dans une interface classique) |
| Peut contenir des propriétés | ✅ Oui | ❌ Non |
| Héritage multiple | ❌ Une seule classe abstraite | ✅ Plusieurs interfaces possibles |
| Visibilité des méthodes | Peut varier (`public`, `protected`) | Toujours `public` |
| Exprime une relation | "est un/une" (`Chien` *est un* `Animal`) | "peut faire" / "a la capacité de" (`Chien` *peut* `Aboyer`) |

### Comment choisir ?

- Utilise une **classe abstraite** quand plusieurs classes partagent une **base commune forte** (mêmes propriétés, du code réutilisable) et une vraie relation de parenté ("est un/une").
- Utilise une **interface** quand tu veux juste garantir qu'une classe **sait faire quelque chose**, indépendamment de son type ou de sa hiérarchie. Une classe totalement différente d'une autre peut implémenter la même interface.
- Il est très courant (et une bonne pratique) de **combiner les deux** : une classe abstraite peut elle-même implémenter une interface, et ses classes filles héritent de ce contrat.

```php
interface Exportable
{
    public function toArray(): array;
}

abstract class Personne implements Exportable
{
    public function __construct(
        protected string $nom,
        protected string $prenom
    ) {}

    // Chaque classe fille doit fournir sa propre version de toArray()
    abstract public function toArray(): array;
}

class Eleve extends Personne
{
    public function __construct(
        string $nom,
        string $prenom,
        private string $matricule
    ) {
        parent::__construct($nom, $prenom);
    }

    public function toArray(): array
    {
        return [
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'matricule' => $this->matricule,
        ];
    }
}
```

---

## 7. Polymorphisme

Le polymorphisme ("plusieurs formes") signifie qu'on peut appeler **la même méthode** sur des objets de classes différentes, et que chacun réagit **à sa façon**, sans que le code appelant ait besoin de savoir de quel type précis il s'agit.

```php
abstract class Employe
{
    abstract public function calculerSalaire(): float;
}

class EmployeFixe extends Employe
{
    public function __construct(private float $salaireMensuel) {}

    public function calculerSalaire(): float
    {
        return $this->salaireMensuel;
    }
}

class EmployeCommission extends Employe
{
    public function __construct(
        private float $base,
        private float $ventes,
        private float $tauxCommission
    ) {}

    public function calculerSalaire(): float
    {
        return $this->base + ($this->ventes * $this->tauxCommission);
    }
}

$employes = [
    new EmployeFixe(300000),
    new EmployeCommission(150000, 2000000, 0.05),
];

foreach ($employes as $employe) {
    // Peu importe le type réel : la bonne méthode est appelée automatiquement
    echo $employe->calculerSalaire() . "\n";
}
```

C'est ce mécanisme qui rend les classes abstraites et les interfaces si puissantes : on écrit du code générique (`foreach ($employes as $employe) { $employe->calculerSalaire(); }`) qui fonctionne pour **tous les types présents et futurs**, tant qu'ils respectent le même contrat.

---

## 8. Traits

Un `trait` permet de **partager du code entre plusieurs classes sans lien d'héritage**. C'est utile quand deux classes non apparentées ont besoin du même comportement, mais qu'on ne peut pas (ou ne veut pas) créer un ancêtre commun.

```php
trait Horodatable
{
    private ?\DateTime $creeLe = null;

    public function marquerCree(): void
    {
        $this->creeLe = new \DateTime();
    }

    public function getDateCreation(): ?\DateTime
    {
        return $this->creeLe;
    }
}

class Commande
{
    use Horodatable;   // "importe" les méthodes du trait
}

class Article
{
    use Horodatable;   // même comportement, sans lien de parenté avec Commande
}
```

Une classe peut utiliser **plusieurs traits** à la fois (`use TraitA, TraitB;`). Les traits ne peuvent pas être instanciés seuls.

---

## 9. Autres notions utiles

### `static` — propriétés et méthodes de classe

Une propriété ou méthode `static` appartient à la **classe elle-même**, pas à une instance particulière. On y accède via `NomClasse::` au lieu de `$objet->`.

```php
class Compteur
{
    private static int $nombre = 0;

    public static function incrementer(): void
    {
        self::$nombre++;
    }

    public static function getNombre(): int
    {
        return self::$nombre;
    }
}

Compteur::incrementer();
Compteur::incrementer();
echo Compteur::getNombre();   // 2
```

### Constantes de classe

```php
class Statut
{
    const ACTIF = 1;
    const INACTIF = 2;
}

echo Statut::ACTIF;
```

### Méthodes magiques utiles

- `__construct()` : appelée automatiquement à la création de l'objet.
- `__toString()` : appelée quand l'objet est utilisé comme une chaîne (`echo $objet;`).
- `__get()` / `__set()` : interceptent l'accès à des propriétés inexistantes ou privées.

### Injection de dépendances (lien avec les interfaces)

Une bonne pratique courante consiste à faire dépendre une classe d'une **interface** plutôt que d'une classe concrète, pour pouvoir changer l'implémentation facilement (ex : passer d'une base MySQL à PostgreSQL sans toucher au code qui l'utilise) :

```php
interface ConnexionInterface
{
    public function connecter(): void;
}

class ConnexionPostgres implements ConnexionInterface
{
    public function connecter(): void { /* ... */ }
}

class Service
{
    public function __construct(private ConnexionInterface $connexion) {}
    // Service ne sait pas (et n'a pas besoin de savoir) qu'il s'agit de Postgres
}
```

---

## 10. Erreurs fréquentes

| Erreur | Cause | Solution |
|---|---|---|
| `Cannot instantiate abstract class` | `new` sur une classe `abstract` | Créer une classe fille concrète et l'instancier elle |
| `Class X contains 1 abstract method and must therefore be declared abstract` | Une méthode abstraite héritée n'a pas été implémentée | Implémenter la méthode manquante, ou déclarer la classe `abstract` |
| `Class X must implement Y::methode()` | Interface non totalement implémentée | Ajouter la méthode manquante dans la classe |
| `Cannot access private property` | Tentative d'accès à une propriété `private` depuis l'extérieur (ou une classe fille) | Utiliser un getter/setter public, ou passer la propriété en `protected` si l'accès depuis une fille est voulu |
| Héritage multiple (`extends A, B`) | PHP ne permet pas d'hériter de deux classes | Utiliser une interface (héritage multiple possible) ou des traits |

---

## 11. Exercice guidé (sans correction)

Pour t'entraîner sur ton propre projet (`gestionEtudiant2`), voici une démarche à suivre toi-même :

1. Ouvre `Eleve.php`, `Responsable.php`, `Utilisateur.php` dans `src/Entity/`.
2. Liste les propriétés/méthodes qu'elles ont en commun (nom, prénom, etc.).
3. Demande-toi : est-ce que ces trois classes représentent toutes "une personne" ? Si oui, c'est un bon candidat pour une **classe abstraite** `Personne`.
4. Identifie une méthode que chaque classe fille devra implémenter **différemment** (ex : `getRole()`, `toArray()`) → déclare-la `abstract` dans la classe mère.
5. Cherche un comportement transversal qui n'a rien à voir avec "être une personne" (ex : "peut être exporté", "peut être filtré") → ça, c'est plutôt une **interface**.
6. Modifie tes classes une par une, teste après chaque changement.
7. Vérifie que ton `autoload.php` retrouve bien tes nouvelles classes (respecte l'arborescence des dossiers/namespaces).

---

## 12. Glossaire rapide

- **Classe** : modèle définissant des propriétés et méthodes.
- **Objet / Instance** : "exemplaire" concret créé à partir d'une classe (`new`).
- **Propriété** : variable appartenant à une classe/objet.
- **Méthode** : fonction appartenant à une classe/objet.
- **Constructeur** : méthode `__construct()` exécutée à la création de l'objet.
- **`extends`** : mot-clé pour hériter d'une classe.
- **`implements`** : mot-clé pour respecter le contrat d'une interface.
- **`abstract`** : empêche l'instanciation directe, oblige les classes filles à compléter certaines méthodes.
- **`final`** : empêche l'héritage ou la redéfinition.
- **`self::`** : référence à la classe où le code est écrit.
- **`static::`** : référence à la classe réellement instanciée (liaison statique tardive).
- **`instanceof`** : vérifie si un objet est d'un certain type/implémente une interface.
- **Trait** : bloc de code réutilisable, importé dans une classe avec `use`.

---

*Documentation rédigée pour accompagner l'apprentissage personnel — à utiliser comme référence pendant que tu restructures ton propre code, pas comme corrigé à copier.*