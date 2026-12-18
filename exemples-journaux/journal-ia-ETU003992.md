# Journal d'usage de l'IA individuel

**Nom et prénom :** MAHAZAKA Fanomezantsoa Christinova  
**Numéro étudiant :** ETU003992  
**Binôme avec :** RAZAKARIVELO Asandratriniavo Sharon

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | — | ChatGPT | Comprendre la règle de chevauchement et les périodes bloquées (R2) | Gardée comme explication, puis adaptée au projet | Création d'une classe de disponibilité et d'une requête qui vérifie réservations confirmées et fermetures | Cas de séjours qui se touchent ou se chevauchent ; commit associé au contrôle R2 | `06144f8` |
| 2 | — | ChatGPT | Comprendre puis calculer la remise de longue durée et comparer les remises (R8, R10) | Adaptée | Création du calcul de remise selon le nombre de nuits ; le calculateur retient une seule remise et privilégie la durée en cas d'égalité | Cas de 6, 7 et 14 nuits ; exemples de fidélité comparée à la remise de durée | `a661518` |
| 3 | — | ChatGPT | Compter les séjours terminés et appliquer la remise fidélité (R9) | Adaptée | Ajout du comptage par courriel, statut confirmé et date de départ ; vérification de la haute saison avant d'accorder la fidélité | Exemples avec `rakoto@exemple.mg`, `faly@exemple.mg` et un séjour en haute saison | `2c82e11` |
| 4 | — | ChatGPT | Ajouter la taxe de séjour et l'acompte au devis (R11, R12) | Adaptée au code du projet | Calcul séparé de la taxe sur les adultes et de l'acompte sur le net hors taxe | Cas de taxe plafonnée à 7 nuits et règle d'acompte selon le délai d'arrivée | `ba13147` |
| 5 | — | ChatGPT | Comprendre l'enregistrement sûr d'une réservation dans une transaction (R15) | Utilisée comme guide, puis intégrée au projet | Ajout de la route `/reserver` avec transaction, contrôle de disponibilité et insertion | Relecture du parcours de réservation ; commit de la route R15 | `dd27b35` |

## Bilan personnel

1. J'ai appris à vérifier les bornes d'un chevauchement : le jour du départ n'est pas une nuit occupée.
2. J'ai mieux compris l'ordre des calculs du devis : sous-total, remise, net, taxe et acompte.
3. Je peux expliquer R15 : on verrouille la base, on revérifie la disponibilité, on insère la réservation, puis on valide la transaction.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
