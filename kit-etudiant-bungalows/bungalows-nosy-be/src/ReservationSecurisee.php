<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/** Enregistre une réservation après contrôle de disponibilité atomique (R15). */
final class ReservationSecurisee
{
    /**
     * La transaction SQLite est verrouillée en écriture avant les contrôles.
     * La disponibilité et l'insertion sont donc protégées ensemble.
     *
     * @return array{succes: bool, message: string, erreurs: array}
     */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        $db->exec('BEGIN IMMEDIATE');

        try {
            $erreurs = ValidationDemande::refus($db, $demande, $jour);
            if ($erreurs === []) {
                $refusSejourMinimal = SejourMinimal::refus(
                    (string) $demande['arrivee'],
                    (string) $demande['depart']
                );
                if ($refusSejourMinimal !== null) {
                    $erreurs[] = $refusSejourMinimal;
                }

                if (!Disponibilite::estDisponible(
                    $db,
                    (int) $demande['id_bungalow'],
                    (string) $demande['arrivee'],
                    (string) $demande['depart']
                )) {
                    $erreurs[] = 'Le bungalow n’est plus disponible pour ces dates.';
                }
            }

            if ($erreurs !== []) {
                $db->exec('ROLLBACK');
                return ['succes' => false, 'message' => '', 'erreurs' => $erreurs];
            }

            $devis = Tarification::calculer($db, $demande, $jour);
            $montants = $devis['montants'];
            $requete = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $requete->execute([
                ':id_bungalow' => (int) $demande['id_bungalow'],
                ':nom_client' => (string) $demande['nom_client'],
                ':email' => (string) $demande['email'],
                ':arrivee' => (string) $demande['arrivee'],
                ':depart' => (string) $demande['depart'],
                ':adultes' => (int) $demande['adultes'],
                ':enfants' => (int) $demande['enfants'],
                ':net' => $montants['net'],
                ':taxe' => $montants['taxe'],
                ':verse' => $montants['acompte'],
                ':cree_le' => $jour,
            ]);

            $db->exec('COMMIT');

            return [
                'succes' => true,
                'message' => 'Réservation confirmée. Acompte enregistré : ' . number_format($montants['acompte'], 0, ',', ' ') . ' Ar.',
                'erreurs' => [],
            ];
        } catch (Throwable $erreur) {
            try {
                $db->exec('ROLLBACK');
            } catch (Throwable) {
                // La transaction a déjà pu être annulée par SQLite.
            }
            throw $erreur;
        }
    }
}
