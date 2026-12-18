<?php

namespace Bungalows;

use PDO;

class Disponibilite
{
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool {

        $sql = "
            SELECT
                NOT EXISTS (
                    SELECT 1
                    FROM reservation r
                    WHERE r.id_bungalow = :id_bungalow
                    AND r.statut = 'CONFIRMEE'
                    AND r.arrivee < :depart_reservation
                    AND r.depart > :arrivee_reservation
                    AND (
                        :id_ignore IS NULL
                        OR r.id <> :id_ignore
                    )
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM fermeture f
                    WHERE f.id_bungalow = :id_bungalow_fermeture
                    AND f.debut < :depart_fermeture
                    AND f.fin > :arrivee_fermeture
                )
            AS disponible
        ";

        $stmt = $db->prepare($sql);

        $stmt->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $stmt->bindValue(':depart_reservation', $depart);
        $stmt->bindValue(':arrivee_reservation', $arrivee);

        $stmt->bindValue(':id_ignore', $idReservationIgnoree,
            $idReservationIgnoree === null ? PDO::PARAM_NULL : PDO::PARAM_INT);

        $stmt->bindValue(':id_bungalow_fermeture', $idBungalow, PDO::PARAM_INT);
        $stmt->bindValue(':depart_fermeture', $depart);
        $stmt->bindValue(':arrivee_fermeture', $arrivee);

        $stmt->execute();

        return (bool) $stmt->fetchColumn();
    }
}