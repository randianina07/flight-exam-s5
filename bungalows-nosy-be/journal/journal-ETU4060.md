# Journal de bord individuel

**Nom et prénom :** RAKOTOARIDERA Randianina
**Numéro étudiant :** ETU4060
**Binôme avec :** RABOTOVAO Meltine Sundy (ETU3912)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12/2026 | 1 | création de la fonction validation de date  |f5a16d2 | |d85c3e8 |
| 2 | 18/12/2026 | 1 | creation de reste des fonctions de validation et appel de la fonction validerDemande() dans le controller   | | | |
| 3 |18/12/2026 14:20 | 1 | correction de niveau 1  |515a76a | test de l'api avec curl| |
| 4 |18/12/2026 15:00 | 2 | fonction calcul de coefficient pour R5  |596f9c3 | | |
| 5 |18/12/2026 15:05 | 2 | ajout fonction pour calculer le coefficient du weekend  5c7df42 | | |
| 6 |18/12/2026 15:14 | 2 | ajout des fonctions qui calculent le prix/nuit, prix des nuits et le sous-total  |189ac79  | | |
| 7 |18/12/2026 15:29 | 2 | ajout des fonctions  estHauteSaison() et verifierSejourMinimal() |f638199 | | |
| 8 |18/12/2026 16:30 | 3 | ajout des fonctions de calcul de pénalite, remboursement , reste du , et gerer l"annulation d'une réservation avec la fonction annulerReservation() |a1bf47a | | |
| 8 |18/12/2026 17:10 | 3 | appeler annulerReservation dans le controller|2d7631 | | |
## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |515a76a | utiliser le namespace Bungalows pour éviter certaines erreurs | |
| 2 | bef2857 | | |
| 3 |d2d7631  | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |515a76a |
| 2 | `niveau-2` | bef2857|
| 3 | `niveau-3` |d2d7631  |
