<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class Annulation
{
    private const PALIERS = [
        'normale' => [[14, 0], [7, 30], [2, 70]],
        'haute'   => [[28, 0], [14, 30], [4, 70]],
    ];

    public static function pourcentage(string $jour, string $arrivee): int
    {
        $jours = Dates::ecartJours($jour, $arrivee); // négatif si l'arrivée est dépassée
        $saison = Saison::coefficient($arrivee) === 150 ? 'haute' : 'normale';

        foreach (self::PALIERS[$saison] as [$minimum, $pourcentage]) {
            if ($jours >= $minimum) {
                return $pourcentage;
            }
        }
        return 100;
    }

    public static function calculer(string $jour, string $arrivee, int $net, int $verse): array
    {
        $pourcentage = self::pourcentage($jour, $arrivee);
        $penalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['ok' => false, 'erreur' => 'La date du jour doit être une vraie date au format AAAA-MM-JJ.'];
        }

        $db->exec('BEGIN IMMEDIATE');
        try {
            $requete = $db->prepare('SELECT * FROM reservation WHERE id = :id');
            $requete->bindValue(':id', $id, PDO::PARAM_INT);
            $requete->execute();
            $r = $requete->fetch();

            if ($r === false) {
                $db->exec('ROLLBACK');
                return ['ok' => false, 'erreur' => 'Réservation inconnue.'];
            }
            if ($r['statut'] === 'ANNULEE') {
                $db->exec('ROLLBACK');
                return ['ok' => false, 'erreur' => 'Cette réservation est déjà annulée.'];
            }
            if ($jour >= $r['depart']) {
                $db->exec('ROLLBACK');
                return ['ok' => false, 'erreur' => 'Annulation impossible : le séjour est terminé (date d’annulation égale ou postérieure au départ).'];
            }

            $calcul = self::calculer($jour, $r['arrivee'], (int) $r['net'], (int) $r['verse']);

            $maj = $db->prepare(
                "UPDATE reservation
                 SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :jour
                 WHERE id = :id AND statut = 'CONFIRMEE'"
            );
            $maj->bindValue(':penalite', $calcul['penalite'], PDO::PARAM_INT);
            $maj->bindValue(':remboursement', $calcul['remboursement'], PDO::PARAM_INT);
            $maj->bindValue(':jour', $jour, PDO::PARAM_STR);
            $maj->bindValue(':id', $id, PDO::PARAM_INT);
            $maj->execute();

            $db->exec('COMMIT');
            return ['ok' => true, 'erreur' => null] + $calcul;
        } catch (Throwable $e) {
            // ROLLBACK dans tous les cas d'erreur (si la transaction est encore ouverte)
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }
}
