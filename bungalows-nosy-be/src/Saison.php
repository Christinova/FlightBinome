<?php
declare(strict_types=1);

namespace Bungalows;

/** Détermine le pourcentage de saison applicable à une nuit (R5). */
final class Saison
{
    /** Retourne 100, 120 ou 150 selon le jour de la nuit. */
    public static function pourcentage(string $nuit): int
    {
        if (Dates::lire($nuit) === null) {
            throw new \InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
        }

        $moisJour = substr($nuit, 5, 5);

        // Haute saison : 15 juillet–15 septembre et 15 décembre–5 janvier.
        if (
            self::entre($moisJour, '07-15', '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05'
        ) {
            return 150;
        }

        // Moyenne saison : 1er mai–14 juillet et 16 septembre–30 novembre.
        if (
            self::entre($moisJour, '05-01', '07-14')
            || self::entre($moisJour, '09-16', '11-30')
        ) {
            return 120;
        }

        return 100;
    }

    private static function entre(string $valeur, string $debut, string $fin): bool
    {
        return $valeur >= $debut && $valeur <= $fin;
    }
}
