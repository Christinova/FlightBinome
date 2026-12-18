<?php
declare(strict_types=1);

namespace Bungalows;

/** Calcule la remise basée uniquement sur la durée du séjour. */
final class RemiseLongueDuree
{
    /** @return array{nuits:int,pourcentage:int,montant:int} */
    public static function calculer(string $arrivee, string $depart, int $sousTotal): array
    {
        $nombreNuits = count(Dates::nuits($arrivee, $depart));
        $pourcentage = $nombreNuits >= 14 ? 15 : ($nombreNuits >= 7 ? 10 : 0);
        // Arrondi à l'ariary le plus proche, 0,5 vers le haut.
        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return [
            'nuits' => $nombreNuits,
            'pourcentage' => $pourcentage,
            'montant' => $montant,
        ];
    }
}
