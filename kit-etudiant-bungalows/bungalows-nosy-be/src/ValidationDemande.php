<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class ValidationDemande
{
    /**
     * Retourne les refus liés aux règles R1, R3 et R4.
     *
     * @param array $demande Champs de la demande, notamment id_bungalow, arrivee,
     *                       depart, adultes et enfants.
     * @return string[]
     */
    public static function refus(PDO $db, array $demande, string $jour): array
    {
        $erreurs = [];
        $arriveeTexte = (string) ($demande['arrivee'] ?? '');
        $departTexte = (string) ($demande['depart'] ?? '');
        $arrivee = Dates::lire($arriveeTexte);
        $depart = Dates::lire($departTexte);
        $jourDate = Dates::lire($jour);

        if ($arrivee === null) {
            $erreurs[] = 'La date d’arrivée doit être une vraie date au format AAAA-MM-JJ.';
        }
        if ($depart === null) {
            $erreurs[] = 'La date de départ doit être une vraie date au format AAAA-MM-JJ.';
        }
        if ($jourDate === null) {
            $erreurs[] = 'La date du jour doit être une vraie date au format AAAA-MM-JJ.';
        } elseif ($arrivee !== null && $arrivee < $jourDate) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }
        if ($arrivee !== null && $depart !== null && $depart <= $arrivee) {
            $erreurs[] = 'La date de départ doit être postérieure à la date d’arrivée.';
        } elseif ($arrivee !== null && $depart !== null && $arrivee->diff($depart)->days > 30) {
            $erreurs[] = 'Un séjour ne peut pas dépasser 30 nuits.';
        }

        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        if ($adultes < 1) {
            $erreurs[] = 'Le séjour doit comprendre au moins un adulte.';
        }
        if ($enfants < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif.';
        }

        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->bindValue(':id', (int) ($demande['id_bungalow'] ?? 0), PDO::PARAM_INT);
        $requete->execute();
        $capacite = $requete->fetchColumn();

        if ($capacite === false) {
            $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
        } elseif ($adultes >= 0 && $enfants >= 0 && $adultes + intdiv($enfants + 1, 2) > (int) $capacite) {
            $erreurs[] = 'Le nombre de personnes dépasse la capacité du bungalow.';
        }

        return $erreurs;
    }
}
