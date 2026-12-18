# Journal d’usage de l’IA individuel

**Nom et prénom :** RAZAKARIVELO Asandratriniavo Sharon  
**Numéro étudiant :** ETU4080  
**Binôme avec :** MAHAZAKA Fanomezantsoa Christinova (ETU3992)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d’essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12, préparation | OpenAI Codex, GPT-6 | Expliquer l’initialisation et l’insertion des données de démonstration dans SQLite | Gardée | Initialisation vérifiée avec le schéma et `seed.sql` | Comptage SQL : 3 bungalows, 1 fermeture et 10 réservations | `a03935e` |
| 2 | 18/12, niveau 1 | OpenAI Codex, GPT-6 | Aider à raisonner sur le chevauchement des séjours et à tester les bornes | Gardée après vérification des cas du TP | Vérification de la condition avec les bornes de départ et d’arrivée exclues | Tableau des périodes : les cas de chevauchement et l’arrivée le jour d’un départ ont été vérifiés | `519834b` |
| 3 | 18/12, niveau 1 | OpenAI Codex, GPT-6 | Ajouter R1 et R3 : valider les dates et calculer la capacité avec les enfants arrondis au supérieur | Gardée et intégrée dans `ValidateurDemande` | Ajout des validations dans la classe et branchement à `POST /devis` | Dates impossibles, format incorrect, arrivée passée et départ égal refusés ; Ylang avec 2 adultes/1 enfant refusé, Vanille avec 2/4 accepté et avec 2/5 refusé | `5a9e1a8` |
| 4 | 18/12, niveau 1 | OpenAI Codex, GPT-6 | Ajouter R4 : limiter le séjour à 30 nuits et exiger un adulte | Gardée et intégrée dans le validateur | Contrôles ajoutés après validation des dates | Dans le formulaire : 30 nuits acceptées, 31 nuits refusées et 0 adulte refusé | `8965ce5` |
| 5 | 18/12, niveau 2 | OpenAI Codex, GPT-6 | Déterminer le coefficient saisonnier de chaque nuit pour R5 | Gardée après vérification des bornes | Ajout de `Saison::pourcentage()` et affichage des coefficients dans le devis | Vérification des bornes de saison et affichage de 100 % pour le 04/02/2027 et 150 % pour le 16/07/2027 | `f5de9cd`, `2eeb94a` |
| 6 | 18/12, niveau 2 | OpenAI Codex, GPT-6 | Calculer pour R6 le prix des nuits avec majoration vendredi/samedi et arrondi entier | Gardée | Ajout de `TarifNuit::prix()` et du détail nuit par nuit | Vanille : 04/02 = 180 000 Ar, 05/02 = 216 000 Ar, 06/02 = 216 000 Ar et 16/07 = 324 000 Ar | `0a3f10d` |
| 7 | 18/12, niveau 2 | OpenAI Codex, GPT-6 | Déterminer le minimum de nuits pour R7 selon Noël/Nouvel An et la haute saison | Gardée après vérification des périodes | Ajout de `SejourMinimal::nuitsRequises()` et de son contrôle dans le devis | 24→27/12 (3 nuits) refusé, minimum 5 ; 14→16/07 (2 nuits) refusé, minimum 3 ; 20→23/12 (3 nuits) accepté | `11df9f1` |
| 8 | 18/12, documentation | OpenAI Codex, GPT-6 | Détailler les étapes réalisées et rédiger les réponses aux questions du TP dans les fichiers de documentation | Gardée puis relue | Informations ajoutées aux fichiers `ETAPES-R1-R6.md`, `NOTES.md` et aux journaux ; ces fichiers Markdown sont laissés non commités selon la consigne | Relecture des règles, des résultats manuels et des hashes cités | Non commité : fichiers `.md` |
| 9 | 18/12, niveau 3 | OpenAI Codex, GPT-6 | Implémenter R13 : calculer la pénalité d’annulation selon le délai, puis enregistrer l’annulation, le remboursement et le reste dû | Gardée et intégrée dans le code | Ajout de `CalculateurPenaliteAnnulation` et de la route `POST /annuler/@id` ; essais manuels réalisés dans le navigateur | Réservation de Rakoto (net 456 000 Ar, versé 137 000 Ar) : 14 jours = pénalité 0 Ar et remboursement 137 000 Ar ; 7 jours = 136 800 Ar et remboursement 200 Ar ; 5 jours = 319 200 Ar et reste dû 182 200 Ar. Les trois résultats ont été confirmés dans le navigateur | `8dc2305` |
| 10 | 18/12, niveau 3 | OpenAI Codex, GPT-6 | Ajouter R14 en doublant les seuils R13 lorsque la nuit d’arrivée est en haute saison | Réponse corrigée après relecture du tableau du TP : à 13 jours en haute saison, le palier correct est 70 % | Détection de la haute saison à partir de la date d’arrivée, transmission de cet indicateur au calculateur, ajout de la réservation de démonstration dans `seed.sql` | Vérifications PHP : 28 jours = 0 %, 13 jours = 70 %, 4 jours = 70 %, 3 jours = 100 %. Navigateur : arrivée le 10/08/2027 annulée le 28/07/2027, pénalité 1 020 600 Ar, remboursement 0 Ar, reste dû 582 600 Ar | `cba5c38` |

## Bilan personnel

J’ai confronté les propositions de l’assistant aux règles et aux jeux d’essai du TP. Pour R13, les montants des trois paliers testés correspondent aux résultats attendus. Pour R14, j’ai relu le tableau de décision et corrigé le palier de 13 jours : en haute saison, il entraîne 70 % de pénalité. Seule la nuit d’arrivée détermine la haute saison.

## Déclaration

Ce journal consigne les usages de l’IA répertoriés pour les tâches R1 à R7 et R13 à R14 ainsi que l’aide à la documentation. Il ne couvre pas les travaux de R8 à R12 réalisés par le binôme.

- [x] Les usages de l’IA décrits dans ce journal ont été relus et déclarés.
- [x] Je peux expliquer les règles et le code réalisés pour mes tâches.
