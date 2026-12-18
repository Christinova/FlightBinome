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
        int $prixBase,
        int $sejoursTermines,
        int $adultes,
        string $jour
    ): array {
        $nuits = Dates::nuits($arrivee, $depart);
        $sousTotal = count($nuits) * $prixBase;

        $remiseLongueDuree = RemiseLongueDuree::calculer(
            $arrivee,
            $depart,
            $sousTotal
        );

        $pourcentageFidelite = 0;
        if (!RemiseFidelite::contientHauteSaison($arrivee, $depart)) {
            $pourcentageFidelite = RemiseFidelite::pourcentage($sejoursTermines);
        }

        $montantFidelite = intdiv($sousTotal * $pourcentageFidelite + 50, 100);

        // La remise longue durée est prioritaire en cas d'égalité.
        if ($remiseLongueDuree['pourcentage'] >= $pourcentageFidelite) {
            $typeRemise = 'longue durée';
            $pourcentageRemise = $remiseLongueDuree['pourcentage'];
            $montantRemise = $remiseLongueDuree['montant'];
        } else {
            $typeRemise = 'fidélité';
            $pourcentageRemise = $pourcentageFidelite;
            $montantRemise = $montantFidelite;
        }

        $net = $sousTotal - $montantRemise;

            $taxe = CalculateurTaxe::calculer(
            $adultes,
            count($nuits)
        );
        $acompte = CalculateurAcompte::calculer($net, $arrivee, $jour);

        return [
            'nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'type_remise' => $typeRemise,
            'pourcentage_remise' => $pourcentageRemise,
            'remise' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => $acompte,
        ];
    }
}
