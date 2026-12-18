# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |ANDRIANOELISOA Sandaniaina Finiavana | ETU4717 |finiavanaandria6-create |
| Étudiant B |RAKOTONDRAZAKA Orima Mijoro | ETU4862 |ETU004862 |

Adresse du dépôt public : https://github.com/finiavanaandria6-create/cantine-s3--ANDRIANOELISOA---RAKOTONDRAZAKA-.git
---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur servent surtout à aider l'utilisateur; ils peuvent être contournés en envoyant directement une requête HTTP ou en modifiant les champs. Le serveur doit donc vérifier lui-même toutes les valeurs avant de les enregistrer.
2. Dans le contrôle R4, seules les réservations dont statut = 'confirmee' doivent être additionnées pour chaque jour. Si ce filtre est oublié, les réservations annulées compteraient encore dans la capacité et Mme Hanta pourrait voir une demande refusée à tort.
3. Un ordre fixe garantit que le même problème affiche toujours un seul message prévisible, celui de la première règle échouée. Par exemple, avec un nom vide et une date invalide, R1 est vérifiée avant R2 : seul le message R1 s'affiche.

### Niveau 2

1. En PHP, `0.1 + 0.2 == 0.3` donne `false`, car les nombres à virgule flottante sont représentés en binaire avec une précision limitée. Pour l'argent, les petits écarts d'arrondi peuvent s'accumuler; garder des montants entiers en Ariary et utiliser `intdiv` évite ces erreurs.
2. En gardant la ligne avec `statut = 'annulee'`, on conserve notamment le montant d'origine, la date d'annulation et le montant remboursé. Ces informations permettent de garder une trace de l'opération et de vérifier le remboursement; la réservation annulée peut aussi être exclue de la disponibilité sans perdre son historique.
3. Passer la date du jour en paramètre rend les tests reproductibles, car chaque essai utilise la date prévue même si l'horloge du serveur change. Cela permet aussi de vérifier facilement des dates limites et des écarts sans attendre un jour réel ni dépendre du fuseau horaire de la machine.
