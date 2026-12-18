# Notes du binôme

**Binôme :** Randianina RAKOTOARIDERA (A) et Sundy Meltine RABOTOVAO (B)
**Groupe / classe :** P18 A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 – Dates du séjour | La date de départ est égale ou antérieure à la date d'arrivée. | Refuser la demande, car la durée du séjour doit être positive. | Tester une arrivée le 10/01 et un départ le 10/01, puis le 09/01. |
| 2 | Capacité du bungalow | Le nombre d'adultes et d'enfants dépasse la capacité du bungalow. | Refuser la réservation et afficher un message d'erreur. | Sélectionner un bungalow de capacité 2 et saisir 3 personnes. |
| 3 | R2 – Disponibilité | Le bungalow est déjà réservé pour une période qui chevauche les dates demandées. | Refuser la réservation pour éviter le chevauchement. | Créer une réservation du 10/01 au 15/01, puis demander du 12/01 au 17/01. |
| 4 | R2 – Fermeture | Le séjour chevauche une période de fermeture du bungalow. | Refuser la demande même si aucune réservation n'existe. | Ajouter une fermeture du 10/01 au 15/01 et demander un séjour du 12/01 au 17/01. |
| 5 | R7 – Séjour minimal | Le client demande moins de nuits que le minimum autorisé selon la saison. | Refuser le devis et indiquer le nombre minimal de nuits requis. | Tester un séjour inférieur au minimum en haute saison ou à Noël. |
| 6 | R10 – Remises | Le client bénéficie simultanément d'une remise de longue durée et d'une remise de fidélité. | Ne pas cumuler les remises : appliquer uniquement la plus avantageuse. | Tester un séjour remplissant les deux conditions et comparer les montants. |
| 7 | R12 – Acompte | Le séjour commence dans moins de 30 jours ou dans une période nécessitant un acompte particulier. | Calculer l'acompte selon la règle du TP, sans appliquer un taux arbitraire. | Tester plusieurs dates d'arrivée par rapport au jour simulé. |
| 8 | R15 – Concurrence | Deux clients tentent de réserver simultanément le même bungalow pour les mêmes dates. | Utiliser `BEGIN IMMEDIATE` pour verrouiller la transaction, revérifier la disponibilité et enregistrer une seule réservation. | Exécuter deux demandes concurrentes : la première est confirmée, la seconde est refusée. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. - Le début de la période 1 est avant la fin de la période 2 et la fin de la période 1 est après le début de la période 2.

2. La disponibilité doit accepter une arrivée le jour du départ d'un autre client, car la date de départ n'est pas incluse dans la période de réservation. Cela permet de louer le même bungalow à deux clients successifs sans chevauchement.
Exemple : un premier client réserve un bungalow du 10 au 14 janvier. Il quitte le bungalow le 14 janvier. Après le nettoyage, un deuxième client peut arriver le 14 janvier.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
