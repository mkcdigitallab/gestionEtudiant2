<?php

namespace gestionEtudiant2\Core;

class Debug
{
    private static array $timers = [];

    /**
     * Affiche une variable de façon lisible, sans arrêter le script.
     * Équivalent amélioré de var_dump().
     *
     * Exemple : Debug::dump($etudiant);
     */
    public static function dump(mixed ...$vars): void
    {
        foreach ($vars as $var) {
            [$file, $line] = self::caller();

            echo '<pre style="background:#1e1e1e;color:#d4d4d4;padding:12px 16px;'
                . 'border-left:4px solid #4ec9b0;margin:8px 0;font-size:13px;'
                . 'border-radius:4px;overflow:auto;">';
            echo "<strong style=\"color:#4ec9b0;\">{$file}:{$line}</strong>\n\n";
            var_export($var);
            echo '</pre>';
        }
    }

    /**
     * Comme dump(), mais arrête l'exécution du script juste après.
     * "dd" = dump and die. C'est la méthode que tu utiliseras le plus souvent.
     *
     * Exemple : Debug::dd($_POST, $etudiant);
     */
    public static function dd(mixed ...$vars): never
    {
        self::dump(...$vars);
        exit;
    }

    /**
     * Écrit un message dans un fichier de log, avec horodatage.
     * Utile quand tu ne peux pas afficher à l'écran (ex: en AJAX, en CLI,
     * ou pour tracer ce qui se passe sans polluer la page).
     *
     * Exemple : Debug::log("Connexion échouée pour : " . $email);
     */
    public static function log(mixed $message, string $fichier = 'debug.log'): void
    {
        $dossier = __DIR__ . '/../../logs';

        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }

        $texte = is_string($message) ? $message : print_r($message, true);
        $ligne = '[' . date('Y-m-d H:i:s') . '] ' . $texte . PHP_EOL;

        file_put_contents($dossier . '/' . $fichier, $ligne, FILE_APPEND);
    }

    /**
     * Démarre un chronomètre nommé, pour mesurer le temps d'exécution
     * d'une portion de code (ex: une requête SQL lente).
     *
     * Exemple :
     * Debug::timerStart('recherche_etudiants');
     * ... code à mesurer ...
     * Debug::timerEnd('recherche_etudiants');
     */
    public static function timerStart(string $nom): void
    {
        self::$timers[$nom] = microtime(true);
    }

    /**
     * Arrête le chronomètre et affiche le temps écoulé en millisecondes.
     */
    public static function timerEnd(string $nom): void
    {
        if (!isset(self::$timers[$nom])) {
            self::dump("Timer '$nom' jamais démarré avec timerStart().");
            return;
        }

        $duree = (microtime(true) - self::$timers[$nom]) * 1000;
        unset(self::$timers[$nom]);

        echo '<div style="background:#1e1e1e;color:#dcdcaa;padding:6px 12px;'
            . 'border-left:4px solid #dcdcaa;margin:8px 0;font-size:13px;'
            . 'border-radius:4px;font-family:monospace;">';
        echo "⏱ {$nom} : " . number_format($duree, 2) . " ms";
        echo '</div>';
    }

    /**
     * Affiche la mémoire actuellement utilisée par le script (en Mo).
     */
    public static function memory(): void
    {
        $mo = memory_get_usage() / 1024 / 1024;

        echo '<div style="background:#1e1e1e;color:#c586c0;padding:6px 12px;'
            . 'border-left:4px solid #c586c0;margin:8px 0;font-size:13px;'
            . 'border-radius:4px;font-family:monospace;">';
        echo "🧠 Mémoire utilisée : " . number_format($mo, 2) . " Mo";
        echo '</div>';
    }

    /**
     * Retrouve le fichier et la ligne d'où dump()/dd() ont été appelés,
     * pour savoir précisément où regarder dans le code.
     */
    private static function caller(): array
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);
        $origine = $trace[1] ?? $trace[0];

        $file = basename($origine['file'] ?? 'inconnu');
        $line = $origine['line'] ?? '?';

        return [$file, $line];
    }
}