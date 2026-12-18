# Journal de travail : ETU004862

- **Nom et prénom** : RAKOTONDRAZAKA Orima Mijoro
- **Numéro d'étudiant** : ETU004862
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/finiavanaandria6-create/cantine-s3--ANDRIANOELISOA---RAKOTONDRAZAKA-.git
- **Binôme** : ANDRIANOELISOA Sandaniaina Finiavana (ETU004717)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T3 : délai R3 et disponibilité R4 | `f593adbc032d6b9bc726edef755f3119df6fe6c2` | N1-15 à N1-24 : résultats vérifiés sur le site, base de démonstration réinitialisée entre chaque cas | À compléter par le binôme : relecture non confirmée |
| 2026-12-18 | T5 : calcul du montant R5–R7, enregistrement et message | À renseigner après le commit T5 (modifications non commitées) | N2-01 à N2-09 : montants enregistrés et messages vérifiés, résultats conformes | À compléter par le binôme : relecture non confirmée |

## Difficultés rencontrées

Les réservations acceptées sont enregistrées dans la base et peuvent fausser les essais suivants. Pour vérifier chaque cas indépendamment, la base de démonstration a été réinitialisée avant chaque essai.

## Apprentissages

R3 compare le premier jour demandé à la date du jour fournie par le formulaire, sans dépendre de l'horloge du serveur. R4 doit recalculer les couverts confirmés pour chaque jour de la période et ignorer les réservations annulées. Pour le prix, les règles R5, R6 et R7 doivent être appliquées dans l'ordre et avec des divisions entières.
