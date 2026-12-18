<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;

final class SejourMinimal
{
    public static function refus(string $arrivee, string $depart): ?string
    {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        if ($dateArrivee === null || $dateDepart === null || $dateDepart <= $dateArrivee) {
            throw new InvalidArgumentException('Les dates du séjour doivent être valides et le départ postérieur à l’arrivée.');
        }

        $nombreNuits = 0;
        $hauteSaison = false;
        $periodeNoel = false;

        for ($nuit = $dateArrivee; $nuit < $dateDepart; $nuit = $nuit->modify('+1 day')) {
            $nombreNuits++;
            $moisJour = $nuit->format('m-d');

            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $periodeNoel = true;
            }
            if (
                ($moisJour >= '07-15' && $moisJour <= '09-15')
                || $moisJour >= '12-15'
                || $moisJour <= '01-05'
            ) {
                $hauteSaison = true;
            }
        }

        $minimum = $periodeNoel ? 5 : ($hauteSaison ? 3 : 1);
        if ($nombreNuits < $minimum) {
            return sprintf('Un séjour d’au moins %d nuit%s est requis pour ces dates.', $minimum, $minimum > 1 ? 's' : '');
        }

        return null;
    }
}
