<?php

$dsn = "pgsql:host=localhost;dbname=gestionetudiant";

try {

    $pdo = new PDO(
        $dsn,
        "postgres",
        "default"
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "<h2>Connexion réussie ✅</h2>";

    $stmt = $pdo->query("SELECT * FROM eleves");

    $eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    var_dump($eleves);
    echo "</pre>";

} catch (PDOException $e) {

    echo "<h2>Erreur ❌</h2>";

    echo "<pre>";
    echo $e->getMessage();
    echo "</pre>";
}