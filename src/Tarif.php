<?php

declare(strict_types=1);

namespace App;

use PDO;
use RuntimeException;

/**
 * T5 : calcul du montant d'une réservation (R5, R6, R7).
 *
 * Tout est en nombres entiers (Ariary), divisions entières avec intdiv().
 * Ordre du calcul : base -> majoration -> remise -> arrondi.
 */
final class Tarif
{
    public const REPAS_GRAND_GROUPE = 100;

    /**
     * Calcul pur, sans base de données ni date : facile à tester.
     *
     * @param int $prixCouvert prix d'un couvert (table menus)
     * @param int $couverts    couverts par jour
     * @param int $nombreJours nombre de jours, premier et dernier compris
     * @param int $ecart       jours entre la date du jour et le premier jour
     */
    public static function calculerMontant(
        int $prixCouvert,
        int $couverts,
        int $nombreJours,
        int $ecart
    ): int {
        $repas = $couverts * $nombreJours;

        // R5 : prix de base
        $montant = $repas * $prixCouvert;

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant, 10);
        }

        // R6 : remise grand groupe de 10 % (sur le montant après majoration)
        if ($repas >= self::REPAS_GRAND_GROUPE) {
            $montant -= intdiv($montant, 10);
        }

        // R7 : arrondi à la centaine d'Ariary supérieure
        return intdiv($montant + 99, 100) * 100;
    }

    /**
     * Calcule le montant d'une réservation à partir des saisies déjà validées
     * (R1 et R2) : lit le prix du menu, puis calcule les jours et l'écart.
     */
    public static function montantReservation(
        PDO $pdo,
        string $menu,
        int $couverts,
        string $dateJour,
        string $dateDebut,
        string $dateFin
    ): int {
        $requete = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $requete->execute(['code' => $menu]);
        $prix = $requete->fetchColumn();

        if ($prix === false) {
            throw new RuntimeException("Menu inconnu : $menu");
        }

        $nombreJours = Disponibilite::ecartJours($dateDebut, $dateFin) + 1;
        $ecart = Disponibilite::ecartJours($dateJour, $dateDebut);

        return self::calculerMontant((int) $prix, $couverts, $nombreJours, $ecart);
    }
}