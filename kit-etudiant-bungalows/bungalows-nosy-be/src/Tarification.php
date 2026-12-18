<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;
use RuntimeException;

final class Tarification
{
    /**
     * Calcule les règles R5, R6 et R8 à R12 pour une demande déjà validée.
     *
     * @return array{erreurs: array, lignes: array, detail: array, reservable: bool}
     */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        $arriveeTexte = (string) ($demande['arrivee'] ?? '');
        $departTexte = (string) ($demande['depart'] ?? '');
        $dateArrivee = Dates::lire($arriveeTexte);
        $dateDepart = Dates::lire($departTexte);
        $dateDuJour = Dates::lire($jour);
        if (
            $dateArrivee === null
            || $dateDepart === null
            || $dateDepart <= $dateArrivee
            || $dateDuJour === null
        ) {
            throw new InvalidArgumentException('Le calcul du devis exige des dates valides et un départ postérieur à l’arrivée.');
        }

        $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $requete->bindValue(':id', (int) ($demande['id_bungalow'] ?? 0), PDO::PARAM_INT);
        $requete->execute();
        $prixBase = $requete->fetchColumn();
        if ($prixBase === false) {
            throw new RuntimeException('Le bungalow sélectionné n’existe pas.');
        }

        $nuits = Dates::nuits($arriveeTexte, $departTexte);
        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;
        foreach ($nuits as $nuit) {
            $coefficientSaison = Saison::coefficient($nuit);
            $hauteSaison = $hauteSaison || $coefficientSaison === 150;
            $dateNuit = Dates::lire($nuit);
            if ($dateNuit === null) {
                throw new RuntimeException('Une nuit du séjour contient une date invalide.');
            }
            $coefficientWeekEnd = in_array($dateNuit->format('N'), ['5', '6'], true) ? 120 : 100;
            $prixNuit = intdiv((int) $prixBase * $coefficientSaison * $coefficientWeekEnd + 5000, 10000);
            $detail[] = [$nuit, $prixNuit];
            $sousTotal += $prixNuit;
        }

        $pourcentageLongueDuree = count($nuits) >= 14 ? 15 : (count($nuits) >= 7 ? 10 : 0);
        $email = strtolower(trim((string) ($demande['email'] ?? '')));
        $requetesFidelite = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND LOWER(TRIM(email)) = :email"
        );
        $requetesFidelite->bindValue(':jour', $jour, PDO::PARAM_STR);
        $requetesFidelite->bindValue(':email', $email, PDO::PARAM_STR);
        $requetesFidelite->execute();
        $sejoursTermines = (int) $requetesFidelite->fetchColumn();
        $pourcentageFidelite = 0;
        if (!$hauteSaison) {
            $pourcentageFidelite = $sejoursTermines >= 5 ? 8 : ($sejoursTermines >= 2 ? 5 : 0);
        }

        if ($pourcentageLongueDuree >= $pourcentageFidelite) {
            $pourcentageRemise = $pourcentageLongueDuree;
            $typeRemise = 'longue durée';
        } else {
            $pourcentageRemise = $pourcentageFidelite;
            $typeRemise = 'fidélité';
        }
        $montantRemise = intdiv($sousTotal * $pourcentageRemise + 50, 100);
        $net = $sousTotal - $montantRemise;

        $adultes = (int) ($demande['adultes'] ?? 0);
        $taxe = $adultes * min(count($nuits), 7) * 2000;
        $total = $net + $taxe;
        $joursAvantArrivee = (int) $dateDuJour->diff($dateArrivee)->format('%r%a');
        if ($joursAvantArrivee < 7) {
            $acompte = $net;
        } else {
            $acompte = min($net, intdiv($net * 30 + 99999, 100000) * 1000);
        }

        $lignes = [
            ['Nombre de nuits', (string) count($nuits)],
            ['Sous-total', $sousTotal],
            [
                $pourcentageRemise === 0
                    ? 'Remise'
                    : sprintf('Remise %s (%d %%)', $typeRemise, $pourcentageRemise),
                -$montantRemise,
            ],
            ['Net', $net],
            ['Taxe de séjour', $taxe],
            ['Total', $total],
            ['Acompte', $acompte],
        ];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
        ];
    }
}
