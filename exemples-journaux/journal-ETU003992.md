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
| 5 | 18/12 13h21| 2 | On a créer 2 fichiers: 
src/RemiseLongueDuree.php :- Qui calule la remise basée uniquement sur les nuits
- Qui arrondi 0.5 vers le haut les ariary
src/CalculateurDevis: -Ici après avoir comptés les nuits il va ensuite calculé la remise selon les nuits passé
public/index.php: - On va pouvoir afficher la remise, le nombre de nuit et ceux que le client va enfin pouvoir payé avec la remise.
| - | Testes: Pour vérifier la remise, on prends le bungalow Ylang (120 000 Ar/nuit) et la date du jour simulée 2026-12-18. On va essaier ces séjours libres :
- 10 → 16 fevrier 2027 : 6 nuits, aucune remise ; sous-total et net à 720 000 Ar.
- 17 → 24 fevrier 2027 : 7 nuits, remise de 10 % ; sous-total à 840 000 Ar, remise de 84 000 Ar et net à 756 000 Ar. | On a pu comprendre comment marche les pages et la vrai fonction de l'index.php |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `91d2e6c` | Le contrôle de date mélange lecture et règle métier : séparer | `2a6b9c0` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | | |
| 2 | `niveau-2` | `f6e07c3` |
| 3 | | |
