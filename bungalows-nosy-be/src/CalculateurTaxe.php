<?php
declare(strict_types=1);

namespace Bungalows;

final class CalculateurTaxe
{
    private const TAXE_PAR_ADULTE_PAR_NUIT = 2000;
    private const MAX_NUITS_TAXEES = 7;

    public static function calculer(int $adultes, int $nombreNuits): int
    {
        $nuitsTaxees = min($nombreNuits, self::MAX_NUITS_TAXEES);

        return $adultes * $nuitsTaxees * self::TAXE_PAR_ADULTE_PAR_NUIT;
    }
}