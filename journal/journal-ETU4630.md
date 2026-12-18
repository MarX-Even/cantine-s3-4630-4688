# Journal de travail : ETU4630

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Rakotoarisoa Tahina
- **Numéro d'étudiant** : ETU4630
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/MarX-Even/cantine-s3-4630-4688
- **Binôme** : Rakotoarison Ideally Harena Mahaenindaza (4688)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:24 | Dépôt public créé, premier commit « Projet de départ » | dd79831 | Page d'accueil affichée | Ideally a cloné le dépôt et lancé la page : elle voit la même liste de 10 réservations |
| 2026-12-18 14:44 | Envoi Mise a jour de Niveau 1 par Ideally | 8f804d7 | Midification des repertoires: journal, modeles, public | J'ai fait `git pull` pour travailler sur le projet d'Ideally |

## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
