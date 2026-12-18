# Étapes réalisées — règles R1 à R7

Ce document récapitule les contrôles et calculs réalisés dans le simulateur de bungalows.

## Niveau 1 — validation et disponibilité

### R1 — Dates valides et ordre du séjour

1. Réutiliser `Dates::lire()` pour vérifier le format strict `AAAA-MM-JJ` et que la date existe réellement.
2. Si une date d’arrivée ou de départ est invalide, retourner le refus de date sans poursuivre les autres contrôles.
3. Comparer l’arrivée au jour simulé : une arrivée passée est refusée, une arrivée le jour même est autorisée.
4. Vérifier que le départ est strictement après l’arrivée.

La logique est dans `ValidateurDemande::erreurs()` (`src/ValidateurDemande.php`), appelée par `POST /devis` (`public/index.php`).

**Extrait ajouté (`src/ValidateurDemande.php`) :**

```php
$arrivee = Dates::lire((string) ($demande['arrivee'] ?? ''));
$depart = Dates::lire((string) ($demande['depart'] ?? ''));
$erreurs = [];

if ($arrivee === null) {
    $erreurs[] = "La date d'arrivée est invalide. Utilisez le format AAAA-MM-JJ et une date réelle.";
}
if ($depart === null) {
    $erreurs[] = "La date de départ est invalide. Utilisez le format AAAA-MM-JJ et une date réelle.";
}
if ($erreurs !== []) {
    return $erreurs;
}

$dateDuJour = Dates::lire($jour);
if ($dateDuJour === null) {
    return ['La date du jour (simulation) est invalide.'];
}
if ($arrivee < $dateDuJour) {
    $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
}
if ($depart <= $arrivee) {
    $erreurs[] = "La date de départ doit être strictement après la date d'arrivée.";
}
```

**Essais observés :** le 30 février et le format `2027-2-5` sont refusés ; une arrivée passée et un départ égal à l’arrivée sont refusés ; une arrivée le jour même est acceptée.

### R2 — Chevauchement et fermeture

1. Comparer les périodes avec la condition `arrivée demandée < fin bloquée` et `début bloqué < départ demandé`.
2. Dans une seule requête SQL, compter les réservations qui bloquent (`CONFIRMEE`) et les fermetures du bungalow.
3. Laisser les bornes de départ et de fin exclues : une arrivée à la date d’un départ précédent ne partage pas sa nuit.
4. Appeler `Disponibilite::estDisponible()` dans `POST /devis`, seulement après les validations des dates et des voyageurs.

La logique est dans `src/Disponibilite.php`. La méthode peut aussi ignorer un identifiant de réservation précis.

**Extrait de la requête de disponibilité (`src/Disponibilite.php`) :**

```sql
SELECT
    (SELECT COUNT(*) FROM reservation
     WHERE id_bungalow = :id_res
       AND statut = 'CONFIRMEE'
       AND arrivee < :depart_res AND depart > :arrivee_res
       AND (:ignorer IS NULL OR id <> :ignorer))
  + (SELECT COUNT(*) FROM fermeture
     WHERE id_bungalow = :id_ferm
       AND debut < :depart_ferm AND fin > :arrivee_ferm) AS conflits
```

Les valeurs sont liées avec `PDO::prepare()` et `execute()`. La méthode retourne disponible si le compte de conflits vaut zéro.

**Essais observés sur la classe de disponibilité :** Ylang du 10 au 14 janvier, du 14 au 16, du 13 au 15 et du 12 au 16 est occupé ; Ylang du 16 au 18 est libre. Vanille du 2 au 4 mars est bloqué par la fermeture ; du 27 février au 1er mars reste libre ; du 8 au 10 mars est libre à la réouverture.

### R3 — Capacité

1. Lire la capacité du bungalow choisi en base.
2. Calculer les places nécessaires avec `adultes + intdiv(enfants + 1, 2)`.
3. Ajouter un refus si ce nombre dépasse la capacité.

**Essais observés :** Ylang avec 2 adultes et 1 enfant est refusé ; Vanille avec 2 adultes et 4 enfants passe ; Vanille avec 2 adultes et 5 enfants est refusé.

