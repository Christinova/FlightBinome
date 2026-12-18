<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\ValidateurDemande;
use Bungalows\Disponibilite;
use Bungalows\Dates;
use Bungalows\Saison;
use Bungalows\TarifNuit;
use Bungalows\SejourMinimal;
use Bungalows\CalculateurDevis;
use Bungalows\HistoriqueClient;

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
    $requete = $db->prepare('SELECT capacite, prix_base FROM bungalow WHERE id = :id');
    $requete->execute(['id' => $saisie['id_bungalow']]);
    $bungalow = $requete->fetch();

    if ($bungalow === false) {
        $erreurs = ['Le bungalow demandé n’existe pas.'];
    } else {
        $erreurs = ValidateurDemande::erreurs($saisie, (int) $bungalow['capacite'], $jour);
        if ($erreurs === []) {
            $nombreNuits = count(Dates::nuits($saisie['arrivee'], $saisie['depart']));
            $nuitsRequises = SejourMinimal::nuitsRequises($saisie['arrivee'], $saisie['depart']);
            if ($nombreNuits < $nuitsRequises) {
                $erreurs[] = "Séjour trop court : {$nombreNuits} nuit(s), minimum requis {$nuitsRequises}.";
            }
            if (!Disponibilite::estDisponible(
                $db,
                $saisie['id_bungalow'],
                $saisie['arrivee'],
                $saisie['depart']
            )) {
                $erreurs[] = 'Le bungalow est indisponible sur cette période (réservation ou fermeture).';
            }
        }
    }

    if ($erreurs !== []) {
        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
        ]);
        return;
    }

    $lignesSaison = [];
    $detailNuits = [];
    foreach (Dates::nuits($saisie['arrivee'], $saisie['depart']) as $nuit) {
        $lignesSaison[] = ['Coefficient de la nuit du ' . $nuit, Saison::pourcentage($nuit) . ' %'];
        $detailNuits[] = [$nuit, TarifNuit::prix((int) $bungalow['prix_base'], $nuit)];
    }

    $sejoursTermines = HistoriqueClient::compterSejoursTermines(
        $db,
        $saisie['email'],
        $jour
    );
    $devis = CalculateurDevis::calculer(
        $saisie['arrivee'],
        $saisie['depart'],
        (int) $bungalow['prix_base'],
        $sejoursTermines,
        $saisie['adultes'],
        $jour
    );

    $lignes = [
        ['Nombre de nuits', $devis['nuits']],
        ['Sous-total', $devis['sous_total']],
        ['Remise ' . $devis['type_remise'] . ' (' . $devis['pourcentage_remise'] . ' %)', $devis['remise']],
        ['Net après remise', $devis['net']],
        ['Taxe de séjour (payable sur place)', $devis['taxe']],
        ['Total avec taxe', $devis['total']],
        ['Acompte à payer en ligne', $devis['acompte']],
    ];

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detailNuits,
            'reservable' => true,
        ],
        'message' => null,
    ]);
});

// À ajouter ensuite (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
    Flight::route('POST /reserver', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    try {
        // Verrouille la base avant de vérifier la disponibilité.
                $db->exec('BEGIN IMMEDIATE');
        $requete = $db->prepare(
            'SELECT capacite, prix_base FROM bungalow WHERE id = :id'
        );
        $requete->execute(['id' => $saisie['id_bungalow']]);
        $bungalow = $requete->fetch();

        if ($bungalow === false) {
            $erreurs = ['Le bungalow demandé n’existe pas.'];
        } else {
            $erreurs = ValidateurDemande::erreurs(
                $saisie,
                (int) $bungalow['capacite'],
                $jour
            );

            if ($erreurs === [] && !Disponibilite::estDisponible(
                $db,
                $saisie['id_bungalow'],
                $saisie['arrivee'],
                $saisie['depart']
            )) {
                $erreurs[] = 'Le bungalow est indisponible sur cette période.';
            }
        }

        if ($erreurs !== []) {
            $db->exec('ROLLBACK');

            page([
                'saisie' => $saisie,
                'jour' => $jour,
                'resultat' => [
                    'erreurs' => $erreurs,
                    'lignes' => [],
                    'detail' => [],
                    'reservable' => false,
                ],
            ]);
            return;
}
       $sejoursTermines = HistoriqueClient::compterSejoursTermines(
    $db,
    $saisie['email'],
    $jour
);

$devis = CalculateurDevis::calculer(
    $saisie['arrivee'],
    $saisie['depart'],
    (int) $bungalow['prix_base'],
    $sejoursTermines,
    $saisie['adultes'],
    $jour
);

$requete = $db->prepare(
    'INSERT INTO reservation (
        id_bungalow, nom_client, email, arrivee, depart,
        adultes, enfants, statut, net, taxe, verse, cree_le
    ) VALUES (
        :id_bungalow, :nom_client, :email, :arrivee, :depart,
        :adultes, :enfants, \'CONFIRMEE\', :net, :taxe, :verse, :cree_le
    )'
);

        $requete->execute([
            'id_bungalow' => $saisie['id_bungalow'],
            'nom_client' => $saisie['nom_client'],
            'email' => $saisie['email'],
            'arrivee' => $saisie['arrivee'],
            'depart' => $saisie['depart'],
            'adultes' => $saisie['adultes'],
            'enfants' => $saisie['enfants'],
            'net' => $devis['net'],
            'taxe' => $devis['taxe'],
            'verse' => $devis['acompte'],
            'cree_le' => $jour,
        ]);

        $db->exec('COMMIT');

        page([
            'saisie' => $saisie,
            'jour' => $jour,
            'message' => [
                'type' => 'ok',
                'texte' => 'Réservation enregistrée. Acompte versé : '
                    . number_format($devis['acompte'], 0, ',', ' ') . ' Ar.',
            ],
        ]);
            } catch (Throwable $e) {
                $db->exec('ROLLBACK');
                throw $e;
            }
        });
//   POST /annuler/@id    annule une réservation


Flight::start();
