# Notes du binôme

**Binôme :** TAMBY Juan Albertino (A) et ANDRIANARIJAONA Harry Jones Pascal (B)
**Groupe / classe :** P18A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des dates et route dans index (R1,R3,R4) | Verfication des disponibilités (R2) |
| 2 | Tarif et majoration par saison et weekends avec verification sejour minimales (R5, R6, R7) | Remises, taxes et acomptes (R8, R3, R10, R11 et R12) |
| 3 | | |

## Architecture choisie

| Classe | Rôle |
|---|---|
| `ValidationDemande` | Contrôle les dates, la durée, les adultes et la capacité (R1, R3, R4). |
| `Disponibilite` | Détecte par SQL les conflits avec les réservations confirmées et les fermetures (R2). |
| `SejourMinimal` | Vérifie le nombre minimal de nuits selon Noël et la haute saison (R7). |
| `Saison` | Renvoie le coefficient saisonnier d’une nuit (R5). |
| `Tarification` | Calcule le prix nuit par nuit et construit le devis (R5, R6, R8 à R12). |
| `Remises` | Calcule les remises, la taxe et l’acompte (R8 à R12). |

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Un séjour se termine le jour où le suivant commence | Pas de chevauchement : les périodes sont semi-ouvertes `[arrivée, départ)` | Tableau de chevauchement de la question 1; essai applicatif à confirmer |
| 2 | R2 | Une fermeture ou réservation annulée couvre les dates demandées | La fermeture bloque; une réservation annulée ne bloque pas | Requête de disponibilité filtre `CONFIRMEE`; cas applicatifs à confirmer |
| 3 | R5-R6 | Une nuit tombe le dernier jour d’une saison ou le premier de la suivante | Appliquer le coefficient correspondant à la date de chaque nuit | Vérifié : 14/15 juillet, 14/15 décembre et 5/6 janvier |
| 4 | R8-R10 | Les deux remises sont disponibles ou ont le même taux | Ne pas les cumuler; retenir la plus forte, et la longue durée en cas d’égalité | Seuils de 6/7/13/14 nuits et égalité des remises testés |
| 5 | R9 | Client fidèle avec une nuit de haute saison | La remise de fidélité ne s’applique pas | Vérifié : Faly obtient 8 % hors haute saison; aucune remise fidélité en haute saison |
| 6 | R11 | Séjour de plus de 7 nuits ou présence d’enfants | Taxer seulement 7 nuits par adulte; enfants exonérés | Vérifié : 2 adultes, taxe 12 000 Ar sur 3 nuits et 28 000 Ar sur 10 nuits |
| 7 | R12 | Arrivée à 6 jours ou à exactement 7 jours | À 6 jours, net entier; à 7 jours, 30 % arrondi au millier supérieur | Cas à 6 et 7 jours et arrondi au millier testés |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Deux périodes [arrivée, départ] se chevauchent si **l’arrivée de chacune est avant le départ de l’autre** :
`    arrivée1 < départ2  ET  arrivée2 < départ1`
Par exemple, les périodes du 10 au 14 et du 14 au 16 janvier ne se chevauchent pas : 14 < 14 est faux. Le jour du départ n’est donc pas compté comme une nuit.

2. La disponibilité doit accepter une arrivée le jour du départ précédent, car le jour du départ n’est pas une nuit réservée. Par exemple, un client quitte le bungalow le 14 janvier au matin et un autre y arrive le 14 janvier après le ménage : le premier séjour ne comprend pas la nuit du 14, tandis que le second commence cette nuit-là. Les deux séjours n’ont donc aucune nuit en commun.

3. Non cumulable (R10) : les deux remises existent, mais on n'en garde qu'une, la plus forte. Dans l'exemple C, la fidélité (8 %) est écartée car la longue durée (10 %) est plus forte.
   Non applicable (R9) : la remise n'existe pas du tout dans ce cas, car la haute saison l'exclut. Dans l'exemple E, la fidélité vaut 0 % et ne participe même pas à la comparaison.

4. La taxe de séjour (R11) est de 2 000 Ar par adulte et par nuit, mais elle n'est comptée que sur les 7 premières nuits. Pour F : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar. Les nuits 8 à 14 ne sont pas taxées. La taxe ne dépend donc plus de la durée au-delà de 7 nuits, ce qui explique aussi les 28 000 Ar des exemples B, C et G. Elle n'est jamais remisée (la remise de 15 % porte uniquement sur les nuits) et elle se paie sur place.

5. Pour l’arrivée du 14 juillet, hors haute saison, 13 jours avant l’arrivée correspond au palier normal de 7 à 13 jours : pénalité de 30 %. Pour l’arrivée du 15 juillet, haute saison, les seuils sont doublés : 13 jours correspond au palier de 4 à 13 jours, donc la pénalité est de 70 %.

6. Un `DELETE` effacerait la trace de la réservation et de son annulation. La gérante perdrait notamment l’historique du client et les informations financières de l’annulation, comme la pénalité et le remboursement.

7. Sans transaction verrouillée, les événements peuvent être : A vérifie (libre) → B vérifie (libre) → A insère → B insère aussi. Avec `BEGIN IMMEDIATE`, A obtient le verrou avant sa vérification. B attend; après le commit de A, B obtient le verrou, vérifie à son tour, voit la réservation et ne peut pas insérer un doublon.

## Bonus — déclencheur anti-chevauchement

Le fichier `bonus-declencheur.sql` crée un déclencheur qui bloque un `INSERT` confirmé chevauchant une autre réservation confirmée du même bungalow, avec l’erreur `CHEVAUCHEMENT`. Les deux `INSERT` de démonstration sont commentés dans le fichier : lancer le premier, puis le second séparément; le second doit être refusé.

Le déclencheur ne rend pas `BEGIN IMMEDIATE` inutile. Il protège la règle au niveau de la base, y compris pour les insertions directes, tandis que `BEGIN IMMEDIATE` verrouille l’application avant son contrôle de disponibilité et garde ce contrôle et l’insertion dans une seule transaction. L’application peut ainsi retourner un refus clair et éviter une double réservation lors de demandes simultanées.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
