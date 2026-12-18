<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\ValidateurDemande;
use Bungalows\Disponibilite;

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

Flight::route('POST /devis', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();
    $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
    $requete->execute(['id' => $saisie['id_bungalow']]);
    $bungalow = $requete->fetch();

    if ($bungalow === false) {
        $erreurs = ['Le bungalow demandé n’existe pas.'];
    } else {
        $erreurs = ValidateurDemande::erreurs($saisie, (int) $bungalow['capacite'], $jour);
    }

    if ($erreurs !== []) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'message' => ['type' => 'ok', 'texte' => 'Les contrôles de dates (R1), de capacité (R3) et de validité du séjour (R4) sont validés.'],
    ]);
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
    $erreurs = [];
    $arrivee = Bungalows\Dates::lire($saisie['arrivee']);
    $depart = Bungalows\Dates::lire($saisie['depart']);
    if ($arrivee === null || $depart === null) {
        $erreurs[] = 'Les dates d’arrivée et de départ doivent être valides.';
    } elseif ($saisie['arrivee'] >= $saisie['depart']) {
        $erreurs[] = 'Le départ doit être après l’arrivée.';
    } elseif ($saisie['arrivee'] < $jour) {
        $erreurs[] = 'L’arrivée ne peut pas être dans le passé.';
    }

    $db = Base::ouvrir();
    $bungalow = $db->prepare('SELECT capacite FROM bungalow WHERE id = ?');
    $bungalow->execute([$saisie['id_bungalow']]);
    $capacite = $bungalow->fetchColumn();
    if ($capacite === false) {
        $erreurs[] = 'Bungalow inconnu.';
    }
    if ($saisie['adultes'] < 1) {
        $erreurs[] = 'Il faut au moins un adulte.';
    }
    if ($arrivee !== null && $depart !== null && $saisie['arrivee'] < $saisie['depart']) {
        if (Bungalows\Dates::ecartJours($saisie['arrivee'], $saisie['depart']) > 30) {
            $erreurs[] = 'Le séjour ne peut pas dépasser 30 nuits.';
        }
        if ($capacite !== false && $saisie['adultes'] + intdiv($saisie['enfants'] + 1, 2) > (int) $capacite) {
            $erreurs[] = 'La capacité du bungalow est dépassée.';
        }
    }

    if (!$erreurs && !Disponibilite::estDisponible($db, $saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
        $erreurs[] = 'Le bungalow est indisponible sur cette période (réservation ou fermeture).';
    }
    page(['saisie' => $saisie, 'jour' => $jour, 'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false], 'message' => null]);


// À ajouter ensuite (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
