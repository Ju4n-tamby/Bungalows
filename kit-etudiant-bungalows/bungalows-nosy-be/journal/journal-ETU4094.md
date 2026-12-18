# Journal de bord individuel

**Nom et prénom :** TAMBY Juan Albertino
**Numéro étudiant :** ETU4094
**Binôme avec :** ANDRIANARIJAONA Harry Jones Pascal (ETU3922)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1| 18/12 12h56 | 1 | Ajout de la route `POST /devis` | `64f303e` |  Aucun | En attent de la fonction de la personne B et ma fonction Validation |
| 2 | 18/12 13h04| 1| Classe ValidationDemande pour R1, R3, R4 | `e0a94ea`| Les jeux d'essai de `tp-etudiant.md` |  |
| 3 | 18/12 13h34| 1| Reponse question 2 dans Notes.md| `718c599`| Aucun| | 
| 4 | 18/12 13h59| 1| Refus directement apres date refusée | `08ff407`| Test dans la page et verification des erreurs retournées | |
| 5 | 18/12 14h09 | 2 | Ajout de sejour minimale dans route | `5ff7f3d`| Aucun | En attente de la fonction SejourMinimale |
| 6 | 18/12 14h13 | 2 | Ajout de la fonction SejourMinimale | `6302daa`| Test d'une reservation de 2 nuits et d'une réservation de 6 nuit | Validation de date minimale fonctionnelle|
| 7 | 18/12 14h22 | 2 | Fonction pour definir le coefficient de saison | `28ff0aa`| Aucun | Faudrait utiliser cette focntion dans SejourMinimale pour definir le coefficient du Decembre |
| 8 | 18/12 14h24 | 2 | Ajout de la fonction pour definir le coefficient de saison dans SejourMinimale | `f763e97`| Aucun | La fonction SejourMinimale est maintenant complete |
| 9 | 18/12 14h26 | 2 | Creation de la classe Tarification pour R5 | `38d82a7`| Aucun | La classe Tarification est maintenant complete |
| 10 | 18/12 14h30 | 2 | Appeller Tarification dans index.php | `f763e97`| Test des tarifs dans la page de test: les tarifs sont correctes | La fonction Tarification est maintenant complete |
| 11 | 18/12 14h32 | 2 | Retrait des remises ajoutés par l'IA | `57f7c58`| Aucun | La fonction Tarification est maintenant complete |
| 12 | 18/12 14h41 | 2 | Majoration des weekends dans la fonction Tarification | `8e8f4c6`| Test des tarifs dans la page de test: les tarifs sont correctes | La fonction Tarification est maintenant complete |
| 13 | 18/12 15h16 | 2 | Reponses aux question 4, 5 et repartition des travails |`f9c6979` | Aucun | Les questions sont maintenant repondues dans Notes.md |
| 14 | 18/12 15h40 | 3 | Ajout de POST /annuler dans index.php | `180b012`| Aucun| En attente des fonctions d'annulation de R12 et R13|
| 15 | 18/12 15h43 | 3 | Ajout de la fonction pour definir le coefficient de saison dans Annulation | `6344fa5`| Aucun | La fonction Annulation est maintenant complete |
| 16 | 18/12 16h00 | 3 | Ajout des captures d'ecran | `dd8725c`| Aucun | Les captures d'ecran sont maintenant complete |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f763e97`| La requête SQL couvre bien les réservations confirmées et les fermetures, et permet d’ignorer une réservation.| `e0a94ea` |
| 2 | `15bfc27`| Calculs R8 à R12 corrects aux seuils testés (6/7/13/14 nuits, égalité des remises, acompte à 6 et 7 jours, arrondi au millier). Il manque les lignes R9 et R11 dans le journal principal, et la colonne « jeu d'essai » indique « à vérifier » au lieu de ce qui a été testé.| `0cf882d`|
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `b6ac760`|
| 2 | `niveau-2` | `a9635c3` |
| 3 | `niveau-3` | `3b868fe`|
