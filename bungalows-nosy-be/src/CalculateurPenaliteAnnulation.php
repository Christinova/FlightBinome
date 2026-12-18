<?php
declare(strict_types=1);

namespace Bungalows;

/** Calcule la pénalité et les montants liés à une annulation (R13). */
final class CalculateurPenaliteAnnulation
{
    public static function calculer(int $net, int $verse, int $joursAvantArrivee): array
    {
        if ($net < 0 || $verse < 0) {
            throw new \InvalidArgumentException('Le net et le montant versé ne peuvent pas être négatifs.');
        }

        $pourcentage = self::pourcentage($joursAvantArrivee);
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }

    /** Les jours négatifs signifient que la date d'arrivée est dépassée. */
    public static function pourcentage(int $joursAvantArrivee): int
    {
        if ($joursAvantArrivee >= 14) {
            return 0;
        }
        if ($joursAvantArrivee >= 7) {
            return 30;
        }
        if ($joursAvantArrivee >= 2) {
            return 70;
        }
        return 100;
    }
}
