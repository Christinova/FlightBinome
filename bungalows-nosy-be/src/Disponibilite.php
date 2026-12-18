<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Vérifie les réservations confirmées et les périodes de fermeture. */
final class Disponibilite
{
    public static function estDisponible(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerReservation = null): bool
    {
        $sql = <<<'SQL'
            SELECT
                (SELECT COUNT(*) FROM reservation
                 WHERE id_bungalow = :id_res
                   AND statut = 'CONFIRMEE'
                   AND arrivee < :depart_res AND depart > :arrivee_res
                   AND (:ignorer IS NULL OR id <> :ignorer))
              + (SELECT COUNT(*) FROM fermeture
                 WHERE id_bungalow = :id_ferm
                   AND debut < :depart_ferm AND fin > :arrivee_ferm) AS conflits
            SQL;
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':id_res' => $idBungalow,
            ':depart_res' => $depart,
            ':arrivee_res' => $arrivee,
            ':ignorer' => $ignorerReservation,
            ':id_ferm' => $idBungalow,
            ':depart_ferm' => $depart,
            ':arrivee_ferm' => $arrivee,
        ]);
        return (int) $stmt->fetchColumn() === 0;
    }
}
