# Journal IA : ETU4630

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : **RANDRIAMITSIRY** Sombiniaina Steven
- **Numéro d'étudiant** : ETU4630

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 16:00 | ChatGPT | Comment Convertir un String en Date sur FLIGHT ? | `DateTimeImmutable::createFromFormat('!Y-m-d', $texte)` | Fonction dateValide dans Niveau2.php | ba3f60b |
| 2 | 2026-12-21 14:05 | ChatGPT | Comment convertir un double en int? | `intdiv(dividende, diviseur)` | `intdiv($montant * 10, 100)` | ba3f60b |
| 4 | 2026-12-21 14:05 | GitHub | Pourquoi tu utilise `format('%r%a')` | format('%r%a') extrait l’écart entre deux dates avec son signe. | `$jour->diff($debut)->format('%r%a');` | ba3f60b |

## Bilan personnel

