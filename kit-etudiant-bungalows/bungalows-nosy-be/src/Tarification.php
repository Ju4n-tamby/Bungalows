<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;
use RuntimeException;

final class Tarification
{
    /** Calcule le devis complet à partir des nuits tarifées (R5-R12). */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        $arriveeTexte = (string) ($demande['arrivee'] ?? '');
        $departTexte = (string) ($demande['depart'] ?? '');
        $dateArrivee = Dates::lire($arriveeTexte);
        $dateDepart = Dates::lire($departTexte);
        if (
            $dateArrivee === null
            || $dateDepart === null
            || $dateDepart <= $dateArrivee
            || Dates::lire($jour) === null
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
        $nombreNuits = count($nuits);
        $detail = [];
        $sousTotal = 0;
        $contientHauteSaison = false;
        foreach ($nuits as $nuit) {
            $coefficientSaison = Saison::coefficient($nuit);
            $contientHauteSaison = $contientHauteSaison || $coefficientSaison === 150;
            $dateNuit = Dates::lire($nuit);
            if ($dateNuit === null) {
                throw new RuntimeException('Une nuit du séjour contient une date invalide.');
            }
            $coefficientWeekEnd = in_array($dateNuit->format('N'), ['5', '6'], true) ? 120 : 100;
            $prixNuit = intdiv(
                (int) $prixBase * $coefficientSaison * $coefficientWeekEnd + 5000,
                10000
            );
            $detail[] = [$nuit, $prixNuit];
            $sousTotal += $prixNuit;
        }

        $remiseFidelite = Remises::fidelite(
            $db,
            (string) ($demande['email'] ?? ''),
            $jour,
            $contientHauteSaison,
            $sousTotal
        );
        $remise = Remises::appliquerLaPlusForte($nombreNuits, $sousTotal, $remiseFidelite);
        $net = $sousTotal - $remise['montant'];
        $taxe = Remises::taxeSejour((int) ($demande['adultes'] ?? 0), $nombreNuits);
        $acompte = Remises::acompte($jour, $arriveeTexte, $net);

        $lignes = [
            ['Nombre de nuits', (string) $nombreNuits],
            ['Sous-total', $sousTotal],
            [
                $remise['pourcentage'] === 0
                    ? 'Remise'
                    : sprintf('Remise %s (%d %%)', $remise['type'], $remise['pourcentage']),
                -$remise['montant'],
            ],
            ['Net', $net],
            ['Taxe de séjour (sur place)', $taxe['montant']],
            ['Total', $net + $taxe['montant']],
            ['Acompte (en ligne)', $acompte['montant']],
        ];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
            'montants' => [
                'net' => $net,
                'taxe' => $taxe['montant'],
                'acompte' => $acompte['montant'],
            ],
        ];
    }
}
