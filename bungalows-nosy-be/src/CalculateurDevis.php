<?php
declare(strict_types=1);

namespace Bungalows;

final class CalculateurDevis
{
    /**
     * Calcule le nombre de nuits, le sous-total, la remise longue durée
     * et le net du séjour.
     */
    public static function calculer(
        string $arrivee,
        string $depart,
        int $prixBase
    ): array {
        $nuits = Dates::nuits($arrivee, $depart);

        // Pour l'instant, le prix de chaque nuit est le prix de base.
        $sousTotal = count($nuits) * $prixBase;

        $remise = RemiseLongueDuree::calculer(
            $arrivee,
            $depart,
            $sousTotal
        );

        $net = $sousTotal - $remise['montant'];

        return [
            'nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'remise' => $remise['montant'],
            'pourcentage_remise' => $remise['pourcentage'],
            'net' => $net,
        ];
    }
}