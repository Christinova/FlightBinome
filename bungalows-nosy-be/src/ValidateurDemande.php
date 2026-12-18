<?php
declare(strict_types=1);

namespace Bungalows;

/** Contrôles de dates (R1), de capacité (R3) et de validité du séjour (R4). */
final class ValidateurDemande
{
    /**
     * Retourne les refus R1 et R3. Si une date de séjour n'est pas réelle
     * ou au format AAAA-MM-JJ, aucun autre contrôle n'est effectué.
     */
    public static function erreurs(array $demande, int $capacite, string $jour): array
    {
        $arrivee = Dates::lire((string) ($demande['arrivee'] ?? ''));
        $depart = Dates::lire((string) ($demande['depart'] ?? ''));
        $erreurs = [];

        if ($arrivee === null) {
            $erreurs[] = "La date d'arrivée est invalide. Utilisez le format AAAA-MM-JJ et une date réelle.";
        }
        if ($depart === null) {
            $erreurs[] = "La date de départ est invalide. Utilisez le format AAAA-MM-JJ et une date réelle.";
        }
        if ($erreurs !== []) {
            return $erreurs;
        }

        $dateDuJour = Dates::lire($jour);
        if ($dateDuJour === null) {
            return ['La date du jour (simulation) est invalide.'];
        }

        if ($arrivee < $dateDuJour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }
        if ($depart <= $arrivee) {
            $erreurs[] = "La date de départ doit être strictement après la date d'arrivée.";
        } else {
            $nuits = (int) $arrivee->diff($depart)->format('%a');
            if ($nuits > 30) {
                $erreurs[] = 'Un séjour ne peut pas dépasser 30 nuits.';
            }
        }

        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        if ($adultes < 1) {
            $erreurs[] = 'Le séjour doit comprendre au moins un adulte.';
        }

        $placesOccupees = $adultes + intdiv($enfants + 1, 2);
        if ($placesOccupees > $capacite) {
            $erreurs[] = "La capacité est dépassée : {$placesOccupees} places nécessaires pour {$capacite} places disponibles.";
        }

        return $erreurs;
    }
}
