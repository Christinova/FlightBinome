# Journal de bord individuel

**Nom et prénom :** RAZAKARIVELO Asandratriniavo Sharon
**Numéro étudiant :** ETU4080
**Binôme avec :** MAHAZAKA Fanomezantsoa Christinova (ETU3992)
**Rôle dans le binôme :** Personne A

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h15 | Préparation | Initialisation de la base SQLite avec le schéma et les données de démonstration | `a03935e` | Comptage SQL : 3 bungalows, 1 fermeture, 10 réservations | `Base::ouvrir()` a créé `data/bungalows.sqlite` en exécutant `schema.sql` puis `seed.sql` |
| 2 | 18/12 11h53 | 1 | Validation des dates (R1) et de la capacité (R3) | `5a9e1a8` | Tests PHP : date impossible et format incorrect refusés, arrivée passée refusée, arrivée le jour même acceptée, départ égal refusé ; Ylang 2 adultes/1 enfant refusé, Vanille 2/4 accepté et 2/5 refusé | Les deux enfants comptent pour une place ; une date invalide empêche d’afficher le refus de capacité |
| 3 | 18/12 12h14 | 1 | Durée maximale et présence d’un adulte (R4) | `8965ce5` | Vérifiés manuellement : 30 nuits acceptées, 31 nuits refusées et 0 adulte refusé. Refus combinés à vérifier | Le jour du départ ne compte pas parmi les nuits ; les refus de durée, d’adulte et de capacité peuvent se cumuler |
| 4 | 18/12 12h56 | 2 | Coefficient saisonnier appliqué à chaque nuit (R5) | `f5de9cd` | À vérifier manuellement sur les bornes de saison | La haute saison de décembre à janvier traverse le changement d’année |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `519834b` | Condition de chevauchement conforme à l’exemple (`arrivée < fin` et `début < départ`) ; les 8 cas de réservations et de fermeture passent, y compris les bornes de départ et de réouverture | Aucune correction demandée |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
