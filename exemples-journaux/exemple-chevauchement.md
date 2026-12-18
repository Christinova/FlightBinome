# Règle de chevauchement des séjours

Un séjour comprend la date d’arrivée, mais pas la date de départ.

Exemple :
- Séjour A : du 10 au 14 janvier
- Séjour B : du 14 au 16 janvier

Le séjour A occupe les nuits des 10, 11, 12 et 13 janvier.
Le séjour B occupe les nuits des 14 et 15 janvier.

Ces séjours ne se chevauchent pas : le client du séjour A part le 14 janvier, jour où l’autre arrive.

Autre exemple :
- Séjour A : du 10 au 14 janvier
- Séjour B : du 13 au 15 janvier

Le séjour A occupe les nuits des 10, 11, 12 et 13 janvier.
Le séjour B occupe les nuits des 13 et 14 janvier.

Ces séjours se chevauchent : ils ont la nuit du 13 janvier en commun.

Règle générale :
Deux séjours se chevauchent si l’arrivée du premier est avant le départ du second,
et si l’arrivée du second est avant le départ du premier.

Les réservations annulées ne bloquent pas le bungalow.
Les réservations confirmées et les périodes de fermeture le bloquent.


# Tables qui bloquent la disponibilité

## Table reservation

Les colonnes utiles pour vérifier un chevauchement sont :

- `id_bungalow` : le bungalow concerné
- `arrivee` : première date du séjour
- `depart` : date de départ, non comprise dans le séjour
- `statut` : seule une réservation `CONFIRMEE` bloque les dates

Une réservation `ANNULEE` ne bloque donc pas le bungalow.

## Table fermeture

Les colonnes utiles sont :

- `id_bungalow` : le bungalow fermé
- `debut` : premier jour de fermeture, compris
- `fin` : premier jour où le bungalow est de nouveau disponible, non compris

Une fermeture bloque les dates comme une réservation confirmée.

## Condition de chevauchement

Pour comparer deux périodes :

- période demandée : arrivée `A`, départ `D`
- période déjà bloquée : début `B`, fin `F`

Elles se chevauchent si :

    A < F ET B < D

Les dates de départ et de fin ne sont pas des nuits occupées. C’est pourquoi une arrivée le jour du départ précédent reste possible.