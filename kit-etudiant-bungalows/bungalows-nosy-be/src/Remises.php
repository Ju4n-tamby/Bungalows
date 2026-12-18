<?php
declare(strict_types=1);

namespace Bungalows;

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
}
