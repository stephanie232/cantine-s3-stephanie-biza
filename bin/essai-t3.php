<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;

// Base en mémoire : schema.sql + seed.sql, sans toucher à data/cantine.db
$pdo = Database::creer(':memory:');
$jour = '2026-03-02';
$echecs = 0;

function verifier(string $id, ?string $erreur, ?string $regleAttendue): void
{
    global $echecs;
    $ok = $regleAttendue === null
        ? $erreur === null
        : ($erreur !== null && str_starts_with($erreur, $regleAttendue));
    if (!$ok) {
        $echecs++;
    }
    echo ($ok ? 'OK     ' : 'ECHEC  ') . $id . '  ->  ' . ($erreur ?? 'accepté') . PHP_EOL;
}

$r3 = [
    ['N1-15', '2026-03-02', 'R3'],
    ['N1-16', '2026-03-03', 'R3'],
    ['N1-17', '2026-03-04', null],
];
foreach ($r3 as [$id, $debut, $attendu]) {
    verifier($id, Disponibilite::verifierDelai($jour, $debut), $attendu);
}

$r4 = [
    ['N1-18', '2026-03-11', '2026-03-11', 10, null],
    ['N1-19', '2026-03-11', '2026-03-11', 11, 'R4'],
    ['N1-20', '2026-03-12', '2026-03-14', 10, null],
    ['N1-21', '2026-03-12', '2026-03-14', 11, 'R4'],
    ['N1-22', '2026-03-10', '2026-03-10', 40, null],
    ['N1-23', '2026-03-08', '2026-03-12', 11, 'R4'],
    ['N1-24', '2026-03-20', '2026-03-22', 50, null],
];
foreach ($r4 as [$id, $debut, $fin, $couverts, $attendu]) {
    verifier($id, Disponibilite::verifierDisponibilite($pdo, $debut, $fin, $couverts), $attendu);
}

echo PHP_EOL . ($echecs === 0 ? 'Tous les cas sont corrects.' : "$echecs cas en échec.") . PHP_EOL;
exit($echecs === 0 ? 0 : 1);