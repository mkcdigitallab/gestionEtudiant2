<?php

namespace gestionEtudiant2\Core;

use PDOException;

class Database
{
    private static ?\PDO $pdo = null;

    private function __construct()
    {
    }

    private static function connexion(): \PDO
    {
        // On ne se connecte qu'une seule fois par requête HTTP,
        // au lieu de reconnecter à chaque appel de query()/executeQuery()...
        if (self::$pdo === null) {
            try {
                $dsn = "pgsql:host=localhost;dbname=gestionetudiant";

                self::$pdo = new \PDO($dsn, "postgres", "default");

                self::$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_OBJ);
            } catch (PDOException $e) {
                die("Erreur connexion PostgreSQL : " . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    public static function query(string $sql, bool $single = true): mixed
    {
        $stmt = self::connexion()->query($sql);

        return $single ? $stmt->fetch() : $stmt->fetchAll();
    }

    public static function executeQuery(string $sql, array $datas = [], bool $single = true): mixed
    {
        $stmt = self::connexion()->prepare($sql);
        $stmt->execute($datas);

        return $single ? $stmt->fetch() : $stmt->fetchAll();
    }

    public static function executeUpdate(string $sql, array $datas = []): int
    {
        $stmt = self::connexion()->prepare($sql);
        $stmt->execute($datas);

        return $stmt->rowCount();
    }

    /**
     * Pour un INSERT qui se termine par "RETURNING id" (recommandé en PostgreSQL) :
     * exécute la requête et renvoie directement l'id créé.
     *
     * Exemple d'appel :
     * Database::executeInsert(
     *     "INSERT INTO etudiant (nom, prenom) VALUES (:nom, :prenom) RETURNING id",
     *     ['nom' => 'Diop', 'prenom' => 'Awa']
     * );
     */
    public static function executeInsert(string $sql, array $datas = []): int
    {
        $stmt = self::connexion()->prepare($sql);
        $stmt->execute($datas);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Récupère une seule valeur brute (COUNT, MAX, un id isolé...),
     * sans avoir à faire ->fetch()->colonne ensuite.
     */
    public static function fetchValue(string $sql, array $datas = []): mixed
    {
        $stmt = self::connexion()->prepare($sql);
        $stmt->execute($datas);

        return $stmt->fetchColumn();
    }

    /**
     * Vérifie simplement si une ligne correspond à la requête.
     * Utile pour valider une contrainte d'unicité (ex: email déjà pris).
     */
    public static function exists(string $sql, array $datas = []): bool
    {
        return (bool) self::fetchValue($sql, $datas);
    }

    /**
     * Groupe de méthodes pour les transactions :
     * utile quand plusieurs requêtes doivent réussir ensemble ou pas du tout
     * (ex: créer un étudiant + créer son dossier d'inscription).
     */
    public static function beginTransaction(): bool
    {
        return self::connexion()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::connexion()->commit();
    }

    public static function rollback(): bool
    {
        return self::connexion()->rollBack();
    }

    public static function inTransaction(): bool
    {
        return self::connexion()->inTransaction();
    }
}