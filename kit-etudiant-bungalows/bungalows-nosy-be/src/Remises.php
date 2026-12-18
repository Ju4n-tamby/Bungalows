<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calculs des remises applicables au devis. */
final class Remises
{
    /**
     * Calcule la remise de longue durée (R8), sur le sous-total des nuits.
     * La remise est arrondie à l'ariary le plus proche, 0,5 vers le haut (R10).
     *
     * @return array{type: string, pourcentage: int, montant: int}
     */
    public static function longueDuree(int $nombreNuits, int $sousTotal): array
    {
        $pourcentage = match (true) {
            $nombreNuits >= 14 => 15,
            $nombreNuits >= 7 => 10,
            default => 0,
        };

        return [
            'type' => $pourcentage === 0 ? 'aucune' : 'longue durée',
            'pourcentage' => $pourcentage,
            'montant' => intdiv($sousTotal * $pourcentage + 50, 100),
        ];
    }

    /**
     * Calcule la remise de fidélité (R9). Le courriel est comparé sans tenir
     * compte de la casse ni des espaces au début ou à la fin. La haute saison
     * rend cette remise non applicable.
     *
     * @return array{type: string, pourcentage: int, montant: int, sejours_termines: int}
     */
    public static function fidelite(
        PDO $db,
        string $email,
        string $jour,
        bool $contientHauteSaison,
        int $sousTotal
    ): array {
        $requete = $db->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND lower(trim(email)) = lower(trim(:email))"
        );
        $requete->bindValue(':jour', $jour, PDO::PARAM_STR);
        $requete->bindValue(':email', $email, PDO::PARAM_STR);
        $requete->execute();
        $sejoursTermines = (int) $requete->fetchColumn();

        $pourcentage = $contientHauteSaison
            ? 0
            : match (true) {
                $sejoursTermines >= 5 => 8,
                $sejoursTermines >= 2 => 5,
                default => 0,
            };

        return [
            'type' => $pourcentage === 0 ? 'aucune' : 'fidélité',
            'pourcentage' => $pourcentage,
            'montant' => intdiv($sousTotal * $pourcentage + 50, 100),
            'sejours_termines' => $sejoursTermines,
        ];
    }
}
