<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;
use RuntimeException;

final class Tarification
{
    /**
     * Calcule les prix saisonniers R5 pour une demande déjà validée.
     *
     * @return array{erreurs: array, lignes: array, detail: array, reservable: bool}
     */
    public static function calculer(PDO $db, array $demande): array
    {
        $arriveeTexte = (string) ($demande['arrivee'] ?? '');
        $departTexte = (string) ($demande['depart'] ?? '');
        $dateArrivee = Dates::lire($arriveeTexte);
        $dateDepart = Dates::lire($departTexte);
        if (
            $dateArrivee === null
            || $dateDepart === null
            || $dateDepart <= $dateArrivee
        ) {
            throw new InvalidArgumentException('Le calcul saisonnier exige des dates valides et un départ postérieur à l’arrivée.');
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
        foreach ($nuits as $nuit) {
            $coefficientSaison = Saison::coefficient($nuit);
            $prixNuit = intdiv((int) $prixBase * $coefficientSaison + 50, 100);
            $detail[] = [$nuit, $prixNuit];
            $sousTotal += $prixNuit;
        }

        $lignes = [
            ['Nombre de nuits', (string) count($nuits)],
            ['Sous-total', $sousTotal],
        ];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
        ];
    }
}