**Extrait ajouté (`src/ValidateurDemande.php`) :**

```php
$adultes = (int) ($demande['adultes'] ?? 0);
$enfants = (int) ($demande['enfants'] ?? 0);
$placesOccupees = $adultes + intdiv($enfants + 1, 2);

if ($placesOccupees > $capacite) {
    $erreurs[] = "La capacité est dépassée : {$placesOccupees} places nécessaires pour {$capacite} places disponibles.";
}
```

### R4 — Durée et nombre d’adultes

1. Pour des dates valides et un départ après l’arrivée, calculer l’écart en nuits.
2. Refuser un séjour de plus de 30 nuits ; 30 nuits restent acceptées.
3. Refuser une demande sans adulte. Les refus de durée, d’adulte et de capacité peuvent se cumuler.

**Essais observés dans le formulaire :** 31 nuits sont refusées, 30 nuits sont acceptées, et 0 adulte est refusé.

**Extraits ajoutés (`src/ValidateurDemande.php`) :**

```php
if ($depart <= $arrivee) {
    $erreurs[] = "La date de départ doit être strictement après la date d'arrivée.";
} else {
    $nuits = (int) $arrivee->diff($depart)->format('%a');
    if ($nuits > 30) {
        $erreurs[] = 'Un séjour ne peut pas dépasser 30 nuits.';
    }
}

if ($adultes < 1) {
    $erreurs[] = 'Le séjour doit comprendre au moins un adulte.';
}
```

## Niveau 2 — tarification

### R5 — Saison de chaque nuit

1. Valider la date de la nuit.
2. Extraire son mois et son jour (`MM-JJ`) pour appliquer les périodes inclusives, y compris la haute saison qui traverse le changement d’année.
3. Retourner 150 % en haute saison, 120 % en moyenne saison et 100 % en basse saison.
4. Parcourir les nuits du séjour de l’arrivée incluse au départ exclu et afficher leur coefficient.

La logique est dans `src/Saison.php`, puis reliée au résultat de `POST /devis`.

**Extrait ajouté (`src/Saison.php`) :**

```php
public static function pourcentage(string $nuit): int
{
    if (Dates::lire($nuit) === null) {
        throw new \InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
    }

    $moisJour = substr($nuit, 5, 5);

    if (self::entre($moisJour, '07-15', '09-15')
        || $moisJour >= '12-15' || $moisJour <= '01-05') {
        return 150;
    }
    if (self::entre($moisJour, '05-01', '07-14')
        || self::entre($moisJour, '09-16', '11-30')) {
        return 120;
    }
    return 100;
}

private static function entre(string $valeur, string $debut, string $fin): bool
{
    return $valeur >= $debut && $valeur <= $fin;
}
```

**Essais observés :** en PHP, les bornes du 14/07, 15/07, 15/09, 16/09, 14/12, 15/12, 05/01 et 06/01 donnent respectivement 120, 150, 150, 120, 100, 150, 150 et 100 %. Dans le formulaire, le 04/02 affiche 100 % et le 16/07 affiche 150 %.

### R6 — Week-end et prix d’une nuit

1. Identifier le jour de la semaine de la nuit : vendredi et samedi reçoivent un coefficient de 120 %, les autres jours 100 %.
2. Multiplier le prix de base par le coefficient saisonnier R5 et le coefficient week-end.
3. Arrondir à l’ariary le plus proche, 0,5 vers le haut, sans flottants : ajouter 5 000 au numérateur puis utiliser `intdiv(..., 10000)`.
4. Afficher le détail du prix de chaque nuit dans le résultat du devis.

La logique est dans `src/TarifNuit.php` et le détail est construit dans `public/index.php`.

**Extrait ajouté (`src/TarifNuit.php`) :**

