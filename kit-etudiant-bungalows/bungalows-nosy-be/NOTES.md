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

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
