# Projet Helpdesk

## Présentation
Application de gestion des incidents informatiques développée en PHP 8.4. Ce dépôt prolonge le TP du Jour 1 : les classes et fonctionnalités initiales de gestion des tickets sont conservées et le modèle est enrichi avec les relations entre objets, l'héritage, les interfaces et le polymorphisme.

## Prérequis
- PHP 8.4
- Visual Studio Code
- Git

## Exécution
Depuis la racine du projet :

```bash
php index.php
```

## Fonctionnalités du Jour 1 conservées
- Création et affichage de tickets.
- Modification du titre et de la priorité.
- Fermeture des tickets.
- Validation des données et exceptions.
- Classe `Utilisateur` et modification de son email.

## Ajouts obligatoires du Jour 2
- Un ticket référence son créateur (`Utilisateur`).
- Un ticket peut être affecté à un `Technicien`, puis désaffecté.
- Un ticket peut contenir plusieurs `Commentaire`.
- `Utilisateur` devient une classe abstraite spécialisée par `Client` et `Technicien`.
- `Ticket` et `Commentaire` implémentent `NotifiableInterface`.
- Une fonction traite les notifications par polymorphisme.

Le nom `Utilisateur` est conservé au lieu de le remplacer par `User`, afin de rester cohérent avec la classe du TP1. Il joue le rôle de classe abstraite commune.

## Tests
Exécuter les tests du TP1 :

```bash
php tests/test-ticket.php
```

Exécuter les tests ajoutés pour le TP2 :

```bash
php tests/test-tp2.php
```

## Organisation
- `src/ticket.php` : classe Ticket, évolution du TP1.
- `src/Utilisateur.php` : classe abstraite issue de la classe Utilisateur du TP1.
- `src/Client.php` et `src/Technicien.php` : spécialisations de Utilisateur.
- `src/Commentaire.php` : commentaires associés aux tickets.
- `src/Contract/NotifiableInterface.php` : contrat de notification.
- `tests/` : tests du TP1 et du TP2.

## Difficultés et choix de conception
La principale adaptation a été de faire évoluer `Utilisateur` sans perdre ses propriétés et méthodes du Jour 1. Le constructeur de `Ticket` garde son fonctionnement antérieur : le créateur est un paramètre facultatif pour préserver les anciens exemples du TP1, et il est fourni dans la démonstration du TP2.
