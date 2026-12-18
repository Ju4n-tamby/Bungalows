<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;
use RuntimeException;

final class Tarification
{
    /**
     * Calcule les prix par nuit selon la saison et le week-end (R5 et R6).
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
        $jour = (string) ($demande['jour'] ?? '');
        if (Dates::lire($jour) === null) {
            throw new InvalidArgumentException('La date du jour doit être fournie au format AAAA-MM-JJ.');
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

<<<<<<< HEAD
=======
        $nombreNuits = count($nuits);
>>>>>>> 0233930 (Ajout de la gestion de la date du jour dans le calcul des tarifs et des acomptes, avec validation et mise à jour des résultats retournés.)
        $remiseFidelite = Remises::fidelite(
            $db,
            (string) ($demande['email'] ?? ''),
            $jour,
            $contientHauteSaison,
            $sousTotal
        );
<<<<<<< HEAD
        $remise = Remises::appliquerLaPlusForte(count($nuits), $sousTotal, $remiseFidelite);
        $net = $sousTotal - $remise['montant'];
        $taxe = Remises::taxeSejour((int) ($demande['adultes'] ?? 0), count($nuits));
        $total = $net + $taxe['montant'];
        $acompte = Remises::acompte($jour, $arriveeTexte, $net);
=======
        $remise = Remises::appliquerLaPlusForte($nombreNuits, $sousTotal, $remiseFidelite);
        $net = $sousTotal - $remise['montant'];
        $taxe = Remises::taxeSejour((int) ($demande['adultes'] ?? 0), $nombreNuits);
        $acompte = Remises::acompte(
            $jour,
            $arriveeTexte,
            $net
        );
>>>>>>> 0233930 (Ajout de la gestion de la date du jour dans le calcul des tarifs et des acomptes, avec validation et mise à jour des résultats retournés.)

        $lignes = [
            ['Nombre de nuits', (string) $nombreNuits],
            ['Sous-total', $sousTotal],
<<<<<<< HEAD
            [
                $remise['pourcentage'] === 0
                    ? 'Remise'
                    : sprintf('Remise %s (%d %%)', $remise['type'], $remise['pourcentage']),
                -$remise['montant'],
            ],
            ['Net', $net],
            ['Taxe de séjour (sur place)', $taxe['montant']],
            ['Total', $total],
            ['Acompte (en ligne)', $acompte['montant']],
=======
            ['Remise ' . $remise['type'] . ' (' . $remise['pourcentage'] . ' %)', -$remise['montant']],
            ['Net après remise', $net],
            ['Taxe de séjour (payable sur place)', $taxe['montant']],
            ['Total du séjour', $net + $taxe['montant']],
            ['Acompte à payer en ligne', $acompte['montant']],
>>>>>>> 0233930 (Ajout de la gestion de la date du jour dans le calcul des tarifs et des acomptes, avec validation et mise à jour des résultats retournés.)
        ];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
        ];
    }
}
