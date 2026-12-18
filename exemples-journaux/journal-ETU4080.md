# Journal de bord individuel

**Nom et prénom :** RAZAKARIVELO Asandratriniavo Sharon
**Numéro étudiant :** ETU4080
**Binôme avec :** MAHAZAKA Fanomezantsoa Christinova (ETU3992)
**Rôle dans le binôme :** Personne A

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h15 | Préparation | Initialisation de la base SQLite : ouverture via `Base::ouvrir()`, création du schéma puis chargement du jeu de données `seed.sql` | `a03935e` | Comptage SQL : 3 bungalows, 1 fermeture, 10 réservations | La base ignorée par Git est créée au premier appel si elle n’existe pas |
| 2 | 18/12 11h53 | 1 | R1/R3 — Ajout de `ValidateurDemande::erreurs()` et de `POST /devis` : validation des vraies dates, comparaison à la date simulée, ordre arrivée/départ et calcul des places adultes + enfants arrondis au supérieur | `5a9e1a8` | Tests PHP : date impossible et format incorrect refusés, arrivée passée refusée, arrivée le jour même acceptée, départ égal refusé ; Ylang 2 adultes/1 enfant refusé, Vanille 2/4 accepté et 2/5 refusé | Si une date du séjour est invalide, le validateur s’arrête avant les contrôles de capacité |
| 3 | 18/12 12h14 | 1 | R4 — Extension du validateur : calcul de l’écart en nuits, refus au-delà de 30 nuits et refus si le nombre d’adultes est inférieur à 1 | `8965ce5` | Vérifiés dans le formulaire : 30 nuits acceptées, 31 nuits refusées et 0 adulte refusé | Le jour du départ n’est pas compté comme une nuit ; les refus de durée, d’adulte et de capacité peuvent se cumuler |
| 4 | 18/12 13h11 | 2 | R5 — Création de `Saison::pourcentage()` : détermination de la saison de chaque nuit à partir de son mois/jour, puis affichage du coefficient dans le résultat du devis | `f5de9cd`, `2eeb94a` | Vérification PHP des bornes : 14/07=120 %, 15/07=150 %, 15/09=150 %, 16/09=120 %, 14/12=100 %, 15/12=150 %, 05/01=150 %, 06/01=100 % ; navigateur : 04/02=100 %, 16/07=150 % | Les bornes sont inclusives ; la haute saison de décembre à janvier traverse le changement d’année |
| 5 | 18/12 13h14 | 2 | R6 — Création de `TarifNuit::prix()` : calcul prix de base × saison × coefficient vendredi/samedi, arrondi à l’ariary par calcul entier ; affichage du détail tarifaire nuit par nuit | `0a3f10d` | Vérifiés dans le navigateur : Vanille le 04/02/2027 = 180 000 Ar, le 05/02 = 216 000 Ar, le 06/02 = 216 000 Ar et le 16/07 = 324 000 Ar | Le vendredi et le samedi reçoivent 120 % ; les coefficients se multiplient et l’arrondi ajoute 5 000 avant `intdiv` |
| 6 | 18/12 13h34 | 2 | R7 — Création de `SejourMinimal::nuitsRequises()` : parcours des nuits, priorité au minimum de 5 nuits pour Noël/Nouvel An, sinon 3 nuits si une nuit est en haute saison, sinon 1 nuit ; intégration au contrôle de `POST /devis` | `11df9f1` | Vérifiés dans le navigateur : 24→27/12 (3 nuits) refusé, minimum 5 ; 14→16/07 (2 nuits) refusé, minimum 3 ; 20→23/12 (3 nuits) accepté | Le départ est exclu du parcours ; les refus R7 et R2 peuvent être affichés ensemble |
| 7 | 18/12 15h22 | 3 | R13 — Création de `CalculateurPenaliteAnnulation` et de `POST /annuler/@id` : calcul du pourcentage selon les jours avant l’arrivée, de la pénalité sur le net, du remboursement et du reste dû ; mise à jour logique du statut et enregistrement des montants et de la date d’annulation | `8dc2305` | Essais manuels validés sur la réservation de Rakoto (Ylang, arrivée le 10/01/2027, net 456 000 Ar, versé 137 000 Ar) avec une base neuve pour chaque essai : 27/12/2026, 14 jours, 0 %, pénalité 0 Ar, remboursement 137 000 Ar, reste dû 0 Ar ; 03/01/2027, 7 jours, 30 %, pénalité 136 800 Ar, remboursement 200 Ar, reste dû 0 Ar ; 05/01/2027, 5 jours, 70 %, pénalité 319 200 Ar, remboursement 0 Ar, reste dû 182 200 Ar | R13 hors haute saison est vérifiée pour les paliers 0 %, 30 % et 70 % ; le palier de 100 % reste à tester |
| 8 | 18/12 15h39 | 3 | R14 — Adaptation de `CalculateurPenaliteAnnulation` : les seuils de jours sont doublés quand la nuit d’arrivée est en haute saison ; la route transmet la saison de la date d’arrivée. Ajout de la réservation de démonstration R14 dans `seed.sql` | `cba5c38` | Vérifications PHP des seuils haute saison : 28 jours = 0 %, 13 jours = 70 %, 4 jours = 70 %, 3 jours = 100 %. Essai manuel navigateur : arrivée Vanille le 10/08/2027, annulation le 28/07/2027 (13 jours), pénalité 1 020 600 Ar (70 %), remboursement 0 Ar, reste dû 582 600 Ar | Seule la nuit d’arrivée détermine la haute saison ; ce cas confirme aussi que 13 jours en haute saison tombe dans le palier 70 % |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `519834b` | Relecture de R2 : requête SQL unique pour les réservations `CONFIRMEE` et les fermetures, condition stricte `arrivée < fin` et `début < départ` ; essais de chevauchement et de bornes réussis | Aucune correction demandée |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
