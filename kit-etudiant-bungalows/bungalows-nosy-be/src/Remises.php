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

    /**
     * Applique R10 : les remises ne se cumulent pas et la longue durée gagne
     * en cas d'égalité. Le montant retenu est calculé sur le sous-total.
     *
     * @param array{pourcentage: int} $remiseFidelite Résultat de fidelite().
     * @return array{type: string, pourcentage: int, montant: int}
     */
    public static function appliquerLaPlusForte(
        int $nombreNuits,
        int $sousTotal,
        array $remiseFidelite
    ): array {
        $longueDuree = self::longueDuree($nombreNuits, $sousTotal);
        $pourcentageFidelite = (int) ($remiseFidelite['pourcentage'] ?? 0);

        // En cas d'égalité, conserver la remise de longue durée.
        if ($pourcentageFidelite > $longueDuree['pourcentage']) {
            return [
                'type' => 'fidélité',
                'pourcentage' => $pourcentageFidelite,
                'montant' => intdiv($sousTotal * $pourcentageFidelite + 50, 100),
            ];
        }

        return $longueDuree;
    }

    /**
     * Calcule la taxe de séjour (R11) : 2 000 Ar par adulte pour chacune des
     * sept premières nuits au maximum. Les enfants ne sont pas comptés.
     * Cette taxe est distincte des remises et est payable sur place.
     *
     * @return array{montant: int, nuits_taxables: int, mode_paiement: string}
     */
    public static function taxeSejour(int $adultes, int $nombreNuits): array
    {
        $nuitsTaxables = min(max($nombreNuits, 0), 7);
        $montant = max($adultes, 0) * $nuitsTaxables * 2000;

        return [
            'montant' => $montant,
            'nuits_taxables' => $nuitsTaxables,
            'mode_paiement' => 'sur place',
        ];
    }

    /**
     * Calcule l'acompte en ligne (R12). À moins de 7 jours de l'arrivée,
     * le net entier est exigé; sinon 30 % du net, arrondis au millier supérieur.
     *
     * @return array{montant: int, pourcentage: int, mode_paiement: string}
     */
    public static function acompte(string $jour, string $arrivee, int $net): array
    {
        if (Dates::ecartJours($jour, $arrivee) < 7) {
            return [
                'montant' => max($net, 0),
                'pourcentage' => 100,
                'mode_paiement' => 'en ligne',
            ];
        }

        $netPositif = max($net, 0);
        $montantArrondi = intdiv($netPositif * 30 + 99999, 100000) * 1000;

        return [
            'montant' => min($montantArrondi, $netPositif),
            'pourcentage' => 30,
            'mode_paiement' => 'en ligne',
        ];
    }
}
