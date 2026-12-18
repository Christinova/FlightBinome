<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class HistoriqueClient
{
    /**
     * Compte les réservations confirmées du client dont le départ
     * est à la date du jour ou avant.
     */
    public static function compterSejoursTermines(
        PDO $db,
        string $email,
        string $jour
    ): int {
        $sql = <<<'SQL'
            SELECT COUNT(*)
            FROM reservation
            WHERE statut = 'CONFIRMEE'
              AND lower(trim(email)) = lower(trim(:email))
              AND depart <= :jour
            SQL;

        $requete = $db->prepare($sql);
        $requete->execute([
            'email' => $email,
            'jour' => $jour,
        ]);

        return (int) $requete->fetchColumn();
    }
}