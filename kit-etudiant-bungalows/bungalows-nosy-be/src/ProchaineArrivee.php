<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class ProchaineArrivee
{
    public const HORIZON_JOURS = 365;

    public static function refus(PDO $db, int $idBungalow, int $nuits, string $debut, string $jour): ?string
    {
        if (Dates::lire($debut) === null) {
            return 'La date de début doit être une vraie date au format AAAA-MM-JJ.';
        }
        if (Dates::lire($jour) !== null && $debut < $jour) {
            return 'La date de début ne peut pas être dans le passé.';
        }
        if ($nuits < 1 || $nuits > 30) {
            return 'Le nombre de nuits doit être compris entre 1 et 30.';
        }
        $requete = $db->prepare('SELECT COUNT(*) FROM bungalow WHERE id = :id');
        $requete->bindValue(':id', $idBungalow, PDO::PARAM_INT);
        $requete->execute();
        if ((int) $requete->fetchColumn() === 0) {
            return 'Le bungalow sélectionné n’existe pas.';
        }
        return null;
    }

    public static function chercher(PDO $db, int $idBungalow, int $nuits, string $debut): ?string
    {
        $requete = $db->prepare(
            "SELECT arrivee AS debut, depart AS fin
             FROM reservation
             WHERE id_bungalow = :id AND statut = 'CONFIRMEE' AND depart > :debut
             UNION ALL
             SELECT debut, fin
             FROM fermeture
             WHERE id_bungalow = :id AND fin > :debut"
        );
        $requete->bindValue(':id', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':debut', $debut, PDO::PARAM_STR);
        $requete->execute();
        $blocs = $requete->fetchAll();

        $arrivee = $debut;
        $limite = Dates::ajouter($debut, self::HORIZON_JOURS);

        while ($arrivee <= $limite) {
            $depart = Dates::ajouter($arrivee, $nuits);

            // Fin la plus tardive parmi les périodes qui chevauchent [arrivee, depart)
            $saut = null;
            foreach ($blocs as $bloc) {
                if ($bloc['debut'] < $depart && $bloc['fin'] > $arrivee) {
                    $saut = $saut === null ? $bloc['fin'] : max($saut, $bloc['fin']);
                }
            }

            if ($saut === null) {
                return $arrivee;   // aucune période ne gêne : ces nuits sont libres
            }
            $arrivee = $saut;      // $saut > $arrivee, donc la boucle avance toujours
        }

        return null;
    }
}
