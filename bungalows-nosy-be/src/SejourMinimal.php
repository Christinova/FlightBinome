<?php
declare(strict_types=1);

namespace Bungalows;

/** Détermine le nombre minimal de nuits exigé pour un séjour (R7). */
final class SejourMinimal
{
    public static function nuitsRequises(string $arrivee, string $depart): int
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new \InvalidArgumentException('Le séjour doit avoir des dates valides et un départ après l’arrivée.');
        }

        $hauteSaison = false;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5, 5);

            // Noël et le Nouvel An : nuits du 24 décembre au 1er janvier inclus.
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }

            if (Saison::pourcentage($nuit) === 150) {
                $hauteSaison = true;
            }
        }

        return $hauteSaison ? 3 : 1;
    }
}
