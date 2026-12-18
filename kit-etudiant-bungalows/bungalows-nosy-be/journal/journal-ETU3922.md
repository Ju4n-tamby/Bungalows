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
| 2 | 18/12 14h13 | 2 | Implémentation de R8 : remise de longue durée (10 % dès 7 nuits, 15 % dès 14 nuits) | 544f3da | 6 nuits : 0 %; 7 et 13 nuits : 10 %; 14 nuits : 15 % | Montant calculé sur le sous-total et arrondi à l’ariary |
| 3 | 18/12 | 2 | Implémentation de R9 : remise de fidélité selon le nombre de séjours terminés, sauf en haute saison | e1d146b | Faly : 8 %; remise fidélité absente sur un séjour de haute saison | Courriel comparé sans tenir compte de la casse ni des espaces périphériques |
| 4 | 18/12 14h26 | 2 | Implémentation de R10 : choisir la remise la plus forte, priorité à la longue durée en cas d’égalité | 4d95510 | Cas où la longue durée gagne, où la fidélité gagne et où les taux sont égaux | Les remises ne sont pas cumulées; montant arrondi à l’ariary |
| 5 | 18/12 14h36 | 2 | Implémentation de R11 : taxe de séjour par adulte sur les sept premières nuits | 160ebf9 | 2 adultes sur 3 nuits : 12 000 Ar; 2 adultes sur 10 nuits : 28 000 Ar | Enfants exonérés; taxe payable sur place |
| 6 | 18/12 14h40 | 2 | Implémentation de R12 : calcul de l’acompte selon le délai avant l’arrivée | 15bfc27 | Arrivée dans 6 jours : net entier; dans 7 jours : 30 % arrondi au millier supérieur | Acompte plafonné au net et payé en ligne |
| 7 | 18/12 14h58 | 2 | Intégration de R8 à R12 au calcul et à l’affichage du devis | d5f630e | Exemples A et G; fidélité Faly à 8 %; remise fidélité absente en haute saison | Syntaxe PHP vérifiée et montants conformes pour ces cas |
| 8 | 18/12 16h22 | Bonus B | Création du déclencheur SQLite anti-chevauchement | 7a159f5 | Deux `INSERT` directs : le premier est accepté, le second échoue avec `CHEVAUCHEMENT` | Protection des réservations confirmées au niveau de la base |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |e0a94ea |si une date est invalide, la méthode continue les autres contrôles, alors que la règle 2.4 demande de n’afficher que le refus lié à la date | 08ff407 |
| 2 | `8e8f4c6` | Dans `Tarification`, les nuits sont tarifées séparément et la majoration vendredi/samedi se multiplie au coefficient saisonnier | edf3b2b |
| 3 | `6344fa5` | Dans `Annulation`, la saison est déterminée avec la nuit d’arrivée et les seuils sont doublés en haute saison, conformément à R14. À vérifier avec deux annulations 13 jours avant : arrivée le 14 juillet (30 %) et le 15 juillet (70 %), comme dans la question 5. | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | a9635c3 |
| 2 | `niveau-2` | b6ac760 |
| 3 | `niveau-3` | 3b868fe |
