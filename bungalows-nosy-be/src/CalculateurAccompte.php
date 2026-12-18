<?php
declare(strict_types=1);

namespace Bungalows;

final class CalculateurAcompte
{
    /**
     * Calcule 30 % du net, arrondi au millier supérieur,
     * sans dépasser le net.
     */
    public static function calculer(
    int $net,
    string $arrivee,
    string $jour
): int {
    $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);

    // Si l'arrivée est aujourd'hui ou dans moins de 7 jours,
    // le net entier est exigé.
    if ($joursAvantArrivee < 7) {
        return $net;
    }

    // 30 % du net, arrondi au millier d'ariary supérieur.
    $acompte = intdiv($net * 30 + 99_999, 100_000) * 1_000;

    return min($acompte, $net);
}
}