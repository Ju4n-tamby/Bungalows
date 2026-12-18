<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Vérifie en base les réservations et fermetures qui bloquent un séjour. */
final class Disponibilite
{
    /**
     * Retourne true si aucune nuit demandée n'est déjà occupée.
     * Les périodes sont semi-ouvertes : [arrivee, depart), donc une arrivée
     * le jour du départ précédent est autorisée.
     *
     * $ignorerReservation permet d'exclure une réservation lors d'une
     * éventuelle modification de celle-ci.
     */
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        $sql = <<<'SQL'
            SELECT COUNT(*)
            FROM (
                SELECT 1
                FROM reservation
                WHERE id_bungalow = :id_reservation
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart_demande
                  AND depart > :arrivee_demande
                  AND (:ignorer IS NULL OR id <> :ignorer)

                UNION ALL

                SELECT 1
                FROM fermeture
                WHERE id_bungalow = :id_fermeture
                  AND debut < :depart_demande
                  AND fin > :arrivee_demande
            ) AS conflits
            SQL;

        $requete = $db->prepare($sql);
        $requete->bindValue(':id_reservation', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':id_fermeture', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':arrivee_demande', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':depart_demande', $depart, PDO::PARAM_STR);
        $requete->bindValue(':ignorer', $ignorerReservation, $ignorerReservation === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $requete->execute();

        return (int) $requete->fetchColumn() === 0;
    }
}
