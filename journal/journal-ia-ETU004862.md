# Journal IA : ETU004862

- **Nom et prénom** : RAKOTONDRAZAKA Orima Mijoro
- **Numéro d'étudiant** : ETU004862

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Copilot SDK dans VS Code | Implémenter T3 : délai R3 et disponibilité R4 dans la route de réservation (Creation des methodes)| Gardée ; contrôles dans l'ordre R1, R2, R3, R4, somme des réservations confirmées sur chaque jour et exclusion des annulées | `php -l public/index.php` et tests HTTP N1-15 à N1-24 : résultats conformes | `f593adbc032d6b9bc726edef755f3119df6fe6c2` |
| 2 | 2026-12-18 | Copilot SDK dans VS Code | Aide à Implémenter T5 : calcul du montant avec R5, R6 et R7, enregistrement et message de succès | Gardée ; fonction de calcul séparée, calculs en entiers et ordre base, majoration, remise, arrondi | `php -l public/index.php` ; tests HTTP isolés N2-01 à N2-09 : montants en base et dans le message conformes | À renseigner après le commit T5 |


## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la confirmation que les cas étaient conformes ne précisait pas que la base serait réinitialisée après les essais. Cela explique pourquoi les réservations acceptées n'étaient plus visibles.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : R3 calcule l'écart en jours entre la date du jour saisie et le premier jour réservé. R4 additionne les couverts des réservations confirmées qui couvrent chaque jour demandé et refuse si le total dépasse 120. T5 calcule le prix en Ariary entiers, applique la majoration puis la remise si nécessaire et arrondit à la centaine supérieure.
