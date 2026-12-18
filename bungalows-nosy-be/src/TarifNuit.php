<?php
declare(strict_types=1);

namespace Bungalows;

/** Calcule le tarif d'une nuit avec les coefficients de saison et de week-end (R6). */
final class TarifNuit
{
    /** Retourne le prix arrondi à l'ariary le plus proche, avec 0,5 vers le haut. */
    public static function prix(int $prixBase, string $nuit): int
    {
        if ($prixBase <= 0) {
            throw new \InvalidArgumentException('Le prix de base doit être positif.');
        }

        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new \InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
        }

        $coefficientSaison = Saison::pourcentage($nuit);
        $jourSemaine = (int) $date->format('N'); // 5 = vendredi, 6 = samedi
        $coefficientWeekend = $jourSemaine === 5 || $jourSemaine === 6 ? 120 : 100;

        $numerateur = $prixBase * $coefficientSaison * $coefficientWeekend;
        return intdiv($numerateur + 5000, 10000);
    }
}
