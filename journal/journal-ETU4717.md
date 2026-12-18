# Journal de travail : ETU4717
- **Nom et prénom** : ANDRIANOELISOA Sandaniaina Finiavana
- **Numéro d'étudiant** : ETU4717
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/finiavanaandria6-create/cantine-s3--ANDRIANOELISOA---RAKOTONDRAZAKA-.git
- **Binôme** : RAKOTONDRAZAKA Orima Mijoro (ETU4862)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:15 | Dépôt public créé, premier commit « Projet de départ » | 9f87bf7 | Page d'accueil affichée | Orima a cloné le projet et a obtenu le même résultat |
| 2026-12-18 15:30 | T1 : route `POST /reserver`, lecture du formulaire et enregistrement avec montant 0 | 323fbf7 | Test HTTP valide : réservation affichée avec montant 0 et date de réservation fournie par le formulaire | Relecture croisée de T1 à faire |
| 2026-12-18 15:50| T2 : validations R1 (nom, couverts, menu) et R2 (dates et durée) | c72ddde | N1-06, N1-09, N1-10, N1-11, N1-13 et N1-14 | Relecture croisée de T2 à faire |
| 2026-12-18 | T4 : tests du code d'Orima pour R3 et R4 | 4d83ff6  16:10| N1-15 à N1-24 : réussis | Testé par Sandaniaina : délai de préparation, capacité journalière, annulation ignorée et capacité sur plusieurs jours. Orima doit encore tester T1/T2 et noter sa relecture dans son journal. |
| 2026-12-18 16:23| T5 : relecture du calcul R5, R6 et R7 d'Orima | 43229eb | N2-01 à N2-09 : réussis, montants conformes aux résultats attendus | Relu et testé par Sandaniaina; prix de base, majoration, remise et arrondi vérifiés |
| 2026-12-18 16:33| T6 : route `POST /annuler/@id` et règle R8 | 1d5c231 | N2-10 à N2-19 : réussis | Testé par Sandaniaina : remboursements 100 %, 50 % et 0 %, refus si déjà commencé, déjà annulé ou id inconnu |
| 2026-12-18 16:40| T7 : essais du code de prix T5 d'Orima et réponses aux questions du niveau 2 | À compléter après commit | N2-01 à N2-09 : réussis, tous les montants conformes | Sandaniaina a testé T5; Orima doit encore confirmer les essais de T6 et noter cette relecture dans son journal |

## Difficultés rencontrées

- **Saisies en texte libre.** Une conversion directe en entier pourrait accepter une valeur incorrecte comme `12,5` ou `abc`. La route vérifie maintenant que les couverts contiennent uniquement des chiffres et sont compris entre 1 et 50 avant l'insertion.
- **Dates invalides et durées.** Un texte qui ressemble à une date peut ne pas exister, et une période inversée ou de plus de cinq jours doit être refusée. La route vérifie le format et l'existence des dates, puis l'ordre et la durée avant l'enregistrement.

## Apprentissages

Les champs d'un formulaire doivent être validés côté serveur, même s'ils semblent avoir le bon format. Pour vérifier une date, il faut contrôler à la fois son format et son existence réelle; les règles sont appliquées dans l'ordre R1 puis R2 afin d'afficher le premier refus.
