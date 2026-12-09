# Modélisation du projet Helpdesk

## Modèle du Jour 1 conservé

| Objet | Propriétés | Comportements |
|---|---|---|
| Ticket | id, titre, description, priorité, état | Afficher, modifier le titre, changer la priorité, fermer |
| Utilisateur | id, nom, prénom, email | Afficher les informations, modifier l'email |

## Évolutions du Jour 2

- `Utilisateur` devient la classe abstraite commune.
- `Client` et `Technicien` héritent de `Utilisateur`.
- `Technicien` possède une spécialité.
- `Ticket` référence un créateur, peut être affecté à un technicien et contient plusieurs commentaires.
- `Ticket` et `Commentaire` implémentent `NotifiableInterface`.
- Le traitement des notifications utilise le type de l'interface, sans distinguer les classes concrètes.

Le nom `Utilisateur` est gardé pour assurer la continuité avec le TP1 rendu.
