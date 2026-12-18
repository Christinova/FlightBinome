# Notes du binôme

**Binôme :** RAZAKARIVELO Asandratriniavo Sharon et MAHAZAKA Fanomezantsoa Christinova
**Groupe / classe :** P18 /A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 28 jours ou plus : 0 % |
| 7 à 13 jours | 30 % | 14 à 27 jours : 30 % |
| 2 à 6 jours | 70 % | 4 à 13 jours : 70 % |
| 0 ou 1 jour, ou arrivée dépassée | 100 % | 0 à 3 jours, ou arrivée dépassée : 100 % |

## Réponses aux questions

### Question 1 — Condition de chevauchement

Pour le séjour A (`arrivée_A`, `départ_A`) et le séjour B (`arrivée_B`, `départ_B`), ils se chevauchent si les deux conditions suivantes sont vraies :

```text
arrivée_A < départ_B ET arrivée_B < départ_A
```

Les dates de départ ne sont pas des nuits occupées. La condition utilise donc deux comparaisons strictes : une arrivée égale au départ de l’autre séjour ne constitue pas un chevauchement.

### Question 2 — Arrivée le jour d’un départ

Le jour du départ n’est pas une nuit du séjour. Accepter une nouvelle arrivée ce jour-là permet de relouer le bungalow sans laisser une nuit vide. Dans la vie réelle, le premier client quitte la chambre le matin et le personnel la nettoie avant l’arrivée du client suivant plus tard dans la journée.

### Question 3 — Remises non cumulables ou non applicables

Dans l’exemple C, la remise de fidélité est applicable, mais elle n’est pas cumulée avec la remise de longue durée : R10 retient uniquement la plus forte, ici 10 % pour la durée contre 8 % pour la fidélité. Dans l’exemple E, une nuit est en haute saison ; selon R9, la remise de fidélité ne s’applique pas du tout. Il n’y a donc pas deux remises admissibles à comparer.

### Question 4 — Taxe de séjour de l’exemple F

La taxe est calculée sur les 7 premières nuits seulement, à 2 000 Ar par adulte et par nuit. Avec 2 adultes : `7 × 2 × 2 000 = 28 000 Ar`. Les 7 nuits suivantes ne sont pas taxées.

### Question 5 — Seuils d’annulation en haute saison

Les seuils sont doublés si la nuit d’arrivée est en haute saison (R14). Pour le 14 juillet, la nuit d’arrivée est en saison moyenne : 13 jours avant l’arrivée correspond au palier 7 à 13 jours, donc 30 %. Pour le 15 juillet, la nuit d’arrivée est en haute saison : 13 jours tombe dans le palier haute saison de 4 à 13 jours, donc 70 %. Seule la nuit d’arrivée détermine l’application des seuils doublés.

### Question 6 — Pourquoi conserver la ligne annulée

Une suppression (`DELETE`) ferait perdre l’historique de la réservation et la preuve de l’opération financière. La gérante ne pourrait plus retrouver les dates et l’identité du séjour annulé, ni vérifier le montant versé, la pénalité et le remboursement. Le statut `ANNULEE` conserve ces informations tout en libérant le bungalow.

### Question 7 — Course entre la vérification et l’insertion

Sans verrou, les deux clients peuvent lire l’état libre avant qu’aucun n’ait écrit :

```text
Client A                  Base SQLite                  Client B
   |-- vérifie : libre ------>|<------ vérifie : libre --|
   |-- insère sa réservation>|<-- insère sa réservation|
   |                         |                           |
```

Avec `BEGIN IMMEDIATE`, le client A prend le verrou d’écriture avant de vérifier la disponibilité. Le client B ne peut pas démarrer en parallèle sa transaction d’écriture : il attend ou reçoit `SQLITE_BUSY`. Après le `COMMIT` de A, B reprend et vérifie de nouveau ; il voit alors la réservation et la seconde demande est refusée. La vérification et l’insertion restent dans la même transaction.

### Question bonus — Déclencheur SQL et `BEGIN IMMEDIATE`

Non. Le déclencheur et la transaction sont complémentaires. Le déclencheur refuse un `INSERT` qui chevauche une réservation confirmée, même s’il est lancé directement en SQL ou par un autre programme. `BEGIN IMMEDIATE` protège le processus applicatif complet : il réserve l’accès en écriture avant la vérification, puis permet de vérifier et d’insérer sans qu’un autre client ne passe entre les deux opérations.

## Bogue le plus instructif
 
Cinq lignes : le symptôme, la cause, la correction.
