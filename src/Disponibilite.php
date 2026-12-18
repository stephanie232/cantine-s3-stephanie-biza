<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

/**
 * T3 : règles R3 (délai de préparation) et R4 (disponibilité).
 *
 * Les méthodes verifier...() renvoient null si tout va bien, ou le message
 * d'erreur (qui commence par le numéro de la règle) en cas de refus.
 * Les dates doivent avoir déjà été validées par R2.
 * Aucune lecture de l'horloge : la date du jour est toujours un paramètre.
 */
final class Disponibilite
{
    public const CAPACITE_PAR_JOUR = 120;
    public const DELAI_MINIMUM = 2;

    private static function date(string $texte): DateTimeImmutable
    {
        return new DateTimeImmutable($texte, new DateTimeZone('UTC'));
    }

    /**
     * Nombre de jours entre deux dates AAAA-MM-JJ (négatif si la cible est avant).
     * Réutilisable pour R5 (écart de préparation) et R8 (annulation).
     */
    public static function ecartJours(string $dateJour, string $dateCible): int
    {
        return (int) self::date($dateJour)->diff(self::date($dateCible))->format('%r%a');
    }

    /** R3 : le premier jour tombe au moins 2 jours après la date du jour. */
    public static function verifierDelai(string $dateJour, string $dateDebut): ?string
    {
        if (self::ecartJours($dateJour, $dateDebut) < self::DELAI_MINIMUM) {
            return 'R3 : le premier jour doit tomber au moins '
                . self::DELAI_MINIMUM . ' jours après la date du jour.';
        }

        return null;
    }

    /** Somme des couverts des réservations CONFIRMÉES dont la période contient ce jour. */
    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $requete = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :j1
               AND date_fin >= :j2"
        );
        $requete->execute(['j1' => $jour, 'j2' => $jour]);

        return (int) $requete->fetchColumn();
    }

    /** R4 : pour chaque jour de la période, déjà réservés + demandés <= 120. */
    public static function verifierDisponibilite(
        PDO $pdo,
        string $dateDebut,
        string $dateFin,
        int $couverts
    ): ?string {
        $jour = self::date($dateDebut);
        $dernier = self::date($dateFin);

        while ($jour <= $dernier) {
            $texte = $jour->format('Y-m-d');
            $deja = self::couvertsReserves($pdo, $texte);

            if ($deja + $couverts > self::CAPACITE_PAR_JOUR) {
                return "R4 : plus assez de places le $texte ($deja couverts déjà réservés"
                    . " + $couverts demandés > " . self::CAPACITE_PAR_JOUR . ').';
            }

            $jour = $jour->modify('+1 day');
        }

        return null;
    }
}