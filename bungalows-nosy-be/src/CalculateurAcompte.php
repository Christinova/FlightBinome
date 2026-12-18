<?php
declare(strict_types=1);

namespace Bungalows;

final class CalculateurAcompte
{
    /** Calcule l'acompte : 30 % du net arrondi au millier supérieur. */
    public static function calculer(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return $net;
        }

        $acompte = intdiv($net * 30 + 99_999, 100_000) * 1_000;
        return min($acompte, $net);
    }
}