```php
public static function prix(int $prixBase, string $nuit): int
{
    if ($prixBase <= 0) {
        throw new \InvalidArgumentException('Le prix de base doit être positif.');
    }

    $date = Dates::lire($nuit);
    if ($date === null) {
        throw new \InvalidArgumentException('La date de la nuit doit être une vraie date au format AAAA-MM-JJ.');
    }

    $coefficientSaison = Saison::pourcentage($nuit);
    $jourSemaine = (int) $date->format('N'); // 5 = vendredi, 6 = samedi
    $coefficientWeekend = $jourSemaine === 5 || $jourSemaine === 6 ? 120 : 100;

    $numerateur = $prixBase * $coefficientSaison * $coefficientWeekend;
    return intdiv($numerateur + 5000, 10000);
}
```

**Essais observés dans le formulaire :** Vanille le jeudi 04/02/2027 : 180 000 Ar ; le vendredi 05/02 : 216 000 Ar ; le samedi 06/02 : 216 000 Ar ; le vendredi 16/07 en haute saison : 324 000 Ar.

### R7 — Durée minimale selon la période

1. Énumérer les nuits du séjour, de l’arrivée incluse au départ exclu.
2. Si au moins une nuit est du 24 décembre au 1er janvier inclus, exiger 5 nuits.
3. Sinon, si au moins une nuit est de haute saison selon R5, exiger 3 nuits.
4. Dans les autres périodes, exiger au moins 1 nuit.
5. Contrôler R7 seulement après les validations R1, R3 et R4. À ce stade, afficher aussi le refus R2 s’il y a une indisponibilité.

La méthode `SejourMinimal::nuitsRequises()` est dans `src/SejourMinimal.php` et le contrôle est appelé par `POST /devis` (`public/index.php`).

**Extrait ajouté (`src/SejourMinimal.php`) :**

```php
foreach (Dates::nuits($arrivee, $depart) as $nuit) {
    $moisJour = substr($nuit, 5, 5);
    if ($moisJour >= '12-24' || $moisJour <= '01-01') {
        return 5;
    }
    if (Saison::pourcentage($nuit) === 150) {
        $hauteSaison = true;
    }
}

return $hauteSaison ? 3 : 1;
```

**Appel des règles dans `POST /devis` :**

```php
if ($erreurs === []) {
    $nombreNuits = count(Dates::nuits($saisie['arrivee'], $saisie['depart']));
    $nuitsRequises = SejourMinimal::nuitsRequises($saisie['arrivee'], $saisie['depart']);
    if ($nombreNuits < $nuitsRequises) {
        $erreurs[] = "Séjour trop court : {$nombreNuits} nuit(s), minimum requis {$nuitsRequises}.";
    }
    // Le contrôle de disponibilité s'exécute aussi pour pouvoir afficher les deux refus.
    if (!Disponibilite::estDisponible(
        $db,
        $saisie['id_bungalow'],
        $saisie['arrivee'],
        $saisie['depart']
    )) {
        $erreurs[] = 'Le bungalow est indisponible sur cette période (réservation ou fermeture).';
    }
}
```

**Essais observés dans le formulaire :** Vanille du 24 au 27/12/2027 (3 nuits) est refusé, minimum 5 ; du 14 au 16/07/2027 (2 nuits) est refusé, minimum 3 ; du 20 au 23/12/2027 (3 nuits) est accepté, minimum 3. Des vérifications directes couvrent aussi la borne du 1er janvier et le 2 janvier.

## Fichiers et commits associés

| Règle | Fichiers principaux | Commit(s) associé(s) |
|---|---|---|
| R1 et R3 | `src/ValidateurDemande.php`, `public/index.php` | `5a9e1a8` |
| R2 | `src/Disponibilite.php`, `public/index.php` | `519834b` |
| R4 | `src/ValidateurDemande.php`, `public/index.php` | `8965ce5` |
| R5 | `src/Saison.php`, `public/index.php` | `f5de9cd`, `2eeb94a` |
| R6 | `src/TarifNuit.php`, `public/index.php` | `0a3f10d` |
| R7 | `src/SejourMinimal.php`, `public/index.php` | `11df9f1` |

Les essais R2 ont vérifié directement la classe de disponibilité ; les essais R1, R3, R4, R5, R6 et R7 mentionnés comme formulaire ont été réalisés avec des requêtes POST vers `/devis`.

## Suite du travail

R8 à R12 (autres règles tarifaires du niveau 2), puis R13 à R15 (annulation et réservation sûre) restent à réaliser.
