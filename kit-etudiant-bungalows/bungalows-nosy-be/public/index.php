<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Disponibilite;
use Bungalows\ProchaineArrivee;
use Bungalows\ReservationSecurisee;
use Bungalows\SejourMinimal;
use Bungalows\Tarification;
use Bungalows\ValidationDemande;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
            'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
            'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
            'jour' => jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
            'libre' => null,
        ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function () {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $erreurs = ValidationDemande::refus($db, $saisie, $jour);

    if ($erreurs === []) {
        $refusSejourMinimal = SejourMinimal::refus($saisie['arrivee'], $saisie['depart']);
        if ($refusSejourMinimal !== null) {
            $erreurs[] = $refusSejourMinimal;
        }

        if (!Disponibilite::estDisponible(
            $db,
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart'],
            null
        )) {
            $erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
        }
    }

    if ($erreurs !== []) {
        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => $erreurs],
        ]);
        return;
    }

    page([
        'saisie' => $saisie,
        'resultat' => Tarification::calculer($db, $saisie, $jour),
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $jour = jourDuFormulaire();
    $r = Annulation::annuler(Base::ouvrir(), (int) $id, $jour);

    if (!$r['ok']) {
        page(['message' => ['type' => 'erreur', 'texte' => $r['erreur']]]);
        return;
    }

    $texte = sprintf(
        'Réservation %d annulée le %s : pénalité %d %% = %s Ar, remboursement %s Ar%s.',
        (int) $id,
        $jour,
        $r['pourcentage'],
        number_format($r['penalite'], 0, ',', ' '),
        number_format($r['remboursement'], 0, ',', ' '),
        $r['reste_du'] > 0 ? ', reste dû ' . number_format($r['reste_du'], 0, ',', ' ') . ' Ar' : ''
    );
    page(['message' => ['type' => 'ok', 'texte' => $texte]]);
});

/** Bonus A : première arrivée libre pour un bungalow, un nombre de nuits et une date de début. */
Flight::route('POST /prochaine-arrivee', function () {
    $d = Flight::request()->data;
    $saisie = [
        'id_bungalow' => (int) $d->id_bungalow,
        'nuits' => (int) $d->nuits,
        'debut' => (string) $d->debut,
    ];
    $db = Base::ouvrir();
    $erreur = ProchaineArrivee::refus($db, $saisie['id_bungalow'], $saisie['nuits'], $saisie['debut'], jourDuFormulaire());
    $arrivee = $erreur === null
        ? ProchaineArrivee::chercher($db, $saisie['id_bungalow'], $saisie['nuits'], $saisie['debut'])
        : null;

    page(['libre' => [
        'saisie' => $saisie,
        'erreur' => $erreur,
        'arrivee' => $arrivee,
        'depart' => $arrivee === null ? null : Dates::ajouter($arrivee, $saisie['nuits']),
    ]]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
Flight::route('POST /reserver', function () {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $resultat = ReservationSecurisee::reserver($db, $saisie, $jour);

    if (!$resultat['succes']) {
        page([
            'saisie' => $saisie,
            'resultat' => ['erreurs' => $resultat['erreurs']],
        ]);
        return;
    }

    page([
        'saisie' => $saisie,
        'message' => ['type' => 'ok', 'texte' => $resultat['message']],
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /annuler/@id    annule une réservation

Flight::start();