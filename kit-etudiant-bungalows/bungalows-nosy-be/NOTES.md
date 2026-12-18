# Notes du binôme

**Binôme :** TAMBY Juan Albertino (A) et ANDRIANARIJAONA Harry Jones Pascal (B)
**Groupe / classe :** P18A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation des dates et route dans index (R1,R3,R4) | Verfication des disponibilités (R2) |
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
| | | |

## Réponses aux questions

1. 
Deux périodes [arrivée, départ] se chevauchent si **l’arrivée de chacune est avant le départ de l’autre** :

arrivée1 < départ2  ET  arrivée2 < départ1


Par exemple, les périodes du 10 au 14 et du 14 au 16 janvier ne se chevauchent pas : 14 < 14 est faux. Le jour du départ n’est donc pas compté comme une nuit.
2. 
La disponibilité doit accepter une arrivée le jour du départ précédent, car le jour du départ n’est pas une nuit réservée. Par exemple, un client quitte le bungalow le 14 janvier au matin et un autre y arrive le 14 janvier après le ménage : le premier séjour ne comprend pas la nuit du 14, tandis que le second commence cette nuit-là. Les deux séjours n’ont donc aucune nuit en commun.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
