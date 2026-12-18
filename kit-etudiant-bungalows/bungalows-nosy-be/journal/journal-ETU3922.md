# Journal de bord individuel

**Nom et prénom :** NOM Prénom
**Numéro étudiant :** ETU0000
**Binôme avec :** NOM Prénom (ETU0000)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h57 | 1 | Vérification de disponibilité (R2) : réservations confirmées et périodes de fermeture | f763e97 | Cas de chevauchement à vérifier : Ylang 13 → 15 janvier (refus), 16 → 18 janvier (accepté); Vanille 2 → 4 mars (refus), 8 → 10 mars (accepté) | Requête SQL paramétrée; possibilité d'ignorer une réservation précise. Hash à ajouter après le commit. |
| 2 | 18/12 14h13 | 2 | Implémentation de R8 : remise de longue durée (10 % dès 7 nuits, 15 % dès 14 nuits) | 544f3da | À vérifier avec des séjours de 6, 7, 13 et 14 nuits | Montant calculé sur le sous-total et arrondi à l’ariary |
| 3 | 18/12 14h26 | 2 | Implémentation de R10 : choisir la remise la plus forte, priorité à la longue durée en cas d’égalité | e1d146b | À vérifier avec des cas où la remise longue durée est supérieure, où la fidélité est supérieure et où les pourcentages sont égaux | Les remises ne sont pas cumulées; montant arrondi à l’ariary |
| 4 | 18/12 14h40 | 2 | Implémentation de R12 : calcul de l’acompte selon le délai avant l’arrivée | 15bfc27 | À vérifier : acompte de 30 % arrondi au millier supérieur et net entier si l’arrivée est dans moins de 7 jours | Acompte plafonné au net et payé en ligne |
| 5 | 18/12 14h58 | 2 | Intégration de R8 à R12 au calcul et à l’affichage du devis | d5f630e | Exemples A et G; fidélité Faly à 8 %; remise fidélité absente en haute saison | Syntaxe PHP vérifiée et montants conformes pour ces cas |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |e0a94ea |si une date est invalide, la méthode continue les autres contrôles, alors que la règle 2.4 demande de n’afficher que le refus lié à la date | 08ff407 |
| 2 | `8e8f4c6` | Dans `Tarification`, les nuits sont tarifées séparément et la majoration vendredi/samedi se multiplie au coefficient saisonnier | edf3b2b |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
