# Journal de bord individuel

**Nom et prénom :** MAHAZAKA Fanomezantsoa Christinova
**Numéro étudiant :** ETU003992
**Binôme avec :** RAZAKARIVELO Asandratriniavo Sharon

## Journal
| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/2026 | 1 | Définition de la règle de chevauchement des séjours (R2) |5e57b61 | Séjour 10→14 janvier et 14→16 janvier : pas de chevauchement ; 10→14 et 13→15 : chevauchement | Une période inclut la date d’arrivée et exclut la date de départ |
| 2 | 18/12/2026 | 1 | Requête SQL de conflits pour les réservations confirmées et les fermetures | 5e57b61| Périodes qui se touchent à la borne : aucun conflit | Utilisation de comparaisons strictes pour respecter les bornes |
| 3 | 18/12/2026 | 1 | Classe de disponibilité et branchement au formulaire `/devis` | 5e57b61| Vérification de syntaxe PHP avec `php -l` | Le contrôle couvre les réservations confirmées, les fermetures et peut ignorer une réservation ; hash à compléter après commit |
| 4 | 18/12 12h55| 2 | Créer un .md pour faire comprendre à mon binôme et à moi même ce qu'une remise à longue durée| 77899c2 | - | Malgrès qu'on a voulu compté par heure les nuits, ce n'était pas nécéssaire car on pouvait compté les nuit comme les jours |
| 5 | 18/12 13h21 | 2 | Création de `RemiseLongueDuree.php` pour calculer la remise selon le nombre de nuits, et de `CalculateurDevis.php` pour calculer le sous-total, la remise et le net. Préparation de l’affichage de ces informations dans `public/index.php`. | `57dc17c` | Ylang à 120 000 Ar/nuit, date simulée 2026-12-18 : du 10 au 16 février 2027 (6 nuits), aucune remise, sous-total et net de 720 000 Ar ; du 17 au 24 février 2027 (7 nuits), remise de 10 % (84 000 Ar), sous-total de 840 000 Ar et net de 756 000 Ar. | Cette tâche nous a permis de comprendre le rôle de la page et de `index.php`. |
| 6 | 18/12 14:09 | 2 | Création d'une classe `HistoriqueClient.php` : qui compte les séjours terminer du client puis on va créer une autre `RemiseFidelite.php` celle ci elle va choisir le % pourcentage selon le nombre de sejours. On choisi le pourcentage ici. On oublie jamais d'ajouter un import dans l' `index.php` pour pouvoir récupéré les séjours terminé du clients.  Puis on a changé la function `calculer()` dans `CalculateurDevis.php` pour pouvoir recevoir le nb de séjour terminé du client et comparé  les deux remises. Maintenant dans l'affichage on aura pas le choix qu'à une remise mais à deux.Le devis affichera ainsi si la remise retenue est celle de longue durée ou de fidélité. Ensuite, on pourra vérifier les cas sans séjour terminé, avec 2 séjours, et avec 5 séjours terminés. | `2c82e11` | - Client inconnu, séjour du 8 au 13 février 2027 : aucune remise fidélité.- rakoto@exemple.mg, mêmes dates : ses séjours terminés dans les données de démonstration donnent droit à 5 %.- faly@exemple.mg, mêmes dates : ses séjours terminés donnent droit à 8 %.- faly@exemple.mg, séjour du 13 au 18 juillet 2027 : la fidélité| On a un peu eu du mal à faire le rapprochement entre fidélité et simple remise|
| 7 | 18/12 14:26 | 2 | R10 est déjà appliquée dans CalculateurDevis.php : il compare les pourcentages de remise, retient la plus élevée et choisit la remise longue durée en cas d’égalité. La fidélité et la remise longue durée sont donc exclusives. Les deux montants sont calculés sur le sous-total et arrondis à l’ariary le plus proche, avec intdiv($sousTotal * $pourcentage + 50, 100). Étape suivante : vérifier ces cas dans le formulaire (date simulée 2026-12-18, bungalow Ylang à 120 000 Ar/nuit) :- 6 nuits, client sans historique : aucune remise.- 7 nuits, client sans historique : remise longue durée de 10 %.- 5 nuits, client rakoto@exemple.mg : comparer fidélité 5 % et durée 0 % ; fidélité retenue.- 7 nuits, client faly@exemple.mg : comparer fidélité 8 % et durée 10 % ; durée retenue. | `8e1c08f` |- Ylang, du 10 au 16 février 2027, email inconnu : 6 nuits, aucune remise. - Ylang, du 17 au 24 février 2027, email inconnu : 7 nuits, remise longue durée de 10 %. - Ylang, du 10 au 15 février 2027, rakoto@exemple.mg : 5 nuits, remise fidélité de 5 %. - Ylang, du 17 au 24 février 2027, faly@exemple.mg : 7 nuits, la remise longue durée de 10 % doit l’emporter sur la fidélité de 8 %.| - |
| 8 | 18/12/2026 14:00 | 2 | Création de `CalculateurTaxe.php` pour calculer la taxe de séjour : 2 000 Ar par adulte et par nuit, limitée aux 7 premières nuits. Ajout de la taxe et du total avec taxe au devis. | `8e1c08f` | 2 adultes, 3 nuits : taxe de 12 000 Ar ; 2 adultes, 10 nuits : taxe plafonnée à 28 000 Ar ; les enfants ne sont pas comptés. | La taxe est calculée séparément de la remise et payable sur place. |
| 9 | 18/12/2026 | 2 | Création de `CalculateurAcompte.php` et intégration de R12 au calcul du devis : acompte de 30 % du net, arrondi au millier supérieur, ou net entier si l’arrivée est dans moins de 7 jours. | `ba13147` | À vérifier : comparer un séjour dont l’arrivée est dans 7 jours avec un séjour dont l’arrivée est dans 6 jours ; vérifier aussi l’arrondi au millier et le plafond au net. | L’acompte est calculé sur le net hors taxe. Hash à compléter après le commit. |
| 10 | 18/12/2026 | 3 | Préparation de R15 : route `/reserver` avec transaction `BEGIN IMMEDIATE`, nouvelle vérification de disponibilité sous verrou, puis insertion et validation par `COMMIT`. | `dd27b35` | À vérifier : réserver une période libre, puis tenter une seconde réservation chevauchante ; vérifier aussi le refus d’une réservation simultanée. | La disponibilité doit être contrôlée dans la même transaction que l’insertion. Hash laissé vide. |


## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |  | Le contrôle de date mélange lecture et règle métier : séparer |  |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | | |
| 2 | `niveau-2` | `f6e07c3` |
| 3 | | |
