<?php
declare(strict_types=1);

namespace Bungalows;

final class RemiseFidelite
{
    public static function pourcentage(int $sejoursTermines): int
    {
        if ($sejoursTermines >= 5) {
            return 8;
        }

        if ($sejoursTermines >= 2) {
            return 5;
        }

        return 0;
    }
    public static function contientHauteSaison(string $arrivee, string $depart): bool
{
    foreach (Dates::nuits($arrivee, $depart) as $nuit) {
        $moisJour = substr($nuit, 5);

        // Haute saison : 15 juillet au 15 septembre.
        if ($moisJour >= '07-15' && $moisJour <= '09-15') {
            return true;
        }

        // Haute saison : 15 décembre au 5 janvier, période à cheval sur l'année.
        if ($moisJour >= '12-15' || $moisJour <= '01-05') {
            return true;
        }
    }

    return false;
}
}